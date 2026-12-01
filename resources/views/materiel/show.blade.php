@extends('layouts.app')

@section('title', $ecran['label'])
@section('kicker', $identite['code'])
@section('heading', $ecran['label'])

@section('container')
    <div class="px-6 py-7 sm:px-8">
        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <x-btn :href="route($identite['route'].'.index', $ecranCle)" icon="arrow-left" variant="ghost">Retour à la liste</x-btn>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight">
                    {{ isset($ecran['numero']) ? ($enregistrement->{$ecran['numero']['colonne']} ?: $ecran['label']) : $ecran['label'] }}
                </h2>
            </div>
            @if (empty($ecran['lecture']))
                <div class="flex flex-wrap gap-2">
                    <x-btn :href="route($identite['route'].'.edit', [$ecranCle, $enregistrement])" icon="pencil" variant="soft">Modifier</x-btn>
                    <form method="POST" action="{{ route($identite['route'].'.destroy', [$ecranCle, $enregistrement]) }}" onsubmit="return confirm('Supprimer cet enregistrement ?')">
                        @csrf @method('DELETE')
                        <x-btn icon="trash" variant="danger">Supprimer</x-btn>
                    </form>
                </div>
            @endif
        </div>
        <div class="mt-5">@include('materiel.nav')</div>
        <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
            @foreach ($ecran['champs'] as $champ)
                <div class="rounded-[5px] border border-[#dee2e6] bg-white px-4 py-3 {{ ($champ['type'] ?? '') === 'textarea' ? 'sm:col-span-2' : '' }}">
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-neutral-400">{{ $champ['label'] }}</dt>
                    <dd class="mt-1 font-semibold">@include('materiel._valeur', ['colonne' => $champ])</dd>
                </div>
            @endforeach
            @if ($ecran['champs'] === [])
                @foreach ($ecran['colonnes'] as $colonne)
                    <div class="rounded-[5px] border border-[#dee2e6] bg-white px-4 py-3">
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-neutral-400">{{ $colonne['label'] }}</dt>
                        <dd class="mt-1 font-semibold">@include('materiel._valeur')</dd>
                    </div>
                @endforeach
            @endif
        </dl>
        @if (isset($ecran['lignes']))
            <div class="mt-6 overflow-x-auto rounded-[5px] border border-[#dee2e6]">
                <table class="data-table text-left text-sm">
                    <thead>
                        <tr>
                            @foreach ($ecran['lignes']['champs'] as $champ)
                                <th>{{ $champ['label'] }}</th>
                            @endforeach
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lignes as $ligne)
                            <tr>
                                @foreach ($ecran['lignes']['champs'] as $champ)
                                    <td>{{ $ligne->{$champ['name']} }}</td>
                                @endforeach
                                <td class="text-right tabular-nums">{{ number_format((float) $ligne->{$ecran['lignes']['qte']} * (float) ($ligne->{$ecran['lignes']['pu']} ?? 0), 0, ',', ' ') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
