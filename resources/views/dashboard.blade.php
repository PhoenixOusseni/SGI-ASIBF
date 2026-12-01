@extends('layouts.app')

@section('title', 'Accueil')
@section('kicker', 'Pilotage')
@section('heading', 'Tableau de bord')

@section('container')
    @php
        $somme = fn (array $lignes): int => array_sum(array_column($lignes, 'valeur'));
        $pic = max(array_map(fn (array $mois) => max($mois['besoins'], $mois['engagements']), $bord['mois']));
        $echelle = max($pic, 1);
        $stockTotal = array_sum(array_column($bord['stocks'], 'valeur'));
        $partStock = fn (int $valeur): float => $stockTotal > 0 ? round($valeur / $stockTotal * 100, 1) : 0;
        $partDe = fn (int $valeur, int $total): string => $total > 0 ? number_format($valeur / $total * 100, 0, ',', ' ').' %' : '0 %';
        $tons = ['#c5e4d2', '#8fceab', '#4aad78', '#1c8d54', '#147246', '#0d3d28', '#115a38', '#0a281b', '#6fbf96', '#2f6b4a'];
        $accents = ['#0d3d28', '#147246', '#1c8d54', '#0a281b', '#115a38', '#4aad78'];

        $courbe = function (array $coords): string {
            $trace = 'M '.$coords[0][0].' '.$coords[0][1];
            for ($i = 0; $i < count($coords) - 1; $i++) {
                [$x0, $y0] = $coords[$i];
                [$x1, $y1] = $coords[$i + 1];
                $milieu = ($x0 + $x1) / 2;
                $trace .= ' C '.$milieu.' '.$y0.', '.$milieu.' '.$y1.', '.$x1.' '.$y1;
            }

            return $trace;
        };

        $serie = function (string $cle) use ($bord, $echelle): array {
            $coords = [];
            foreach ($bord['mois'] as $index => $mois) {
                $coords[] = [
                    round(48 + ($index * 112), 1),
                    round(164 - ($mois[$cle] / $echelle) * 144, 1),
                ];
            }

            return $coords;
        };

        $besoinsCourbe = $serie('besoins');
        $engagementsCourbe = $serie('engagements');
        $aire = fn (array $coords): string => $courbe($coords).' L '.$coords[array_key_last($coords)][0].' 164 L '.$coords[0][0].' 164 Z';
    @endphp

    <div class="px-5 py-6 sm:px-7 sm:py-7">
        <div class="max-w-2xl">
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-moss-700">Synthèse</p>
            <h2 class="mt-2 text-[1.7rem] font-semibold tracking-tight text-ink">Ce qui est ouvert aujourd’hui.</h2>
            <p class="mt-2 text-sm leading-relaxed text-neutral-500">Les volumes sont lus sur les fiches, le stock, le parc et les marchés déjà enregistrés.</p>
        </div>

        <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($bord['indicateurs'] as $index => $indicateur)
                <a href="{{ $indicateur['href'] }}" class="group rounded-2xl border border-black/5 bg-moss-50/50 p-4 transition hover:border-moss-300 hover:bg-white hover:shadow-[0_14px_34px_rgba(6,20,14,0.06)]">
                    <span class="block h-1 w-10 rounded-full" style="background: {{ $accents[$index] }}"></span>
                    <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-neutral-400">{{ $indicateur['label'] }}</p>
                    <p class="mt-1 text-[1.65rem] font-semibold tabular-nums tracking-tight text-moss-950">{{ $indicateur['valeur'] }}</p>
                    <p class="mt-1 text-xs leading-relaxed text-neutral-500">{{ $indicateur['detail'] }}</p>
                </a>
            @endforeach
        </div>

        <div class="mt-4 grid gap-3 lg:grid-cols-5">
            <section class="rounded-2xl border border-black/5 p-5 lg:col-span-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-semibold text-moss-950">Fiches créées</h3>
                        <p class="mt-1 text-xs text-neutral-500">Six derniers mois, besoins et engagements.</p>
                    </div>
                    <div class="flex gap-3 text-[11px] font-semibold text-neutral-500">
                        <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-moss-800"></span>Besoins</span>
                        <span class="inline-flex items-center gap-1.5"><span class="inline-block w-4" style="border-top: 2px dashed #4aad78"></span>Engagements</span>
                    </div>
                </div>
                <svg viewBox="0 0 640 208" class="mt-2 h-56 w-full" role="img" aria-label="Besoins et engagements des six derniers mois">
                    <defs>
                        <linearGradient id="aire-besoins" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#0d3d28" stop-opacity="0.28"></stop>
                            <stop offset="100%" stop-color="#0d3d28" stop-opacity="0.02"></stop>
                        </linearGradient>
                        <linearGradient id="aire-engagements" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#4aad78" stop-opacity="0.35"></stop>
                            <stop offset="100%" stop-color="#4aad78" stop-opacity="0.02"></stop>
                        </linearGradient>
                    </defs>
                    @foreach ([0, 0.5, 1] as $niveau)
                        @php $y = 164 - ($niveau * 144); @endphp
                        <line x1="48" y1="{{ $y }}" x2="608" y2="{{ $y }}" stroke="#e7eeea" stroke-width="1"></line>
                        <text x="40" y="{{ $y + 4 }}" text-anchor="end" font-size="11" fill="#7d8b83">{{ $niveau === 0.5 ? (int) round($pic / 2) : (int) round($pic * $niveau) }}</text>
                    @endforeach
                    <path d="{{ $aire($besoinsCourbe) }}" fill="url(#aire-besoins)"></path>
                    <path d="{{ $aire($engagementsCourbe) }}" fill="url(#aire-engagements)"></path>
                    <path d="{{ $courbe($besoinsCourbe) }}" fill="none" stroke="#0d3d28" stroke-width="2.25" stroke-linecap="round"></path>
                    <path d="{{ $courbe($engagementsCourbe) }}" fill="none" stroke="#4aad78" stroke-width="2.25" stroke-linecap="round" stroke-dasharray="6 4"></path>
                    @foreach ($bord['mois'] as $index => $mois)
                        <circle cx="{{ $besoinsCourbe[$index][0] }}" cy="{{ $besoinsCourbe[$index][1] }}" r="3.5" fill="#ffffff" stroke="#0d3d28" stroke-width="2">
                            <title>{{ $mois['label'] }} · {{ $mois['besoins'] }} besoin{{ $mois['besoins'] > 1 ? 's' : '' }}</title>
                        </circle>
                        <circle cx="{{ $engagementsCourbe[$index][0] }}" cy="{{ $engagementsCourbe[$index][1] }}" r="3.5" fill="#ffffff" stroke="#4aad78" stroke-width="2">
                            <title>{{ $mois['label'] }} · {{ $mois['engagements'] }} engagement{{ $mois['engagements'] > 1 ? 's' : '' }}</title>
                        </circle>
                        <text x="{{ $besoinsCourbe[$index][0] }}" y="188" text-anchor="middle" font-size="12" fill="#5c6b62">{{ $mois['label'] }}</text>
                    @endforeach
                </svg>
            </section>

            <section class="rounded-2xl border border-black/5 p-5 lg:col-span-2">
                <h3 class="text-sm font-semibold text-moss-950">Valeur des stocks</h3>
                <p class="mt-1 text-xs text-neutral-500">Produits et pièces, au coût moyen.</p>
                <div class="mt-5 flex items-center gap-5">
                    <div class="relative size-36 shrink-0">
                        <div class="size-36 rounded-full shadow-[inset_0_0_0_1px_rgba(6,20,14,0.04)]" style="background: {{ $stockTotal > 0 ? 'conic-gradient(#0d3d28 0 '.$partStock((int) $bord['stocks'][0]['valeur']).'%, #8fceab '.$partStock((int) $bord['stocks'][0]['valeur']).'% 100%)' : 'conic-gradient(#e7eeea 0 100%)' }}"></div>
                        <div class="absolute inset-[1.35rem] grid place-items-center rounded-full bg-white text-center">
                            <span>
                                <span class="block text-sm font-semibold tabular-nums">{{ number_format($stockTotal, 0, ',', ' ') }}</span>
                                <span class="block text-[10px] uppercase tracking-[0.12em] text-neutral-400">francs</span>
                            </span>
                        </div>
                    </div>
                    <ul class="min-w-0 space-y-4">
                        @foreach ($bord['stocks'] as $index => $stock)
                            <li>
                                <p class="flex items-center gap-2 text-sm font-semibold text-moss-950">
                                    <span class="size-2.5 rounded-full {{ $index === 0 ? 'bg-moss-800' : 'bg-moss-300' }}"></span>
                                    {{ $stock['label'] }}
                                </p>
                                <p class="mt-1 text-sm tabular-nums text-neutral-500">{{ number_format($stock['valeur'], 0, ',', ' ') }} F · {{ number_format($partStock((int) $stock['valeur']), 0, ',', ' ') }} %</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        </div>

        <div class="mt-3 grid gap-3 lg:grid-cols-2">
            @foreach ([['Besoins', 'Répartition par étape du circuit.', $bord['besoins'], route('gifeb.index')], ['Engagements', 'Répartition par étape du circuit.', $bord['engagements'], route('gife.index')]] as [$titre, $legende, $lignes, $lien])
                @php $total = $somme($lignes); @endphp
                <section class="rounded-2xl border border-black/5 p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-semibold text-moss-950">{{ $titre }}</h3>
                            <p class="mt-1 text-xs text-neutral-500">{{ $total }} fiche{{ $total > 1 ? 's' : '' }} · {{ $legende }}</p>
                        </div>
                        <a href="{{ $lien }}" class="text-xs font-semibold text-moss-700 hover:text-moss-950">Ouvrir</a>
                    </div>
                    <div class="mt-4 flex h-3 overflow-hidden rounded-full bg-moss-50">
                        @if ($total === 0)
                            <span class="block h-full w-full bg-moss-100"></span>
                        @else
                            @foreach ($lignes as $index => $ligne)
                                @if ($ligne['valeur'] > 0)
                                    <span class="block h-full" style="width: {{ $ligne['valeur'] / $total * 100 }}%; background: {{ $tons[$index % count($tons)] }}" title="{{ $ligne['label'] }} · {{ $ligne['valeur'] }}"></span>
                                @endif
                            @endforeach
                        @endif
                    </div>
                    <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2">
                        @foreach ($lignes as $index => $ligne)
                            <li class="flex items-center justify-between gap-2 text-xs">
                                <span class="flex min-w-0 items-center gap-2 text-neutral-500">
                                    <span class="size-2 shrink-0 rounded-full" style="background: {{ $tons[$index % count($tons)] }}"></span>
                                    <span class="truncate">{{ $ligne['label'] }}</span>
                                </span>
                                <span class="shrink-0 font-semibold tabular-nums text-moss-950">{{ $ligne['valeur'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>

        @php $totalMarches = $somme($bord['marches']); @endphp
        <section class="mt-3 rounded-2xl border border-black/5 p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-sm font-semibold text-moss-950">Marchés</h3>
                    <p class="mt-1 text-xs text-neutral-500">{{ $totalMarches === 0 ? 'Aucun marché enregistré.' : $totalMarches.' marché'.($totalMarches > 1 ? 's suivis, selon leur état.' : ' suivi, selon son état.') }}</p>
                </div>
                <a href="{{ route('gesma.index', ['ecran' => 'marches']) }}" class="text-xs font-semibold text-moss-700 hover:text-moss-950">Ouvrir</a>
            </div>
            <div class="mt-4 flex h-3 overflow-hidden rounded-full bg-moss-50">
                @if ($totalMarches === 0)
                    <span class="block h-full w-full bg-moss-100"></span>
                @else
                    @foreach ($bord['marches'] as $index => $ligne)
                        @if ($ligne['valeur'] > 0)
                            <span class="block h-full" style="width: {{ $ligne['valeur'] / $totalMarches * 100 }}%; background: {{ $tons[$index % count($tons)] }}"></span>
                        @endif
                    @endforeach
                @endif
            </div>
            <ul class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($bord['marches'] as $index => $ligne)
                    <li class="rounded-xl bg-moss-50/70 px-3 py-2.5">
                        <p class="flex items-center gap-2 text-xs text-neutral-500">
                            <span class="size-2 rounded-full" style="background: {{ $tons[$index % count($tons)] }}"></span>
                            {{ $ligne['label'] }}
                        </p>
                        <p class="mt-1 text-lg font-semibold tabular-nums text-moss-950">{{ $ligne['valeur'] }} <span class="text-xs font-medium text-neutral-400">{{ $partDe($ligne['valeur'], $totalMarches) }}</span></p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4 grid gap-2 sm:grid-cols-4">
                @foreach ($bord['activite'] as $ligne)
                    <p class="flex items-baseline justify-between rounded-xl border border-black/5 px-3 py-2 text-xs">
                        <span class="text-neutral-500">{{ $ligne['label'] }}</span>
                        <span class="font-semibold tabular-nums text-moss-950">{{ $ligne['valeur'] }}</span>
                    </p>
                @endforeach
            </div>
        </section>

        <div class="mt-8">
            <h3 class="text-sm font-semibold text-moss-950">Accès aux modules</h3>
            <p class="mt-1 text-xs text-neutral-500">Les mêmes entrées que le menu, regroupées par domaine.</p>
            <div class="mt-4 space-y-5">
                @foreach ($groups as $group)
                    <section>
                        <h4 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-neutral-400">{{ $group['label'] }}</h4>
                        <div class="mt-2 grid gap-2 sm:grid-cols-2">
                            @foreach ($group['modules'] as $key)
                                @php
                                    $item = $modules[$key];
                                    $href = match ($key) {
                                        'gifeb' => route('gifeb.index'),
                                        'gife' => route('gife.index'),
                                        'gis' => route('gis.index', ['ecran' => 'produits']),
                                        'gipd' => route('gipd.index', ['ecran' => 'pieces']),
                                        'gesparc' => route('gesparc.index', ['ecran' => 'vehicules']),
                                        'gif' => route('gif.index', ['ecran' => 'unites']),
                                        'g4j' => route('g4j.index', ['ecran' => 'journaliers']),
                                        'gesma' => route('gesma.index', ['ecran' => 'marches']),
                                        'gide' => route('gide.index', ['ecran' => 'demandes']),
                                        'giom' => route('giom.index', ['ecran' => 'missions']),
                                        'gpi' => route('gpi.index', ['ecran' => 'comptes']),
                                        'gih' => route('gih.index', ['ecran' => 'produits']),
                                        'sid' => route('sid.index', ['ecran' => 'facturation']),
                                        default => route('modules.show', $key),
                                    };
                                @endphp
                                <a href="{{ $href }}" class="group flex items-center gap-3 rounded-xl border border-black/5 px-3 py-2.5 transition hover:border-moss-300 hover:bg-moss-50">
                                    <span class="grid h-8 w-14 shrink-0 place-items-center rounded-lg bg-moss-900 text-[10px] font-bold tracking-wide text-white group-hover:bg-moss-700">{{ $item['code'] }}</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-semibold text-ink">{{ $item['title'] }}</span>
                                        <span class="mt-0.5 block truncate text-xs text-neutral-500">{{ $item['summary'] }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        </div>
    </div>
@endsection
