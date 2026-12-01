<?php

namespace App\Support;

use App\Models\Assureur;
use App\Models\Carburants;
use App\Models\CategorieOdm;
use App\Models\CentreInteret;
use App\Models\CentreInteretRegroup;
use App\Models\CompteanalytiqueSage;
use App\Models\Chantiers;
use App\Models\Classes;
use App\Models\Equipes;
use App\Models\Familles;
use App\Models\FicheEngagements;
use App\Models\Fournisseur;
use App\Models\Fournisseurs;
use App\Models\GipdCategories;
use App\Models\GipdPieces;
use App\Models\Journalier;
use App\Models\Magasin;
use App\Models\Maitreouvrage;
use App\Models\OdmMoyensTrans;
use App\Models\OdmTypeTrans;
use App\Models\Ordremissions;
use App\Models\Pays;
use App\Models\Periode;
use App\Models\Personnels;
use App\Models\PFlotte;
use App\Models\Produits;
use App\Models\PSerieflotte;
use App\Models\Sections;
use App\Models\Tamarche;
use App\Models\Vehicules;
use DateTimeInterface;
use Illuminate\Support\Collection;

class Referentiel
{
    /**
     * @return list<string>
     */
    public static function sources(): array
    {
        return ['familles', 'magasins', 'produits', 'pieces', 'categories', 'vehicules', 'carburants', 'series', 'unites', 'agents', 'sections', 'pays', 'fournisseurs', 'fournisseur', 'classes', 'journaliers', 'equipes', 'periodes', 'marches', 'maitres', 'assureurs', 'chantiers', 'moyens', 'typestrans', 'categoriesodm', 'missions', 'engagements', 'comptes', 'immatriculations', 'centres', 'regroupements'];
    }

    public static function estAjax(string $source): bool
    {
        return in_array($source, self::sources(), true);
    }

    /**
     * @return array{results: Collection<int, array{id: string, text: string}>}
     */
    public static function rechercher(string $source, string $terme): array
    {
        $terme = trim($terme);
        $like = '%'.$terme.'%';

        $resultats = match ($source) {
            'familles' => Familles::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('code_fam', 'like', $like)->orWhere('lib_fam', 'like', $like)))
                ->orderBy('lib_fam')
                ->limit(30)
                ->get()
                ->map(fn (Familles $ligne) => self::ligne((string) $ligne->code_fam, trim($ligne->code_fam.' · '.$ligne->lib_fam))),
            'magasins' => Magasin::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('code_mag', 'like', $like)->orWhere('libelle_mag', 'like', $like)))
                ->orderBy('libelle_mag')
                ->limit(30)
                ->get()
                ->map(fn (Magasin $ligne) => self::ligne((string) $ligne->code_mag, trim((string) ($ligne->libelle_mag ?: $ligne->code_mag)))),
            'produits' => Produits::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('code_xts', 'like', $like)->orWhere('design_xts', 'like', $like)))
                ->orderBy('code_xts')
                ->limit(30)
                ->get()
                ->map(fn (Produits $ligne) => self::ligne((string) $ligne->code_xts, trim($ligne->code_xts.' · '.$ligne->design_xts))),
            'categories' => GipdCategories::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('num_gcat', 'like', $like)->orWhere('libellecategorie', 'like', $like)))
                ->orderBy('libellecategorie')
                ->limit(30)
                ->get()
                ->map(fn (GipdCategories $ligne) => self::ligne((string) $ligne->num_gcat, trim($ligne->num_gcat.' · '.$ligne->libellecategorie))),
            'vehicules' => Vehicules::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('num_vehi', 'like', $like)->orWhere('imma_vehi', 'like', $like)->orWhere('marq_vehi', 'like', $like)))
                ->orderBy('num_vehi')
                ->limit(30)
                ->get()
                ->map(fn (Vehicules $ligne) => self::ligne((string) $ligne->num_vehi, self::texteVehicule($ligne))),
            'carburants' => Carburants::query()
                ->when($terme !== '', fn ($query) => $query->where('lib_car', 'like', $like))
                ->orderBy('lib_car')
                ->limit(30)
                ->get()
                ->map(fn (Carburants $ligne) => self::ligne((string) $ligne->lib_car, (string) $ligne->lib_car)),
            'series' => PSerieflotte::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('ref_serie', 'like', $like)->orWhere('lib_serie', 'like', $like)))
                ->orderBy('ref_serie')
                ->limit(30)
                ->get()
                ->map(fn (PSerieflotte $ligne) => self::ligne((string) $ligne->ref_serie, trim($ligne->ref_serie.' · '.$ligne->lib_serie))),
            'unites' => PFlotte::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('num_flotte', 'like', $like)->orWhere('ref_serie', 'like', $like)))
                ->orderBy('num_flotte')
                ->limit(30)
                ->get()
                ->map(fn (PFlotte $ligne) => self::ligne((string) $ligne->num_flotte, trim($ligne->num_flotte.' · '.$ligne->ref_serie))),
            'agents' => Personnels::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('matri_emp', 'like', $like)->orWhere('nom_emp', 'like', $like)->orWhere('prenom_emp', 'like', $like)))
                ->orderBy('nom_emp')
                ->limit(30)
                ->get()
                ->map(fn (Personnels $ligne) => self::ligne((string) $ligne->matri_emp, trim($ligne->matri_emp.' · '.$ligne->prenom_emp.' '.$ligne->nom_emp))),
            'sections' => Sections::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('ref_sect', 'like', $like)->orWhere('lib_sect', 'like', $like)))
                ->orderBy('lib_sect')
                ->limit(30)
                ->get()
                ->map(fn (Sections $ligne) => self::ligne((string) $ligne->ref_sect, trim($ligne->ref_sect.' · '.$ligne->lib_sect))),
            'pays' => Pays::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('code_pays', 'like', $like)->orWhere('nom_pays', 'like', $like)))
                ->orderBy('nom_pays')
                ->limit(30)
                ->get()
                ->map(fn (Pays $ligne) => self::ligne((string) $ligne->code_pays, trim($ligne->code_pays.' · '.$ligne->nom_pays))),
            'fournisseurs' => Fournisseurs::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('matri_fsseur', 'like', $like)->orWhere('nompren_fsseur', 'like', $like)))
                ->orderBy('nompren_fsseur')
                ->limit(30)
                ->get()
                ->map(fn (Fournisseurs $ligne) => self::ligne((string) $ligne->matri_fsseur, trim($ligne->matri_fsseur.' · '.$ligne->nompren_fsseur))),
            'fournisseur' => Fournisseur::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('numfournisseur', 'like', $like)->orWhere('nomfournisseur', 'like', $like)))
                ->orderBy('nomfournisseur')
                ->limit(30)
                ->get()
                ->map(fn (Fournisseur $ligne) => self::ligne((string) $ligne->numfournisseur, trim($ligne->numfournisseur.' · '.$ligne->nomfournisseur))),
            'classes' => Classes::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('code_clas', 'like', $like)->orWhere('lib_clas', 'like', $like)))
                ->orderBy('code_clas')
                ->limit(30)
                ->get()
                ->map(fn (Classes $ligne) => self::ligne((string) $ligne->code_clas, trim($ligne->code_clas.' · '.$ligne->lib_clas))),
            'journaliers' => Journalier::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('num_jour', 'like', $like)->orWhere('nom_jour', 'like', $like)->orWhere('prenom_jour', 'like', $like)))
                ->orderBy('nom_jour')
                ->limit(30)
                ->get()
                ->map(fn (Journalier $ligne) => self::ligne((string) $ligne->num_jour, trim($ligne->num_jour.' · '.$ligne->prenom_jour.' '.$ligne->nom_jour))),
            'equipes' => Equipes::query()
                ->when($terme !== '', fn ($query) => $query->where('nom_eq', 'like', $like))
                ->orderBy('numeq')
                ->limit(30)
                ->get()
                ->map(fn (Equipes $ligne) => self::ligne((string) $ligne->numeq, trim($ligne->numeq.' · '.$ligne->nom_eq))),
            'periodes' => Periode::query()
                ->when($terme !== '', fn ($query) => $query->where('num_per', 'like', $like))
                ->orderBy('num_per')
                ->limit(30)
                ->get()
                ->map(fn (Periode $ligne) => self::ligne((string) $ligne->num_per, trim($ligne->num_per.' · '.self::jour($ligne->date_dper).' – '.self::jour($ligne->date_fper)))),
            'marches' => Tamarche::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('ref_mar', 'like', $like)->orWhere('intitule_mar', 'like', $like)))
                ->orderBy('ref_mar')
                ->limit(30)
                ->get()
                ->map(fn (Tamarche $ligne) => self::ligne((string) $ligne->ref_mar, trim($ligne->ref_mar.' · '.mb_substr((string) $ligne->intitule_mar, 0, 80)))),
            'maitres' => Maitreouvrage::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('code_mou', 'like', $like)->orWhere('nom_mou', 'like', $like)))
                ->orderBy('nom_mou')
                ->limit(30)
                ->get()
                ->map(fn (Maitreouvrage $ligne) => self::ligne((string) $ligne->code_mou, trim($ligne->code_mou.' · '.$ligne->nom_mou))),
            'assureurs' => Assureur::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('code', 'like', $like)->orWhere('nom_assureur', 'like', $like)))
                ->orderBy('nom_assureur')
                ->limit(30)
                ->get()
                ->map(fn (Assureur $ligne) => self::ligne((string) $ligne->code, trim($ligne->code.' · '.$ligne->nom_assureur))),
            'chantiers' => Chantiers::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('code_chan', 'like', $like)->orWhere('lib_chan', 'like', $like)))
                ->orderBy('code_chan')
                ->limit(30)
                ->get()
                ->map(fn (Chantiers $ligne) => self::ligne((string) $ligne->num_chan, trim($ligne->num_chan.' · '.$ligne->code_chan.' · '.$ligne->lib_chan))),
            'moyens' => OdmMoyensTrans::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('code_moyens_trans', 'like', $like)->orWhere('code_type_trans', 'like', $like)))
                ->orderBy('code_moyens_trans')
                ->limit(30)
                ->get()
                ->map(fn (OdmMoyensTrans $ligne) => self::ligne((string) $ligne->code_moyens_trans, trim($ligne->code_moyens_trans.' · '.$ligne->code_type_trans))),
            'typestrans' => OdmTypeTrans::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('code_type_trans', 'like', $like)->orWhere('lib_type_trans', 'like', $like)))
                ->orderBy('lib_type_trans')
                ->limit(30)
                ->get()
                ->map(fn (OdmTypeTrans $ligne) => self::ligne((string) $ligne->code_type_trans, trim($ligne->code_type_trans.' · '.$ligne->lib_type_trans))),
            'categoriesodm' => CategorieOdm::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('nom_categorie_odm', 'like', $like)->orWhere('tranche', 'like', $like)))
                ->orderBy('nom_categorie_odm')
                ->limit(30)
                ->get()
                ->map(fn (CategorieOdm $ligne) => self::ligne((string) $ligne->nom_categorie_odm, trim($ligne->nom_categorie_odm.' · '.$ligne->tranche))),
            'missions' => Ordremissions::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('destination_od', 'like', $like)->orWhere('ref_od', 'like', $like)->orWhere('matribene_od', 'like', $like)))
                ->orderByDesc('numero_od')
                ->limit(30)
                ->get()
                ->map(fn (Ordremissions $ligne) => self::ligne((string) $ligne->numero_od, trim($ligne->numero_od.' · '.$ligne->destination_od))),
            'engagements' => FicheEngagements::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('num_fich', 'like', $like)->orWhere('descripti_fich', 'like', $like)))
                ->orderByDesc('id')
                ->limit(30)
                ->get()
                ->map(fn (FicheEngagements $ligne) => self::ligne((string) $ligne->num_fich, trim($ligne->num_fich.' · '.mb_substr((string) $ligne->descripti_fich, 0, 80)))),
            'comptes' => CompteanalytiqueSage::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('ca_num', 'like', $like)->orWhere('nomcanum', 'like', $like)))
                ->orderBy('ca_num')
                ->limit(30)
                ->get()
                ->map(fn (CompteanalytiqueSage $ligne) => self::ligne((string) $ligne->ca_num, trim($ligne->ca_num.' · '.$ligne->nomcanum))),
            'immatriculations' => Vehicules::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('imma_vehi', 'like', $like)->orWhere('num_vehi', 'like', $like)->orWhere('marq_vehi', 'like', $like)))
                ->orderBy('imma_vehi')
                ->limit(30)
                ->get()
                ->map(fn (Vehicules $ligne) => self::ligne((string) $ligne->imma_vehi, self::texteVehicule($ligne))),
            'centres' => CentreInteret::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('code_centre_interet', 'like', $like)->orWhere('libelle_centre_int', 'like', $like)))
                ->orderBy('code_centre_interet')
                ->limit(30)
                ->get()
                ->map(fn (CentreInteret $ligne) => self::ligne((string) $ligne->code_centre_interet, trim($ligne->code_centre_interet.' · '.mb_substr((string) $ligne->libelle_centre_int, 0, 80)))),
            'regroupements' => CentreInteretRegroup::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('code_centre_regroup', 'like', $like)->orWhere('libelle_centre_regroup', 'like', $like)))
                ->orderBy('code_centre_regroup')
                ->limit(30)
                ->get()
                ->map(fn (CentreInteretRegroup $ligne) => self::ligne((string) $ligne->code_centre_regroup, trim($ligne->code_centre_regroup.' · '.mb_substr((string) $ligne->libelle_centre_regroup, 0, 80)))),
            'pieces' => GipdPieces::query()
                ->when($terme !== '', fn ($query) => $query->where(fn ($inner) => $inner->where('referencepiece', 'like', $like)->orWhere('descriptionpiece', 'like', $like)))
                ->orderBy('referencepiece')
                ->limit(30)
                ->get()
                ->map(fn (GipdPieces $ligne) => self::ligne((string) $ligne->referencepiece, trim($ligne->referencepiece.' · '.$ligne->descriptionpiece))),
            default => collect(),
        };

        return [
            'results' => $resultats->filter(fn (array $ligne) => $ligne['id'] !== '')->values(),
        ];
    }

    public static function etiquette(string $source, string $valeur): string
    {
        $valeur = trim($valeur);
        if ($valeur === '') {
            return '';
        }

        $texte = match ($source) {
            'familles' => ($ligne = Familles::query()->where('code_fam', $valeur)->first())
                ? trim($ligne->code_fam.' · '.$ligne->lib_fam)
                : null,
            'magasins' => ($ligne = Magasin::query()->where('code_mag', $valeur)->first())
                ? trim((string) ($ligne->libelle_mag ?: $ligne->code_mag))
                : null,
            'produits' => ($ligne = Produits::query()->where('code_xts', $valeur)->first())
                ? trim($ligne->code_xts.' · '.$ligne->design_xts)
                : null,
            'categories' => ($ligne = GipdCategories::query()->where('num_gcat', $valeur)->first())
                ? trim($ligne->num_gcat.' · '.$ligne->libellecategorie)
                : null,
            'vehicules' => ($ligne = Vehicules::query()->where('num_vehi', $valeur)->first())
                ? self::texteVehicule($ligne)
                : null,
            'carburants' => ($ligne = Carburants::query()->where('lib_car', $valeur)->first())
                ? (string) $ligne->lib_car
                : null,
            'series' => ($ligne = PSerieflotte::query()->where('ref_serie', $valeur)->first())
                ? trim($ligne->ref_serie.' · '.$ligne->lib_serie)
                : null,
            'unites' => ($ligne = PFlotte::query()->where('num_flotte', $valeur)->first())
                ? trim($ligne->num_flotte.' · '.$ligne->ref_serie)
                : null,
            'agents' => ($ligne = Personnels::query()->where('matri_emp', $valeur)->first())
                ? trim($ligne->matri_emp.' · '.$ligne->prenom_emp.' '.$ligne->nom_emp)
                : null,
            'sections' => ($ligne = Sections::query()->where('ref_sect', $valeur)->first())
                ? trim($ligne->ref_sect.' · '.$ligne->lib_sect)
                : null,
            'pays' => ($ligne = Pays::query()->where('code_pays', $valeur)->first())
                ? trim($ligne->code_pays.' · '.$ligne->nom_pays)
                : null,
            'fournisseurs' => ($ligne = Fournisseurs::query()->where('matri_fsseur', $valeur)->first())
                ? trim($ligne->matri_fsseur.' · '.$ligne->nompren_fsseur)
                : null,
            'fournisseur' => ($ligne = Fournisseur::query()->where('numfournisseur', $valeur)->first())
                ? trim($ligne->numfournisseur.' · '.$ligne->nomfournisseur)
                : null,
            'classes' => ($ligne = Classes::query()->where('code_clas', $valeur)->first())
                ? trim($ligne->code_clas.' · '.$ligne->lib_clas)
                : null,
            'journaliers' => ($ligne = Journalier::query()->where('num_jour', $valeur)->first())
                ? trim($ligne->num_jour.' · '.$ligne->prenom_jour.' '.$ligne->nom_jour)
                : null,
            'equipes' => ($ligne = Equipes::query()->where('numeq', $valeur)->first())
                ? trim($ligne->numeq.' · '.$ligne->nom_eq)
                : null,
            'periodes' => ($ligne = Periode::query()->where('num_per', $valeur)->first())
                ? trim($ligne->num_per.' · '.self::jour($ligne->date_dper).' – '.self::jour($ligne->date_fper))
                : null,
            'marches' => ($ligne = Tamarche::query()->where('ref_mar', $valeur)->first())
                ? trim($ligne->ref_mar.' · '.mb_substr((string) $ligne->intitule_mar, 0, 80))
                : null,
            'maitres' => ($ligne = Maitreouvrage::query()->where('code_mou', $valeur)->first())
                ? trim($ligne->code_mou.' · '.$ligne->nom_mou)
                : null,
            'assureurs' => ($ligne = Assureur::query()->where('code', $valeur)->first())
                ? trim($ligne->code.' · '.$ligne->nom_assureur)
                : null,
            'chantiers' => ($ligne = Chantiers::query()->where('num_chan', $valeur)->first())
                ? trim($ligne->num_chan.' · '.$ligne->code_chan.' · '.$ligne->lib_chan)
                : null,
            'moyens' => ($ligne = OdmMoyensTrans::query()->where('code_moyens_trans', $valeur)->first())
                ? trim($ligne->code_moyens_trans.' · '.$ligne->code_type_trans)
                : null,
            'typestrans' => ($ligne = OdmTypeTrans::query()->where('code_type_trans', $valeur)->first())
                ? trim($ligne->code_type_trans.' · '.$ligne->lib_type_trans)
                : null,
            'categoriesodm' => ($ligne = CategorieOdm::query()->where('nom_categorie_odm', $valeur)->first())
                ? trim($ligne->nom_categorie_odm.' · '.$ligne->tranche)
                : null,
            'missions' => ($ligne = Ordremissions::query()->where('numero_od', $valeur)->first())
                ? trim($ligne->numero_od.' · '.$ligne->destination_od)
                : null,
            'engagements' => ($ligne = FicheEngagements::query()->where('num_fich', $valeur)->first())
                ? trim($ligne->num_fich.' · '.mb_substr((string) $ligne->descripti_fich, 0, 80))
                : null,
            'comptes' => ($ligne = CompteanalytiqueSage::query()->where('ca_num', $valeur)->first())
                ? trim($ligne->ca_num.' · '.$ligne->nomcanum)
                : null,
            'immatriculations' => ($ligne = Vehicules::query()->where('imma_vehi', $valeur)->first())
                ? self::texteVehicule($ligne)
                : null,
            'centres' => ($ligne = CentreInteret::query()->where('code_centre_interet', $valeur)->first())
                ? trim($ligne->code_centre_interet.' · '.mb_substr((string) $ligne->libelle_centre_int, 0, 80))
                : null,
            'regroupements' => ($ligne = CentreInteretRegroup::query()->where('code_centre_regroup', $valeur)->first())
                ? trim($ligne->code_centre_regroup.' · '.mb_substr((string) $ligne->libelle_centre_regroup, 0, 80))
                : null,
            'pieces' => ($ligne = GipdPieces::query()->where('referencepiece', $valeur)->first())
                ? trim($ligne->referencepiece.' · '.$ligne->descriptionpiece)
                : null,
            default => null,
        };

        return $texte !== null && $texte !== '' ? $texte : $valeur;
    }

    /**
     * @return array{id: string, text: string}
     */
    private static function texteVehicule(Vehicules $ligne): string
    {
        return collect([$ligne->num_vehi, $ligne->imma_vehi, $ligne->marq_vehi])
            ->map(fn ($valeur) => trim((string) $valeur))
            ->filter()
            ->implode(' · ');
    }

    /**
     * @return array{id: string, text: string}
     */
    private static function jour(mixed $valeur): string
    {
        return $valeur instanceof DateTimeInterface ? $valeur->format('d/m/Y') : '';
    }

    private static function ligne(string $id, string $texte): array
    {
        return ['id' => $id, 'text' => $texte !== '' ? $texte : $id];
    }
}
