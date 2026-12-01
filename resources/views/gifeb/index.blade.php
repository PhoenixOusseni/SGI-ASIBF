@extends('layouts.app')

@section('title', 'Fiches de besoins')
@section('kicker', 'GIFEB')
@section('heading', $etapes[$etape]['label'])

@section('container')
    <div class="px-6 py-7 sm:px-8">
        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-moss-700">Fiches d’expression des besoins</p>
                <h2 class="mt-1 text-2xl font-semibold tracking-tight">{{ $etapes[$etape]['label'] }}</h2>
            </div>
            @if ($etape === 'initiation')
                <x-btn :href="route('gifeb.create')" icon="plus" variant="primary">Nouvelle fiche</x-btn>
            @endif
        </div>

        <div class="mt-5 flex gap-2 overflow-x-auto pb-1">
            @foreach ($etapes as $cle => $meta)
                <a href="{{ route('gifeb.index', ['etape' => $cle]) }}" class="shrink-0 rounded-full px-3 py-1.5 text-xs font-semibold {{ $etape === $cle ? 'bg-moss-900 text-white' : 'bg-moss-50 text-moss-800 ring-1 ring-moss-100 hover:bg-moss-100' }}">
                    {{ $meta['label'] }}
                </a>
            @endforeach
        </div>

        <form method="GET" class="mt-4 flex gap-2">
            <input type="hidden" name="etape" value="{{ $etape }}">
            <input name="q" value="{{ request('q') }}" placeholder="Numéro, matricule ou destination" class="field min-w-0 flex-1">
            <x-btn icon="search" variant="ghost">Filtrer</x-btn>
        </form>

        <div class="mt-5 overflow-x-auto rounded-[5px] border border-[#dee2e6]">
            <table class="data-table text-left text-sm">
                <thead>
                    <tr>
                        <th class="px-4 py-3 font-semibold">N° fiche</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Initiateur</th>
                        <th class="px-4 py-3 font-semibold">Demandeur</th>
                        <th class="px-4 py-3 font-semibold">Destination</th>
                        <th class="px-4 py-3 text-right font-semibold">Valeur</th>
                        <th class="px-4 py-3 font-semibold">État</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fiches as $fiche)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-semibold whitespace-nowrap">{{ $fiche->code_fiche }}</p>
                                <div class="mt-2 flex gap-1.5">
                                    <a href="{{ route('gifeb.show', $fiche) }}" class="icon-btn" title="Ouvrir" aria-label="Ouvrir {{ $fiche->code_fiche }}"><x-icon name="eye" /></a>
                                    @if ($fiche->etat_fiche !== 'TRANSFORMEE')
                                        <a href="{{ route('gifeb.edit', $fiche) }}" class="icon-btn" title="Modifier" aria-label="Modifier {{ $fiche->code_fiche }}"><x-icon name="pencil" /></a>
                                    @endif
                                    <a href="{{ route('gifeb.print', $fiche) }}" class="icon-btn" title="Imprimer" aria-label="Imprimer {{ $fiche->code_fiche }}"><x-icon name="printer" /></a>
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $fiche->date_fiche_besoins?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">{{ $fiche->init_matri_emp }} <span class="text-neutral-400">{{ $fiche->init_ref_sect }}</span></td>
                            <td class="px-4 py-3">{{ $fiche->dem_matri_emp }} <span class="text-neutral-400">{{ $fiche->dem_ref_sect }}</span></td>
                            <td class="px-4 py-3">{{ $fiche->destination ?: '—' }}</td>
                            <td class="px-4 py-3 text-right font-medium tabular-nums">{{ number_format((float) $fiche->valeur_totale, 0, ',', ' ') }}</td>
                            <td class="px-4 py-3">@include('partials.etat', ['code' => $fiche->etat_fiche, 'label' => $etats[$fiche->etat_fiche] ?? $fiche->etat_fiche])</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-14 text-center text-neutral-400">
                                <x-icon name="list" class="mx-auto size-6 text-moss-300" />
                                <p class="mt-2">Aucune fiche à cette étape.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $fiches->links() }}</div>
    </div>
@endsection
