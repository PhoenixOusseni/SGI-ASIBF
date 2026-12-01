@extends('layouts.app')

@section('title', $fiche->code_fiche)
@section('kicker', 'GIFEB')
@section('heading', $fiche->code_fiche)

@section('container')
    @php
        $circuit = ['SAISIE' => 'Saisie', 'CHEF' => 'Chef', 'CONTROLE' => 'Contrôle', 'COMPTA' => 'Compta', 'TRAITEE' => 'Traitée'];
        $ordre = array_keys($circuit);
        $courant = $fiche->etat_fiche === 'TRANSFORMEE' ? 'TRAITEE' : $fiche->etat_fiche;
        $indexCourant = array_search($courant, $ordre, true);
        $retour = match ($fiche->etat_fiche) {
            'CHEF' => 'approbation-section',
            'CONTROLE' => 'validation-controle',
            'COMPTA' => 'controle-comptabilite',
            'TRAITEE', 'TRANSFORMEE' => 'fiches-traitees',
            default => 'initiation',
        };
        $action = match ($fiche->etat_fiche) {
            'SAISIE' => ['transmettre', 'Transmettre au chef', 'send'],
            'CHEF' => ['approuver-chef', 'Approuver', 'check'],
            'CONTROLE' => ['valider-controle', 'Valider le contrôle', 'check'],
            'COMPTA' => ['valider-compta', 'Valider la comptabilité', 'check'],
            'TRAITEE' => ['transformer', 'Transformer en engagement', 'swap'],
            default => null,
        };
    @endphp
    <div class="px-6 py-7 sm:px-8">
        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <x-btn :href="route('gifeb.index', ['etape' => $retour])" icon="arrow-left" variant="ghost">Retour à la liste</x-btn>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight">{{ $fiche->code_fiche }}</h2>
                <p class="mt-2 flex flex-wrap items-center gap-2 text-sm text-neutral-500">
                    <span>{{ $fiche->date_fiche_besoins?->format('d/m/Y') }}</span>
                    @include('partials.etat', ['code' => $fiche->etat_fiche, 'label' => $etats[$fiche->etat_fiche] ?? $fiche->etat_fiche])
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-btn :href="route('gifeb.print', $fiche)" icon="printer" variant="ghost">Imprimer</x-btn>
                @if ($fiche->etat_fiche !== 'TRANSFORMEE')
                    <x-btn :href="route('gifeb.edit', $fiche)" icon="pencil" variant="soft">Modifier</x-btn>
                @endif
                @if ($action)
                    <form method="POST" action="{{ route('gifeb.transition', $fiche) }}">@csrf<input type="hidden" name="action" value="{{ $action[0] }}"><x-btn :icon="$action[2]" variant="primary">{{ $action[1] }}</x-btn></form>
                @endif
                @if ($fiche->etat_fiche === 'SAISIE')
                    <form method="POST" action="{{ route('gifeb.destroy', $fiche) }}" onsubmit="return confirm('Supprimer cette fiche ?')">@csrf @method('DELETE')<x-btn icon="trash" variant="danger">Supprimer</x-btn></form>
                @endif
            </div>
        </div>

        <ol class="mt-5 flex flex-wrap gap-2">
            @foreach ($circuit as $code => $label)
                @php $fait = $indexCourant !== false && array_search($code, $ordre, true) < $indexCourant; @endphp
                <li class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold {{ $courant === $code ? 'bg-moss-900 text-white' : ($fait ? 'bg-moss-100 text-moss-800' : 'bg-moss-50 text-moss-700/70') }}">
                    @if ($fait)<x-icon name="check" class="size-3.5" />@endif
                    {{ $label }}
                </li>
            @endforeach
        </ol>

        <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
            @foreach ([
                ['Initiateur', $fiche->init_matri_emp.' · '.$fiche->init_ref_sect],
                ['Demandeur', $fiche->dem_matri_emp.' · '.$fiche->dem_ref_sect],
                ['Destination', $fiche->destination ?: '—'],
                ['Valeur totale', number_format((float) $fiche->valeur_totale, 0, ',', ' ')],
            ] as [$libelle, $valeur])
                <div class="rounded-2xl bg-moss-50 px-4 py-3">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-neutral-400">{{ $libelle }}</dt>
                    <dd class="mt-1 font-semibold">{{ $valeur }}</dd>
                </div>
            @endforeach
            @if ($fiche->observation)
                <div class="rounded-2xl bg-moss-50 px-4 py-3 sm:col-span-2"><dt class="text-[11px] font-semibold uppercase tracking-wide text-neutral-400">Observation</dt><dd class="mt-1">{{ $fiche->observation }}</dd></div>
            @endif
            @if ($engagement)
                <div class="rounded-2xl bg-moss-50 px-4 py-3 sm:col-span-2">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-neutral-400">Engagement issu de cette fiche</dt>
                    <dd class="mt-1"><a href="{{ route('gife.show', $engagement) }}" class="font-semibold text-moss-800 underline decoration-moss-300 underline-offset-2">{{ $engagement->num_fich }}</a></dd>
                </div>
            @endif
        </dl>

        <div class="mt-6 overflow-x-auto rounded-[5px] border border-[#dee2e6]">
            <table class="data-table min-w-[40rem] text-left text-sm">
                <thead>
                    <tr>
                        <th class="px-4 py-3 font-semibold">Code</th>
                        <th class="px-4 py-3 font-semibold">Désignation</th>
                        <th class="px-4 py-3 font-semibold">Unité</th>
                        <th class="px-4 py-3 text-right font-semibold">Qté</th>
                        <th class="px-4 py-3 text-right font-semibold">PU</th>
                        <th class="px-4 py-3 text-right font-semibold">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($fiche->lignes as $ligne)
                        <tr>
                            <td class="px-4 py-3">{{ $ligne->code_art }}</td>
                            <td class="px-4 py-3 font-medium">{{ $ligne->design_art }}</td>
                            <td class="px-4 py-3">{{ $ligne->unit_art }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $ligne->qute_demande }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ number_format((float) $ligne->pu_art, 0, ',', ' ') }}</td>
                            <td class="px-4 py-3 text-right font-medium tabular-nums">{{ number_format((float) $ligne->total_ligne, 0, ',', ' ') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
