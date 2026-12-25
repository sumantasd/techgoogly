@props([
    'eyebrow' => 'TECH GOOGLY',
    'title' => '',
    'highlight' => '',
    'subtitle' => '',
    'breadcrumbs' => [],
    'primaryText' => null,
    'primaryUrl' => null,
    'secondaryText' => null,
    'secondaryUrl' => null,
])

<section class="relative bg-gradient-to-b from-[#F5F7FF] via-[#F9FAFF] to-white pt-10 pb-12 sm:pt-14 sm:pb-16 border-b border-slate-200/70 overflow-hidden">
    <div class="pointer-events-none absolute -top-24 -right-24 w-80 h-80 rounded-full bg-[#F4511E]/5 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-indigo-500/5 blur-3xl" aria-hidden="true"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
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

        <div class="max-w-3xl space-y-4">
            <div class="inline-flex items-center gap-2.5">
                <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1D3A]">
                    {{ $eyebrow }}
                </span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-[#0B1D3A] tracking-tight leading-[1.15]">
                {{ $title }}@if($highlight) <span class="text-[#F4511E]">{{ $highlight }}</span>@endif
            </h1>

            @if($subtitle)
                <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                    {{ $subtitle }}
                </p>
            @endif

            @if($primaryText || $secondaryText)
                <div class="flex flex-wrap items-center gap-3.5 pt-2">
                    @if($primaryText && $primaryUrl)
                        <a href="{{ $primaryUrl }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                            <span>{{ $primaryText }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                    @if($secondaryText && $secondaryUrl)
                        <a href="{{ $secondaryUrl }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1D3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                            <span>{{ $secondaryText }}</span>
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
