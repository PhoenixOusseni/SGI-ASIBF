@php
    $groups = config('sgi.groups');
    $modules = config('sgi.modules');
    $currentModule = request()->route('module');
@endphp

<aside
    data-sidebar
    class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-gradient-to-b from-moss-800 via-moss-900 to-moss-950 text-white transition-transform duration-200 lg:translate-x-0"
>
    <div class="flex items-center justify-between gap-3 px-5 pb-4 pt-5">
        <a href="{{ route('accueil') }}" class="flex items-center gap-3">
            <span class="grid size-10 place-items-center rounded-xl bg-white text-sm font-bold tracking-tight text-moss-900">
                SG
            </span>
            <span class="leading-tight">
                <span class="block text-sm font-semibold tracking-wide">SGI-ASIBF</span>
                <span class="block text-[11px] font-medium text-moss-200">Gestion intégrée</span>
            </span>
        </a>
        <button type="button" data-sidebar-close class="grid size-9 place-items-center rounded-lg text-moss-100 hover:bg-white/10 lg:hidden" aria-label="Fermer le menu">
            <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M5 5l10 10M15 5L5 15" stroke-linecap="round" />
            </svg>
        </button>
    </div>

    <div class="px-4 pb-3">
        <label class="relative block">
            <span class="sr-only">Rechercher un module</span>
            <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-moss-300" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="9" cy="9" r="5.5" />
                <path d="M13.5 13.5L17 17" stroke-linecap="round" />
            </svg>
            <input
                data-nav-filter
                type="search"
                placeholder="Rechercher un module"
                class="w-full rounded-xl border border-white/10 bg-white/5 py-2.5 pl-9 pr-3 text-sm text-white outline-none placeholder:text-moss-300 focus:border-moss-300 focus:bg-white/10"
            >
        </label>
    </div>

    <nav class="nav-scroll flex-1 space-y-5 overflow-y-auto px-3 pb-6">
        <div>
            <a href="{{ route('accueil') }}"
                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('accueil') ? 'bg-white text-moss-950' : 'text-moss-100 hover:bg-white/10' }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="M3.5 8.5L10 3.5l6.5 5V16a1 1 0 0 1-1 1h-4v-4.5H8.5V17h-4a1 1 0 0 1-1-1V8.5Z" stroke-linejoin="round" />
                </svg>
                Accueil
            </a>
        </div>

        @foreach ($groups as $group)
            <div data-nav-group class="space-y-1">
                <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-moss-300">
                    {{ $group['label'] }}
                </p>
                @foreach ($group['modules'] as $key)
                    @php
                        $item = $modules[$key];
                        $href = match ($key) {
                            'gifeb' => route('gifeb.index'),
                            'gife' => route('gife.index'),
                            'gis' => route('gis.index', ['ecran' => 'produits']),
                            'gipd' => route('gipd.index', ['ecran' => 'pieces']),
                            'gesparc' => route('gesparc.index', ['ecran' => 'vehicules']),
                            'gif' => route('gif.index', ['ecran' => 'unites']),
                            'g4j' => route('g4j.index', ['ecran' => 'journaliers']),
                            'gesma' => route('gesma.index', ['ecran' => 'marches']),
                            'gide' => route('gide.index', ['ecran' => 'demandes']),
                            'giom' => route('giom.index', ['ecran' => 'missions']),
                            'gpi' => route('gpi.index', ['ecran' => 'comptes']),
                            'gih' => route('gih.index', ['ecran' => 'produits']),
                            'sid' => route('sid.index', ['ecran' => 'facturation']),
                            default => route('modules.show', $key),
                        };
                        $actif = match ($key) {
                            'gifeb', 'gife', 'gis', 'gipd', 'gesparc', 'gif', 'g4j', 'gesma', 'gide', 'giom', 'gpi', 'gih', 'sid' => request()->routeIs($key.'.*'),
                            default => $currentModule === $key,
                        };
                    @endphp
                    <a
                        data-nav-item="{{ strtolower($item['code'].' '.$item['title']) }}"
                        href="{{ $href }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm {{ $actif ? 'bg-moss-400/20 text-white ring-1 ring-inset ring-moss-300/40' : 'text-moss-100 hover:bg-white/10' }}"
                    >
                        <span class="w-14 shrink-0 text-[10px] font-bold tracking-wider text-moss-300">{{ $item['code'] }}</span>
                        <span class="min-w-0 truncate font-medium">{{ $item['title'] }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach

        @if (auth()->user()->is_admin)
            <div data-nav-group class="space-y-1">
                <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-moss-300">Paramétrage</p>
                <a
                    data-nav-item="societe société infos impression"
                    href="{{ route('parametres.edit') }}"
                    class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm {{ request()->routeIs('parametres.*') ? 'bg-moss-400/20 text-white ring-1 ring-inset ring-moss-300/40' : 'text-moss-100 hover:bg-white/10' }}"
                >
                    <span class="w-14 shrink-0 text-[10px] font-bold tracking-wider text-moss-300">STE</span>
                    <span class="min-w-0 truncate font-medium">Société</span>
                </a>
                <a
                    data-nav-item="utilisateurs comptes admin"
                    href="{{ route('utilisateurs.index') }}"
                    class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm {{ request()->routeIs('utilisateurs.*') ? 'bg-moss-400/20 text-white ring-1 ring-inset ring-moss-300/40' : 'text-moss-100 hover:bg-white/10' }}"
                >
                    <span class="w-14 shrink-0 text-[10px] font-bold tracking-wider text-moss-300">USR</span>
                    <span class="min-w-0 truncate font-medium">Utilisateurs</span>
                </a>
            </div>
        @endif
    </nav>
</aside>
