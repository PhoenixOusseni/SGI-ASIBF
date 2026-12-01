@php
    $groupes = [
        [
            'modules' => [
                'gis' => ['GIS', 'Stocks', 'produits'],
                'gipd' => ['GIPD', 'Pièces', 'pieces'],
                'gesparc' => ['GESPARC', 'Parc', 'vehicules'],
                'gif' => ['GIF', 'Flotte', 'unites'],
            ],
        ],
        [
            'modules' => [
                'g4j' => ['G4J', 'Journaliers', 'journaliers'],
                'gesma' => ['GESMA', 'Marchés', 'marches'],
                'gide' => ['GIDE', 'Emploi', 'demandes'],
                'giom' => ['GIOM', 'Missions', 'missions'],
            ],
        ],
        [
            'modules' => [
                'gpi' => ['GPI', 'Imputation', 'comptes'],
                'gih' => ['GIH', 'Historiques', 'produits'],
                'sid' => ['SID', 'Décisionnel', 'facturation'],
            ],
        ],
    ];
    $modules = collect($groupes)->first(fn ($groupe) => array_key_exists($identite['route'], $groupe['modules']))['modules']
        ?? $groupes[0]['modules'];
@endphp
<div class="flex gap-2 overflow-x-auto pb-1">
    @foreach ($modules as $cle => [$code, $titre, $premier])
        <a href="{{ route($cle.'.index', ['ecran' => $premier]) }}" class="shrink-0 rounded-[5px] px-3 py-1.5 text-xs font-semibold {{ request()->routeIs($cle.'.*') ? 'bg-moss-900 text-white' : 'bg-white text-moss-800 ring-1 ring-[#dee2e6] hover:bg-moss-50' }}">{{ $code }} · {{ $titre }}</a>
    @endforeach
</div>
<div class="mt-3 flex gap-2 overflow-x-auto pb-1">
    @foreach ($ecrans as $cle => $meta)
        <a href="{{ route($identite['route'].'.index', ['ecran' => $cle]) }}" class="shrink-0 rounded-full px-3 py-1.5 text-xs font-semibold {{ $ecranCle === $cle ? 'bg-moss-800 text-white' : 'bg-moss-50 text-moss-800 hover:bg-moss-100' }}">{{ $meta['label'] }}</a>
    @endforeach
</div>
