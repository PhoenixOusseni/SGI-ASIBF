@extends('layouts.app')

@section('title', $fiche->exists ? 'Modifier '.$fiche->num_fich : 'Nouvelle fiche d’engagement')
@section('kicker', 'GIFE')
@section('heading', $fiche->exists ? $fiche->num_fich : 'Nouvelle fiche')

@section('container')
    <form method="POST" action="{{ $fiche->exists ? route('gife.update', $fiche) : route('gife.store') }}" class="px-6 py-7 sm:px-8">
        @csrf
        @if ($fiche->exists) @method('PUT') @endif

        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <x-btn :href="route('gife.index')" icon="arrow-left" variant="ghost">Retour à la liste</x-btn>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight">{{ $fiche->exists ? 'Modifier '.$fiche->num_fich : 'Initier une fiche d’engagement' }}</h2>
            </div>
            <x-btn icon="save" variant="primary">Enregistrer</x-btn>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-2xl bg-neutral-100 px-4 py-3 text-sm">
                @foreach ($errors->all() as $erreur)<p>{{ $erreur }}</p>@endforeach
            </div>
        @endif

        <section class="mt-6 rounded-[5px] border border-[#dee2e6] bg-white p-5">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-moss-900"><x-icon name="list" /> Identification</h3>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-semibold">Date<input type="date" name="date_fich" value="{{ old('date_fich', $fiche->date_fich?->format('Y-m-d')) }}" class="field font-normal" required></label>
                <label class="text-sm font-semibold">Année<input name="anneedep_fich" value="{{ old('anneedep_fich', $fiche->anneedep_fich) }}" maxlength="4" class="field font-normal" required></label>
                <label class="text-sm font-semibold">Section initiatrice @include('materiel.select', ['nom' => 'sectioninit_fich', 'valeur' => old('sectioninit_fich', $fiche->sectioninit_fich), 'classe' => 'field font-normal', 'champ' => ['ajax' => 'sections', 'required' => true]])</label>
                <label class="text-sm font-semibold">Matricule initiateur @include('materiel.select', ['nom' => 'matriinit_fich', 'valeur' => old('matriinit_fich', $fiche->matriinit_fich), 'classe' => 'field font-normal', 'champ' => ['ajax' => 'agents', 'required' => true]])</label>
                <label class="text-sm font-semibold sm:col-span-2">Nom de l’initiateur<input name="init_fich" value="{{ old('init_fich', $fiche->init_fich) }}" class="field font-normal" required></label>
                <label class="text-sm font-semibold">Section demandeur @include('materiel.select', ['nom' => 'sectiondem_fich', 'valeur' => old('sectiondem_fich', $fiche->sectiondem_fich), 'classe' => 'field font-normal', 'champ' => ['ajax' => 'sections', 'required' => true]])</label>
                <label class="text-sm font-semibold">Matricule demandeur @include('materiel.select', ['nom' => 'matridem_fich', 'valeur' => old('matridem_fich', $fiche->matridem_fich), 'classe' => 'field font-normal', 'champ' => ['ajax' => 'agents', 'required' => true]])</label>
                <label class="text-sm font-semibold sm:col-span-2">Nom du demandeur<input name="dem_fich" value="{{ old('dem_fich', $fiche->dem_fich) }}" class="field font-normal" required></label>
            </div>
        </section>

        <section class="mt-4 rounded-[5px] border border-[#dee2e6] bg-white p-5">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-moss-900"><x-icon name="flag" /> Destination</h3>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-semibold">Type de destination
                    <select name="type_destination" class="field font-normal" required>
                        @foreach ($destinations as $destination)
                            <option value="{{ $destination }}" @selected(old('type_destination', $fiche->type_destination) === $destination)>{{ $destination }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm font-semibold">Destination<input name="destination_fich" value="{{ old('destination_fich', $fiche->destination_fich) }}" class="field font-normal"></label>
                <label class="text-sm font-semibold sm:col-span-2">Description<input name="descripti_fich" value="{{ old('descripti_fich', $fiche->descripti_fich) }}" maxlength="255" class="field font-normal"></label>
                <label class="text-sm font-semibold sm:col-span-2">Observation<textarea name="observation" rows="3" class="field font-normal">{{ old('observation', $fiche->observation) }}</textarea></label>
            </div>
        </section>

        <div class="mt-8 flex items-center justify-between gap-3">
            <h3 class="flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.14em] text-neutral-400"><x-icon name="list" /> Lignes</h3>
            <button type="button" data-add-ligne class="btn btn-ghost"><x-icon name="plus" /><span>Ajouter une ligne</span></button>
        </div>
        <div class="mt-3 overflow-x-auto rounded-[5px] border border-[#dee2e6]">
            <table data-lignes class="data-table min-w-[44rem] text-left text-sm">
                <thead>
                    <tr>
                        <th class="px-3 py-3 text-left">Désignation</th>
                        <th class="px-3 py-3 text-left">Unité</th>
                        <th class="px-3 py-3 text-left">Quantité</th>
                        <th class="px-3 py-3 text-left">Prix unitaire</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $rows = old('lignes', $lignes->map(fn ($ligne) => [
                            'designdet_fich' => $ligne->designdet_fich,
                            'unitdet_fich' => $ligne->unitdet_fich,
                            'qutedet_fich' => $ligne->qutedet_fich,
                            'pudet_fich' => $ligne->pudet_fich,
                        ])->all());
                    @endphp
                    @foreach ($rows as $index => $ligne)
                        <tr>
                            <td class="p-2"><input name="lignes[{{ $index }}][designdet_fich]" value="{{ $ligne['designdet_fich'] ?? '' }}" maxlength="150" class="field" required></td>
                            <td class="p-2"><input name="lignes[{{ $index }}][unitdet_fich]" value="{{ $ligne['unitdet_fich'] ?? '' }}" class="field"></td>
                            <td class="p-2"><input type="number" step="0.001" min="0" name="lignes[{{ $index }}][qutedet_fich]" value="{{ $ligne['qutedet_fich'] ?? '' }}" class="field" required></td>
                            <td class="p-2"><input type="number" step="0.001" min="0" name="lignes[{{ $index }}][pudet_fich]" value="{{ $ligne['pudet_fich'] ?? '' }}" class="field"></td>
                            <td class="p-2 text-center"><button type="button" data-remove-ligne class="icon-btn" title="Retirer la ligne" aria-label="Retirer la ligne"><x-icon name="trash" /></button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @include('partials.referentiel')
    </form>
@endsection
