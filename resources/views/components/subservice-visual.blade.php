@props([
    'img' => '',
    'alt' => '',
    'eyebrow' => '',
    'title' => '',
    'tech' => '',
    'features' => [],
    'cleanPhoto' => false,
])

@if($cleanPhoto && $img)
    <div class="rounded-3xl bg-white border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-xl">
        <div class="rounded-2xl overflow-hidden bg-[#F5F6FC] aspect-[3/2]">
            <img src="{{ $img }}"
                 alt="{{ $alt ?: $title }}"
                 width="1400"
                 height="933"
                 loading="lazy"
                 class="w-full h-full object-cover object-center">
        </div>
    </div>
@else
<div class="rounded-3xl bg-white border border-[#E8ECF3] p-3 sm:p-4 shadow-xl space-y-3">
    <div class="relative rounded-2xl overflow-hidden bg-[#F5F6FC] {{ $img ? 'aspect-[64/47]' : 'aspect-[16/10]' }}">
        @if($img)
            <img src="{{ $img }}"
                 alt="{{ $alt ?: $title }}"
                 loading="lazy"
                 class="w-full h-full object-cover">
        @else
            <div class="w-full h-full bg-gradient-to-br from-[#F5F6FC] via-white to-[#EEF2FF] flex items-center justify-center pb-12">
                <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#E8ECF3] text-[11px] font-extrabold uppercase tracking-wider text-[#0B1F3A]/70 shadow-xs">
                    Dedicated Visual Pending
                </span>
            </div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-[#0B1F3A]/85 via-[#0B1F3A]/15 to-transparent flex items-end p-4 sm:p-5">
            <div class="w-full flex items-end justify-between gap-3">
                <div class="text-white space-y-0.5 min-w-0">
                    @if($eyebrow)
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#FF8A65] truncate">{{ $eyebrow }}</div>
                    @endif
                    <div class="text-sm sm:text-base font-extrabold leading-snug truncate">{{ $title }}</div>
                </div>
                <span class="shrink-0 px-2.5 py-1 rounded-full bg-[#F4511E] text-white text-[10px] font-bold uppercase tracking-wider">
                    Verified Spec
                </span>
            </div>
        </div>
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
@endif
