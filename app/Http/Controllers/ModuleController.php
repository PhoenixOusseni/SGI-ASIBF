<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function show(string $module, ?string $screen = null): View|RedirectResponse
    {
        if ($module === 'gifeb') {
            return redirect()->route('gifeb.index', ['etape' => $screen ?: 'initiation']);
        }

        if ($module === 'gife') {
            return redirect()->route('gife.index', ['etape' => $screen ?: 'initiation']);
        }

        $materiel = [
            'gis' => [GisController::class, 'produits'],
            'gipd' => [GipdController::class, 'pieces'],
            'gesparc' => [GesparcController::class, 'vehicules'],
            'gif' => [GifController::class, 'unites'],
            'g4j' => [G4jController::class, 'journaliers'],
            'gesma' => [GesmaController::class, 'marches'],
            'gide' => [GideController::class, 'demandes'],
            'giom' => [GiomController::class, 'missions'],
            'gpi' => [GpiController::class, 'comptes'],
            'gih' => [GihController::class, 'produits'],
            'sid' => [SidController::class, 'facturation'],
        ];
        if (isset($materiel[$module])) {
            [$controleur, $defaut] = $materiel[$module];
            $ecran = $screen !== null && in_array($screen, $controleur::cles(), true) ? $screen : $defaut;

            return redirect()->route($module.'.index', ['ecran' => $ecran]);
        }

        $modules = config('sgi.modules');
        abort_unless(isset($modules[$module]), 404);

        $current = $modules[$module];
        $screenData = null;

        if ($screen !== null) {
            $screenData = collect($current['screens'])->firstWhere('slug', $screen);
            abort_unless($screenData, 404);
        }

        return view('modules.show', [
            'moduleKey' => $module,
            'module' => $current,
            'screen' => $screenData,
        ]);
    }
}
