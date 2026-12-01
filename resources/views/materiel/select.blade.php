<select name="{{ $nom }}" class="{{ $classe }}" @required(!empty($champ['required'])) @if(!empty($champ['ajax'])) data-source="{{ $champ['ajax'] }}" @endif>
    <option value="">Choisir</option>
    @if (! empty($champ['ajax']))
        @if ($valeur !== null && $valeur !== '')
            <option value="{{ $valeur }}" selected>{{ \App\Support\Referentiel::etiquette($champ['ajax'], (string) $valeur) }}</option>
        @endif
    @else
        @foreach ($champ['options'] ?? [] as $optionValeur => $libelle)
            <option value="{{ $optionValeur }}" @selected((string) $valeur === (string) $optionValeur)>{{ $libelle }}</option>
        @endforeach
    @endif
</select>
