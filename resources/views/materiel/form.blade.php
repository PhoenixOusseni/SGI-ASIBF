@extends('layouts.app')

@section('title', $enregistrement->exists ? 'Modifier' : 'Nouveau')
@section('kicker', $identite['code'])
@section('heading', $ecran['label'])

@section('container')
    <form method="POST" action="{{ $enregistrement->exists ? route($identite['route'].'.update', [$ecranCle, $enregistrement]) : route($identite['route'].'.store', $ecranCle) }}" class="px-6 py-7 sm:px-8">
        @csrf
        @if ($enregistrement->exists) @method('PUT') @endif
        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <x-btn :href="route($identite['route'].'.index', $ecranCle)" icon="arrow-left" variant="ghost">Retour à la liste</x-btn>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight">{{ $enregistrement->exists ? 'Modifier' : 'Nouveau' }} · {{ $ecran['label'] }}</h2>
            </div>
            <x-btn icon="save" variant="primary">Enregistrer</x-btn>
        </div>
        <div class="mt-5">@include('materiel.nav')</div>
        @if ($errors->any())
            <div class="mt-4 rounded-[5px] border border-[#dee2e6] bg-neutral-100 px-4 py-3 text-sm">
                @foreach ($errors->all() as $erreur)<p>{{ $erreur }}</p>@endforeach
            </div>
        @endif
        <section class="mt-6 rounded-[5px] border border-[#dee2e6] bg-white p-5">
            @include('materiel.champs')
        </section>
    </form>
@endsection
