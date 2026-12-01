@extends('layouts.app')

@section('title', $ecran['label'])
@section('kicker', $identite['code'])
@section('heading', $ecran['label'])

@section('container')
    <div class="px-6 py-7 sm:px-8">
        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-moss-700">{{ $identite['titre'] }}</p>
                <h2 class="mt-1 text-2xl font-semibold tracking-tight">{{ $ecran['label'] }}</h2>
            </div>
            @if (empty($ecran['lecture']))
                <x-btn :href="route($identite['route'].'.create', $ecranCle)" icon="plus" variant="primary">Nouveau</x-btn>
            @endif
        </div>

        <div class="mt-5">@include('materiel.nav')</div>

        <form method="GET" class="mt-4 flex gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Rechercher" class="field min-w-0 flex-1">
            <x-btn icon="search" variant="ghost">Filtrer</x-btn>
        </form>

        <div class="mt-5 overflow-x-auto rounded-[5px] border border-[#dee2e6]">
            <table class="data-table text-left text-sm">
                <thead>
                    <tr>
                        @foreach ($ecran['colonnes'] as $colonne)
                            <th>{{ $colonne['label'] }}</th>
                        @endforeach
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enregistrements as $enregistrement)
                        <tr>
                            @foreach ($ecran['colonnes'] as $colonne)
                                <td>@include('materiel._valeur', ['enregistrement' => $enregistrement, 'colonne' => $colonne])</td>
                            @endforeach
                            <td>
                                <div class="flex gap-1.5">
                                    <a href="{{ route($identite['route'].'.show', [$ecranCle, $enregistrement]) }}" class="icon-btn" title="Ouvrir" aria-label="Ouvrir"><x-icon name="eye" /></a>
                                    @if (empty($ecran['lecture']))
                                        <a href="{{ route($identite['route'].'.edit', [$ecranCle, $enregistrement]) }}" class="icon-btn" title="Modifier" aria-label="Modifier"><x-icon name="pencil" /></a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($ecran['colonnes']) + 1 }}" class="py-10 text-center text-neutral-400">Aucun enregistrement.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $enregistrements->links() }}</div>
    </div>
@endsection
