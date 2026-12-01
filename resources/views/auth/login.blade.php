@extends('layouts.guest')

@section('title', 'Connexion')

@section('content')
    <main class="grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
        <section class="relative hidden overflow-hidden bg-gradient-to-br from-moss-700 via-moss-900 to-black text-white lg:flex lg:flex-col lg:justify-between">
            <div class="pointer-events-none absolute -left-24 top-16 size-[28rem] rounded-full bg-moss-400/20 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-0 right-0 size-[22rem] rounded-full bg-white/5 blur-2xl"></div>
            <div class="pointer-events-none absolute inset-0 opacity-[0.18]" style="background-image: linear-gradient(rgba(255,255,255,.18) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.18) 1px, transparent 1px); background-size: 48px 48px;"></div>

            <div class="relative px-12 pt-12">
                <div class="flex items-center gap-3">
                    <span class="grid size-12 place-items-center rounded-2xl bg-white text-base font-bold text-moss-950">SG</span>
                    <div>
                        <p class="text-sm font-semibold tracking-[0.18em]">SGI-ASIBF</p>
                        <p class="text-sm text-moss-100">ASIBF SA</p>
                    </div>
                </div>
            </div>

            <div class="relative px-12">
                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-moss-200">Système de gestion intégré</p>
                <h1 class="mt-4 max-w-xl text-5xl font-semibold leading-[1.05] tracking-tight">
                    Le menu principal, dans un espace de travail clair.
                </h1>
                <p class="mt-5 max-w-md text-base leading-relaxed text-moss-100">
                    Besoins, engagements, stocks et le reste des modules du SGI, réunis derrière une seule connexion.
                </p>
            </div>

            <div class="relative grid grid-cols-3 gap-3 px-12 pb-12">
                @foreach (['GIFEB' => 'Besoins', 'GIFE' => 'Engagements', 'GIS' => 'Stocks'] as $code => $label)
                    <div class="rounded-2xl border border-white/10 bg-white/10 px-4 py-4 backdrop-blur-sm">
                        <p class="text-[11px] font-bold tracking-[0.16em] text-moss-200">{{ $code }}</p>
                        <p class="mt-2 text-sm font-semibold">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="flex items-center justify-center px-5 py-10 sm:px-10">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="grid size-11 place-items-center rounded-2xl bg-moss-900 text-sm font-bold text-white">SG</span>
                    <div>
                        <p class="text-sm font-semibold">SGI-ASIBF</p>
                        <p class="text-xs text-neutral-500">Système de gestion intégré</p>
                    </div>
                </div>

                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-moss-700">Connexion</p>
                <h2 class="mt-2 text-3xl font-semibold tracking-tight text-ink">Accéder à l’espace de travail</h2>
                <p class="mt-2 text-sm leading-relaxed text-neutral-500">Utilisez le compte qui vous a été remis pour ouvrir le menu.</p>

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold">Adresse e-mail</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="w-full rounded-2xl border border-black/10 bg-moss-50 px-4 py-3 text-sm outline-none transition placeholder:text-neutral-400 focus:border-moss-600 focus:bg-white focus:ring-4 focus:ring-moss-100"
                            placeholder="nom@asibf.bf"
                        >
                        @error('email')
                            <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold">Mot de passe</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-2xl border border-black/10 bg-moss-50 px-4 py-3 text-sm outline-none transition placeholder:text-neutral-400 focus:border-moss-600 focus:bg-white focus:ring-4 focus:ring-moss-100"
                            placeholder="Votre mot de passe"
                        >
                        @error('password')
                            <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-3 text-sm text-neutral-600">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded border-black/20 text-moss-700 focus:ring-moss-500" @checked(old('remember'))>
                        Garder la session sur cet appareil
                    </label>

                    <button type="submit" class="flex w-full items-center justify-center rounded-2xl bg-moss-800 px-4 py-3.5 text-sm font-semibold text-white shadow-[0_10px_24px_rgba(13,61,40,0.28)] transition hover:bg-black">
                        Se connecter
                    </button>
                </form>

                @if (app()->environment('local'))
                    <p class="mt-6 rounded-2xl border border-moss-200 bg-moss-50 px-4 py-3 text-xs leading-relaxed text-moss-800">
                        Compte local : <span class="font-semibold">asibf@sgi.local</span> · mot de passe <span class="font-semibold">password</span>
                    </p>
                @endif
            </div>
        </section>
    </main>
@endsection
