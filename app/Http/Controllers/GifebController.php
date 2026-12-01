<?php

namespace App\Http\Controllers;

use App\Models\FicheBesoins;
use App\Models\Parametre;
use App\Support\JournalUsage;
use App\Models\FicheEngagements;
use App\Models\Personnels;
use App\Models\Sections;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GifebController extends Controller
{
    /**
     * @var array<string, array{label: string, etats: list<string>|null}>
     */
    public const ETAPES = [
        'initiation' => ['label' => 'Initiation', 'etats' => ['SAISIE']],
        'approbation-section' => ['label' => 'Chef de section', 'etats' => ['CHEF']],
        'validation-controle' => ['label' => 'Contrôle de gestion', 'etats' => ['CONTROLE']],
        'controle-comptabilite' => ['label' => 'Comptabilité', 'etats' => ['COMPTA']],
        'consultation' => ['label' => 'Consultation', 'etats' => null],
        'transformation' => ['label' => 'Transformation', 'etats' => ['TRAITEE']],
        'fiches-traitees' => ['label' => 'Fiches traitées', 'etats' => ['TRAITEE', 'TRANSFORMEE']],
    ];

    /**
     * @var array<string, string>
     */
    public const ETATS = [
        'SAISIE' => 'Saisie',
        'CHEF' => 'Chef de section',
        'CONTROLE' => 'Contrôle de gestion',
        'COMPTA' => 'Comptabilité',
        'TRAITEE' => 'Traitée',
        'TRANSFORMEE' => 'Transformée',
    ];

    public function index(Request $request): View
    {
        $etape = $this->etape($request->string('etape')->toString());
        $etats = self::ETAPES[$etape]['etats'];

        $fiches = FicheBesoins::query()
            ->when($etats, fn ($query) => $query->whereIn('etat_fiche', $etats))
            ->when($request->filled('q'), function ($query) use ($request) {
                $terme = '%'.$request->string('q').'%';
                $query->where(function ($inner) use ($terme) {
                    $inner->where('code_fiche', 'like', $terme)
                        ->orWhere('init_matri_emp', 'like', $terme)
                        ->orWhere('dem_matri_emp', 'like', $terme)
                        ->orWhere('destination', 'like', $terme);
                });
            })
            ->orderByDesc('date_fiche_besoins')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('gifeb.index', [
            'fiches' => $fiches,
            'etape' => $etape,
            'etapes' => self::ETAPES,
            'etats' => self::ETATS,
        ]);
    }

    public function create(): View
    {
        return view('gifeb.form', [
            'fiche' => new FicheBesoins(['date_fiche_besoins' => now(), 'etat_fiche' => 'SAISIE']),
            'lignes' => collect([(object) ['code_art' => '', 'design_art' => '', 'unit_art' => '', 'qute_demande' => '', 'pu_art' => '']]),
            ...$this->referentiel(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->valider($request);

        $fiche = DB::transaction(function () use ($data, $request) {
            $fiche = FicheBesoins::query()->create([
                ...$data['entete'],
                'code_fiche' => $this->prochainCode(),
                'etat_fiche' => 'SAISIE',
                'valeur_totale' => $data['total'],
            ]);

            $this->enregistrerLignes($fiche, $data['lignes']);

            return $fiche;
        });

        JournalUsage::noter(auth()->user(), 'Création', 'GIFEB', 'Besoin '.$fiche->code_fiche, route('gifeb.show', $fiche));

        return redirect()->route('gifeb.show', $fiche)->with('status', 'Fiche '.$fiche->code_fiche.' enregistrée.');
    }

    public function show(FicheBesoins $fiche): View
    {
        $fiche->load('lignes');
        $engagement = FicheEngagements::query()->where('code_fiche_feb', $fiche->code_fiche)->first();

        return view('gifeb.show', [
            'fiche' => $fiche,
            'engagement' => $engagement,
            'etats' => self::ETATS,
        ]);
    }

    public function imprimer(FicheBesoins $fiche): View
    {
        $fiche->load('lignes');

        return view('gifeb.print', [
            'fiche' => $fiche,
            'engagement' => FicheEngagements::query()->where('code_fiche_feb', $fiche->code_fiche)->first(),
            'etats' => self::ETATS,
        ]);
    }

    public function edit(FicheBesoins $fiche): View|RedirectResponse
    {
        if ($fiche->etat_fiche === 'TRANSFORMEE') {
            return redirect()->route('gifeb.show', $fiche)->with('erreur', 'Une fiche transformée en engagement ne se modifie plus');
        }

        $fiche->load('lignes');

        return view('gifeb.form', [
            'fiche' => $fiche,
            'lignes' => $fiche->lignes,
            ...$this->referentiel(),
        ]);
    }

    public function update(Request $request, FicheBesoins $fiche): RedirectResponse
    {
        if ($fiche->etat_fiche === 'TRANSFORMEE') {
            return redirect()->route('gifeb.show', $fiche)->with('erreur', 'Une fiche transformée en engagement ne se modifie plus');
        }

        $data = $this->valider($request);
        $reprise = $fiche->etat_fiche !== 'SAISIE';

        DB::transaction(function () use ($fiche, $data, $reprise) {
            $fiche->update([
                ...$data['entete'],
                'valeur_totale' => $data['total'],
                ...($reprise ? [
                    'etat_fiche' => 'SAISIE',
                    'chef_sect_matri_emp' => null,
                    'date_decis_chef_section' => null,
                    'contr_matri_emp' => null,
                    'date_decis_serv_control' => null,
                    'compta_matri_emp' => null,
                    'date_decis_compta' => null,
                ] : []),
            ]);
            $fiche->lignes()->delete();
            $this->enregistrerLignes($fiche, $data['lignes']);
        });

        JournalUsage::noter(auth()->user(), 'Modification', 'GIFEB', 'Besoin '.$fiche->code_fiche, route('gifeb.show', $fiche));

        return redirect()->route('gifeb.show', $fiche)->with(
            'status',
            $reprise ? 'Fiche mise à jour. Elle est revenue en saisie pour un nouveau circuit.' : 'Fiche mise à jour.'
        );
    }

    public function destroy(FicheBesoins $fiche): RedirectResponse
    {
        if ($fiche->etat_fiche !== 'SAISIE') {
            return redirect()->route('gifeb.show', $fiche)->with('erreur', 'Seule une fiche en saisie peut être supprimée.');
        }

        $code = $fiche->code_fiche;

        DB::transaction(function () use ($fiche) {
            $fiche->lignes()->delete();
            $fiche->delete();
        });

        JournalUsage::noter(auth()->user(), 'Suppression', 'GIFEB', 'Besoin '.$code);

        return redirect()->route('gifeb.index')->with('status', 'Fiche supprimée.');
    }

    public function transition(Request $request, FicheBesoins $fiche): RedirectResponse
    {
        $action = $request->string('action')->toString();
        $acteur = mb_substr((string) auth()->user()->name, 0, 25);

        $resultat = DB::transaction(function () use ($action, $fiche, $acteur) {
            return match ($action) {
                'transmettre' => $this->avancer($fiche, 'SAISIE', 'CHEF', 'Fiche transmise au chef de section.'),
                'approuver-chef' => $this->avancer($fiche, 'CHEF', 'CONTROLE', 'Approuvée par le chef de section.', [
                    'chef_sect_matri_emp' => $acteur,
                    'date_decis_chef_section' => now(),
                ]),
                'valider-controle' => $this->avancer($fiche, 'CONTROLE', 'COMPTA', 'Validée par le contrôle de gestion.', [
                    'contr_matri_emp' => $acteur,
                    'date_decis_serv_control' => now(),
                ]),
                'valider-compta' => $this->avancer($fiche, 'COMPTA', 'TRAITEE', 'Validée par la comptabilité.', [
                    'compta_matri_emp' => $acteur,
                    'date_decis_compta' => now(),
                ]),
                'transformer' => $this->transformer($fiche, $acteur),
                default => 'Action inconnue.',
            };
        });

        if (is_string($resultat)) {
            return back()->with('erreur', $resultat);
        }

        JournalUsage::noter(auth()->user(), 'Circuit', 'GIFEB', $fiche->code_fiche.' · '.$resultat['message'], route('gifeb.show', $fiche));

        return redirect()->route('gifeb.show', $fiche)->with('status', $resultat['message']);
    }

    /**
     * @param  array<string, mixed>  $extra
     * @return array{message: string}|string
     */
    private function avancer(FicheBesoins $fiche, string $depuis, string $vers, string $message, array $extra = []): array|string
    {
        if ($fiche->etat_fiche !== $depuis) {
            return 'Cette fiche n’est pas à cette étape du circuit.';
        }

        $fiche->update(['etat_fiche' => $vers, ...$extra]);

        return ['message' => $message];
    }

    private function nomAgent(?string $matricule): ?string
    {
        if ($matricule === null || $matricule === '') {
            return $matricule;
        }

        $agent = Personnels::query()->where('matri_emp', $matricule)->first();
        $nom = trim(($agent?->prenom_emp ?? '').' '.($agent?->nom_emp ?? ''));

        return $nom !== '' ? $nom : $matricule;
    }

    /**
     * @return array{message: string}|string
     */
    private function transformer(FicheBesoins $fiche, string $acteur): array|string
    {
        if ($fiche->etat_fiche !== 'TRAITEE') {
            return 'Seule une fiche traitée peut devenir un engagement.';
        }

        if (FicheEngagements::query()->where('code_fiche_feb', $fiche->code_fiche)->exists()) {
            return 'Cette fiche a déjà été transformée.';
        }

        $fiche->load('lignes');
        $numero = $this->prochainEngagement();

        $engagement = FicheEngagements::query()->create([
            'num_fich' => $numero,
            'date_fich' => now(),
            'anneedep_fich' => Parametre::actuel()->annee(),
            'etat_fiche' => 'SAISIE',
            'sectioninit_fich' => $fiche->init_ref_sect,
            'matriinit_fich' => $fiche->init_matri_emp,
            'init_fich' => $this->nomAgent($fiche->init_matri_emp),
            'sectiondem_fich' => $fiche->dem_ref_sect,
            'matridem_fich' => $fiche->dem_matri_emp,
            'dem_fich' => $this->nomAgent($fiche->dem_matri_emp),
            'type_destination' => $fiche->destination,
            'destination_fich' => $fiche->destination,
            'observation' => $fiche->observation,
            'descripti_fich' => 'Issu de la fiche de besoins '.$fiche->code_fiche,
            'code_fiche_feb' => $fiche->code_fiche,
            'montant_fich' => $fiche->valeur_totale,
            'userinsert_fich' => $acteur,
            'dateinsert_fich' => now(),
            'matri_emp' => $acteur,
        ]);

        foreach ($fiche->lignes as $ligne) {
            $engagement->lignes()->create([
                'num_fich' => $numero,
                'code_art' => $ligne->code_art,
                'designdet_fich' => $ligne->design_art,
                'unitdet_fich' => $ligne->unit_art,
                'qutedet_fich' => $ligne->qute_demande,
                'pudet_fich' => $ligne->pu_art,
                'pu' => $ligne->pu_art,
                'statut' => 'SAISIE',
            ]);
            $ligne->update(['transformer' => 'OUI']);
        }

        $fiche->update(['etat_fiche' => 'TRANSFORMEE']);

        return ['message' => 'Engagement '.$numero.' créé à partir de cette fiche.'];
    }

    /**
     * @return array{entete: array<string, mixed>, lignes: list<array<string, mixed>>, total: int}
     */
    private function valider(Request $request): array
    {
        $valide = $request->validate([
            'date_fiche_besoins' => ['required', 'date'],
            'init_ref_sect' => ['required', 'string', 'max:50'],
            'init_matri_emp' => ['required', 'string', 'max:25'],
            'dem_ref_sect' => ['required', 'string', 'max:50'],
            'dem_matri_emp' => ['required', 'string', 'max:25'],
            'destination' => ['nullable', 'string', 'max:20'],
            'observation' => ['nullable', 'string'],
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.code_art' => ['nullable', 'string', 'max:8'],
            'lignes.*.design_art' => ['required', 'string', 'max:500'],
            'lignes.*.unit_art' => ['nullable', 'string', 'max:20'],
            'lignes.*.qute_demande' => ['required', 'numeric', 'gt:0'],
            'lignes.*.pu_art' => ['nullable', 'numeric', 'min:0'],
        ], [
            'date_fiche_besoins.required' => 'Indiquez la date de la fiche.',
            'init_ref_sect.required' => 'Indiquez la section initiatrice.',
            'init_matri_emp.required' => 'Indiquez le matricule de l’initiateur.',
            'dem_ref_sect.required' => 'Indiquez la section demandeur.',
            'dem_matri_emp.required' => 'Indiquez le matricule du demandeur.',
            'lignes.required' => 'Ajoutez au moins une ligne.',
            'lignes.*.design_art.required' => 'Chaque ligne doit avoir une désignation.',
            'lignes.*.qute_demande.required' => 'Chaque ligne doit avoir une quantité.',
        ]);

        $total = 0;
        $lignes = [];

        foreach ($valide['lignes'] as $ligne) {
            $quantite = (float) $ligne['qute_demande'];
            $prix = (float) ($ligne['pu_art'] ?? 0);
            $montant = round($quantite * $prix, 3);
            $total += (int) round($montant);
            $lignes[] = [
                'code_art' => $ligne['code_art'] ?? null,
                'design_art' => $ligne['design_art'],
                'unit_art' => $ligne['unit_art'] ?? null,
                'qute_demande' => $quantite,
                'pu_art' => $prix,
                'total_ligne' => $montant,
                'nouv_prod' => 'NON',
                'transformer' => 'NON',
            ];
        }

        return [
            'entete' => [
                'date_fiche_besoins' => $valide['date_fiche_besoins'],
                'init_ref_sect' => $valide['init_ref_sect'],
                'init_matri_emp' => $valide['init_matri_emp'],
                'dem_ref_sect' => $valide['dem_ref_sect'],
                'dem_matri_emp' => $valide['dem_matri_emp'],
                'destination' => $valide['destination'] ?? null,
                'observation' => $valide['observation'] ?? null,
            ],
            'lignes' => $lignes,
            'total' => $total,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $lignes
     */
    private function enregistrerLignes(FicheBesoins $fiche, array $lignes): void
    {
        foreach ($lignes as $ligne) {
            $fiche->lignes()->create([
                ...$ligne,
                'code_fiche' => $fiche->code_fiche,
            ]);
        }
    }

    private function prochainCode(): string
    {
        $suivant = ((int) FicheBesoins::query()->max('id')) + 1;

        return 'FB-'.now()->format('Y').'-'.str_pad((string) $suivant, 4, '0', STR_PAD_LEFT);
    }

    private function prochainEngagement(): string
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
