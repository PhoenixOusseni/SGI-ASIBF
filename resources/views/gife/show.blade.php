@extends('layouts.app')

@section('title', $fiche->num_fich)
@section('kicker', 'GIFE')
@section('heading', $fiche->num_fich)

@section('container')
    @php
        $circuit = ['SAISIE' => 'Saisie', 'CHEF' => 'Chef', 'CONTROLE' => 'Contrôle', 'PRIX' => 'Prix', 'COMPTA' => 'Compta', 'VALIDEE' => 'Validée', 'DECAISSEE' => 'Décaissée', 'JUSTIFIEE' => 'Justifiée', 'LIQUIDEE' => 'Liquidée'];
        $ordre = array_keys($circuit);
        $indexCourant = array_search($fiche->etat_fiche, $ordre, true);
        $retour = match ($fiche->etat_fiche) {
            'CHEF' => 'approbation-section',
            'CONTROLE' => 'validation-controle',
            'PRIX' => 'controle-prix',
            'COMPTA' => 'approbation-compta',
            default => 'consultation',
        };
        $action = match ($fiche->etat_fiche) {
            'SAISIE' => ['transmettre', 'Transmettre au chef', 'send'],
            'CHEF' => ['approuver-chef', 'Approuver', 'check'],
            'CONTROLE' => ['valider-controle', 'Valider le contrôle', 'check'],
            'PRIX' => ['valider-prix', 'Valider les prix', 'check'],
            'COMPTA' => ['valider-compta', 'Valider la comptabilité', 'check'],
            'VALIDEE' => ['decaisser', 'Décaisser', 'cash'],
            'DECAISSEE' => ['justifier', 'Justifier', 'clipboard'],
            'JUSTIFIEE' => ['liquider', 'Liquider', 'flag'],
            default => null,
        };
    @endphp
    <div class="px-6 py-7 sm:px-8">
        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <x-btn :href="route('gife.index', ['etape' => $retour])" icon="arrow-left" variant="ghost">Retour à la liste</x-btn>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight">{{ $fiche->num_fich }}</h2>
                <p class="mt-2 flex flex-wrap items-center gap-2 text-sm text-neutral-500">
                    <span>{{ $fiche->date_fich?->format('d/m/Y') }}</span>
                    @include('partials.etat', ['code' => $fiche->etat_fiche, 'label' => $etats[$fiche->etat_fiche] ?? $fiche->etat_fiche])
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-btn :href="route('gife.print', $fiche)" icon="printer" variant="ghost">Imprimer</x-btn>
                @if ($fiche->etat_fiche === 'SAISIE')
                    <x-btn :href="route('gife.edit', $fiche)" icon="pencil" variant="soft">Modifier</x-btn>
                    <form method="POST" action="{{ route('gife.destroy', $fiche) }}" onsubmit="return confirm('Supprimer cette fiche ?')">@csrf @method('DELETE')<x-btn icon="trash" variant="danger">Supprimer</x-btn></form>
                @endif
                @if ($action)
                    <form method="POST" action="{{ route('gife.transition', $fiche) }}">@csrf<input type="hidden" name="action" value="{{ $action[0] }}"><x-btn :icon="$action[2]" variant="primary">{{ $action[1] }}</x-btn></form>
                @endif
                @if (! in_array($fiche->etat_fiche, ['DECAISSEE', 'JUSTIFIEE', 'LIQUIDEE', 'ANNULEE'], true))
                    <form method="POST" action="{{ route('gife.transition', $fiche) }}" onsubmit="return confirm('Annuler cette fiche ?')">@csrf<input type="hidden" name="action" value="annuler"><x-btn icon="ban" variant="danger">Annuler</x-btn></form>
                @endif
            </div>
        </div>

        <ol class="mt-5 flex flex-wrap gap-2">
            @foreach ($circuit as $code => $label)
                @php $fait = $indexCourant !== false && array_search($code, $ordre, true) < $indexCourant; @endphp
                <li class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold {{ $fiche->etat_fiche === $code ? 'bg-moss-900 text-white' : ($fait ? 'bg-moss-100 text-moss-800' : 'bg-moss-50 text-moss-700/70') }}">
                    @if ($fait)<x-icon name="check" class="size-3.5" />@endif
                    {{ $label }}
                </li>
            @endforeach
        </ol>

        <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
            @foreach ([
                ['Initiateur', $fiche->init_fich.' · '.$fiche->matriinit_fich.' · '.$fiche->sectioninit_fich],
                ['Demandeur', $fiche->dem_fich.' · '.$fiche->matridem_fich.' · '.$fiche->sectiondem_fich],
                ['Destination', trim($fiche->type_destination.(($fiche->destination_fich && $fiche->destination_fich !== $fiche->type_destination) ? ' · '.$fiche->destination_fich : ''))],
                ['Montant', number_format((float) $fiche->montant_fich, 0, ',', ' ')],
            ] as [$libelle, $valeur])
                <div class="rounded-2xl bg-moss-50 px-4 py-3">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-neutral-400">{{ $libelle }}</dt>
                    <dd class="mt-1 font-semibold">{{ $valeur }}</dd>
                </div>
            @endforeach
            @if ($fiche->besoin)
                <div class="rounded-2xl bg-moss-50 px-4 py-3 sm:col-span-2">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-neutral-400">Fiche de besoins d’origine</dt>
                    <dd class="mt-1"><a class="font-semibold text-moss-800 underline decoration-moss-300 underline-offset-2" href="{{ route('gifeb.show', $fiche->besoin) }}">{{ $fiche->besoin->code_fiche }}</a></dd>
                </div>
            @endif
            @if ($fiche->descripti_fich)
                <div class="rounded-2xl bg-moss-50 px-4 py-3 sm:col-span-2"><dt class="text-[11px] font-semibold uppercase tracking-wide text-neutral-400">Description</dt><dd class="mt-1">{{ $fiche->descripti_fich }}</dd></div>
            @endif
            @if ($fiche->observation)
                <div class="rounded-2xl bg-moss-50 px-4 py-3 sm:col-span-2"><dt class="text-[11px] font-semibold uppercase tracking-wide text-neutral-400">Observation</dt><dd class="mt-1">{{ $fiche->observation }}</dd></div>
            @endif
        </dl>

        <div class="mt-6 overflow-x-auto rounded-[5px] border border-[#dee2e6]">
            <table class="data-table min-w-[40rem] text-left text-sm">
                <thead>
                    <tr>
                        <th class="px-4 py-3">Désignation</th>
                        <th class="px-4 py-3">Unité</th>
                        <th class="px-4 py-3 text-right">Qté</th>
                        <th class="px-4 py-3 text-right">PU</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($fiche->lignes as $ligne)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $ligne->designdet_fich }}</td>
                            <td class="px-4 py-3">{{ $ligne->unitdet_fich }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $ligne->qutedet_fich }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ number_format((float) $ligne->pudet_fich, 0, ',', ' ') }}</td>
                            <td class="px-4 py-3 text-right font-medium tabular-nums">{{ number_format((float) $ligne->qutedet_fich * (float) $ligne->pudet_fich, 0, ',', ' ') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
