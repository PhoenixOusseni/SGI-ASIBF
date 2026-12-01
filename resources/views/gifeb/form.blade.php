@extends('layouts.app')

@section('title', $fiche->exists ? 'Modifier la fiche' : 'Nouvelle fiche de besoins')
@section('kicker', 'GIFEB')
@section('heading', $fiche->exists ? $fiche->code_fiche : 'Nouvelle fiche')

@section('container')
    <form method="POST" action="{{ $fiche->exists ? route('gifeb.update', $fiche) : route('gifeb.store') }}" class="px-6 py-7 sm:px-8">
        @csrf
        @if ($fiche->exists) @method('PUT') @endif

        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <x-btn :href="route('gifeb.index')" icon="arrow-left" variant="ghost">Retour à la liste</x-btn>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight">{{ $fiche->exists ? 'Modifier '.$fiche->code_fiche : 'Initier une fiche de besoins' }}</h2>
            </div>
            <x-btn icon="save" variant="primary">Enregistrer</x-btn>
        </div>

        @if ($fiche->exists && $fiche->etat_fiche !== 'SAISIE')
            <p class="mt-4 rounded-2xl bg-moss-50 px-4 py-3 text-sm text-moss-900">Cette fiche a déjà avancé dans le circuit. L’enregistrement la ramène en saisie, avec un nouveau passage chez le chef, le contrôle et la comptabilité.</p>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-2xl bg-neutral-100 px-4 py-3 text-sm">
                @foreach ($errors->all() as $erreur)
                    <p>{{ $erreur }}</p>
                @endforeach
            </div>
        @endif

        <section class="mt-6 rounded-[5px] border border-[#dee2e6] bg-white p-5">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-moss-900"><x-icon name="list" /> Identification</h3>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-semibold">Date
                    <input type="date" name="date_fiche_besoins" value="{{ old('date_fiche_besoins', $fiche->date_fiche_besoins?->format('Y-m-d')) }}" class="field font-normal" required>
                </label>
                <label class="block text-sm font-semibold">Destination
                    <input name="destination" value="{{ old('destination', $fiche->destination) }}" maxlength="20" list="destinations-fb" class="field font-normal" placeholder="CHANTIER, EQUIPE, VEHICULE…">
                </label>
                <label class="block text-sm font-semibold">Section initiatrice
                    @include('materiel.select', ['nom' => 'init_ref_sect', 'valeur' => old('init_ref_sect', $fiche->init_ref_sect), 'classe' => 'field font-normal', 'champ' => ['ajax' => 'sections', 'required' => true]])
                </label>
                <label class="block text-sm font-semibold">Matricule initiateur
                    @include('materiel.select', ['nom' => 'init_matri_emp', 'valeur' => old('init_matri_emp', $fiche->init_matri_emp), 'classe' => 'field font-normal', 'champ' => ['ajax' => 'agents', 'required' => true]])
                </label>
                <label class="block text-sm font-semibold">Section demandeur
                    @include('materiel.select', ['nom' => 'dem_ref_sect', 'valeur' => old('dem_ref_sect', $fiche->dem_ref_sect), 'classe' => 'field font-normal', 'champ' => ['ajax' => 'sections', 'required' => true]])
                </label>
                <label class="block text-sm font-semibold">Matricule demandeur
                    @include('materiel.select', ['nom' => 'dem_matri_emp', 'valeur' => old('dem_matri_emp', $fiche->dem_matri_emp), 'classe' => 'field font-normal', 'champ' => ['ajax' => 'agents', 'required' => true]])
                </label>
                <label class="block text-sm font-semibold sm:col-span-2">Observation
                    <textarea name="observation" rows="3" class="field font-normal">{{ old('observation', $fiche->observation) }}</textarea>
                </label>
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
                        <th class="px-3 py-3 font-semibold">Code</th>
                        <th class="px-3 py-3 font-semibold">Désignation</th>
                        <th class="px-3 py-3 font-semibold">Unité</th>
                        <th class="px-3 py-3 font-semibold">Quantité</th>
                        <th class="px-3 py-3 font-semibold">Prix unitaire</th>
                        <th class="px-3 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $rows = old('lignes', $lignes->map(fn ($ligne) => [
                            'code_art' => $ligne->code_art,
                            'design_art' => $ligne->design_art,
                            'unit_art' => $ligne->unit_art,
                            'qute_demande' => $ligne->qute_demande,
                            'pu_art' => $ligne->pu_art,
                        ])->all());
                    @endphp
                    @foreach ($rows as $index => $ligne)
                        <tr>
                            <td class="p-2"><input name="lignes[{{ $index }}][code_art]" value="{{ $ligne['code_art'] ?? '' }}" maxlength="8" class="field"></td>
                            <td class="p-2"><input name="lignes[{{ $index }}][design_art]" value="{{ $ligne['design_art'] ?? '' }}" class="field" required></td>
                            <td class="p-2"><input name="lignes[{{ $index }}][unit_art]" value="{{ $ligne['unit_art'] ?? '' }}" class="field"></td>
                            <td class="p-2"><input type="number" step="0.001" min="0" name="lignes[{{ $index }}][qute_demande]" value="{{ $ligne['qute_demande'] ?? '' }}" class="field" required></td>
                            <td class="p-2"><input type="number" step="0.001" min="0" name="lignes[{{ $index }}][pu_art]" value="{{ $ligne['pu_art'] ?? '' }}" class="field"></td>
                            <td class="p-2 text-center"><button type="button" data-remove-ligne class="icon-btn" title="Retirer la ligne" aria-label="Retirer la ligne"><x-icon name="trash" /></button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @include('partials.referentiel')
    </form>
@endsection
