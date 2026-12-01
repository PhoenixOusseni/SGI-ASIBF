@extends('layouts.app')

@section('title', $enregistrement->exists ? 'Modifier le mouvement' : 'Nouveau mouvement')
@section('kicker', $identite['code'])
@section('heading', $ecran['label'])

@section('container')
    @php
        $saisies = old('lignes');
        if ($saisies === null) {
            $saisies = $lignes->map(fn ($ligne) => $ligne instanceof \Illuminate\Database\Eloquent\Model ? $ligne->toArray() : [])->all();
            if ($saisies === []) {
                $saisies = [[]];
            }
        }
    @endphp
    <form method="POST" action="{{ $enregistrement->exists ? route($identite['route'].'.update', [$ecranCle, $enregistrement]) : route($identite['route'].'.store', $ecranCle) }}" class="px-6 py-7 sm:px-8">
        @csrf
        @if ($enregistrement->exists) @method('PUT') @endif
        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <x-btn :href="route($identite['route'].'.index', $ecranCle)" icon="arrow-left" variant="ghost">Retour à la liste</x-btn>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight">{{ $enregistrement->exists ? ($enregistrement->{$ecran['numero']['colonne']} ?? 'Modifier') : 'Nouveau' }} · {{ $ecran['label'] }}</h2>
            </div>
            <x-btn icon="save" variant="primary">Enregistrer</x-btn>
        </div>
        <div class="mt-5">@include('materiel.nav')</div>
        @if ($errors->any())
            <div class="mt-4 rounded-[5px] border border-[#dee2e6] bg-neutral-100 px-4 py-3 text-sm">
                @foreach ($errors->all() as $erreur)<p>{{ $erreur }}</p>@endforeach
            </div>
        @endif
        <section class="mt-6 rounded-[5px] border border-[#dee2e6] bg-white p-5">
            @include('materiel.champs')
        </section>
        <div class="mt-8 flex items-center justify-between gap-3">
            <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-neutral-400">Lignes</h3>
            <button type="button" data-add-ligne class="btn btn-ghost"><x-icon name="plus" /><span>Ajouter une ligne</span></button>
        </div>
        <div class="mt-3 overflow-x-auto rounded-[5px] border border-[#dee2e6]">
            <table data-lignes class="data-table lignes-saisie text-left text-sm">
                <thead>
                    <tr>
                        @foreach ($ecran['lignes']['champs'] as $champ)
                            <th class="{{ ($champ['type'] ?? '') === 'number' ? 'col-nombre' : 'col-produit' }}">{{ $champ['label'] }}</th>
                        @endforeach
                        <th class="col-action"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($saisies as $index => $ligne)
                        <tr>
                            @foreach ($ecran['lignes']['champs'] as $champ)
                                <td class="{{ ($champ['type'] ?? '') === 'number' ? 'col-nombre' : 'col-produit' }}">
                                    @if (($champ['type'] ?? '') === 'select')
                                        @include('materiel.select', ['nom' => 'lignes['.$index.']['.$champ['name'].']', 'valeur' => $ligne[$champ['name']] ?? null, 'classe' => 'field'])
                                    @else
                                        <input type="{{ ($champ['type'] ?? '') === 'number' ? 'number' : 'text' }}" step="0.001" name="lignes[{{ $index }}][{{ $champ['name'] }}]" value="{{ $ligne[$champ['name']] ?? '' }}" class="field" @required(!empty($champ['required']))>
                                    @endif
                                </td>
                            @endforeach
                            <td class="col-action text-center"><button type="button" data-remove-ligne class="icon-btn" title="Retirer la ligne" aria-label="Retirer la ligne"><x-icon name="trash" /></button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </form>
@endsection
