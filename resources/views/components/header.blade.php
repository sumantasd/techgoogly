@php
    $headerNav = \App\Models\NavigationItem::where('menu_location', 'header')
        ->where('status', 'published')
        ->orderBy('sort_order', 'asc')
        ->get()
        ->reject(fn ($item) => in_array(strtolower(\Illuminate\Support\Str::slug($item->label)), ['ai', 'ai-solutions']));

    $headerLogo = \App\Models\SiteSetting::get('header_logo');
    $headerCtaText = \App\Models\SiteSetting::get('header_cta_text', "Let's Talk");
    $headerCtaUrl = \App\Models\SiteSetting::get('header_cta_url', route('contact.index'));
    $headerCtaEnabled = \App\Models\SiteSetting::get('header_cta_enabled', true);

    $contactPhone = \App\Models\SiteSetting::get('contact_phone', config('brand.contact.phone', '+91 6295710238'));
    $contactEmail = \App\Models\SiteSetting::get('contact_email', config('brand.contact.email', 'info@techgoogly.com'));

    $fallbackNav = [
        ['label' => 'Work', 'url' => route('work.index'), 'key' => 'work', 'active' => request()->routeIs('work.*')],
        ['label' => 'Services', 'url' => route('services.index'), 'key' => 'services', 'active' => request()->routeIs('services.*')],
        ['label' => 'Solutions', 'url' => route('solutions.index'), 'key' => 'solutions', 'active' => request()->routeIs('solutions.*', 'ai.*')],
        ['label' => 'Industries', 'url' => route('industries.index'), 'key' => 'industries', 'active' => request()->routeIs('industries.*')],
        ['label' => 'Company', 'url' => route('company.index'), 'key' => 'company', 'active' => request()->routeIs('company.*')],
        ['label' => 'Insights', 'url' => route('insights.index'), 'key' => 'insights', 'active' => request()->routeIs('insights.*')],
        ['label' => 'Pricing', 'url' => route('pricing.index'), 'key' => 'pricing', 'active' => request()->routeIs('pricing.*')],
    ];
@endphp

<header @scroll.window="scrolled = (window.pageYOffset > 16)"
        @keydown.escape.window="activeMenu = null"
        @click.outside="activeMenu = null"
        :class="scrolled ? 'shadow-md' : 'shadow-xs'"
        class="fixed top-0 left-0 right-0 z-40 bg-white transition-all duration-200">

    <!-- Top Navy Information Bar: Mobile Design -->
    <div class="lg:hidden bg-[#0B1F3A] text-white pb-4">
        <div class="max-w-7xl mx-auto px-3.5 sm:px-6 py-2 flex items-center justify-between gap-2 max-[345px]:flex-col max-[345px]:items-start">
            <div class="flex flex-col gap-0.5 min-w-0">
                <span class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium text-white/95 truncate">
                    <svg class="w-3.5 h-3.5 text-[#C4B5FD] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="truncate">Ranaghat, Nadia, West Bengal</span>
                </span>
                <a href="mailto:{{ $contactEmail }}" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium text-white/95 hover:text-white transition truncate">
                    <svg class="w-3.5 h-3.5 text-[#C4B5FD] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span class="truncate">{{ $contactEmail }}</span>
                </a>
            </div>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}"
               class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-full border border-white/15 bg-white/5 hover:bg-white/10 text-[11px] sm:text-xs font-bold text-white whitespace-nowrap shrink-0 transition">
                <svg class="w-3.5 h-3.5 text-[#4ADE80] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span>{{ $contactPhone }}</span>
            </a>
        </div>
    </div>

    <!-- Top Navy Information Bar: Desktop (Unchanged) -->
    <div class="hidden lg:block bg-[#0B1D3A] text-slate-200 border-b border-slate-800/80 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5 text-slate-200">
                    <svg class="w-3.5 h-3.5 text-white/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Ranaghat, Nadia, West Bengal</span>
                </span>
                <span class="text-slate-500">|</span>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}" class="inline-flex items-center gap-1.5 hover:text-white transition">
                    <svg class="w-3.5 h-3.5 text-white/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>{{ $contactPhone }}</span>
                </a>
                <span class="text-slate-500">|</span>
                <a href="mailto:{{ $contactEmail }}" class="inline-flex items-center gap-1.5 hover:text-white transition">
                    <svg class="w-3.5 h-3.5 text-white/90 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>{{ $contactEmail }}</span>
                </a>
            </div>

            <!-- Right: Follow Us Socials (Desktop) -->
            <div class="flex items-center gap-2.5">
                <span class="text-slate-300 font-medium">Follow Us:</span>
                <x-social-icons variant="header" />
            </div>
        </div>
    </div>

    <!-- Main White Sticky Header -->
    <div :class="scrolled ? 'py-2 lg:py-2.5' : 'py-2.5 lg:py-3'" class="-mt-3 lg:mt-0 bg-white lg:bg-white/95 lg:backdrop-blur-md rounded-t-[18px] lg:rounded-none border-b border-[#E8ECF3] lg:border-slate-200/80 transition-all duration-200">
        <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-2 sm:gap-4">

                <!-- Left: Official Tech Googly Logo (Strictly Preserved) -->
                <a href="{{ \App\Models\SiteSetting::get('header_logo_url', route('home')) }}"
                   class="flex items-center shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#F4511E] rounded-lg">
                    @if($headerLogo)
                        <img src="{{ asset('storage/' . $headerLogo) }}"
                             alt="{{ \App\Models\SiteSetting::get('header_logo_alt', 'Tech Googly') }}"
                             class="h-8 sm:h-10 lg:h-11 w-auto">
                    @else
                        <x-logo type="full" class="h-8 sm:h-10 lg:h-11 w-auto" />
                    @endif
                </a>

                <!-- Center: Clean 7-Item Corporate Navigation (Desktop) -->
                <nav aria-label="Main Navigation" class="hidden lg:flex items-center justify-center gap-1 xl:gap-1.5">
                    @if($headerNav->isNotEmpty())
                        @foreach($headerNav as $item)
                            @php
                                $targetUrl = $item->resolved_url ?? ($item->url ?? ($item->route_name && Route::has($item->route_name) ? route($item->route_name) : '#'));
                                $menuKey = strtolower(\Illuminate\Support\Str::slug($item->label));
                                $dropdownKeys = ['work', 'services', 'solutions', 'industries', 'company', 'insights', 'pricing'];
                                $hasDropdown = in_array($menuKey, $dropdownKeys);
                                $isActive = request()->routeIs($menuKey . '.*')
                                    || ($menuKey === 'solutions' && request()->routeIs('ai.*'))
                                    || ($menuKey === 'company' && request()->routeIs('contact.*'));
                            @endphp

                            @if($hasDropdown)
                                <div class="relative"
                                     @mouseenter="activeMenu = '{{ $menuKey }}'"
                                     @mouseleave="activeMenu = null">
                                    <a href="{{ $targetUrl }}"
                                       @focus="activeMenu = '{{ $menuKey }}'"
                                       :aria-expanded="activeMenu === '{{ $menuKey }}' ? 'true' : 'false'"
                                       aria-haspopup="true"
                                       :class="activeMenu === '{{ $menuKey }}' ? 'bg-orange-50 text-[#F4511E]' : '{{ $isActive ? 'bg-orange-50/70 text-[#F4511E]' : 'text-[#0B1D3A] hover:text-[#F4511E] hover:bg-orange-50/50' }}'"
                                       class="px-3.5 py-2 rounded-lg text-[14px] font-semibold transition-colors flex items-center gap-1.5 whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#F4511E]">
                                        <span>{{ $item->label }}</span>
                                        <svg class="w-3.5 h-3.5 transition-transform duration-200"
                                             :class="activeMenu === '{{ $menuKey }}' ? 'rotate-180 text-[#F4511E]' : 'text-slate-400'"
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </a>

                                    @if(in_array($menuKey, ['work', 'insights', 'pricing']))
                                        @include('components.partials.compact-dropdown', ['menuKey' => $menuKey])
                                    @endif
                                </div>
                            @else
                                <a href="{{ $targetUrl }}"
                                   class="px-3.5 py-2 rounded-lg text-[14px] font-semibold transition-colors whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#F4511E] {{ $isActive ? 'text-[#F4511E] bg-orange-50/70' : 'text-[#0B1D3A] hover:text-[#F4511E] hover:bg-orange-50/50' }}">
                                    {{ $item->label }}
                                </a>
                            @endif
                        @endforeach
                    @else
                        @foreach($fallbackNav as $nav)
                            <div class="relative"
                                 @mouseenter="activeMenu = '{{ $nav['key'] }}'"
                                 @mouseleave="activeMenu = null">
                                <a href="{{ $nav['url'] }}"
                                   @focus="activeMenu = '{{ $nav['key'] }}'"
                                   :aria-expanded="activeMenu === '{{ $nav['key'] }}' ? 'true' : 'false'"
                                   aria-haspopup="true"
                                   :class="activeMenu === '{{ $nav['key'] }}' ? 'bg-orange-50 text-[#F4511E]' : '{{ $nav['active'] ? 'bg-orange-50/70 text-[#F4511E]' : 'text-[#0B1D3A] hover:text-[#F4511E] hover:bg-orange-50/50' }}'"
                                   class="px-3.5 py-2 rounded-lg text-[14px] font-semibold transition-colors flex items-center gap-1.5 whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#F4511E]">
                                    <span>{{ $nav['label'] }}</span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200"
                                         :class="activeMenu === '{{ $nav['key'] }}' ? 'rotate-180 text-[#F4511E]' : 'text-slate-400'"
                                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </a>

                                @if(in_array($nav['key'], ['work', 'insights', 'pricing']))
                                    @include('components.partials.compact-dropdown', ['menuKey' => $nav['key']])
                                @endif
                            </div>
                        @endforeach
                    @endif
                </nav>

                @php
                    $clientPortalUrl = \Illuminate\Support\Facades\Route::has('client.portal') ? route('client.portal') : null;
                @endphp

                <!-- Desktop Right: Client Portal Icon + Orange Let's Talk CTA -->
                <div class="hidden lg:flex items-center gap-3 shrink-0">
                    @if($clientPortalUrl)
                        <a href="{{ $clientPortalUrl }}"
                           title="Client Portal"
                           aria-label="Client Portal"
                           class="w-11 h-11 rounded-full bg-white border border-slate-200/90 shadow-xs text-[#0B1D3A] hover:border-[#F4511E] hover:text-[#F4511E] hover:bg-orange-50/70 transition-all flex items-center justify-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#F4511E]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="5"/>
                                <path d="M20 21a8 8 0 0 0-16 0"/>
                            </svg>
                        </a>
                    @else
                        <button type="button"
                                data-future-route="/client-portal"
                                title="Client Portal"
                                aria-label="Client Portal"
                                class="w-11 h-11 rounded-full bg-white border border-slate-200/90 shadow-xs text-[#0B1D3A] hover:border-[#F4511E] hover:text-[#F4511E] hover:bg-orange-50/70 transition-all flex items-center justify-center cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#F4511E]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="5"/>
                                <path d="M20 21a8 8 0 0 0-16 0"/>
                            </svg>
                        </button>
                    @endif

                    @if($headerCtaEnabled)
                        <a href="{{ $headerCtaUrl }}"
                           class="px-5 py-2.5 rounded-full bg-[#F4511E] hover:bg-[#E04312] text-white font-bold text-sm shadow-md shadow-orange-500/20 transition-all flex items-center gap-2 whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0B1D3A]">
                            <span>{{ $headerCtaText }}</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    @endif
                </div>

                <!-- Mobile Right: Orange Gradient Let's Talk + Circular Client Portal + Dark Navy Hamburger -->
                <div class="flex lg:hidden items-center gap-1.5 sm:gap-2 shrink-0">
                    @if($headerCtaEnabled)
                        <a href="{{ $headerCtaUrl }}"
                           class="px-3 sm:px-3.5 py-2 rounded-full bg-gradient-to-r from-[#FF7A00] to-[#F43F1C] hover:from-[#F4511E] hover:to-[#D93D0E] text-white font-bold text-xs shadow-sm shadow-[#F4511E]/25 flex items-center gap-1 whitespace-nowrap transition">
                            <span>{{ $headerCtaText }}</span>
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/>
                            </svg>
                        </a>
                    @endif

                    @if($clientPortalUrl)
                        <a href="{{ $clientPortalUrl }}"
                           title="Client Portal"
                           aria-label="Client Portal"
                           class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#F3F4F8] border border-[#E8ECF3] text-[#0B1F3A] hover:border-[#F4511E] hover:text-[#F4511E] transition-all flex items-center justify-center shrink-0 focus-visible:outline-2 focus-visible:outline-[#F4511E]">
                            <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="5"/>
                                <path d="M20 21a8 8 0 0 0-16 0"/>
                            </svg>
                        </a>
                    @else
                        <button type="button"
                                data-future-route="/client-portal"
                                title="Client Portal"
                                aria-label="Client Portal"
                                class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#F3F4F8] border border-[#E8ECF3] text-[#0B1F3A] hover:border-[#F4511E] hover:text-[#F4511E] transition-all flex items-center justify-center shrink-0 cursor-pointer focus-visible:outline-2 focus-visible:outline-[#F4511E]">
                            <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="5"/>
                                <path d="M20 21a8 8 0 0 0-16 0"/>
                            </svg>
                        </button>
                    @endif

                    <button @click="mobileOpen = !mobileOpen"
                            type="button"
                            :aria-expanded="mobileOpen ? 'true' : 'false'"
                            aria-label="Toggle Navigation"
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[#0B1F3A] text-white hover:bg-[#132C52] focus-visible:outline-2 focus-visible:outline-[#F4511E] flex items-center justify-center shrink-0 transition">
                        <svg class="w-5 h-5" x-show="!mobileOpen" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg class="w-5 h-5" x-show="mobileOpen" x-cloak fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- Full-Width Enterprise Mega Menus -->
    <x-mega-menu />
</header>
