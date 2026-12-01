<?php

namespace App\Support;

use App\Models\JournalUtilisation;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class JournalUsage
{
    public static function noter(?User $utilisateur, string $action, string $module, string $libelle, ?string $lien = null): void
    {
        if ($utilisateur === null) {
            return;
        }

        JournalUtilisation::query()->create([
            'user_id' => $utilisateur->id,
            'action' => mb_substr($action, 0, 30),
            'module' => mb_substr($module, 0, 40),
            'libelle' => mb_substr($libelle, 0, 180),
            'lien' => $lien === null ? null : mb_substr($lien, 0, 255),
            'created_at' => now(),
        ]);
    }

    /**
     * @return array{total: int, mois: int, semaine: int, connexion: ?JournalUtilisation, modules: Collection<int, object>}
     */
    public static function statistiques(User $utilisateur): array
    {
        $base = JournalUtilisation::query()->where('user_id', $utilisateur->id);

        return [
            'total' => (clone $base)->count(),
            'mois' => (clone $base)->where('created_at', '>=', now()->startOfMonth())->count(),
            'semaine' => (clone $base)->where('created_at', '>=', now()->subDays(6)->startOfDay())->count(),
            'connexion' => (clone $base)->where('action', 'Connexion')->latest('created_at')->first(),
            'modules' => (clone $base)
                ->selectRaw('module, count(*) as total')
                ->groupBy('module')
                ->orderByDesc('total')
                ->get(),
        ];
    }

    public static function historique(User $utilisateur): LengthAwarePaginator
    {
        return JournalUtilisation::query()
            ->where('user_id', $utilisateur->id)
            ->latest('created_at')
            ->paginate(12)
            ->withQueryString();
    }
}
