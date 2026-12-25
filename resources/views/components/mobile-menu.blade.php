@php
    $headerLogo = \App\Models\SiteSetting::get('header_logo');
    $headerCtaText = \App\Models\SiteSetting::get('header_cta_text', "Let's Talk");
    $headerCtaUrl = \App\Models\SiteSetting::get('header_cta_url', route('contact.index'));

    $navCatalog = config('navigation.menus', []);
    $dbHeaderItems = \App\Models\NavigationItem::where('menu_location', 'header')
        ->where('status', 'published')
        ->orderBy('sort_order', 'asc')
        ->get()
        ->reject(fn ($item) => in_array(strtolower(\Illuminate\Support\Str::slug($item->label)), ['ai', 'ai-solutions']));

    // Build unified mobile sections from DB NavigationItem + shared catalog (preserving 100% of desktop & mega-menu items)
    $mobileMenus = [];
    if ($dbHeaderItems->isNotEmpty()) {
        foreach ($dbHeaderItems as $dbItem) {
            $slugKey = strtolower(\Illuminate\Support\Str::slug($dbItem->label));
            $cat = $navCatalog[$slugKey] ?? [
                'label' => $dbItem->label,
                'route' => $dbItem->route_name,
                'url' => $dbItem->resolved_url,
                'groups' => [],
                'cta' => null,
            ];
            $cat['label'] = $dbItem->label;
            $mobileMenus[$slugKey] = $cat;
        }
    } else {
        $mobileMenus = $navCatalog;
    }

    $menuIcons = [
        'work' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
        'services' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>',
        'ai-solutions' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
        'solutions' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
        'industries' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>',
        'company' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>',
        'insights' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>',
        'pricing' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>',
    ];
@endphp

<!-- Mobile Drawer Backdrop + Right-Side Panel -->
<div x-show="mobileOpen"
     x-cloak
     x-data="{ activeSection: 'services' }"
     x-effect="if (mobileOpen && $refs.menuBody) { $refs.menuBody.scrollTop = 0; }"
     role="dialog"
     aria-modal="true"
     aria-label="Mobile Navigation"
     class="fixed inset-0 z-[9999] flex justify-end lg:hidden">

    <!-- Dark Backdrop (click outside closes drawer) -->
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileOpen = false"
         class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs"></div>

    <!-- Right-Side Slide-In Drawer -->
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="translate-x-full"
         class="relative z-10 w-full max-w-md h-[100dvh] bg-white shadow-2xl flex flex-col overflow-hidden">

        <!-- Drawer Header: Official Logo + Close Button -->
        <div class="sticky top-0 z-10 bg-white border-b border-slate-200 px-5 py-3.5 flex items-center justify-between shadow-xs">
            <a href="{{ route('home') }}" @click="mobileOpen = false" class="flex items-center">
                @if($headerLogo)
                    <img src="{{ asset('storage/' . $headerLogo) }}" alt="Tech Googly" class="h-9 w-auto">
                @else
                    <x-logo type="full" class="h-9 w-auto" />
                @endif
            </a>

            <button @click="mobileOpen = false"
                    type="button"
                    aria-label="Close Navigation"
                    class="p-2.5 rounded-xl bg-white hover:bg-slate-100 text-[#0B1D3A] border border-slate-200 min-h-[44px] min-w-[44px] flex items-center justify-center transition focus-visible:outline-2 focus-visible:outline-[#F4511E]">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Scrollable Accordion Navigation Content -->
        <div x-ref="menuBody" class="flex-1 overflow-y-auto overscroll-contain px-5 py-4 space-y-1.5">
            @foreach($mobileMenus as $key => $menu)
                @php
                    $groups = $menu['groups'] ?? [];
                    $hasChildren = !empty($groups);
                    $iconPath = $menuIcons[$key] ?? $menuIcons['services'];
                    $parentUrl = !empty($menu['route']) && \Illuminate\Support\Facades\Route::has($menu['route'])
                        ? route($menu['route'])
                        : ($menu['url'] ?? '#');
                @endphp

                <div class="rounded-xl overflow-hidden">
                    @if($hasChildren)
                        <button @click="activeSection = (activeSection === '{{ $key }}' ? null : '{{ $key }}')"
                                type="button"
                                :aria-expanded="activeSection === '{{ $key }}' ? 'true' : 'false'"
                                :class="activeSection === '{{ $key }}' ? 'bg-orange-50/90 text-[#0B1D3A]' : 'bg-white hover:bg-slate-50 text-[#0B1D3A]'"
                                class="flex items-center justify-between w-full px-3.5 py-3 rounded-xl text-left font-bold text-base transition-colors min-h-[48px] focus-visible:outline-2 focus-visible:outline-[#F4511E]">
                            <span class="flex items-center gap-3">
                                <span :class="activeSection === '{{ $key }}' ? 'text-[#F4511E]' : 'text-[#0B1D3A]'">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">{!! $iconPath !!}</svg>
                                </span>
                                <span>{{ $menu['label'] }}</span>
                            </span>
                            <svg class="w-4 h-4 transition-transform duration-200"
                                 :class="activeSection === '{{ $key }}' ? 'rotate-180 text-[#F4511E]' : 'text-slate-400'"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Submenu Container -->
                        <div x-show="activeSection === '{{ $key }}'" x-cloak x-collapse class="pt-1.5 pb-2 px-1 space-y-2.5">
                            @foreach($groups as $group)
                                <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                                    @if(!empty($group['title']))
                                        <div class="px-4 py-2 bg-slate-50/80 border-b border-slate-100 text-[11px] font-extrabold uppercase tracking-wider text-[#F4511E]">
                                            {{ $group['title'] }}
                                        </div>
                                    @endif
                                    <div class="divide-y divide-slate-100">
                                        @foreach($group['items'] as $subItem)
                                            @php
                                                $subUrl = \Illuminate\Support\Facades\Route::has($subItem['route'])
                                                    ? route($subItem['route'], $subItem['params'] ?? []) . ($subItem['hash'] ?? '')
                                                    : '#';
                                            @endphp
                                            <a href="{{ $subUrl }}"
                                               @click="mobileOpen = false"
                                               class="flex items-center justify-between gap-3 px-4 py-2.5 text-sm font-semibold text-[#0B1D3A] hover:bg-orange-50/60 hover:text-[#F4511E] transition-colors min-h-[44px]">
                                                <span class="flex items-center gap-2.5 min-w-0">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#F4511E] shrink-0"></span>
                                                    <span class="truncate">{{ $subItem['label'] }}</span>
                                                </span>
                                                <span class="text-xs text-slate-400 shrink-0">&rarr;</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach

                            @if(!empty($menu['cta']) && \Illuminate\Support\Facades\Route::has($menu['cta']['route']))
                                <a href="{{ route($menu['cta']['route']) }}"
                                   @click="mobileOpen = false"
                                   class="flex items-center justify-between px-4 py-2.5 rounded-xl bg-orange-50/80 border border-orange-200/70 text-xs font-bold text-[#F4511E] hover:bg-[#F4511E] hover:text-white transition-colors">
                                    <span>{{ $menu['cta']['label'] }}</span>
                                    <span>&rarr;</span>
                                </a>
                            @endif
                        </div>
                    @else
                        <a href="{{ $parentUrl }}"
                           @click="mobileOpen = false"
                           class="flex items-center justify-between w-full px-3.5 py-3 rounded-xl text-left font-bold text-base text-[#0B1D3A] hover:bg-slate-50 min-h-[48px]">
                            <span class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">{!! $iconPath !!}</svg>
                                <span>{{ $menu['label'] }}</span>
                            </span>
                            <span class="text-xs text-[#F4511E]">&rarr;</span>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Bottom Let's Talk CTA + Follow Us Socials -->
        <div class="px-5 py-4 border-t border-slate-200 bg-white space-y-3.5">
            <a href="{{ $headerCtaUrl }}"
               @click="mobileOpen = false"
               class="w-full py-3.5 rounded-full bg-[#F4511E] hover:bg-[#E04312] text-white font-bold text-base shadow-lg shadow-orange-500/25 flex items-center justify-center gap-2 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>{{ $headerCtaText }}</span>
                <span aria-hidden="true">&rarr;</span>
            </a>

            <div class="text-center space-y-2">
                <div class="text-xs font-bold text-[#0B1D3A]">Follow Us</div>
                <x-social-icons variant="mobile" />
            </div>
        </div>

    </div>
</div>
