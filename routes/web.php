<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\G4jController;
use App\Http\Controllers\GesmaController;
use App\Http\Controllers\GesparcController;
use App\Http\Controllers\GideController;
use App\Http\Controllers\GihController;
use App\Http\Controllers\GpiController;
use App\Http\Controllers\GifeController;
use App\Http\Controllers\GifController;
use App\Http\Controllers\GifebController;
use App\Http\Controllers\GiomController;
use App\Http\Controllers\GipdController;
use App\Http\Controllers\GisController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SidController;
use App\Http\Controllers\ParametreController;
use App\Http\Controllers\ReferentielController;
use App\Http\Controllers\UtilisateurController;
use App\Support\Referentiel;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('accueil')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [LoginController::class, 'create'])->name('login');
    Route::post('/connexion', [LoginController::class, 'store'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/accueil', [DashboardController::class, 'index'])->name('accueil');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/referentiel/{source}', [ReferentielController::class, 'index'])->name('referentiel')->whereIn('source', Referentiel::sources());

    Route::prefix('besoins')->name('gifeb.')->controller(GifebController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/nouveau', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{fiche}/imprimer', 'imprimer')->name('print');
        Route::get('/{fiche}', 'show')->name('show');
        Route::get('/{fiche}/modifier', 'edit')->name('edit');
        Route::put('/{fiche}', 'update')->name('update');
        Route::delete('/{fiche}', 'destroy')->name('destroy');
        Route::post('/{fiche}/circuit', 'transition')->name('transition');
    });

    Route::prefix('engagements')->name('gife.')->controller(GifeController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/nouveau', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{fiche}/imprimer', 'imprimer')->name('print');
        Route::get('/{fiche}', 'show')->name('show');
        Route::get('/{fiche}/modifier', 'edit')->name('edit');
        Route::put('/{fiche}', 'update')->name('update');
        Route::delete('/{fiche}', 'destroy')->name('destroy');
        Route::post('/{fiche}/circuit', 'transition')->name('transition');
    });

    foreach ([
        'stocks' => ['gis', GisController::class],
        'pieces' => ['gipd', GipdController::class],
        'parc' => ['gesparc', GesparcController::class],
        'flotte' => ['gif', GifController::class],
        'journaliers' => ['g4j', G4jController::class],
        'marches' => ['gesma', GesmaController::class],
        'emplois' => ['gide', GideController::class],
        'missions' => ['giom', GiomController::class],
        'imputation' => ['gpi', GpiController::class],
        'historiques' => ['gih', GihController::class],
        'decisionnel' => ['sid', SidController::class],
    ] as $prefixe => [$nom, $controleur]) {
        Route::prefix($prefixe)->name($nom.'.')->controller($controleur)->group(function () use ($nom, $controleur) {
            Route::get('/', fn () => redirect()->route($nom.'.index', ['ecran' => $controleur::cles()[0]]));
            Route::get('/{ecran}/nouveau', 'create')->name('create')->whereIn('ecran', $controleur::cles());
            Route::post('/{ecran}', 'store')->name('store')->whereIn('ecran', $controleur::cles());
            Route::get('/{ecran}/{enregistrement}/modifier', 'edit')->name('edit')->whereIn('ecran', $controleur::cles())->whereNumber('enregistrement');
            Route::put('/{ecran}/{enregistrement}', 'update')->name('update')->whereIn('ecran', $controleur::cles())->whereNumber('enregistrement');
            Route::delete('/{ecran}/{enregistrement}', 'destroy')->name('destroy')->whereIn('ecran', $controleur::cles())->whereNumber('enregistrement');
            Route::get('/{ecran}/{enregistrement}', 'show')->name('show')->whereIn('ecran', $controleur::cles())->whereNumber('enregistrement');
            Route::get('/{ecran}', 'index')->name('index')->whereIn('ecran', $controleur::cles());
        });
    }

    Route::get('/modules/{module}/{screen?}', [ModuleController::class, 'show'])->name('modules.show');

    Route::middleware('admin')->prefix('parametrage')->group(function () {
        Route::get('/societe', [ParametreController::class, 'edit'])->name('parametres.edit');
        Route::put('/societe', [ParametreController::class, 'update'])->name('parametres.update');
        Route::get('/utilisateurs', [UtilisateurController::class, 'index'])->name('utilisateurs.index');
        Route::get('/utilisateurs/nouveau', [UtilisateurController::class, 'create'])->name('utilisateurs.create');
        Route::post('/utilisateurs', [UtilisateurController::class, 'store'])->name('utilisateurs.store');
        Route::get('/utilisateurs/{utilisateur}/modifier', [UtilisateurController::class, 'edit'])->name('utilisateurs.edit');
        Route::put('/utilisateurs/{utilisateur}', [UtilisateurController::class, 'update'])->name('utilisateurs.update');
        Route::delete('/utilisateurs/{utilisateur}', [UtilisateurController::class, 'destroy'])->name('utilisateurs.destroy');
    });
});
