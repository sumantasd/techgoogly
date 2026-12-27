@props([
    'label',
    'value',
    'hint' => null,
    'tone' => 'navy', // navy | orange | emerald | amber | rose | sky
])

@php
    $tones = [
        'navy' => ['bg' => 'bg-[#F5F6FC]', 'text' => 'text-[#0B1F3A]', 'val' => 'text-[#0B1F3A]'],
        'orange' => ['bg' => 'bg-orange-50', 'text' => 'text-[#F4511E]', 'val' => 'text-[#F4511E]'],
        'emerald' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'val' => 'text-emerald-700'],
        'amber' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'val' => 'text-amber-700'],
        'rose' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'val' => 'text-rose-700'],
        'sky' => ['bg' => 'bg-sky-50', 'text' => 'text-sky-700', 'val' => 'text-[#0B1F3A]'],
    ];
    $t = $tones[$tone] ?? $tones['navy'];
@endphp

<div class="min-w-0 bg-white rounded-2xl border border-[#E8ECF3] p-4 sm:p-5 shadow-xs flex flex-col justify-between gap-2">
    <div class="flex items-center justify-between gap-2">
        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ $label }}</span>
        @if(isset($icon))
            <span class="w-8 h-8 rounded-xl {{ $t['bg'] }} {{ $t['text'] }} flex items-center justify-center shrink-0">
                {{ $icon }}
            </span>
        @endif
    </div>
    <div class="text-xl sm:text-2xl font-extrabold {{ $t['val'] }} truncate">{{ $value }}</div>
    @if($hint)
        <div class="text-[11px] text-slate-400 truncate">{{ $hint }}</div>
    @endif
</div>
