@php
    $navMenus = config('navigation.menus', []);

    $megaConfigs = [
        'services' => [
            'eyebrow' => 'OUR SERVICES',
            'heading' => 'End-to-End Digital Services',
            'description' => 'From idea to execution, we build web, mobile, AI and enterprise solutions that create real impact.',
            'image' => asset('storage/uploads/cms/mega-menu/menu-services.webp'),
            'image_alt' => 'Tech Googly software development team collaborating in modern office',
            'cta_title' => 'Explore All Services',
            'cta_desc' => 'Discover our complete range of digital, AI and business solutions.',
            'cta_btn' => 'View All Services',
            'cta_url' => route('services.index'),
            'cols' => 4,
            'col_icons' => [
                '<path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>',
            ],
        ],
        'solutions' => [
            'eyebrow' => 'AI & SOLUTIONS',
            'heading' => 'Smart Solutions for Modern Business',
            'description' => 'Transform your operations with intelligent software, automation and scalable digital systems.',
            'image' => asset('storage/uploads/cms/mega-menu/menu-solutions.webp'),
            'image_alt' => 'Enterprise AI and business automation analytics dashboard',
            'cta_title' => 'Explore All Solutions',
            'cta_desc' => 'Discover our AI agents, RAG knowledge systems and ERP/CRM platforms.',
            'cta_btn' => 'View All Solutions',
            'cta_url' => route('solutions.index'),
            'secondary_link' => ['label' => 'AI Engineering Hub', 'url' => route('ai.index')],
            'cols' => 2,
        ],
        'industries' => [
            'eyebrow' => 'INDUSTRIES WE SERVE',
            'heading' => 'Technology Across Industries',
            'description' => 'Delivering industry-focused digital solutions that solve real business challenges.',
            'image' => asset('storage/uploads/cms/mega-menu/menu-industries.webp'),
            'image_alt' => 'Modern enterprise architecture across global industries',
            'cta_title' => 'Explore All Industries',
            'cta_desc' => 'Domain-specific digital platforms for finance, healthcare, retail and more.',
            'cta_btn' => 'View All Industries',
            'cta_url' => route('industries.index'),
            'cols' => 2,
        ],
        'company' => [
            'eyebrow' => 'TECH GOOGLY',
            'heading' => 'Get to Know Tech Googly',
            'description' => 'Meet the people, vision and values behind our technology and innovation journey.',
            'image' => asset('storage/uploads/cms/mega-menu/menu-company.webp'),
            'image_alt' => 'Tech Googly modern corporate engineering studio',
            'cta_title' => 'Discover Tech Googly',
            'cta_desc' => 'Learn about our mission, engineering approach, leadership and careers.',
            'cta_btn' => 'About Us',
            'cta_url' => route('company.index'),
            'cols' => 2,
        ],
    ];
@endphp

<div class="hidden lg:block">
    @foreach($megaConfigs as $menuKey => $cfg)
        @php
            $menuData = $navMenus[$menuKey] ?? ['groups' => []];
            $groups = $menuData['groups'] ?? [];
        @endphp

        <div x-show="activeMenu === '{{ $menuKey }}'"
             x-cloak
             @mouseenter="activeMenu = '{{ $menuKey }}'"
             @mouseleave="activeMenu = null"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-1.5"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-1.5"
             class="absolute top-full left-0 right-0 pt-1.5 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xl shadow-slate-900/15 p-5 grid grid-cols-12 gap-6">

                    <!-- Left Visual Feature Panel (25% width / 3 cols) -->
                    <div class="col-span-3 rounded-xl bg-[#0B1D3A] text-white p-5 flex flex-col justify-between relative overflow-hidden">
                        <div class="relative z-10 space-y-2.5">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">
                                {{ $cfg['eyebrow'] }}
                            </div>
                            <h3 class="text-lg font-extrabold leading-snug text-white">
                                {{ $cfg['heading'] }}
                            </h3>
                            <p class="text-xs text-slate-300 leading-relaxed">
                                {{ $cfg['description'] }}
                            </p>
                        </div>

                        <div class="relative z-10 mt-5 rounded-lg overflow-hidden border border-white/15 h-32 bg-slate-900">
                            <img src="{{ $cfg['image'] }}"
                                 alt="{{ $cfg['image_alt'] }}"
                                 loading="lazy"
                                 width="640"
                                 height="420"
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1D3A]/60 via-transparent to-transparent pointer-events-none"></div>
                        </div>

                        <div class="absolute -bottom-6 -right-6 w-24 h-24 rounded-full bg-[#F4511E] opacity-90 pointer-events-none"></div>
                    </div>

                    <!-- Right Navigation Columns + Bottom CTA Strip (75% width / 9 cols) -->
                    <div class="col-span-9 flex flex-col justify-between gap-5">
                        @if($menuKey === 'services')
                            <div class="grid grid-cols-4 gap-5 pt-1">
                                @foreach($groups as $gIdx => $col)
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                                            <span class="text-[#F4511E]">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    {!! $cfg['col_icons'][$gIdx] ?? $cfg['col_icons'][0] !!}
                                                </svg>
                                            </span>
                                            <span class="text-sm font-extrabold text-[#0B1D3A]">{{ $col['title'] }}</span>
                                        </div>
                                        <ul class="space-y-1">
                                            @foreach($col['items'] as $item)
                                                @php
                                                    $itemUrl = \Illuminate\Support\Facades\Route::has($item['route'])
                                                        ? route($item['route'], $item['params'] ?? []) . ($item['hash'] ?? '')
                                                        : '#';
                                                @endphp
                                                <li>
                                                    <a href="{{ $itemUrl }}"
                                                       class="group flex items-center justify-between gap-2 px-2 py-1.5 rounded-lg text-xs font-medium text-slate-700 hover:bg-orange-50/70 hover:text-[#F4511E] transition-colors focus-visible:outline-2 focus-visible:outline-[#F4511E]">
                                                        <span class="leading-snug">{{ $item['label'] }}</span>
                                                        <span class="text-slate-400 group-hover:text-[#F4511E] group-hover:translate-x-0.5 transition-all shrink-0">&rarr;</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            @php
                                $flatItems = collect($groups)->flatMap(fn ($g) => $g['items'] ?? []);
                            @endphp
                            <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 pt-1">
                                @foreach($flatItems as $item)
                                    @php
                                        $itemUrl = \Illuminate\Support\Facades\Route::has($item['route'])
                                            ? route($item['route'], $item['params'] ?? []) . ($item['hash'] ?? '')
                                            : '#';
                                    @endphp
                                    <a href="{{ $itemUrl }}"
                                       class="group flex items-center justify-between gap-2.5 px-3.5 py-3 rounded-xl border border-slate-100 hover:border-orange-200 hover:bg-orange-50/60 transition-colors focus-visible:outline-2 focus-visible:outline-[#F4511E]">
                                        <span class="flex items-center gap-2.5 min-w-0">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                                            <span class="text-xs sm:text-sm font-bold text-[#0B1D3A] group-hover:text-[#F4511E] transition-colors truncate">{{ $item['label'] }}</span>
                                        </span>
                                        <span class="text-xs text-slate-400 group-hover:text-[#F4511E] group-hover:translate-x-0.5 transition-all shrink-0">&rarr;</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <!-- Bottom Soft-Orange CTA Strip -->
                        <div class="rounded-xl bg-orange-50/80 border border-orange-100 px-5 py-3.5 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-lg bg-white border border-orange-200 text-[#F4511E] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-extrabold text-[#0B1D3A] truncate">{{ $cfg['cta_title'] }}</div>
                                    <div class="text-xs text-slate-600 truncate">{{ $cfg['cta_desc'] }}</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                @if(!empty($cfg['secondary_link']))
                                    <a href="{{ $cfg['secondary_link']['url'] }}"
                                       class="text-xs font-bold text-[#0B1D3A] hover:text-[#F4511E] transition whitespace-nowrap">
                                        {{ $cfg['secondary_link']['label'] }} &rarr;
                                    </a>
                                @endif
                                <a href="{{ $cfg['cta_url'] }}"
                                   class="px-4 py-2 rounded-full bg-white border border-[#F4511E] text-[#F4511E] hover:bg-[#F4511E] hover:text-white text-xs font-bold transition-colors whitespace-nowrap">
                                    {{ $cfg['cta_btn'] }} &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endforeach
</div>
