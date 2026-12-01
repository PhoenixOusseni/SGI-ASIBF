@extends('layouts.print')

@section('title', $fiche->num_fich)
@section('back', route('gife.show', $fiche))

@section('sheet')
    @php
        $societe = \App\Models\Parametre::actuel();
        $stamp = match ($fiche->etat_fiche) {
            'ANNULEE' => 'border-neutral-400 text-neutral-500',
            'LIQUIDEE', 'VALIDEE', 'DECAISSEE', 'JUSTIFIEE' => 'border-moss-800 text-moss-900',
            default => 'border-moss-500 text-moss-800',
        };
        $destination = $fiche->type_destination;
        if ($fiche->destination_fich && $fiche->destination_fich !== $fiche->type_destination) {
            $destination .= ' · '.$fiche->destination_fich;
        }
    @endphp
    <article class="print-sheet mx-auto max-w-[210mm] rounded-2xl border border-moss-200 bg-white px-8 py-8 shadow-[0_18px_40px_rgba(6,20,14,0.06)]">
        <header class="flex items-start justify-between gap-6 border-b-2 border-moss-900 pb-5">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-moss-700">{{ $societe->entete() }}</p>
                @if ($societe->coordonnees() !== '')
                    <p class="mt-1 max-w-sm text-[11px] leading-relaxed text-neutral-500">{{ $societe->coordonnees() }}</p>
                @endif
                <h1 class="mt-2 text-2xl font-semibold tracking-tight">Fiche d’engagement</h1>
                <p class="mt-1 text-sm text-neutral-500">GIFE · document à conserver</p>
            </div>
            <div class="text-right">
                <p class="text-lg font-semibold tracking-tight">{{ $fiche->num_fich }}</p>
                <p class="mt-1 text-sm text-neutral-500">{{ $fiche->date_fich?->format('d/m/Y') }} · {{ $fiche->anneedep_fich }}</p>
                <p class="mt-3 inline-block rotate-[-6deg] rounded-md border-2 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.16em] {{ $stamp }}">{{ $etats[$fiche->etat_fiche] ?? $fiche->etat_fiche }}</p>
            </div>
        </header>

        <dl class="mt-6 grid grid-cols-2 gap-x-8 gap-y-4 text-sm">
            <div><dt class="text-[11px] uppercase tracking-wide text-neutral-400">Initiateur</dt><dd class="mt-1 font-semibold">{{ $fiche->init_fich }} · {{ $fiche->matriinit_fich }} · {{ $fiche->sectioninit_fich }}</dd></div>
            <div><dt class="text-[11px] uppercase tracking-wide text-neutral-400">Demandeur</dt><dd class="mt-1 font-semibold">{{ $fiche->dem_fich }} · {{ $fiche->matridem_fich }} · {{ $fiche->sectiondem_fich }}</dd></div>
            <div><dt class="text-[11px] uppercase tracking-wide text-neutral-400">Destination</dt><dd class="mt-1 font-semibold">{{ $destination }}</dd></div>
            <div><dt class="text-[11px] uppercase tracking-wide text-neutral-400">Montant</dt><dd class="mt-1 font-semibold tabular-nums">{{ number_format((float) $fiche->montant_fich, 0, ',', ' ') }} {{ $societe->devise }}</dd></div>
            @if ($fiche->besoin)
                <div><dt class="text-[11px] uppercase tracking-wide text-neutral-400">Fiche de besoins</dt><dd class="mt-1 font-semibold">{{ $fiche->besoin->code_fiche }}</dd></div>
            @endif
            @if ($fiche->descripti_fich)
                <div class="col-span-2"><dt class="text-[11px] uppercase tracking-wide text-neutral-400">Description</dt><dd class="mt-1">{{ $fiche->descripti_fich }}</dd></div>
            @endif
            @if ($fiche->observation)
                <div class="col-span-2"><dt class="text-[11px] uppercase tracking-wide text-neutral-400">Observation</dt><dd class="mt-1">{{ $fiche->observation }}</dd></div>
            @endif
        </dl>

        <table class="mt-6 w-full border-collapse text-sm">
            <thead>
                <tr class="bg-moss-900 text-left text-[11px] uppercase tracking-wide text-white">
                    <th class="px-3 py-2 font-semibold">Désignation</th>
                    <th class="px-3 py-2 font-semibold">Unité</th>
                    <th class="px-3 py-2 text-right font-semibold">Qté</th>
                    <th class="px-3 py-2 text-right font-semibold">PU</th>
                    <th class="px-3 py-2 text-right font-semibold">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($fiche->lignes as $ligne)
                    <tr class="border-b border-moss-100">
                        <td class="px-3 py-2">{{ $ligne->designdet_fich }}</td>
                        <td class="px-3 py-2">{{ $ligne->unitdet_fich }}</td>
                        <td class="px-3 py-2 text-right tabular-nums">{{ $ligne->qutedet_fich }}</td>
                        <td class="px-3 py-2 text-right tabular-nums">{{ number_format((float) $ligne->pudet_fich, 0, ',', ' ') }}</td>
                        <td class="px-3 py-2 text-right tabular-nums">{{ number_format((float) $ligne->qutedet_fich * (float) $ligne->pudet_fich, 0, ',', ' ') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="px-3 py-3 text-right text-xs font-semibold uppercase tracking-wide text-neutral-400">Montant</td>
                    <td class="px-3 py-3 text-right text-base font-semibold tabular-nums">{{ number_format((float) $fiche->montant_fich, 0, ',', ' ') }} {{ $societe->devise }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="mt-8 grid grid-cols-2 gap-4 text-sm sm:grid-cols-3">
            @foreach ([
                ['Initiateur', $fiche->init_fich, $fiche->date_fich],
                ['Chef de section', $fiche->chef_sect_matri_emp, $fiche->date_decis_chef_section],
                ['Contrôle', $fiche->control_matri_emp, $fiche->date_decis_control],
                ['Prix', $fiche->matri_ctrl_prix, $fiche->date_ctrl_prix],
                ['Comptabilité', $fiche->compta_matri_emp, $fiche->date_decis_compta],
                ['Décaissement', $fiche->userdecaiss, $fiche->userdecaissdate],
            ] as [$role, $nom, $date])
                @php
                    if ($date instanceof \Illuminate\Support\Carbon) {
                        $quand = $date->format('d/m/Y');
                    } elseif (is_string($date) && trim($date) !== '') {
                        try {
                            $quand = \Illuminate\Support\Carbon::parse($date)->format('d/m/Y');
                        } catch (\Throwable) {
                            $quand = $date;
                        }
                    } else {
                        $quand = 'Signature';
                    }
                @endphp
                <div class="rounded-xl border border-dashed border-moss-300 px-3 py-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-moss-700">{{ $role }}</p>
                    <p class="mt-6 border-b border-moss-200 pb-1 text-sm font-semibold">{{ $nom ?: ' ' }}</p>
                    <p class="mt-1 text-[11px] text-neutral-400">{{ $quand }}</p>
                </div>
            @endforeach
        </div>

        <p class="mt-6 text-[11px] text-neutral-400">Imprimé le {{ now()->format('d/m/Y à H:i') }} · {{ $societe->pied() }}</p>
        @if ($societe->legales() !== '')
            <p class="mt-1 text-[11px] text-neutral-400">{{ $societe->legales() }}</p>
        @endif
    </article>
@endsection
