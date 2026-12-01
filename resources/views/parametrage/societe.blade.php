@extends('layouts.app')

@section('title', 'Société')
@section('kicker', 'Paramétrage')
@section('heading', 'Société')

@section('container')
    <form method="POST" action="{{ route('parametres.update') }}" class="px-6 py-7 sm:px-8">
        @csrf
        @method('PUT')
        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-moss-700">Paramétrage</p>
                <h2 class="mt-1 text-2xl font-semibold tracking-tight">Informations de la société</h2>
                <p class="mt-2 max-w-2xl text-sm text-neutral-500">Ces informations sortent en tête et en pied des états d’impression. L’exercice est proposé à la création d’un engagement.</p>
            </div>
            <x-btn icon="save" variant="primary">Enregistrer</x-btn>
        </div>
        <div class="mt-5">@include('parametrage.nav')</div>
        @if ($errors->any())
            <div class="mt-4 rounded-[5px] border border-[#dee2e6] bg-neutral-100 px-4 py-3 text-sm">
                @foreach ($errors->all() as $erreur)<p>{{ $erreur }}</p>@endforeach
            </div>
        @endif

        <section class="mt-6 rounded-[5px] border border-[#dee2e6] bg-white p-5">
            <h3 class="text-sm font-semibold text-moss-950">Identité</h3>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-medium">Raison sociale
                    <input name="raison_sociale" value="{{ old('raison_sociale', $parametre->raison_sociale) }}" class="field" required maxlength="120">
                </label>
                <label class="block text-sm font-medium">Sigle
                    <input name="sigle" value="{{ old('sigle', $parametre->sigle) }}" class="field" maxlength="30">
                </label>
                <label class="block text-sm font-medium sm:col-span-2">Adresse
                    <input name="adresse" value="{{ old('adresse', $parametre->adresse) }}" class="field" maxlength="180">
                </label>
                <label class="block text-sm font-medium">Boîte postale
                    <input name="bp" value="{{ old('bp', $parametre->bp) }}" class="field" maxlength="40">
                </label>
                <label class="block text-sm font-medium">Ville
                    <input name="ville" value="{{ old('ville', $parametre->ville) }}" class="field" maxlength="80">
                </label>
                <label class="block text-sm font-medium">Pays
                    <input name="pays" value="{{ old('pays', $parametre->pays) }}" class="field" maxlength="80">
                </label>
                <label class="block text-sm font-medium">Téléphone
                    <input name="telephone" value="{{ old('telephone', $parametre->telephone) }}" class="field" maxlength="40">
                </label>
                <label class="block text-sm font-medium">E-mail
                    <input type="email" name="email" value="{{ old('email', $parametre->email) }}" class="field" maxlength="120">
                </label>
                <label class="block text-sm font-medium">Site
                    <input name="site" value="{{ old('site', $parametre->site) }}" class="field" maxlength="120">
                </label>
            </div>
        </section>

        <section class="mt-4 rounded-[5px] border border-[#dee2e6] bg-white p-5">
            <h3 class="text-sm font-semibold text-moss-950">Mentions légales et impression</h3>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-medium">IFU
                    <input name="ifu" value="{{ old('ifu', $parametre->ifu) }}" class="field" maxlength="30">
                </label>
                <label class="block text-sm font-medium">RCCM
                    <input name="rccm" value="{{ old('rccm', $parametre->rccm) }}" class="field" maxlength="40">
                </label>
                <label class="block text-sm font-medium">Capital
                    <input name="capital" value="{{ old('capital', $parametre->capital) }}" class="field" maxlength="80">
                </label>
                <label class="block text-sm font-medium">Devise
                    <input name="devise" value="{{ old('devise', $parametre->devise) }}" class="field" required maxlength="20">
                </label>
                <label class="block text-sm font-medium">Exercice
                    <input name="exercice" value="{{ old('exercice', $parametre->exercice) }}" class="field" required inputmode="numeric" maxlength="4" pattern="[0-9]{4}">
                </label>
                <label class="block text-sm font-medium">Mention de pied de page
                    <input name="mention" value="{{ old('mention', $parametre->mention) }}" class="field" maxlength="180">
                </label>
            </div>
            @php
                $apercu = $parametre->replicate();
                $saisie = collect(old())->only($apercu->getFillable())->all();
                if ($saisie !== []) {
                    $apercu->fill($saisie);
                }
            @endphp
            <div class="mt-5 rounded-[5px] bg-moss-50 px-4 py-3 text-sm">
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-moss-700">Aperçu de l’état</p>
                <p class="mt-2 font-semibold">{{ $apercu->entete() }}</p>
                @if ($apercu->coordonnees() !== '')
                    <p class="mt-1 text-neutral-500">{{ $apercu->coordonnees() }}</p>
                @endif
                <p class="mt-2 text-neutral-500">Montant · {{ $apercu->devise }} · Exercice {{ $apercu->annee() }}</p>
                <p class="mt-1 text-xs text-neutral-400">Imprimé le {{ now()->format('d/m/Y à H:i') }} · {{ $apercu->pied() }}</p>
                @if ($apercu->legales() !== '')
                    <p class="mt-1 text-xs text-neutral-400">{{ $apercu->legales() }}</p>
                @endif
            </div>
        </section>
    </form>
@endsection
