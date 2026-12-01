@extends('layouts.app')

@section('title', 'Fiches d’engagement')
@section('kicker', 'GIFE')
@section('heading', $etapes[$etape]['label'])

@section('container')
    <div class="px-6 py-7 sm:px-8">
        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-moss-700">Fiches d’engagement</p>
                <h2 class="mt-1 text-2xl font-semibold tracking-tight">{{ $etapes[$etape]['label'] }}</h2>
            </div>
            @if ($etape === 'initiation')
                <x-btn :href="route('gife.create')" icon="plus" variant="primary">Nouvelle fiche</x-btn>
            @endif
        </div>

        <div class="mt-5 flex gap-2 overflow-x-auto pb-1">
            @foreach ($etapes as $cle => $meta)
                <a href="{{ route('gife.index', ['etape' => $cle]) }}" class="shrink-0 rounded-full px-3 py-1.5 text-xs font-semibold {{ $etape === $cle ? 'bg-moss-900 text-white' : 'bg-moss-50 text-moss-800 ring-1 ring-moss-100 hover:bg-moss-100' }}">{{ $meta['label'] }}</a>
            @endforeach
        </div>

        <form method="GET" class="mt-4 grid gap-2 rounded-[5px] border border-[#dee2e6] bg-white p-4 sm:grid-cols-3 lg:grid-cols-6">
            <input type="hidden" name="etape" value="{{ $etape }}">
            <input name="numero" value="{{ request('numero') }}" placeholder="N° fiche" class="field">
            <input name="annee" value="{{ request('annee') }}" placeholder="Année" maxlength="4" class="field">
            <input name="section" value="{{ request('section') }}" placeholder="Section" class="field">
            <input name="auteur" value="{{ request('auteur') }}" placeholder="Initiateur ou demandeur" class="field">
            <input type="date" name="date" value="{{ request('date') }}" class="field">
            <select name="destination" class="field">
                <option value="">Destination</option>
                @foreach ($destinations as $destination)
                    <option value="{{ $destination }}" @selected(request('destination') === $destination)>{{ $destination }}</option>
                @endforeach
            </select>
            <select name="etat" class="field">
                <option value="">État de l’étape</option>
                @foreach ($etats as $code => $label)
                    <option value="{{ $code }}" @selected(request('etat') === $code)>{{ $label }}</option>
                @endforeach
            </select>
            <x-btn icon="search" variant="primary" class="sm:col-span-2">Rechercher</x-btn>
        </form>

        <div class="mt-4 flex flex-wrap gap-2">
            @foreach (['' => 'Selon l’étape', 'SAISIE' => 'Saisies', 'VALIDEE' => 'Validées', 'DECAISSEE' => 'Décaissées', 'JUSTIFIEE' => 'Justifiées', 'LIQUIDEE' => 'Liquidées', 'ANNULEE' => 'Annulées'] as $code => $label)
                <a href="{{ route('gife.index', array_merge(request()->except('page'), ['etape' => $etape, 'etat' => $code])) }}" class="rounded-full px-3 py-1 text-xs font-semibold {{ request('etat', '') === (string) $code ? 'bg-moss-900 text-white' : 'bg-white text-moss-800 ring-1 ring-moss-200 hover:bg-moss-50' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="mt-5 overflow-x-auto rounded-[5px] border border-[#dee2e6]">
            <table class="data-table text-left text-sm">
                <thead>
                    <tr>
                        <th class="px-4 py-3 font-semibold">N° fiche</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Initiateur</th>
                        <th class="px-4 py-3 font-semibold">Demandeur</th>
                        <th class="px-4 py-3 font-semibold">Destination</th>
                        <th class="px-4 py-3 text-right font-semibold">Montant</th>
                        <th class="px-4 py-3 font-semibold">État</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fiches as $fiche)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-semibold whitespace-nowrap">{{ $fiche->num_fich }}</p>
                                <div class="mt-2 flex gap-1.5">
                                    <a href="{{ route('gife.show', $fiche) }}" class="icon-btn" title="Ouvrir" aria-label="Ouvrir {{ $fiche->num_fich }}"><x-icon name="eye" /></a>
                                    @if ($fiche->etat_fiche === 'SAISIE')
                                        <a href="{{ route('gife.edit', $fiche) }}" class="icon-btn" title="Modifier" aria-label="Modifier {{ $fiche->num_fich }}"><x-icon name="pencil" /></a>
                                    @endif
                                    <a href="{{ route('gife.print', $fiche) }}" class="icon-btn" title="Imprimer" aria-label="Imprimer {{ $fiche->num_fich }}"><x-icon name="printer" /></a>
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $fiche->date_fich?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">{{ $fiche->matriinit_fich }} <span class="block text-xs text-neutral-500">{{ $fiche->init_fich }}</span></td>
                            <td class="px-4 py-3">{{ $fiche->matridem_fich }} <span class="block text-xs text-neutral-500">{{ $fiche->dem_fich }}</span></td>
                            <td class="px-4 py-3">{{ $fiche->type_destination }}</td>
                            <td class="px-4 py-3 text-right font-medium tabular-nums">{{ number_format((float) $fiche->montant_fich, 0, ',', ' ') }}</td>
                            <td class="px-4 py-3">@include('partials.etat', ['code' => $fiche->etat_fiche, 'label' => $etats[$fiche->etat_fiche] ?? $fiche->etat_fiche])</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-14 text-center text-neutral-400">
                                <x-icon name="list" class="mx-auto size-6 text-moss-300" />
                                <p class="mt-2">Aucune fiche ne correspond.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $fiches->links() }}</div>
    </div>
@endsection
