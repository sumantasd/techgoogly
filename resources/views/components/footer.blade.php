@php
    $footerLogo = \App\Models\SiteSetting::get('footer_logo');
    $footerTagline = \App\Models\SiteSetting::get('footer_tagline', 'Digital Technology • AI • Business Solutions');
    $footerAbout = \App\Models\SiteSetting::get('footer_about', 'Tech Googly designs, engineers and scales digital products, intelligent AI systems, and custom business software for ambitious companies.');
    
    $contactEmail = \App\Models\SiteSetting::get('contact_email', config('brand.contact.email', 'info@techgoogly.com'));
    $contactPhone = \App\Models\SiteSetting::get('contact_phone', config('brand.contact.phone', '+91 6295710238'));

    $footerCtaTitle = \App\Models\SiteSetting::get('footer_cta_title', 'Have a business problem worth solving?');
    $footerCtaDesc = \App\Models\SiteSetting::get('footer_cta_desc', 'Let’s build the custom digital product, AI system, or business software that solves it.');
    $footerCtaText = \App\Models\SiteSetting::get('footer_cta_text', 'Start a Project →');
    $footerCtaUrl = \App\Models\SiteSetting::get('footer_cta_url', route('contact.index'));
    $footerCtaEnabled = \App\Models\SiteSetting::get('footer_cta_enabled', true);

    $footerStatusText = \App\Models\SiteSetting::get('footer_status_text', 'AI Enterprise Systems Operational');
    $footerCopyrightRaw = \App\Models\SiteSetting::get('footer_copyright', '© {year} Tech Googly. All Rights Reserved. • Digital Technology • AI • Business Solutions');
    $footerCopyright = str_replace('{year}', date('Y'), $footerCopyrightRaw);

    $googlePlayUrl = \App\Models\SiteSetting::get('google_play_url', config('brand.google_play_url', 'https://play.google.com/store/apps/dev?id=7955434625989911934'));

    // Dynamic Navigation Columns & Items
    $footerColumns = \App\Models\NavigationItem::with(['children' => function($query) {
            $query->where('status', 'published')->orderBy('sort_order', 'asc');
        }, 'children.linkable'])
        ->where('menu_location', 'footer')
        ->whereNull('parent_id')
        ->where('status', 'published')
        ->orderBy('sort_order', 'asc')
        ->get();

    $legalLinks = \App\Models\NavigationItem::where('menu_location', 'footer_legal')->where('status', 'published')->orderBy('sort_order')->get();
@endphp

<footer class="relative bg-gradient-to-b from-white via-[#FAF9FF] to-[#F3F2FC] text-[#0B1B3A] border-t border-slate-200/80 overflow-hidden">
    {{-- Subtle Top-Right Decorative Wave --}}
    <div class="pointer-events-none absolute top-0 right-0 w-72 sm:w-96 h-32 sm:h-40 overflow-hidden" aria-hidden="true">
        <svg viewBox="0 0 400 160" fill="none" class="w-full h-full">
            <path d="M90 0C165 48 255 62 400 18V0H90Z" fill="url(#footerTopWaveA)" fill-opacity="0.22"/>
            <path d="M210 0C275 34 340 48 400 72V0H210Z" fill="url(#footerTopWaveB)" fill-opacity="0.88"/>
            <defs>
                <linearGradient id="footerTopWaveA" x1="90" y1="0" x2="400" y2="80" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#8B5CF6" stop-opacity="0.2"/>
                    <stop offset="1" stop-color="#F4511E" stop-opacity="0.35"/>
                </linearGradient>
                <linearGradient id="footerTopWaveB" x1="210" y1="0" x2="400" y2="72" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#FF7A45"/>
                    <stop offset="1" stop-color="#F4511E"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 lg:pt-12 pb-[calc(5.25rem+env(safe-area-inset-bottom))] lg:pb-8 space-y-8 lg:space-y-10">

        {{-- MOBILE ONLY: Navy Contact Area --}}
        <div class="lg:hidden">
            <div class="rounded-2xl bg-[#0B1F3A] text-white p-4 sm:p-5 space-y-2.5 shadow-sm">
                <div class="flex items-center gap-2.5 text-xs sm:text-sm text-white/95">
                    <svg class="w-4 h-4 text-[#C4B5FD] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Ranaghat, Nadia, West Bengal</span>
                </div>
                <a href="mailto:{{ $contactEmail }}" class="flex items-center gap-2.5 text-xs sm:text-sm text-white/95 hover:text-white transition">
                    <svg class="w-4 h-4 text-[#C4B5FD] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>{{ $contactEmail }}</span>
                </a>
                <a href="tel:{{ preg_replace('/[^+\d]/', '', $contactPhone) }}" class="flex items-center gap-2.5 text-xs sm:text-sm font-bold text-white hover:text-[#4ADE80] transition">
                    <svg class="w-4 h-4 text-[#4ADE80] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>{{ $contactPhone }}</span>
                </a>
            </div>
        </div>

        {{-- STAGE 1: Two-Column Top Section --}}
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 pb-9 border-b border-slate-200/80">
            {{-- Left: Official Logo + Tagline + Heading + Description --}}
            <div class="space-y-4 max-w-2xl">
                <div class="flex flex-wrap items-center gap-4 sm:gap-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F4511E] rounded-lg">
                        @if($footerLogo)
                            <img src="{{ asset('storage/' . $footerLogo) }}" alt="Tech Googly — Innovation For You" class="h-11 w-auto">
                        @else
                            <x-logo type="full" class="h-11 w-auto" />
                        @endif
                    </a>
                    <div class="hidden sm:block h-8 w-px bg-slate-200" aria-hidden="true"></div>
                    <div class="text-[11px] sm:text-xs font-extrabold text-[#0B1B3A] tracking-[0.12em] uppercase">
                        {{ $footerTagline }}
                    </div>
                </div>
                <p class="text-slate-600 text-[15px] leading-relaxed max-w-xl">
                    {{ $footerAbout }}
                </p>
            </div>

            {{-- Right: Two Compact Contact Cards (Desktop) --}}
            <div class="hidden lg:flex items-stretch gap-3.5 shrink-0">
                <a href="mailto:{{ $contactEmail }}"
                   class="group p-3.5 sm:px-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md hover:border-[#F4511E]/35 hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-violet-50 border border-violet-100 text-violet-600 group-hover:bg-[#F4511E]/10 group-hover:text-[#F4511E] group-hover:border-[#F4511E]/20 transition-colors flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Email Us</div>
                        <div class="text-[14px] text-[#0B1B3A] font-extrabold truncate group-hover:text-[#F4511E] transition-colors">{{ $contactEmail }}</div>
                    </div>
                </a>

                <a href="tel:{{ preg_replace('/[^+\d]/', '', $contactPhone) }}"
                   class="group p-3.5 sm:px-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md hover:border-[#F4511E]/35 hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 group-hover:bg-[#F4511E]/10 group-hover:text-[#F4511E] group-hover:border-[#F4511E]/20 transition-colors flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Direct Line</div>
                        <div class="text-[14px] text-[#0B1B3A] font-extrabold truncate group-hover:text-[#F4511E] transition-colors">{{ $contactPhone }}</div>
                    </div>
                </a>
            </div>
        </div>

        {{-- STAGE 2 (Mobile <768px): Accordion Navigation (5 CMS Columns + 6th Legal & Policies Column) --}}
        @php
            $legalMenuItems = [
                ['label' => 'Privacy Policy', 'url' => route('legal.privacy')],
                ['label' => 'Terms & Conditions', 'url' => route('legal.terms')],
                ['label' => 'Return & Refund Policy', 'url' => route('legal.refund')],
                ['label' => 'Cancellation Policy', 'url' => route('legal.cancellation')],
                ['label' => 'Disclaimer', 'url' => route('legal.disclaimer')],
                ['label' => 'Cookie Policy', 'url' => route('legal.cookies')],
            ];
            $legalColIndex = $footerColumns->count();
        @endphp
        <nav aria-label="Mobile Footer Navigation" x-data="{ openCol: null }" class="md:hidden space-y-2.5">
            @foreach($footerColumns as $colIndex => $col)
                <div class="rounded-2xl bg-white border border-slate-200/90 overflow-hidden shadow-xs">
                    <button type="button"
                            @click="openCol = openCol === {{ $colIndex }} ? null : {{ $colIndex }}"
                            :aria-expanded="openCol === {{ $colIndex }} ? 'true' : 'false'"
                            class="w-full px-4 py-3.5 flex items-center justify-between text-left text-sm font-extrabold text-[#0B1B3A]">
                        <span>{{ $col->label }}</span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200"
                             :class="openCol === {{ $colIndex }} ? 'rotate-180 text-[#F4511E]' : ''"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <ul x-show="openCol === {{ $colIndex }}" x-cloak class="px-4 pb-3.5 pt-1 space-y-2 text-[13px] text-slate-600 font-medium border-t border-slate-100">
                        @foreach($col->children as $item)
                            @if($item->isPubliclyVisible())
                                <li>
                                    <a href="{{ $item->resolved_url }}"
                                       @if($item->target === '_blank') target="_blank" rel="noopener" @endif
                                       class="block py-1 hover:text-[#F4511E] transition-colors">
                                        {{ $item->label }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endforeach

            {{-- 6th Mobile Accordion: Legal & Policies --}}
            <div class="rounded-2xl bg-white border border-slate-200/90 overflow-hidden shadow-xs">
                <button type="button"
                        @click="openCol = openCol === {{ $legalColIndex }} ? null : {{ $legalColIndex }}"
                        :aria-expanded="openCol === {{ $legalColIndex }} ? 'true' : 'false'"
                        class="w-full px-4 py-3.5 flex items-center justify-between text-left text-sm font-extrabold text-[#0B1B3A]">
                    <span>Legal &amp; Policies</span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-200"
                         :class="openCol === {{ $legalColIndex }} ? 'rotate-180 text-[#F4511E]' : ''"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <ul x-show="openCol === {{ $legalColIndex }}" x-cloak class="px-4 pb-3.5 pt-1 space-y-2 text-[13px] text-slate-600 font-medium border-t border-slate-100">
                    @foreach($legalMenuItems as $lItem)
                        <li>
                            <a href="{{ $lItem['url'] }}" class="block py-1 hover:text-[#F4511E] transition-colors">
                                {{ $lItem['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>

        {{-- STAGE 2 (Tablet 768px-1023px & Desktop >=1024px): Six Balanced Navigation Columns --}}
        <nav aria-label="Footer Navigation" class="hidden md:grid md:grid-cols-3 md:gap-y-8 md:gap-x-6 lg:grid-cols-6 lg:gap-x-0 lg:gap-y-0 lg:divide-x lg:divide-slate-200/75 items-start">
            @if($footerColumns->isNotEmpty())
                @foreach($footerColumns as $colIndex => $col)
                    @php
                        $colKey = strtolower(trim($col->label));
                        $iconBoxClass = match ($colKey) {
                            'company' => 'bg-orange-50 text-[#F4511E] border-orange-100',
                            'services' => 'bg-sky-50 text-sky-600 border-sky-100',
                            'ai & solutions', 'ai solutions' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                            'industries' => 'bg-cyan-50 text-cyan-600 border-cyan-100',
                            default => 'bg-violet-50 text-violet-600 border-violet-100',
                        };
                    @endphp
                    <div class="space-y-4 min-w-0 {{ $colIndex > 0 ? 'lg:pl-4 xl:pl-5' : '' }} lg:pr-3.5 xl:pr-4">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg border flex items-center justify-center shrink-0 {{ $iconBoxClass }}" aria-hidden="true">
                                @if($colKey === 'company')
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                @elseif($colKey === 'services')
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                                @elseif(str_contains($colKey, 'ai'))
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                                @elseif($colKey === 'industries')
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                                @else
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                @endif
                            </span>
                            <h3 class="text-[14px] xl:text-[15px] font-extrabold text-[#0B1B3A] tracking-tight truncate">
                                {{ $col->label }}
                            </h3>
                        </div>

                        <ul class="space-y-2.5 text-[13px] xl:text-[13.5px] text-slate-600 font-medium">
                            @foreach($col->children as $item)
                                @if($item->isPubliclyVisible())
                                    @php
                                        $targetUrl = $item->resolved_url;
                                        $labelLower = strtolower(trim($item->label));
                                        $isLetsTalk = str_contains($labelLower, "let's talk");
                                        $isAiDev = $labelLower === 'ai development';
                                        $isCareers = $labelLower === 'careers';
                                    @endphp
                                    <li>
                                        <a href="{{ $targetUrl }}"
                                           @if($item->target === '_blank') target="_blank" rel="noopener" @endif
                                           class="group inline-flex items-center gap-1.5 transition-colors duration-200 {{ $isLetsTalk ? 'font-bold text-[#F4511E] hover:text-[#D93D0E]' : 'hover:text-[#F4511E]' }}">
                                            <span class="group-hover:translate-x-0.5 transition-transform duration-200">{{ $item->label }}</span>
                                            @if($isCareers)
                                                <span class="px-2 py-0.5 rounded-full bg-orange-100 text-[#F4511E] text-[10px] font-bold leading-none shrink-0">Hiring</span>
                                            @elseif($isAiDev || $isLetsTalk)
                                                <span class="text-[#F4511E] font-bold group-hover:translate-x-0.5 transition-transform duration-200 shrink-0">&rarr;</span>
                                            @endif
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            @else
                <div class="space-y-3 lg:pr-4">
                    <h3 class="text-[14px] xl:text-[15px] font-extrabold text-[#0B1B3A]">Company</h3>
                    <ul class="space-y-2.5 text-[13px] xl:text-[13.5px] text-slate-600 font-medium">
                        <li><a href="{{ route('company.index') }}" class="hover:text-[#F4511E] transition-colors">About Us</a></li>
                        <li><a href="{{ route('company.index') }}#approach" class="hover:text-[#F4511E] transition-colors">Our Approach</a></li>
                        <li><a href="{{ route('company.index') }}#team" class="hover:text-[#F4511E] transition-colors">Team</a></li>
                        <li><a href="{{ route('company.index') }}#careers" class="hover:text-[#F4511E] transition-colors">Careers</a></li>
                        <li><a href="{{ route('contact.index') }}" class="hover:text-[#F4511E] transition-colors">Contact</a></li>
                    </ul>
                </div>
            @endif

            {{-- 6th Column: Legal & Policies --}}
            <div class="space-y-4 min-w-0 lg:pl-4 xl:pl-5">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg border flex items-center justify-center shrink-0 bg-slate-100 text-[#0B1B3A] border-slate-200" aria-hidden="true">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </span>
                    <h3 class="text-[14px] xl:text-[15px] font-extrabold text-[#0B1B3A] tracking-tight truncate">
                        Legal &amp; Policies
                    </h3>
                </div>
                <ul class="space-y-2.5 text-[13px] xl:text-[13.5px] text-slate-600 font-medium">
                    @foreach($legalMenuItems as $lItem)
                        <li>
                            <a href="{{ $lItem['url'] }}"
                               class="group inline-flex items-center gap-1.5 hover:text-[#F4511E] transition-colors duration-200">
                                <span class="group-hover:translate-x-0.5 transition-transform duration-200">{{ $lItem['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>

        {{-- STAGE 3: Premium Light Peach / Orange CTA Banner --}}
        @if($footerCtaEnabled)
            @php
                $ctaHeadingClean = trim($footerCtaTitle);
                $ctaHasWorth = str_ends_with(strtolower($ctaHeadingClean), 'worth solving?');
                $ctaPrefix = $ctaHasWorth ? trim(substr($ctaHeadingClean, 0, -strlen('worth solving?'))) : $ctaHeadingClean;
            @endphp
            <div class="relative rounded-3xl bg-gradient-to-r from-[#FFF8F4] via-[#FFF1E8] to-[#FFE8DA] border border-[#F4511E]/15 p-6 sm:p-8 shadow-sm overflow-hidden">
                {{-- Subtle Bottom-Right Decorative Wave --}}
                <div class="pointer-events-none absolute -bottom-1 right-0 w-64 h-28 opacity-45" aria-hidden="true">
                    <svg viewBox="0 0 280 120" fill="none" class="w-full h-full">
                        <path d="M40 120C115 95 160 55 280 15V120H40Z" fill="url(#ctaPeachWave)"/>
                        <defs>
                            <linearGradient id="ctaPeachWave" x1="40" y1="120" x2="280" y2="15" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#F4511E" stop-opacity="0.15"/>
                                <stop offset="1" stop-color="#F4511E" stop-opacity="0.55"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>

                <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-6">
                    {{-- Left Illustration + Copy --}}
                    <div class="flex flex-col sm:flex-row items-center gap-5 sm:gap-7 text-center sm:text-left">
                        {{-- Clean 3D Laptop </> SVG --}}
                        <div class="w-24 h-20 sm:w-28 sm:h-24 shrink-0 flex items-center justify-center" aria-hidden="true">
                            <svg viewBox="0 0 140 110" fill="none" class="w-full h-full drop-shadow-sm">
                                <path d="M18 38C18 31 24 25 31 25H44V62H18V38Z" fill="#FDE0C6"/>
                                <path d="M98 30H120C125 30 129 34 129 39V60H98V30Z" fill="#F9D5B8"/>
                                <rect x="33" y="16" width="74" height="52" rx="7" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                                <rect x="39" y="22" width="62" height="40" rx="4" fill="#1E2B58"/>
                                <text x="70" y="47" text-anchor="middle" fill="#FFFFFF" font-family="ui-monospace, monospace" font-size="16" font-weight="700">&lt;/&gt;</text>
                                <path d="M22 72L33 66H107L118 72C120 73.5 119 77 116 77H24C21 77 20 73.5 22 72Z" fill="#E2E8F0"/>
                                <path d="M24 77H116L113 82H27L24 77Z" fill="#CBD5E1"/>
                                <rect x="60" y="71" width="20" height="3" rx="1.5" fill="#94A3B8"/>
                            </svg>
                        </div>

                        <div class="space-y-1.5">
                            <div class="text-[11px] font-extrabold text-violet-700 uppercase tracking-[0.14em]">
                                ENTERPRISE CONSULTATION
                            </div>
                            <h3 class="text-xl sm:text-2xl lg:text-[26px] font-extrabold text-[#0B1B3A] leading-tight">
                                @if($ctaHasWorth)
                                    {{ $ctaPrefix }} <span class="text-[#F4511E]">worth solving?</span>
                                @else
                                    {{ $ctaHeadingClean }}
                                @endif
                            </h3>
                            <p class="text-slate-600 text-sm sm:text-[15px] max-w-xl">
                                {{ $footerCtaDesc }}
                            </p>
                        </div>
                    </div>

                    {{-- Right CTA Button --}}
                    <div class="shrink-0 w-full sm:w-auto flex justify-center">
                        <a href="{{ $footerCtaUrl }}"
                           class="group inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:shadow-[#F4511E]/40 hover:-translate-y-0.5 transition-all duration-300 w-full sm:w-auto">
                            <span>{{ trim(str_replace('→', '', $footerCtaText)) }}</span>
                            <span class="group-hover:translate-x-1 transition-transform duration-200">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        @endif

        {{-- STAGE 4: Google Play Developer Card + Status Indicator + Social Icons --}}
        <div class="space-y-6 pt-2">
            {{-- Official Google Play Developer Page Card --}}
            @if(!empty($googlePlayUrl))
                <a href="{{ $googlePlayUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Explore Our Apps — View Our Apps on Google Play"
                   class="group flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 p-4 sm:px-6 sm:py-4 rounded-2xl bg-white border border-slate-200/90 shadow-xs hover:shadow-md hover:border-[#F4511E]/35 hover:-translate-y-0.5 transition-all duration-300">
                    <div class="flex items-center gap-4">
                        {{-- Official Google Play Brand Icon --}}
                        <div class="w-11 h-11 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform duration-200" aria-hidden="true">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none">
                                <path d="M3.609 1.814L13.792 12 3.61 22.186a.996.996 0 01-.61-.92V2.734a1 1 0 01.609-.92z" fill="#32BBFF"/>
                                <path d="M17.207 8.585L13.792 12l3.415 3.415 3.854-2.198c.715-.408.715-1.426 0-1.834l-3.854-2.198z" fill="#FFBC00"/>
                                <path d="M3.609 22.186L13.792 12l3.415 3.415-12.507 7.13c-.398.227-.866.08-1.091-.359z" fill="#FF3A44"/>
                                <path d="M3.609 1.814c.225-.44.693-.586 1.091-.359l12.507 7.13L13.792 12 3.609 1.814z" fill="#00F076"/>
                            </svg>
                        </div>
                        <div class="space-y-0.5">
                            <h4 class="text-[15px] font-extrabold text-[#0B1B3A] group-hover:text-[#F4511E] transition-colors">Explore Our Apps</h4>
                            <p class="text-[13px] text-slate-600">Discover mobile applications developed by Tech Googly.</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-[13px] font-bold text-[#F4511E] shrink-0">
                        <span>View Our Apps on Google Play</span>
                        <span class="group-hover:translate-x-1 transition-transform duration-200">&rarr;</span>
                    </span>
                </a>
            @endif

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                {{-- Left: Live Operational Status --}}
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white border border-slate-200/90 text-[#0B1B3A] text-[13px] font-semibold shadow-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 motion-safe:animate-pulse" aria-hidden="true"></span>
                    <span>{{ $footerStatusText }}</span>
                </div>

                {{-- Right: Official 5 Social Media Icons --}}
                <x-social-icons variant="footer" />
            </div>
        </div>

        {{-- STAGE 5: Thin Divider + Balanced Copyright Bar (Legal links live in the 6th Mega-Menu column) --}}
        <div class="pt-5 pb-1 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-2.5 text-[13px] text-slate-500">
            <div class="text-center sm:text-left font-medium text-[#0B1F3A]">
                &copy; {{ date('Y') }} Tech Googly. All Rights Reserved.
            </div>
            <div class="text-center sm:text-right text-slate-500 font-medium">
                Digital Technology &bull; AI &bull; Business Solutions
            </div>
        </div>

    </div>
</footer>

{{-- PERSISTENT FIXED MOBILE BOTTOM CONTACT ACTION BAR --}}
<div role="region"
     aria-label="Quick Contact Actions"
     class="lg:hidden fixed bottom-0 left-0 right-0 w-full z-40 bg-white border-t border-[#E8ECF3] shadow-[0_-6px_24px_rgba(11,31,58,0.08)] pt-2 px-2.5 pb-[calc(0.5rem+env(safe-area-inset-bottom))]">
    <div class="max-w-lg mx-auto grid grid-cols-3 gap-2">
        <a href="tel:{{ preg_replace('/[^+\d]/', '', $contactPhone) }}"
           class="h-11 px-2 rounded-xl bg-white border border-slate-300 text-[#0B1F3A] hover:border-[#0B1F3A] font-bold text-xs sm:text-sm flex items-center justify-center gap-1.5 transition">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
            <span class="truncate">Call</span>
        </a>
        <a href="https://wa.me/916295710238"
           target="_blank"
           rel="noopener noreferrer"
           class="h-11 px-2 rounded-xl bg-[#007E33] hover:bg-[#006B2B] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-1.5 shadow-xs transition">
            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.391c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.031-1.313-5-4.375-5.156-4.578-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375s.406 0 .578.016c.188.016.438-.078.688.531.25.609.859 2.094.938 2.25s.125.344.031.547c-.094.203-.141.328-.297.5-.156.172-.313.391-.453.516-.156.141-.313.297-.141.594.172.297.766 1.266 1.641 2.047 1.125 1 2.078 1.313 2.375 1.469.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.141.266.109 1.719.813 2.016.953.297.141.484.219.563.344.078.125.078.734-.172 1.438z"/>
            </svg>
            <span class="truncate">WhatsApp</span>
        </a>
        <a href="{{ $footerCtaUrl }}"
           class="h-11 px-2 rounded-xl bg-gradient-to-r from-[#FF7A00] to-[#F43F1C] hover:from-[#F4511E] hover:to-[#D93D0E] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-1 shadow-xs transition">
            <span class="truncate">Let's Talk</span>
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/>
            </svg>
        </a>
    </div>
</div>
