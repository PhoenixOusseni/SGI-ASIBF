<?php

namespace App\Http\Controllers;

use App\Models\FicheEngagements;
use App\Models\Parametre;
use App\Support\JournalUsage;
use App\Models\Personnels;
use App\Models\Sections;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GifeController extends Controller
{
    /**
     * @var array<string, array{label: string, etats: list<string>|null}>
     */
    public const ETAPES = [
        'initiation' => ['label' => 'Initiation', 'etats' => ['SAISIE']],
        'approbation-section' => ['label' => 'Chef de section', 'etats' => ['CHEF']],
        'validation-controle' => ['label' => 'Contrôle de gestion', 'etats' => ['CONTROLE']],
        'controle-prix' => ['label' => 'Contrôle des prix', 'etats' => ['PRIX']],
        'approbation-compta' => ['label' => 'Comptabilité', 'etats' => ['COMPTA']],
        'consultation' => ['label' => 'Consultation', 'etats' => null],
        'recherche' => ['label' => 'Recherche', 'etats' => null],
    ];

    /**
     * @var array<string, string>
     */
    public const ETATS = [
        'SAISIE' => 'Saisie',
        'CHEF' => 'Chef de section',
        'CONTROLE' => 'Contrôle de gestion',
        'PRIX' => 'Contrôle des prix',
        'COMPTA' => 'Comptabilité',
        'VALIDEE' => 'Validée',
        'DECAISSEE' => 'Décaissée',
        'JUSTIFIEE' => 'Justifiée',
        'LIQUIDEE' => 'Liquidée',
        'ANNULEE' => 'Annulée',
    ];

    /**
     * @var list<string>
     */
    public const DESTINATIONS = ['CHANTIER', 'DOTATION', 'EQUIPE', 'VEHICULE', 'FRAIS'];

    public function index(Request $request): View
    {
        $etape = $this->etape($request->string('etape')->toString());
        $filtreEtat = $request->string('etat')->toString();
        $etatsEtape = self::ETAPES[$etape]['etats'];

        $fiches = FicheEngagements::query()
            ->when($etatsEtape && $filtreEtat === '', fn ($query) => $query->whereIn('etat_fiche', $etatsEtape))
            ->when($filtreEtat !== '' && isset(self::ETATS[$filtreEtat]), fn ($query) => $query->where('etat_fiche', $filtreEtat))
            ->when($request->filled('numero'), fn ($query) => $query->where('num_fich', 'like', '%'.$request->string('numero').'%'))
            ->when($request->filled('annee'), fn ($query) => $query->where('anneedep_fich', $request->string('annee')))
            ->when($request->filled('section'), function ($query) use ($request) {
                $terme = '%'.$request->string('section').'%';
                $query->where(function ($inner) use ($terme) {
                    $inner->where('sectioninit_fich', 'like', $terme)
                        ->orWhere('sectiondem_fich', 'like', $terme);
                });
            })
            ->when($request->filled('auteur'), function ($query) use ($request) {
                $terme = '%'.$request->string('auteur').'%';
                $query->where(function ($inner) use ($terme) {
                    $inner->where('init_fich', 'like', $terme)
                        ->orWhere('matriinit_fich', 'like', $terme)
                        ->orWhere('dem_fich', 'like', $terme)
                        ->orWhere('matridem_fich', 'like', $terme);
                });
            })
            ->when($request->filled('date'), fn ($query) => $query->whereDate('date_fich', $request->string('date')))
            ->when($request->filled('destination'), fn ($query) => $query->where('type_destination', $request->string('destination')))
            ->orderByDesc('date_fich')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('gife.index', [
            'fiches' => $fiches,
            'etape' => $etape,
            'etapes' => self::ETAPES,
            'etats' => self::ETATS,
            'destinations' => self::DESTINATIONS,
        ]);
    }

    public function create(): View
    {
        return view('gife.form', [
            'fiche' => new FicheEngagements([
                'date_fich' => now(),
                'anneedep_fich' => Parametre::actuel()->annee(),
                'etat_fiche' => 'SAISIE',
                'type_destination' => 'CHANTIER',
            ]),
            'lignes' => collect([(object) ['designdet_fich' => '', 'unitdet_fich' => '', 'qutedet_fich' => '', 'pudet_fich' => '']]),
            'destinations' => self::DESTINATIONS,
            ...$this->referentiel(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->valider($request);

        $fiche = DB::transaction(function () use ($data) {
            $numero = $this->prochainNumero();
            $fiche = FicheEngagements::query()->create([
                ...$data['entete'],
                'num_fich' => $numero,
                'etat_fiche' => 'SAISIE',
                'montant_fich' => $data['total'],
                'userinsert_fich' => auth()->user()->name,
                'dateinsert_fich' => now(),
                'matri_emp' => mb_substr((string) auth()->user()->name, 0, 25),
            ]);
            $this->enregistrerLignes($fiche, $data['lignes']);

            return $fiche;
        });

        JournalUsage::noter(auth()->user(), 'Création', 'GIFE', 'Engagement '.$fiche->num_fich, route('gife.show', $fiche));

        return redirect()->route('gife.show', $fiche)->with('status', 'Fiche '.$fiche->num_fich.' enregistrée.');
    }

    public function show(FicheEngagements $fiche): View
    {
        $fiche->load(['lignes', 'besoin']);

        return view('gife.show', [
            'fiche' => $fiche,
            'etats' => self::ETATS,
        ]);
    }

    public function imprimer(FicheEngagements $fiche): View
    {
        $fiche->load(['lignes', 'besoin']);

        return view('gife.print', [
            'fiche' => $fiche,
            'etats' => self::ETATS,
        ]);
    }

    public function edit(FicheEngagements $fiche): View|RedirectResponse
    {
        if ($fiche->etat_fiche !== 'SAISIE') {
            return redirect()->route('gife.show', $fiche)->with('erreur', 'Seule une fiche en saisie peut être modifiée.');
        }

        $fiche->load('lignes');

        return view('gife.form', [
            'fiche' => $fiche,
            'lignes' => $fiche->lignes,
            'destinations' => self::DESTINATIONS,
            ...$this->referentiel(),
        ]);
    }

    public function update(Request $request, FicheEngagements $fiche): RedirectResponse
    {
        if ($fiche->etat_fiche !== 'SAISIE') {
            return redirect()->route('gife.show', $fiche)->with('erreur', 'Seule une fiche en saisie peut être modifiée.');
        }

        $data = $this->valider($request);

        DB::transaction(function () use ($fiche, $data) {
            $fiche->update([
                ...$data['entete'],
                'montant_fich' => $data['total'],
                'modif_fich' => '1',
            ]);
            $fiche->lignes()->delete();
            $this->enregistrerLignes($fiche, $data['lignes']);
        });

        JournalUsage::noter(auth()->user(), 'Modification', 'GIFE', 'Engagement '.$fiche->num_fich, route('gife.show', $fiche));

        return redirect()->route('gife.show', $fiche)->with('status', 'Fiche mise à jour.');
    }

    public function destroy(FicheEngagements $fiche): RedirectResponse
    {
        if ($fiche->etat_fiche !== 'SAISIE') {
            return redirect()->route('gife.show', $fiche)->with('erreur', 'Seule une fiche en saisie peut être supprimée.');
        }

        DB::transaction(function () use ($fiche) {
            $fiche->lignes()->delete();
            $fiche->delete();
        });

        JournalUsage::noter(auth()->user(), 'Suppression', 'GIFE', 'Engagement '.$fiche->num_fich);

        return redirect()->route('gife.index')->with('status', 'Fiche supprimée.');
    }

    public function transition(Request $request, FicheEngagements $fiche): RedirectResponse
    {
        $action = $request->string('action')->toString();
        $acteur = mb_substr((string) auth()->user()->name, 0, 25);

        $message = DB::transaction(function () use ($action, $fiche, $acteur) {
            return match ($action) {
                'transmettre' => $this->avancer($fiche, 'SAISIE', 'CHEF', 'Fiche transmise au chef de section.'),
                'approuver-chef' => $this->avancer($fiche, 'CHEF', 'CONTROLE', 'Approuvée par le chef de section.', [
                    'approb_chef_section' => '1',
                    'chef_sect_matri_emp' => $acteur,
                    'chefinsert_fich' => $acteur,
                    'date_decis_chef_section' => now(),
                    'dateinschef_fich' => now(),
                ]),
                'valider-controle' => $this->avancer($fiche, 'CONTROLE', 'PRIX', 'Validée par le contrôle de gestion.', [
                    'approb_controle' => '1',
                    'control_matri_emp' => $acteur,
                    'ctrlinsert_fich' => $acteur,
                    'date_decis_control' => now(),
                    'dateinsctrl_fich' => now(),
                ]),
                'valider-prix' => $this->avancer($fiche, 'PRIX', 'COMPTA', 'Prix contrôlés.', [
                    'matri_ctrl_prix' => $acteur,
                    'date_ctrl_prix' => now()->format('Y-m-d H:i'),
                ]),
                'valider-compta' => $this->avancer($fiche, 'COMPTA', 'VALIDEE', 'Validée par la comptabilité.', [
                    'approb_compta' => '1',
                    'compta_matri_emp' => $acteur,
                    'comptainsert_fich' => $acteur,
                    'date_decis_compta' => now(),
                    'dateinscompta_fich' => now(),
                ]),
                'decaisser' => $this->avancer($fiche, 'VALIDEE', 'DECAISSEE', 'Fiche décaissée.', [
                    'vdecaiss' => '1',
                    'valdecaiss' => '1',
                    'userdecaiss' => $acteur,
                    'userdecaissdate' => now(),
                    'datepercep_fich' => now(),
                ]),
                'justifier' => $this->avancer($fiche, 'DECAISSEE', 'JUSTIFIEE', 'Fiche justifiée.', [
                    'vjustif' => '1',
                    'valjustif' => '1',
                    'userjustif' => $acteur,
                    'userjustifdate' => now(),
                    'datejustif_fich' => now(),
                ]),
                'liquider' => $this->avancer($fiche, 'JUSTIFIEE', 'LIQUIDEE', 'Fiche liquidée.', [
                    'vliquid' => '1',
                    'valliquid' => '1',
                    'userliquid' => $acteur,
                    'userliquiddate' => now(),
                    'dateliq_fich' => now(),
                ]),
                'annuler' => $this->annuler($fiche),
                default => 'Action inconnue',
            };
        });

        if (! str_ends_with((string) $message, '.')) {
            return back()->with('erreur', $message);
        }

        JournalUsage::noter(auth()->user(), 'Circuit', 'GIFE', $fiche->num_fich.' · '.$message, route('gife.show', $fiche));

        return redirect()->route('gife.show', $fiche)->with('status', $message);
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function avancer(FicheEngagements $fiche, string $depuis, string $vers, string $message, array $extra = []): string
    {
        if ($fiche->etat_fiche !== $depuis) {
            return 'Cette fiche n’est pas à cette étape du circuit';
        }

        $fiche->update(['etat_fiche' => $vers, ...$extra]);

        return $message;
    }

    private function annuler(FicheEngagements $fiche): string
    {
        if (in_array($fiche->etat_fiche, ['DECAISSEE', 'JUSTIFIEE', 'LIQUIDEE', 'ANNULEE'], true)) {
            return 'Cette fiche ne peut plus être annulée';
        }

        $fiche->update(['etat_fiche' => 'ANNULEE']);

        return 'Fiche annulée.';
    }

    /**
     * @return array{entete: array<string, mixed>, lignes: list<array<string, mixed>>, total: float}
     */
    private function valider(Request $request): array
    {
        $valide = $request->validate([
            'date_fich' => ['required', 'date'],
            'anneedep_fich' => ['required', 'digits:4'],
            'sectioninit_fich' => ['required', 'string', 'max:255'],
            'matriinit_fich' => ['required', 'string', 'max:25'],
            'init_fich' => ['required', 'string', 'max:255'],
            'sectiondem_fich' => ['required', 'string', 'max:255'],
            'matridem_fich' => ['required', 'string', 'max:255'],
            'dem_fich' => ['required', 'string', 'max:255'],
            'type_destination' => ['required', 'in:'.implode(',', self::DESTINATIONS)],
            'destination_fich' => ['nullable', 'string', 'max:255'],
            'descripti_fich' => ['nullable', 'string', 'max:255'],
            'observation' => ['nullable', 'string'],
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.designdet_fich' => ['required', 'string', 'max:150'],
            'lignes.*.unitdet_fich' => ['nullable', 'string', 'max:100'],
            'lignes.*.qutedet_fich' => ['required', 'numeric', 'gt:0'],
            'lignes.*.pudet_fich' => ['nullable', 'numeric', 'min:0'],
        ], [
            'date_fich.required' => 'Indiquez la date de la fiche.',
            'sectioninit_fich.required' => 'Indiquez la section initiatrice.',
            'init_fich.required' => 'Indiquez le nom de l’initiateur.',
            'sectiondem_fich.required' => 'Indiquez la section demandeur.',
            'dem_fich.required' => 'Indiquez le nom du demandeur.',
            'type_destination.required' => 'Choisissez le type de destination.',
            'lignes.*.designdet_fich.required' => 'Chaque ligne doit avoir une désignation.',
            'lignes.*.qutedet_fich.required' => 'Chaque ligne doit avoir une quantité.',
        ]);

        $total = 0;
        $lignes = [];

        foreach ($valide['lignes'] as $ligne) {
            $quantite = (float) $ligne['qutedet_fich'];
            $prix = (float) ($ligne['pudet_fich'] ?? 0);
            $total += round($quantite * $prix, 3);
            $lignes[] = [
                'designdet_fich' => $ligne['designdet_fich'],
                'unitdet_fich' => $ligne['unitdet_fich'] ?? null,
                'qutedet_fich' => $quantite,
                'pudet_fich' => $prix,
                'pu' => $prix,
                'statut' => 'SAISIE',
            ];
        }

        unset($valide['lignes']);

        return [
            'entete' => $valide,
            'lignes' => $lignes,
            'total' => $total,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $lignes
     */
    private function enregistrerLignes(FicheEngagements $fiche, array $lignes): void
    {
        foreach ($lignes as $ligne) {
            $fiche->lignes()->create([
                ...$ligne,
                'num_fich' => $fiche->num_fich,
            ]);
        }
    }

    private function prochainNumero(): string
    {
        $suivant = ((int) FicheEngagements::query()->max('id')) + 1;

        return 'FE-'.now()->format('Y').'-'.str_pad((string) $suivant, 4, '0', STR_PAD_LEFT);
    }

    private function etape(string $etape): string
    {
        return array_key_exists($etape, self::ETAPES) ? $etape : 'initiation';
    }

    /**
     * @return array{sections: \Illuminate\Support\Collection, agents: \Illuminate\Support\Collection}
     */
    private function referentiel(): array
    {
        return [
            'sections' => Sections::query()->orderBy('lib_sect')->limit(300)->get(),
            'agents' => Personnels::query()->orderBy('nom_emp')->limit(300)->get(),
        ];
    }
}
