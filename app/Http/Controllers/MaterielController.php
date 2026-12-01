<?php

namespace App\Http\Controllers;

use App\Models\GipdPieces;
use App\Models\ProduitMagasin;
use App\Models\Produits;
use App\Support\Referentiel;
use Illuminate\Database\Eloquent\Model;
use App\Support\JournalUsage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

abstract class MaterielController extends Controller
{
    /**
     * @return array<string, array<string, mixed>>
     */
    abstract protected function catalogue(): array;

    /**
     * @return array{code: string, titre: string, route: string}
     */
    abstract protected function identite(): array;

    /**
     * @return list<string>
     */
    public static function cles(): array
    {
        return array_keys((new static)->catalogue());
    }

    public function index(Request $request, string $ecran): View
    {
        $definition = $this->ecran($ecran);
        $terme = trim($request->string('q')->toString());
        /** @var class-string<Model> $modele */
        $modele = $definition['model'];

        $enregistrements = $modele::query()
            ->when($terme !== '', function ($query) use ($definition, $terme) {
                $like = '%'.$terme.'%';
                $query->where(function ($inner) use ($definition, $like) {
                    foreach ($definition['colonnes'] as $colonne) {
                        if (! empty($colonne['name']) && empty($colonne['calcul'])) {
                            $inner->orWhere($colonne['name'], 'like', $like);
                        }
                    }
                });
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('materiel.index', [
            'identite' => $this->identite(),
            'ecrans' => $this->catalogue(),
            'ecranCle' => $ecran,
            'ecran' => $definition,
            'enregistrements' => $enregistrements,
        ]);
    }

    public function create(string $ecran): View
    {
        $definition = $this->ecran($ecran);
        abort_if(! empty($definition['lecture']), 404);

        return view(isset($definition['lignes']) ? 'materiel.mouvement' : 'materiel.form', [
            'identite' => $this->identite(),
            'ecrans' => $this->catalogue(),
            'ecranCle' => $ecran,
            'ecran' => $this->preparer($definition),
            'enregistrement' => new ($definition['model']),
            'lignes' => collect([(object) []]),
        ]);
    }

    public function store(Request $request, string $ecran): RedirectResponse
    {
        $definition = $this->ecran($ecran);
        abort_if(! empty($definition['lecture']), 404);
        $donnees = $this->valider($request, $definition);

        if (! empty($definition['cle'])) {
            $existe = $definition['model']::query()->where($definition['cle'], $donnees['entete'][$definition['cle']])->exists();
            if ($existe) {
                return back()->withInput()->with('erreur', 'Ce code existe déjà');
            }
        }

        try {
            $cree = DB::transaction(function () use ($definition, $donnees, $ecran) {
                $entete = $donnees['entete'];
                $this->completerEntete($ecran, $entete);
                if (isset($definition['numero'])) {
                    $entete[$definition['numero']['colonne']] = $this->prochainNumero($definition);
                }
                foreach ($definition['defauts'] ?? [] as $colonne => $valeur) {
                    if (! array_key_exists($colonne, $entete) || $entete[$colonne] === null || $entete[$colonne] === '') {
                        $entete[$colonne] = $valeur === '__user__' ? $this->acteur(25) : ($valeur === '__now__' ? now() : $valeur);
                    }
                }
                if (isset($definition['lignes'])) {
                    $message = $this->mouvement($definition, (string) ($entete[$definition['stock']['magasin'] ?? ''] ?? ''), $donnees['lignes'], 1);
                    if ($message !== null) {
                        throw new RuntimeException($message);
                    }
                    $entete[$definition['lignes']['total'] ?? 'valeur_totale'] = $this->total($definition, $donnees['lignes']);
                }

                /** @var Model $enregistrement */
                $enregistrement = $definition['model']::query()->create($entete);
                $this->ecrireLignes($definition, $enregistrement, $donnees['lignes']);

                return $enregistrement;
            });
        } catch (RuntimeException $exception) {
            return back()->withInput()->with('erreur', $exception->getMessage());
        }

        $this->journaliser('Création', $ecran, $cree);

        return redirect()->route($this->identite()['route'].'.show', [$ecran, $cree])->with('status', 'Enregistrement créé.');
    }

    public function show(string $ecran, int $enregistrement): View
    {
        $definition = $this->ecran($ecran);
        $fiche = $this->trouver($definition, $enregistrement);

        return view('materiel.show', [
            'identite' => $this->identite(),
            'ecrans' => $this->catalogue(),
            'ecranCle' => $ecran,
            'ecran' => $this->preparer($definition),
            'enregistrement' => $fiche,
            'lignes' => $this->lireLignes($definition, $fiche),
        ]);
    }

    public function edit(string $ecran, int $enregistrement): View
    {
        $definition = $this->ecran($ecran);
        abort_if(! empty($definition['lecture']), 404);
        $fiche = $this->trouver($definition, $enregistrement);

        return view(isset($definition['lignes']) ? 'materiel.mouvement' : 'materiel.form', [
            'identite' => $this->identite(),
            'ecrans' => $this->catalogue(),
            'ecranCle' => $ecran,
            'ecran' => $this->preparer($definition),
            'enregistrement' => $fiche,
            'lignes' => $this->lireLignes($definition, $fiche),
        ]);
    }

    public function update(Request $request, string $ecran, int $enregistrement): RedirectResponse
    {
        $definition = $this->ecran($ecran);
        abort_if(! empty($definition['lecture']), 404);
        $fiche = $this->trouver($definition, $enregistrement);
        $donnees = $this->valider($request, $definition);

        if (! empty($definition['cle'])) {
            $existe = $definition['model']::query()
                ->where($definition['cle'], $donnees['entete'][$definition['cle']])
                ->whereKeyNot($fiche->getKey())
                ->exists();
            if ($existe) {
                return back()->withInput()->with('erreur', 'Ce code existe déjà');
            }
        }

        try {
            DB::transaction(function () use ($definition, $fiche, $donnees, $ecran) {
                $this->completerEntete($ecran, $donnees['entete']);
                if (isset($definition['lignes'])) {
                    if (isset($definition['stock'])) {
                        $anciennes = $this->lireLignes($definition, $fiche)->map(fn ($ligne) => $ligne->toArray())->all();
                        $message = $this->mouvement($definition, (string) ($fiche->{$definition['stock']['magasin']} ?? ''), $anciennes, -1);
                        if ($message !== null) {
                            throw new RuntimeException($message);
                        }
                        $message = $this->mouvement($definition, (string) ($donnees['entete'][$definition['stock']['magasin']] ?? ''), $donnees['lignes'], 1);
                        if ($message !== null) {
                            throw new RuntimeException($message);
                        }
                    }
                    $definition['lignes']['model']::query()->where($definition['lignes']['lien'], $fiche->{$definition['numero']['colonne']})->delete();
                    $this->ecrireLignes($definition, $fiche, $donnees['lignes']);
                    if (isset($definition['lignes']['total']) || isset($definition['stock'])) {
                        $donnees['entete'][$definition['lignes']['total'] ?? 'valeur_totale'] = $this->total($definition, $donnees['lignes']);
                    }
                }

                foreach ($definition['maj'] ?? [] as $colonne => $valeur) {
                    $donnees['entete'][$colonne] = $valeur === '__user__' ? $this->acteur(25) : ($valeur === '__now__' ? now() : $valeur);
                }

                $fiche->update($donnees['entete']);
            });
        } catch (RuntimeException $exception) {
            return back()->withInput()->with('erreur', $exception->getMessage());
        }

        $this->journaliser('Modification', $ecran, $fiche);

        return redirect()->route($this->identite()['route'].'.show', [$ecran, $fiche])->with('status', 'Enregistrement mis à jour.');
    }

    public function destroy(string $ecran, int $enregistrement): RedirectResponse
    {
        $definition = $this->ecran($ecran);
        abort_if(! empty($definition['lecture']), 404);
        $fiche = $this->trouver($definition, $enregistrement);
        $libelle = $this->libelleJournal($definition, $fiche);

        try {
            DB::transaction(function () use ($definition, $fiche) {
                if (isset($definition['lignes'])) {
                    if (isset($definition['stock'])) {
                        $anciennes = $this->lireLignes($definition, $fiche)->map(fn ($ligne) => $ligne->toArray())->all();
                        $message = $this->mouvement($definition, (string) ($fiche->{$definition['stock']['magasin']} ?? ''), $anciennes, -1);
                        if ($message !== null) {
                            throw new RuntimeException($message);
                        }
                    }
                    $definition['lignes']['model']::query()->where($definition['lignes']['lien'], $fiche->{$definition['numero']['colonne']})->delete();
                }
                $fiche->delete();
            });
        } catch (RuntimeException $exception) {
            return back()->with('erreur', $exception->getMessage());
        }

        JournalUsage::noter(auth()->user(), 'Suppression', $this->identite()['code'], $libelle);

        return redirect()->route($this->identite()['route'].'.index', $ecran)->with('status', 'Enregistrement supprimé.');
    }

    /**
     * @param  array<string, mixed>  $entete
     */
    protected function completerEntete(string $ecran, array &$entete): void
    {
    }

    /**
     * @return array<string, mixed>
     */
    protected function ecran(string $ecran): array
    {
        $catalogue = $this->catalogue();
        abort_unless(isset($catalogue[$ecran]), 404);

        return $catalogue[$ecran];
    }

    /**
     * @param  array<string, mixed>  $definition
     * @return array<string, mixed>
     */
    protected function preparer(array $definition): array
    {
        foreach ($definition['champs'] as &$champ) {
            $champ = $this->preparerChamp($champ);
        }
        unset($champ);

        if (isset($definition['lignes'])) {
            foreach ($definition['lignes']['champs'] as &$champ) {
                $champ = $this->preparerChamp($champ);
            }
            unset($champ);
        }

        return $definition;
    }

    /**
     * @param  array<string, mixed>  $champ
     * @return array<string, mixed>
     */
    protected function preparerChamp(array $champ): array
    {
        if (! empty($champ['options']) && is_string($champ['options'])) {
            if (Referentiel::estAjax($champ['options'])) {
                $champ['ajax'] = $champ['options'];
                $champ['options'] = [];
            } else {
                $champ['options'] = $this->options($champ['options']);
            }
        }

        return $champ;
    }

    /**
     * @return array<string, string>
     */
    protected function options(string $source): array
    {
        return match ($source) {
            'oui_non' => ['O' => 'Oui', 'N' => 'Non'],
            'actif' => ['1' => 'Active', '0' => 'Inactive'],
            'un_zero' => ['1' => 'Oui', '0' => 'Non'],
            'statut_inter' => ['SAISIE' => 'Saisie', 'EN_COURS' => 'En cours', 'TERMINEE' => 'Terminée'],
            'etat_dispo' => ['EN COURS' => 'En cours', 'CLOTUREE' => 'Clôturée'],
            'statut_flotte' => ['SUSPEND' => 'Suspendue', 'ACTIF' => 'Active'],
            'util_flotte' => ['Non Attribué' => 'Non attribué', 'Attribué' => 'Attribué'],
            'vrai_faux' => ['VRAI' => 'Oui', 'FAUX' => 'Non'],
            'sexe' => ['M' => 'Masculin', 'F' => 'Féminin'],
            'type_demande' => ['EMPLOI' => 'Emploi', 'STAGE' => 'Stage', 'CDD' => 'CDD', 'CDI' => 'CDI'],
            'etat_marche' => ['SAISIE' => 'Saisie', 'EN COURS' => 'En cours', 'SUSPENDU' => 'Suspendu', 'CLOTURE' => 'Clôturé'],
            'type_marche' => ['TRAVAUX' => 'Travaux', 'FOURNITURE' => 'Fourniture', 'SERVICE' => 'Service', 'PRESTATION' => 'Prestation'],
            'unite_delai' => ['Jour' => 'Jour', 'Mois' => 'Mois'],
            'etat_chantier' => ['EN COURS' => 'En cours', 'SUSPENDU' => 'Suspendu', 'CLOTURE' => 'Clôturé'],
            'etat_mission' => ['SAISIE' => 'Saisie', 'APPROUVE' => 'Approuvé', 'CLOTURE' => 'Clôturé'],
            'situation_mission' => ['ACTIF' => 'Actif', 'SUSPENDU' => 'Suspendu'],
            'type_mission' => ['EXTERNE' => 'Externe', 'INTERNE' => 'Interne'],
            'etat_reglement' => ['RAS' => 'En attente', 'VALIDE' => 'Validé', 'PAYE' => 'Payé'],
            default => [],
        };
    }

    /**
     * @param  array<string, mixed>  $definition
     * @return array{entete: array<string, mixed>, lignes: list<array<string, mixed>>}
     */
    protected function valider(Request $request, array $definition): array
    {
        $regles = [];
        foreach ($definition['champs'] as $champ) {
            $regles[$champ['name']] = $this->regle($champ);
        }

        if (isset($definition['lignes'])) {
            $regles['lignes'] = ['required', 'array', 'min:1'];
            foreach ($definition['lignes']['champs'] as $champ) {
                $regles['lignes.*.'.$champ['name']] = $this->regle($champ);
            }
        }

        $valide = $request->validate($regles, [
            'lignes.required' => 'Ajoutez au moins une ligne.',
            'required' => 'Ce champ est obligatoire.',
        ]);

        $entete = [];
        foreach ($definition['champs'] as $champ) {
            $entete[$champ['name']] = $valide[$champ['name']] ?? null;
        }

        $lignes = [];
        foreach ($valide['lignes'] ?? [] as $ligne) {
            $propre = [];
            foreach ($definition['lignes']['champs'] as $champ) {
                $propre[$champ['name']] = $ligne[$champ['name']] ?? null;
            }
            $lignes[] = $propre;
        }

        return ['entete' => $entete, 'lignes' => $lignes];
    }

    /**
     * @param  array<string, mixed>  $champ
     * @return list<string>
     */
    protected function regle(array $champ): array
    {
        $regles = [! empty($champ['required']) ? 'required' : 'nullable'];
        $type = $champ['type'] ?? 'text';
        if ($type === 'number') {
            $regles[] = 'numeric';
            if (! empty($champ['positif'])) {
                $regles[] = 'gt:0';
            }
        } elseif ($type === 'date') {
            $regles[] = 'date';
        } else {
            $regles[] = 'string';
        }
        if (! empty($champ['max'])) {
            $regles[] = 'max:'.$champ['max'];
        }

        return $regles;
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    protected function trouver(array $definition, int $id): Model
    {
        return $definition['model']::query()->findOrFail($id);
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    protected function lireLignes(array $definition, Model $fiche)
    {
        if (! isset($definition['lignes'])) {
            return collect();
        }

        return $definition['lignes']['model']::query()
            ->where($definition['lignes']['lien'], $fiche->{$definition['numero']['colonne']})
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $definition
     * @param  list<array<string, mixed>>  $lignes
     */
    protected function ecrireLignes(array $definition, Model $fiche, array $lignes): void
    {
        if (! isset($definition['lignes'])) {
            return;
        }

        $lien = $definition['lignes']['lien'];
        $numero = $fiche->{$definition['numero']['colonne']};
        foreach ($lignes as $ligne) {
            $ligne[$lien] = $numero;
            $definition['lignes']['model']::query()->create($ligne);
        }
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    protected function prochainNumero(array $definition): int|string
    {
        $colonne = $definition['numero']['colonne'];
        $modele = $definition['model'];
        if (($definition['numero']['type'] ?? 'entier') === 'code') {
            $prefixe = $definition['numero']['prefixe'].'-'.now()->format('Y').'-';
            $dernier = $modele::query()->where($colonne, 'like', $prefixe.'%')->orderByDesc('id')->value($colonne);
            $suite = $dernier ? ((int) substr((string) $dernier, -4)) + 1 : 1;

            return $prefixe.str_pad((string) $suite, 4, '0', STR_PAD_LEFT);
        }

        return ((int) $modele::query()->max($colonne)) + 1;
    }

    /**
     * @param  array<string, mixed>  $definition
     * @param  list<array<string, mixed>>  $lignes
     */
    protected function total(array $definition, array $lignes): float
    {
        $quantite = $definition['lignes']['qte'];
        $prix = $definition['lignes']['pu'] ?? null;
        $total = 0;
        foreach ($lignes as $ligne) {
            $total += (float) $ligne[$quantite] * (float) ($prix ? ($ligne[$prix] ?? 0) : 0);
        }

        return round($total, 3);
    }

    /**
     * @param  array<string, mixed>  $definition
     * @param  list<array<string, mixed>>  $lignes
     */
    protected function mouvement(array $definition, string $magasin, array $lignes, int $sens): ?string
    {
        if (! isset($definition['stock']) || $lignes === []) {
            return null;
        }

        $stock = $definition['stock'];
        $groupes = [];
        foreach ($lignes as $ligne) {
            $code = trim((string) ($ligne[$stock['code']] ?? ''));
            if ($code === '') {
                continue;
            }
            $quantite = (float) ($ligne[$stock['qte']] ?? 0);
            $prix = (float) ($ligne[$stock['pu']] ?? 0);
            $groupes[$code]['qte'] = ($groupes[$code]['qte'] ?? 0) + $quantite;
            $groupes[$code]['valeur'] = ($groupes[$code]['valeur'] ?? 0) + ($quantite * $prix);
        }

        foreach ($groupes as $code => $groupe) {
            $sensStock = (int) ($stock['sens'] ?? 1);
            $delta = $groupe['qte'] * $sens * $sensStock;
            if (($stock['cible'] ?? 'produit') === 'piece') {
                $piece = GipdPieces::query()->where('referencepiece', $code)->first();
                if ($piece === null) {
                    return 'La pièce '.$code.' est inconnue';
                }
                $nouveau = round((float) $piece->qttepiece + $delta, 3);
                if ($nouveau < 0) {
                    return 'Stock insuffisant pour la pièce '.$code;
                }
                $maj = ['qttepiece' => $nouveau];
                if ($sensStock > 0 && $delta > 0 && $groupe['qte'] > 0) {
                    $maj['prixpiece'] = round($groupe['valeur'] / $groupe['qte'], 5);
                }
                $piece->update($maj);

                continue;
            }

            $produit = Produits::query()->where('code_xts', $code)->first();
            if ($produit === null) {
                return 'Le produit '.$code.' est inconnu';
            }
            $nouveau = round((float) $produit->qute_xts + $delta, 3);
            if ($nouveau < 0) {
                return 'Stock insuffisant pour le produit '.$code;
            }
            $ligneMagasin = null;
            $quantiteMagasin = null;
            if ($magasin !== '') {
                $ligneMagasin = ProduitMagasin::query()->where('code_xts', $code)->where('code_mag', $magasin)->first();
                $quantiteMagasin = round((float) ($ligneMagasin->quantite ?? 0) + $delta, 3);
                if ($quantiteMagasin < 0) {
                    return 'Stock insuffisant au magasin '.$magasin.' pour '.$code;
                }
            }
            $maj = ['qute_xts' => $nouveau];
            if ($sensStock > 0 && $groupe['qte'] > 0) {
                $ancien = (float) $produit->qute_xts;
                $cmup = (float) $produit->cmup_xts;
                if ($delta > 0) {
                    $maj['pu_xts'] = round($groupe['valeur'] / $groupe['qte'], 4);
                    $maj['cmup_xts'] = $nouveau > 0 ? round((($ancien * $cmup) + $groupe['valeur']) / $nouveau, 4) : 0;
                } elseif ($delta < 0) {
                    $maj['cmup_xts'] = $nouveau > 0 ? round(max(0, ($ancien * $cmup) - $groupe['valeur']) / $nouveau, 4) : 0;
                }
            }
            $produit->update($maj);
            if ($magasin !== '') {
                if ($ligneMagasin === null) {
                    ProduitMagasin::query()->create([
                        'code_xts' => $code,
                        'code_mag' => $magasin,
                        'quantite' => $quantiteMagasin,
                    ]);
                } else {
                    $ligneMagasin->update(['quantite' => $quantiteMagasin]);
                }
            }
        }

        return null;
    }

    protected function journaliser(string $action, string $ecran, Model $fiche): void
    {
        $definition = $this->ecran($ecran);
        JournalUsage::noter(
            auth()->user(),
            $action,
            $this->identite()['code'],
            $this->libelleJournal($definition, $fiche),
            route($this->identite()['route'].'.show', [$ecran, $fiche->getKey()]),
        );
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    protected function libelleJournal(array $definition, Model $fiche): string
    {
        $texte = (string) ($definition['label'] ?? 'Enregistrement');
        $cle = $definition['cle'] ?? null;
        if (is_string($cle) && filled($fiche->{$cle})) {
            $texte .= ' '.$fiche->{$cle};
        }

        return $texte;
    }

    protected function acteur(int $longueur): string
    {
        return mb_substr((string) auth()->user()->name, 0, $longueur);
    }
}
