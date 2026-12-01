@php
    $brut = $colonne['calcul'] ?? false
        ? (float) ($enregistrement->qute_xts ?? 0) * (float) ($enregistrement->cmup_xts ?? 0)
        : ($enregistrement->{$colonne['name']} ?? null);
    if ($brut instanceof \DateTimeInterface) {
        $texte = $brut->format('d/m/Y');
    } elseif (! empty($colonne['date']) && is_string($brut) && preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $brut, $date)) {
        $texte = $date[3].'/'.$date[2].'/'.$date[1];
    } elseif (isset($colonne['nombre']) && is_numeric($brut)) {
        $texte = number_format((float) $brut, (int) $colonne['nombre'], ',', ' ');
    } else {
        $texte = ($brut === null || $brut === '') ? '—' : $brut;
    }
@endphp
{{ $texte }}
