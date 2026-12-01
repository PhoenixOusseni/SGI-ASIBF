@extends('layouts.app')

@section('title', 'Utilisateurs')
@section('kicker', 'Paramétrage')
@section('heading', 'Utilisateurs')

@section('container')
    <div class="px-6 py-7 sm:px-8">
        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-moss-700">Paramétrage</p>
                <h2 class="mt-1 text-2xl font-semibold tracking-tight">Comptes utilisateurs</h2>
            </div>
            <x-btn :href="route('utilisateurs.create')" icon="plus" variant="primary">Nouveau compte</x-btn>
        </div>
        <div class="mt-5">@include('parametrage.nav')</div>

        <form method="GET" class="mt-4 flex gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Nom ou e-mail" class="field min-w-0 flex-1">
            <x-btn icon="search" variant="ghost">Filtrer</x-btn>
        </form>

        <div class="mt-5 overflow-x-auto rounded-[5px] border border-[#dee2e6]">
            <table class="data-table text-left text-sm">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>E-mail</th>
                        <th>Rôle</th>
                        <th>État</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($comptes as $compte)
                        <tr>
                            <td class="font-semibold">{{ $compte->name }}</td>
                            <td>{{ $compte->email }}</td>
                            <td>{{ $compte->is_admin ? 'Administrateur' : 'Utilisateur' }}</td>
                            <td>{{ $compte->actif ? 'Actif' : 'Désactivé' }}</td>
                            <td>
                                <div class="flex gap-1.5">
                                    <a href="{{ route('utilisateurs.edit', $compte) }}" class="icon-btn" title="Modifier" aria-label="Modifier"><x-icon name="pencil" /></a>
                                    @unless ($compte->is(auth()->user()))
                                        <form method="POST" action="{{ route('utilisateurs.destroy', $compte) }}" onsubmit="return confirm('Supprimer ce compte ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn" title="Supprimer" aria-label="Supprimer"><x-icon name="trash" /></button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-neutral-400">Aucun compte.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $comptes->links() }}</div>
    </div>
@endsection
