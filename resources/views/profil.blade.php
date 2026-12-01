@extends('layouts.app')

@section('title', 'Profil')
@section('kicker', 'Compte')
@section('heading', 'Profil')

@section('container')
    @php
        $plafond = max(1, (int) $activite['modules']->max('total'));
        $connexion = $activite['connexion']?->created_at?->format('d/m/Y H:i');
    @endphp
    <div class="px-6 py-7 sm:px-8">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-moss-700">Compte</p>
            <h2 class="mt-1 text-2xl font-semibold tracking-tight">{{ $compte->name }}</h2>
            <p class="mt-2 text-sm text-neutral-500">{{ $compte->email }}</p>
        </div>

        <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['Actions enregistrées', $activite['total'], 'Depuis l’ouverture du compte'],
                ['Ce mois-ci', $activite['mois'], now()->locale('fr')->isoFormat('MMMM YYYY')],
                ['Sept derniers jours', $activite['semaine'], 'Connexions et saisies'],
                ['Dernière connexion', $connexion ?? 'Aucune', $connexion ? 'Connexion enregistrée' : 'Notée à la prochaine connexion'],
            ] as [$label, $valeur, $detail])
                <article class="rounded-2xl border border-black/5 bg-moss-50/50 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-neutral-400">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums tracking-tight text-moss-950">{{ $valeur }}</p>
                    <p class="mt-1 text-xs text-neutral-500">{{ $detail }}</p>
                </article>
            @endforeach
        </div>

        <section class="mt-4 rounded-2xl border border-black/5 p-5">
            <h3 class="text-sm font-semibold text-moss-950">Répartition par module</h3>
            <ul class="mt-4 space-y-2.5">
                @forelse ($activite['modules'] as $ligne)
                    <li class="grid grid-cols-[5.5rem_1fr_2rem] items-center gap-3 text-xs">
                        <span class="truncate font-semibold text-moss-800">{{ $ligne->module }}</span>
                        <span class="h-2 overflow-hidden rounded-full bg-moss-50">
                            <span class="block h-full rounded-full bg-moss-700" style="width: {{ $ligne->total / $plafond * 100 }}%"></span>
                        </span>
                        <span class="text-right font-semibold tabular-nums">{{ $ligne->total }}</span>
                    </li>
                @empty
                    <li class="text-sm text-neutral-500">Aucune action pour le moment.</li>
                @endforelse
            </ul>
        </section>

        <section class="mt-4">
            <h3 class="text-sm font-semibold text-moss-950">Historique des utilisations</h3>
            <div class="mt-3 overflow-x-auto rounded-[5px] border border-[#dee2e6]">
                <table class="data-table text-left text-sm">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Détail</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($historique as $ligne)
                            <tr>
                                <td class="whitespace-nowrap tabular-nums">{{ $ligne->created_at?->format('d/m/Y H:i') }}</td>
                                <td>{{ $ligne->action }}</td>
                                <td class="font-semibold">{{ $ligne->module }}</td>
                                <td>{{ $ligne->libelle }}</td>
                                <td>
                                    @if ($ligne->lien)
                                        <a href="{{ $ligne->lien }}" class="text-xs font-semibold text-moss-700 hover:text-moss-950">Ouvrir</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-neutral-400">Aucune utilisation enregistrée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $historique->links() }}</div>
        </section>

        <form method="POST" action="{{ route('profil.update') }}" class="mt-8 border-t border-black/5 pt-6">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="text-sm font-semibold text-moss-950">Identité du compte</h3>
                <x-btn icon="save" variant="primary">Enregistrer</x-btn>
            </div>
            @if ($errors->any())
                <div class="mt-4 rounded-[5px] border border-[#dee2e6] bg-neutral-100 px-4 py-3 text-sm">
                    @foreach ($errors->all() as $erreur)<p>{{ $erreur }}</p>@endforeach
                </div>
            @endif
            <section class="mt-4 max-w-3xl rounded-[5px] border border-[#dee2e6] bg-white p-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block text-sm font-medium">Nom
                        <input name="name" value="{{ old('name', $compte->name) }}" class="field" required maxlength="255">
                    </label>
                    <label class="block text-sm font-medium">E-mail
                        <input type="email" name="email" value="{{ old('email', $compte->email) }}" class="field" required maxlength="255">
                    </label>
                    <label class="block text-sm font-medium">Nouveau mot de passe
                        <input type="password" name="password" class="field" autocomplete="new-password">
                        <span class="mt-1 block text-xs font-normal text-neutral-500">Laisser vide pour conserver le mot de passe actuel.</span>
                    </label>
                    <label class="block text-sm font-medium">Confirmation
                        <input type="password" name="password_confirmation" class="field" autocomplete="new-password">
                    </label>
                </div>
            </section>
        </form>
    </div>
@endsection
