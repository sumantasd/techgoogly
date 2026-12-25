@props([
    'eyebrow' => 'OUR WORK',
    'title' => '',
    'highlight' => '',
    'subtitle' => '',
    'breadcrumbs' => [],
    'primaryText' => null,
    'primaryUrl' => null,
    'secondaryText' => null,
    'secondaryUrl' => null,
    'image' => '',
    'imageAlt' => 'Tech Googly digital engineering showcase',
    'focalClass' => 'object-center',
    'badgeLabel' => null,
    'badgeTitle' => null,
])

@php
    $resolvedImage = $image;
    if ($resolvedImage && !\Illuminate\Support\Str::startsWith($resolvedImage, ['http://', 'https://', '/'])) {
        $resolvedImage = asset('storage/' . ltrim($resolvedImage, '/'));
    }
@endphp

<section class="relative bg-gradient-to-b from-[#F5F7FF] via-[#F9FAFF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-slate-200/70 overflow-hidden">
    <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/5 blur-3xl" aria-hidden="true"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

            <div class="lg:col-span-6 space-y-6">
                @if(!empty($breadcrumbs))
                    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-500">
                        <a href="{{ route('home') }}" class="hover:text-[#F4511E] transition-colors">Home</a>
                        @foreach($breadcrumbs as $crumb)
                            <span class="text-slate-300" aria-hidden="true">/</span>
                            @if(!empty($crumb['url']))
                                <a href="{{ $crumb['url'] }}" class="hover:text-[#F4511E] transition-colors">{{ $crumb['label'] }}</a>
                            @else
                                <span class="text-[#0B1D3A] font-bold">{{ $crumb['label'] }}</span>
                            @endif
                        @endforeach
                    </nav>
                @endif

                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                    <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1D3A]">
                        {{ $eyebrow }}
                    </span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-[#0B1D3A] tracking-tight leading-[1.14]">
                    {{ $title }}@if($highlight) <span class="text-[#F4511E]">{{ $highlight }}</span>@endif
                </h1>

                @if($subtitle)
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                        {{ $subtitle }}
                    </p>
                @endif

                @if($primaryText || $secondaryText)
                    <div class="flex flex-wrap items-center gap-3.5 pt-2">
                        @if($primaryText && $primaryUrl)
                            <a href="{{ $primaryUrl }}"
                               class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                                <span>{{ $primaryText }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                        @if($secondaryText && $secondaryUrl)
                            <a href="{{ $secondaryUrl }}"
                               class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1D3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                                <span>{{ $secondaryText }}</span>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <div class="lg:col-span-6">
                <div class="relative rounded-3xl overflow-hidden border border-slate-200/90 shadow-2xl bg-white p-2.5">
                    <div class="relative rounded-2xl overflow-hidden aspect-[16/10] bg-slate-900">
                        @if($resolvedImage)
                            <img src="{{ $resolvedImage }}"
                                 alt="{{ $imageAlt }}"
                                 class="w-full h-full object-cover {{ $focalClass ?: 'object-center' }}">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B1D3A]/80 via-[#0B1D3A]/15 to-transparent"></div>
                        @if($badgeLabel || $badgeTitle)
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                @if($badgeLabel)
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">{{ $badgeLabel }}</div>
                                @endif
                                @if($badgeTitle)
                                    <div class="text-sm sm:text-base font-extrabold">{{ $badgeTitle }}</div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
