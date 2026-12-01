@php
    $lire = function ($nom) use ($enregistrement) {
        $valeur = old($nom, $enregistrement->{$nom} ?? null);
        if ($valeur instanceof \DateTimeInterface) {
            return $valeur->format('Y-m-d');
        }
        if (is_string($valeur) && preg_match('/^\d{4}-\d{2}-\d{2}/', $valeur)) {
            return substr($valeur, 0, 10);
        }

        return $valeur;
    };
@endphp
<div class="mt-6 grid gap-4 sm:grid-cols-2">
    @foreach ($ecran['champs'] as $champ)
        <label class="block text-sm font-semibold {{ ($champ['type'] ?? '') === 'textarea' ? 'sm:col-span-2' : '' }}">
            {{ $champ['label'] }}
            @if (($champ['type'] ?? 'text') === 'textarea')
                <textarea name="{{ $champ['name'] }}" rows="3" class="field font-normal" @if(!empty($champ['max'])) maxlength="{{ $champ['max'] }}" @endif @required(!empty($champ['required']))>{{ $lire($champ['name']) }}</textarea>
            @elseif (($champ['type'] ?? '') === 'select')
                @include('materiel.select', ['nom' => $champ['name'], 'valeur' => $lire($champ['name']), 'classe' => 'field font-normal'])
            @else
                <input type="{{ ($champ['type'] ?? 'text') === 'number' ? 'number' : (($champ['type'] ?? '') === 'date' ? 'date' : 'text') }}" name="{{ $champ['name'] }}" value="{{ $lire($champ['name']) }}" class="field font-normal" @if(!empty($champ['max'])) maxlength="{{ $champ['max'] }}" @endif @if(($champ['type'] ?? '') === 'number') step="0.001" @endif @required(!empty($champ['required']))>
            @endif
        </label>
    @endforeach
</div>
