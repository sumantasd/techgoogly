@props([
    'slug' => '',
    'index' => 0,
    'title' => '',
    'eyebrow' => '',
    'tech' => '',
    'features' => [],
])

@php
    $shirtColors = ['#0B1F3A', '#F4511E', '#4F46E5', '#0284C7', '#059669', '#0B1F3A'];
    $shirt = $shirtColors[$index % count($shirtColors)];
    $accent = $index % 2 === 0 ? '#F4511E' : '#4F46E5';
    $shortTitle = \Illuminate\Support\Str::limit($title, 28);
    $uid = md5($slug . '-' . $index);
@endphp

<div class="rounded-3xl bg-white border border-[#E8ECF3] p-3 sm:p-4 shadow-xl space-y-3" aria-hidden="true">
    <div class="rounded-2xl overflow-hidden bg-gradient-to-br from-[#F5F6FC] via-[#FAF9FF] to-[#EEF2FF] border border-[#E8ECF3]">
        <svg viewBox="0 0 480 310" class="w-full h-auto block" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <filter id="subShadow-{{ $uid }}" x="-10%" y="-10%" width="120%" height="125%">
                    <feDropShadow dx="0" dy="6" stdDeviation="7" flood-color="#0B1F3A" flood-opacity="0.09"/>
                </filter>
            </defs>

            {{-- Soft Organic Backdrop --}}
            <path d="M40,255 C20,185 55,75 160,48 C275,18 405,48 445,135 C478,210 430,272 340,282 C230,295 72,290 40,255 Z" fill="#FFFFFF" opacity="0.65"/>
            <rect x="44" y="266" width="392" height="8" rx="4" fill="#CBD5E1"/>

            {{-- Desk Plant --}}
            <g transform="translate(56, 214)">
                <path d="M8,28 L28,28 L24,52 L12,52 Z" fill="#F4511E"/>
                <path d="M18,28 C10,16 4,14 6,4 C14,8 16,16 18,28 Z" fill="#10B981"/>
                <path d="M18,28 C20,12 26,4 32,2 C32,12 24,20 18,28 Z" fill="#059669"/>
            </g>

            {{-- Main Monitor / Device --}}
            <g filter="url(#subShadow-{{ $uid }})">
                <rect x="176" y="76" width="218" height="142" rx="12" fill="#0B1F3A"/>
                <rect x="185" y="85" width="200" height="124" rx="7" fill="#FFFFFF"/>
                <rect x="268" y="218" width="34" height="20" fill="#94A3B8"/>
                <rect x="245" y="236" width="80" height="7" rx="3.5" fill="#64748B"/>

                {{-- Screen Header --}}
                <rect x="195" y="95" width="180" height="20" rx="5" fill="#F5F6FC"/>
                <circle cx="207" cy="105" r="4" fill="{{ $accent }}"/>
                <text x="218" y="108" fill="#0B1F3A" font-size="8.5" font-weight="bold" font-family="sans-serif">{{ $shortTitle }}</text>

                {{-- Service-Specific Vector Graphics Inside Screen --}}
                @if($index % 3 === 0)
                    <path d="M204,186 L240,166 L276,174 L314,142 L364,126" stroke="{{ $accent }}" stroke-width="3.5" fill="none" stroke-linecap="round"/>
                    <circle cx="314" cy="142" r="4.5" fill="#0B1F3A"/>
                    <circle cx="364" cy="126" r="5" fill="#10B981"/>
                    <rect x="204" y="190" width="160" height="10" rx="4" fill="#F5F6FC"/>
                @elseif($index % 3 === 1)
                    <rect x="202" y="124" width="52" height="74" rx="6" fill="#F5F6FC" stroke="#E8ECF3"/>
                    <rect x="260" y="124" width="52" height="74" rx="6" fill="#FFF7ED" stroke="#FDBA74"/>
                    <rect x="318" y="124" width="52" height="74" rx="6" fill="#ECFDF5" stroke="#6EE7B7"/>
                    <rect x="210" y="134" width="36" height="12" rx="3" fill="#0B1F3A"/>
                    <rect x="268" y="134" width="36" height="12" rx="3" fill="#F4511E"/>
                    <rect x="326" y="134" width="36" height="12" rx="3" fill="#10B981"/>
                @else
                    <circle cx="242" cy="160" r="28" stroke="#E2E8F0" stroke-width="8" fill="none"/>
                    <circle cx="242" cy="160" r="28" stroke="{{ $accent }}" stroke-width="8" stroke-dasharray="140 176" stroke-linecap="round" fill="none"/>
                    <text x="242" y="164" text-anchor="middle" fill="#0B1F3A" font-size="11" font-weight="bold">98%</text>
                    <rect x="284" y="134" width="84" height="18" rx="4" fill="#0B1F3A"/>
                    <rect x="284" y="158" width="84" height="18" rx="4" fill="#F5F6FC"/>
                    <rect x="284" y="182" width="62" height="14" rx="4" fill="#10B981"/>
                @endif
            </g>

            {{-- Human Specialist Character Seated at Desk --}}
            <g transform="{{ $index % 2 === 0 ? 'translate(98, 108)' : 'translate(342, 108)' }}">
                <path d="M24,112 L16,158 L30,158 L38,116 Z" fill="#0B1F3A"/>
                <path d="M42,116 L50,158 L64,158 L56,112 Z" fill="#0B1F3A"/>
                <path d="M18,58 C18,46 62,46 62,58 L68,114 L12,114 Z" fill="{{ $shirt }}"/>
                <path d="{{ $index % 2 === 0 ? 'M56,68 L88,82 L84,90 L52,78 Z' : 'M22,68 L-10,82 L-6,90 L26,78 Z' }}" fill="#FDBA74"/>
                <circle cx="40" cy="30" r="17" fill="#FDBA74"/>
                <path d="M22,28 C23,12 57,12 58,28 C52,20 28,20 22,28 Z" fill="#0B1F3A"/>
                <circle cx="34" cy="31" r="1.8" fill="#0B1F3A"/><circle cx="45" cy="31" r="1.8" fill="#0B1F3A"/>
            </g>

            {{-- Floating Badge --}}
            <g filter="url(#subShadow-{{ $uid }})">
                <rect x="{{ $index % 2 === 0 ? '58' : '318' }}" y="34" width="112" height="36" rx="10" fill="#FFFFFF" stroke="#E8ECF3"/>
                <circle cx="{{ $index % 2 === 0 ? '76' : '336' }}" cy="52" r="7" fill="{{ $accent }}"/>
                <text x="{{ $index % 2 === 0 ? '90' : '350' }}" y="55" fill="#0B1F3A" font-size="9" font-weight="bold" font-family="sans-serif">
                    {{ $eyebrow ?: 'SPEC ' . str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) }}
                </text>
            </g>
        </svg>
    </div>

    @if(!empty($features) || $tech)
        <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] px-4 py-3 flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach(array_slice((array) $features, 0, 2) as $f)
                    <span class="px-2.5 py-0.5 rounded-full bg-white border border-[#E8ECF3] text-[10px] font-bold text-[#0B1F3A]">
                        {{ \Illuminate\Support\Str::limit($f, 28) }}
                    </span>
                @endforeach
            </div>
            @if($tech)
                <span class="text-[10px] font-mono font-bold text-[#F4511E]">{{ \Illuminate\Support\Str::limit($tech, 32) }}</span>
            @endif
        </div>
    @endif
</div>
