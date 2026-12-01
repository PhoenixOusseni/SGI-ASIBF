<?php

namespace App\Support;

use App\Models\FicheBesoins;
use App\Models\FicheEngagements;
use App\Models\GipdPieces;
use App\Models\Journalier;
use App\Models\Ordremissions;
use App\Models\Postulants;
use App\Models\Produits;
use App\Models\Tamarche;
use App\Models\Vehicules;
use Illuminate\Support\Carbon;

class TableauBord
{
    /**
     * @return array<string, mixed>
     */
    public static function donnees(): array
    {
        $besoins = self::serie(self::etatsBesoins(), self::compter(FicheBesoins::class, 'etat_fiche'));
        $engagements = self::serie(self::etatsEngagements(), self::compter(FicheEngagements::class, 'etat_fiche'));
        $marches = self::serie(self::etatsMarches(), self::compter(Tamarche::class, 'etat_mar'));

        $valeurProduits = round((float) Produits::query()->selectRaw('coalesce(sum(qute_xts * cmup_xts), 0) as valeur')->value('valeur'), 0);
        $valeurPieces = round((float) GipdPieces::query()->selectRaw('coalesce(sum(qttepiece * prixpiece), 0) as valeur')->value('valeur'), 0);
        $alerteStock = Produits::query()->where('min_xts', '>', 0)->whereColumn('qute_xts', '<=', 'min_xts')->count();

        $vehicules = Vehicules::query()->count();
        $auParc = Vehicules::query()->where('present_parc', 'O')->count();
        $missions = Ordremissions::query()->count();
        $missionsOuvertes = Ordremissions::query()->whereNotIn('etat_od', ['CLOTURE'])->count();

        return [
            'besoins' => $besoins,
            'engagements' => $engagements,
            'marches' => $marches,
            'mois' => self::mois(),
            'stocks' => [
                ['label' => 'Produits', 'valeur' => $valeurProduits],
                ['label' => 'Pièces', 'valeur' => $valeurPieces],
            ],
            'indicateurs' => [
                [
                    'label' => 'Besoins ouverts',
                    'valeur' => self::somme($besoins, ['TRANSFORMEE']),
                    'detail' => self::somme($besoins).' fiches au total',
                    'href' => route('gifeb.index'),
                ],
                [
                    'label' => 'Engagements en cours',
                    'valeur' => self::somme($engagements, ['LIQUIDEE', 'ANNULEE']),
                    'detail' => self::argent((float) FicheEngagements::query()->sum('montant_fich')).' engagés',
                    'href' => route('gife.index'),
                ],
                [
                    'label' => 'Valeur du stock',
                    'valeur' => self::argent($valeurProduits + $valeurPieces),
                    'detail' => $alerteStock.' produit'.($alerteStock > 1 ? 's' : '').' sous le seuil',
                    'href' => route('gis.index', ['ecran' => 'situation']),
                ],
                [
                    'label' => 'Véhicules au parc',
                    'valeur' => $auParc,
                    'detail' => $vehicules.' véhicule'.($vehicules > 1 ? 's enregistrés' : ' enregistré'),
                    'href' => route('gesparc.index', ['ecran' => 'vehicules']),
                ],
                [
                    'label' => 'Marchés suivis',
                    'valeur' => self::somme($marches),
                    'detail' => self::argent((float) Tamarche::query()->sum('montanttt_mar')).' TTC',
                    'href' => route('gesma.index', ['ecran' => 'marches']),
                ],
                [
                    'label' => 'Missions ouvertes',
                    'valeur' => $missionsOuvertes,
                    'detail' => $missions.' ordres au total',
                    'href' => route('giom.index', ['ecran' => 'missions']),
                ],
            ],
            'activite' => [
                ['label' => 'Journaliers', 'valeur' => Journalier::query()->count()],
                ['label' => 'Demandes d’emploi', 'valeur' => Postulants::query()->count()],
                ['label' => 'Produits', 'valeur' => Produits::query()->count()],
                ['label' => 'Pièces', 'valeur' => GipdPieces::query()->count()],
            ],
        ];
    }

    /**
     * @param  class-string  $modele
     * @return array<string, int>
     */
    private static function compter(string $modele, string $colonne): array
    {
        return $modele::query()
            ->selectRaw($colonne.' as etat, count(*) as total')
            ->groupBy($colonne)
            ->pluck('total', 'etat')
            ->mapWithKeys(fn ($total, $etat) => [(string) $etat => (int) $total])
            ->all();
    }

    /**
     * @param  array<string, string>  $canon
     * @param  array<string, int>  $compteurs
     * @return list<array{label: string, valeur: int}>
     */
    private static function serie(array $canon, array $compteurs): array
    {
        $lignes = [];
        foreach ($canon as $code => $label) {
            $lignes[] = ['label' => $label, 'valeur' => (int) ($compteurs[$code] ?? 0)];
            unset($compteurs[$code]);
        }
        foreach ($compteurs as $code => $total) {
            if ($code === '') {
                continue;
            }
            $lignes[] = ['label' => $code, 'valeur' => $total];
        }

        return $lignes;
    }

    /**
     * @param  list<array{label: string, valeur: int}>  $lignes
     * @param  list<string>  $sauf
     */
    private static function somme(array $lignes, array $sauf = []): int
    {
        return array_sum(array_map(
            fn (array $ligne) => in_array($ligne['label'], self::libelles($sauf), true) ? 0 : $ligne['valeur'],
            $lignes,
        ));
    }

    /**
     * @param  list<string>  $codes
     * @return list<string>
     */
    private static function libelles(array $codes): array
    {
        $tous = self::etatsBesoins() + self::etatsEngagements() + self::etatsMarches();

        return array_map(fn (string $code) => $tous[$code] ?? $code, $codes);
    }

    /**
     * @return list<array{label: string, besoins: int, engagements: int}>
     */
    private static function mois(): array
    {
        $debut = now()->startOfMonth()->subMonths(5);
        $besoins = self::parMois(FicheBesoins::class, 'date_fiche_besoins', $debut);
        $engagements = self::parMois(FicheEngagements::class, 'date_fich', $debut);
        $noms = [1 => 'Jan', 2 => 'Fév', 3 => 'Mar', 4 => 'Avr', 5 => 'Mai', 6 => 'Juin', 7 => 'Juil', 8 => 'Aoû', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Déc'];
        $lignes = [];

        for ($i = 0; $i < 6; $i++) {
            $date = $debut->copy()->addMonths($i);
            $cle = $date->format('Y-m');
            $lignes[] = [
                'label' => $noms[(int) $date->format('n')],
                'besoins' => (int) ($besoins[$cle] ?? 0),
                'engagements' => (int) ($engagements[$cle] ?? 0),
            ];
        }

        return $lignes;
    }

    /**
     * @param  class-string  $modele
     * @return array<string, int>
     */
    private static function parMois(string $modele, string $colonne, Carbon $debut): array
    {
        return $modele::query()
            ->where($colonne, '>=', $debut)
            ->selectRaw("date_format($colonne, '%Y-%m') as mois, count(*) as total")
            ->groupBy('mois')
            ->pluck('total', 'mois')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    private static function argent(float $montant): string
    {
        return number_format($montant, 0, ',', ' ').' F';
    }

    /**
     * @return array<string, string>
     */
    private static function etatsBesoins(): array
    {
        return [
            'SAISIE' => 'Saisie',
            'CHEF' => 'Chef',
            'CONTROLE' => 'Contrôle',
            'COMPTA' => 'Comptabilité',
            'TRAITEE' => 'Traitée',
            'TRANSFORMEE' => 'Transformée',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function etatsEngagements(): array
    {
        return [
            'SAISIE' => 'Saisie',
            'CHEF' => 'Chef',
            'CONTROLE' => 'Contrôle',
            'PRIX' => 'Prix',
            'COMPTA' => 'Comptabilité',
            'VALIDEE' => 'Validée',
            'DECAISSEE' => 'Décaissée',
            'JUSTIFIEE' => 'Justifiée',
            'LIQUIDEE' => 'Liquidée',
            'ANNULEE' => 'Annulée',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function etatsMarches(): array
    {
        return [
            'SAISIE' => 'Saisie',
            'EN COURS' => 'En cours',
            'SUSPENDU' => 'Suspendu',
            'CLOTURE' => 'Clôturé',
        ];
    }
}
