@php
    $tone = match ($code) {
        'TRAITEE', 'VALIDEE', 'TRANSFORMEE' => 'bg-moss-800 text-white ring-moss-800',
        'DECAISSEE', 'JUSTIFIEE' => 'bg-moss-100 text-moss-900 ring-moss-300',
        'LIQUIDEE' => 'bg-ink text-white ring-ink',
        'ANNULEE' => 'bg-neutral-100 text-neutral-500 ring-black/10',
        'CHEF', 'CONTROLE', 'PRIX', 'COMPTA' => 'bg-white text-moss-900 ring-moss-300',
        default => 'bg-moss-50 text-moss-800 ring-moss-200',
    };
    $dot = str_contains($tone, 'text-white') ? 'bg-white/80' : 'bg-current';
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 {{ $tone }}">
    <span class="size-1.5 rounded-full {{ $dot }}"></span>
    {{ $label }}
</span>
