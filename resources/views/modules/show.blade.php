@extends('layouts.app')

@section('title', $screen['title'] ?? $module['title'])
@section('kicker', $module['code'])
@section('heading', $screen['title'] ?? $module['title'])

@section('container')
    <div class="px-6 py-7 sm:px-8 sm:py-8">
        <div class="flex flex-col gap-4 border-b border-black/5 pb-6 sm:flex-row sm:items-start sm:justify-between">
            <div class="max-w-2xl">
                <a href="{{ $screen ? route('modules.show', $moduleKey) : route('accueil') }}" class="text-xs font-semibold uppercase tracking-[0.16em] text-moss-700">
                    {{ $screen ? $module['code'].' · retour au module' : 'Retour à l’accueil' }}
                </a>
                <h2 class="mt-2 text-3xl font-semibold tracking-tight">{{ $screen['title'] ?? $module['title'] }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-neutral-500">{{ $screen['summary'] ?? $module['summary'] }}</p>
            </div>
            <span class="inline-flex w-fit rounded-full bg-moss-900 px-3 py-1.5 text-xs font-bold tracking-[0.14em] text-white">{{ $module['code'] }}</span>
        </div>

        @if ($screen && $screen['slug'] === 'affectations')
            <div class="mt-7 grid gap-4 xl:grid-cols-[1.2fr_0.8fr]">
                <div class="space-y-4">
                    @foreach ([
                        'Sections' => ['Référence', 'Nom de la section'],
                        'Sous-sections' => ['Référence', 'Nom de la sous-section'],
                        'Affectations' => ['Matricule', 'Nom et prénoms', 'Début', 'Fin'],
                    ] as $block => $columns)
                        <section class="overflow-hidden rounded-2xl border border-black/10">
                            <header class="bg-moss-900 px-4 py-2.5 text-sm font-semibold text-white">{{ $block }}</header>
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[32rem] text-left text-sm">
                                    <thead class="bg-moss-50 text-xs uppercase tracking-wide text-moss-800">
                                        <tr>
                                            @foreach ($columns as $column)
                                                <th class="px-4 py-3 font-semibold">{{ $column }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="{{ count($columns) }}" class="px-4 py-8 text-center text-neutral-400">Aucune ligne pour le moment.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    @endforeach
                </div>
                <aside class="h-fit rounded-2xl border border-black/10 bg-moss-50 p-5">
                    <p class="text-sm font-semibold">Saisie des sections</p>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-500">
                        Cet écran reprend la saisie des affectations d’agents à une sous-section : liste des sections, sous-sections, puis le rattachement avec les dates.
                    </p>
                    <div class="mt-5 grid gap-2">
                        @foreach (['Ajouter', 'Enregistrer', 'Imprimer la liste', 'Supprimer'] as $action)
                            <span class="rounded-xl border border-black/10 bg-white px-3 py-2.5 text-center text-sm font-semibold text-ink">{{ $action }}</span>
                        @endforeach
                    </div>
                </aside>
            </div>
        @elseif ($module['screens'] === [] || $screen)
            <div class="mt-8 rounded-2xl border border-dashed border-moss-300 bg-moss-50 px-6 py-10">
                <p class="text-sm font-semibold text-moss-900">Espace de travail</p>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-neutral-500">
                    La coque de {{ $module['code'] }} est en place. Les formulaires de saisie de cet écran seront branchés sur les tables déjà migrées.
                </p>
            </div>
        @else
            <div class="mt-7 grid gap-3 sm:grid-cols-2">
                @foreach ($module['screens'] as $item)
                    <a href="{{ route('modules.show', [$moduleKey, $item['slug']]) }}" class="rounded-2xl border border-black/10 p-5 transition hover:border-moss-500 hover:bg-moss-50">
                        <p class="font-semibold">{{ $item['title'] }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-neutral-500">{{ $item['summary'] }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
