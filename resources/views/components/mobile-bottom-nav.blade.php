@props([
    'items' => [],
    'moreItems' => [],
    'logoutRoute' => 'logout',
    'portalLabel' => 'Portal',
    'profileRoute' => null,
])

@php
    $navId = 'tgMobileNav_' . uniqid();
@endphp

<!-- Fixed Mobile Bottom Navigation Bar (Mobile & Tablet < lg) -->
<nav id="{{ $navId }}"
     aria-label="{{ $portalLabel }} Mobile Navigation"
     class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#E8ECF3] shadow-[0_-6px_24px_rgba(11,31,58,0.08)]"
     style="padding-bottom: max(0.35rem, env(safe-area-inset-bottom));">
    <div class="grid items-stretch max-w-xl mx-auto px-1.5 pt-1"
         style="grid-template-columns: repeat({{ count($items) + 1 }}, minmax(0, 1fr));">
        @foreach($items as $item)
            @php
                $matches = is_array($item['match'] ?? null) ? $item['match'] : [$item['match'] ?? ($item['route'] ?? '')];
                $isActive = request()->routeIs(...$matches);
                $href = $item['url'] ?? route($item['route']);
            @endphp
            <a href="{{ $href }}"
               class="group relative flex flex-col items-center justify-center min-h-[52px] px-1 py-1 rounded-xl transition-colors duration-150 {{ $isActive ? 'text-[#F4511E]' : 'text-slate-500 hover:text-[#0B1F3A]' }}">
                @if($isActive)
                    <span class="absolute top-0 w-7 h-0.5 rounded-full bg-[#F4511E]"></span>
                @endif
                <span class="flex items-center justify-center w-8 h-7 rounded-lg transition-colors {{ $isActive ? 'bg-[#F4511E]/10' : 'group-hover:bg-slate-100' }}">
                    @switch($item['icon'] ?? 'home')
                        @case('home')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V20a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V9.5"/></svg>
                            @break
                        @case('folder')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
                            @break
                        @case('kanban')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16M15 4v10"/></svg>
                            @break
                        @case('receipt')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 3h16v18l-3-2-2.5 2L12 19l-2.5 2L7 19l-3 2V3z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                            @break
                        @case('wallet')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 7V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2v-2"/><rect x="13" y="10" width="8" height="4" rx="1"/></svg>
                            @break
                        @case('support')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                            @break
                        @case('users')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                            @break
                        @case('user-plus')
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                            @break
                        @default
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/></svg>
                    @endswitch
                </span>
                <span class="text-[11px] font-bold leading-tight mt-0.5 truncate max-w-full">{{ $item['label'] }}</span>
            </a>
        @endforeach

        <!-- More Button -->
        <button type="button"
                data-mobile-more-open="{{ $navId }}"
                aria-haspopup="dialog"
                aria-expanded="false"
                class="group flex flex-col items-center justify-center min-h-[52px] px-1 py-1 rounded-xl text-slate-500 hover:text-[#0B1F3A] transition-colors duration-150 cursor-pointer">
            <span class="flex items-center justify-center w-8 h-7 rounded-lg group-hover:bg-slate-100 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                </svg>
            </span>
            <span class="text-[11px] font-bold leading-tight mt-0.5">More</span>
        </button>
    </div>
</nav>

<!-- Mobile "More" Bottom Sheet -->
<div id="{{ $navId }}_sheet"
     role="dialog"
     aria-modal="true"
     aria-label="More {{ $portalLabel }} Navigation"
     class="lg:hidden fixed inset-0 z-50 hidden">
    <div data-mobile-more-close="{{ $navId }}" class="absolute inset-0 bg-[#0B1F3A]/55 backdrop-blur-xs transition-opacity"></div>

    <div class="absolute inset-x-0 bottom-0 bg-white rounded-t-3xl border-t border-[#E8ECF3] shadow-2xl max-h-[82vh] flex flex-col overflow-hidden"
         style="padding-bottom: max(1rem, env(safe-area-inset-bottom));">
        <div class="flex items-center justify-center pt-3 pb-1">
            <span class="w-10 h-1 rounded-full bg-slate-200"></span>
        </div>

        <div class="px-5 py-3 border-b border-[#E8ECF3] flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-full bg-[#0B1F3A] text-white font-extrabold text-xs flex items-center justify-center shrink-0 uppercase">
                    {{ substr((string) (auth()->user()->name ?? 'U'), 0, 1) }}
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-extrabold text-[#0B1F3A] truncate">{{ auth()->user()->name ?? 'User' }}</div>
                    <div class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email ?? '' }}</div>
                </div>
            </div>
            <button type="button" data-mobile-more-close="{{ $navId }}"
                    aria-label="Close menu"
                    class="w-9 h-9 rounded-xl bg-[#F5F6FC] hover:bg-slate-200 text-[#0B1F3A] flex items-center justify-center cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-4 overflow-y-auto space-y-2 flex-1">
            <div class="grid grid-cols-2 gap-2.5">
                @foreach($moreItems as $mItem)
                    @php
                        $mMatches = is_array($mItem['match'] ?? null) ? $mItem['match'] : [$mItem['match'] ?? ($mItem['route'] ?? '')];
                        $mActive = request()->routeIs(...$mMatches);
                        $mHref = $mItem['url'] ?? route($mItem['route']);
                    @endphp
                    <a href="{{ $mHref }}"
                       class="flex items-center gap-2.5 min-h-[46px] px-3.5 py-2.5 rounded-2xl border text-xs font-bold transition {{ $mActive ? 'bg-[#F4511E]/10 border-[#F4511E]/40 text-[#F4511E]' : 'bg-[#F5F6FC] border-[#E8ECF3] text-[#0B1F3A] hover:border-[#0B1F3A]/30' }}">
                        <span class="w-2 h-2 rounded-full shrink-0 {{ $mActive ? 'bg-[#F4511E]' : 'bg-slate-300' }}"></span>
                        <span class="truncate">{{ $mItem['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="px-4 pt-2 pb-1 border-t border-[#E8ECF3] flex items-center gap-2.5">
            @if($profileRoute)
                <a href="{{ route($profileRoute) }}"
                   class="flex-1 min-h-[44px] rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-[#0B1F3A] text-xs font-bold flex items-center justify-center">
                    Profile &amp; Security
                </a>
            @endif
            <form method="POST" action="{{ route($logoutRoute) }}" class="flex-1">
                @csrf
                <button type="submit"
                        class="w-full min-h-[44px] rounded-xl bg-[#0B1F3A] hover:bg-[#F4511E] text-white text-xs font-bold transition cursor-pointer">
                    Sign Out
                </button>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    var navId = @json($navId);
    var sheet = document.getElementById(navId + '_sheet');
    var openBtn = document.querySelector('[data-mobile-more-open="' + navId + '"]');
    var closeBtns = document.querySelectorAll('[data-mobile-more-close="' + navId + '"]');
    function setSheet(open) {
        if (!sheet) return;
        sheet.classList.toggle('hidden', !open);
        if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    if (openBtn) openBtn.addEventListener('click', function () { setSheet(true); });
    closeBtns.forEach(function (btn) { btn.addEventListener('click', function () { setSheet(false); }); });
})();
</script>
