@extends('layouts.app')

@section('title', $compte->exists ? 'Modifier le compte' : 'Nouveau compte')
@section('kicker', 'Paramétrage')
@section('heading', 'Utilisateurs')

@section('container')
    <form method="POST" action="{{ $compte->exists ? route('utilisateurs.update', $compte) : route('utilisateurs.store') }}" class="px-6 py-7 sm:px-8">
        @csrf
        @if ($compte->exists) @method('PUT') @endif
        <div class="flex flex-col gap-4 border-b border-black/5 pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <x-btn :href="route('utilisateurs.index')" icon="arrow-left" variant="ghost">Retour à la liste</x-btn>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight">{{ $compte->exists ? 'Modifier le compte' : 'Nouveau compte' }}</h2>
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
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-medium">Nom
                    <input name="name" value="{{ old('name', $compte->name) }}" class="field" required maxlength="255">
                </label>
                <label class="block text-sm font-medium">E-mail
                    <input type="email" name="email" value="{{ old('email', $compte->email) }}" class="field" required maxlength="255">
                </label>
                <label class="block text-sm font-medium">Mot de passe
                    <input type="password" name="password" class="field" @unless($compte->exists) required @endunless autocomplete="new-password">
                    @if ($compte->exists)
                        <span class="mt-1 block text-xs font-normal text-neutral-500">Laisser vide pour conserver le mot de passe actuel.</span>
                    @endif
                </label>
                <label class="block text-sm font-medium">Confirmation
                    <input type="password" name="password_confirmation" class="field" @unless($compte->exists) required @endunless autocomplete="new-password">
                </label>
            </div>
            <div class="mt-5 flex flex-col gap-3 text-sm">
                <label class="flex items-center gap-2">
                    <input type="hidden" name="is_admin" value="0">
                    <input type="checkbox" name="is_admin" value="1" class="size-4" @checked((string) old('is_admin', $compte->is_admin ? '1' : '0') === '1')>
                    Administrateur du paramétrage
                </label>
                <label class="flex items-center gap-2">
                    <input type="hidden" name="actif" value="0">
                    <input type="checkbox" name="actif" value="1" class="size-4" @checked((string) old('actif', ($compte->exists ? $compte->actif : true) ? '1' : '0') === '1')>
                    Compte actif
                </label>
            </div>
        </section>
    </form>
@endsection
