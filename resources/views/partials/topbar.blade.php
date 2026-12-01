<header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-black/5 bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8">
    <button type="button" data-sidebar-open class="grid size-10 place-items-center rounded-xl border border-black/10 text-ink lg:hidden" aria-label="Ouvrir le menu">
        <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M3.5 5.5h13M3.5 10h13M3.5 14.5h13" stroke-linecap="round" />
        </svg>
    </button>

    <div class="min-w-0 flex-1">
        <p class="truncate text-[11px] font-semibold uppercase tracking-[0.16em] text-moss-600">@yield('kicker', 'SGI-ASIBF')</p>
        <h1 class="truncate text-base font-semibold text-ink">@yield('heading', 'Accueil')</h1>
    </div>

    <div class="hidden items-center gap-2 rounded-full border border-black/10 bg-moss-50 px-3 py-1.5 text-xs font-medium text-moss-800 sm:flex">
        <span>{{ now()->locale('fr')->isoFormat('ddd D MMM YYYY') }}</span>
        <span class="text-moss-300">·</span>
        <span data-clock>{{ now()->format('H:i') }}</span>
    </div>

    <div class="relative" data-compte>
        <button type="button" data-compte-bouton class="flex items-center gap-1 rounded-full p-0.5 text-ink outline-none transition hover:bg-moss-50 focus-visible:ring-2 focus-visible:ring-moss-700" aria-expanded="false" aria-haspopup="menu" aria-label="Compte de {{ auth()->user()->name }}">
            <span class="grid size-10 place-items-center rounded-full bg-moss-900 text-xs font-bold text-white">
                {{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0, 2)->upper() }}
            </span>
            <svg class="mr-1 size-4 text-neutral-500" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M5.5 7.5 10 12l4.5-4.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
        <div data-compte-menu class="absolute right-0 top-full z-30 mt-2 hidden w-56 rounded-2xl border border-black/10 bg-white p-1.5 shadow-[0_16px_40px_rgba(6,20,14,0.12)]" role="menu">
            <p class="flex items-center gap-2 truncate px-3 py-2 text-sm font-semibold text-ink">
                <span class="grid size-5 shrink-0 place-items-center rounded-full bg-moss-900 text-[10px] font-bold text-white">{{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0, 2)->upper() }}</span>
                <span class="truncate">{{ auth()->user()->name }}</span>
            </p>
            <a href="{{ route('profil.edit') }}" role="menuitem" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-ink hover:bg-moss-50 {{ request()->routeIs('profil.*') ? 'bg-moss-50 text-moss-950' : '' }}"><x-icon name="user" />Profil</a>
            <a href="{{ route('parametres.edit') }}" role="menuitem" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-ink hover:bg-moss-50 {{ request()->routeIs('parametres.*') ? 'bg-moss-50 text-moss-950' : '' }}"><x-icon name="settings" />Paramètres</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" role="menuitem" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-sm font-medium text-ink hover:bg-moss-50"><x-icon name="logout" />Déconnexion</button>
            </form>
        </div>
    </div>
</header>
