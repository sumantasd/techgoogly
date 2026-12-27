<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F5F6FC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Partner Portal') — Tech Googly</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans antialiased text-[#0B1F3A] bg-[#F5F6FC] overflow-x-hidden">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Top Bar -->
        <header class="lg:hidden bg-[#0B1F3A] text-white px-4 py-2.5 flex items-center justify-between border-b border-white/10 sticky top-0 z-30">
            <div class="flex items-center gap-2.5">
                <button type="button" id="partnerDrawerToggle" aria-label="Toggle navigation menu"
                        class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white focus:outline-none cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <a href="{{ route('partner.dashboard') }}" class="inline-flex items-center">
                    <x-admin-logo :dark="true" class="h-7 w-auto" />
                </a>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('partner.customers.create') }}"
                   class="px-3 py-1.5 rounded-xl bg-[#F4511E] text-white text-[11px] font-bold">
                    + Refer
                </a>
                <div class="w-8 h-8 rounded-full bg-white/15 border border-white/20 text-white text-xs font-extrabold flex items-center justify-center uppercase">
                    {{ substr((string) auth()->user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <!-- Mobile Backdrop -->
        <div id="partnerDrawerBackdrop" class="hidden fixed inset-0 bg-[#0B1F3A]/60 backdrop-blur-xs z-40 lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="partnerSidebar"
               class="fixed inset-y-0 left-0 z-50 w-72 lg:w-64 bg-[#0B1F3A] text-white flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen transition-transform duration-200 ease-out">
            <div class="p-5 space-y-5 overflow-y-auto flex-1">
                <div class="flex items-center justify-between pb-4 border-b border-white/10">
                    <a href="{{ route('partner.dashboard') }}" class="inline-flex items-center">
                        <x-admin-logo :dark="true" class="h-8 w-auto" />
                    </a>
                    <button type="button" id="partnerDrawerClose" aria-label="Close navigation menu"
                            class="lg:hidden p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <nav class="space-y-1 text-xs sm:text-[13px] font-semibold" aria-label="Partner Portal Navigation">
                    <a href="{{ route('partner.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('partner.dashboard') ? 'bg-[#F4511E] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('partner.customers.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('partner.customers.index', 'partner.customers.show') ? 'bg-[#F4511E] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <span>My Customers</span>
                    </a>
                    <a href="{{ route('partner.customers.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('partner.customers.create') ? 'bg-[#F4511E] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <span>+ Submit Customer</span>
                    </a>
                </nav>
            </div>
            <div class="p-4 border-t border-white/10 text-xs space-y-3 bg-[#091930]">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-[#F4511E]/20 border border-[#F4511E]/40 text-orange-300 font-extrabold flex items-center justify-center shrink-0 uppercase">
                        {{ substr((string) auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-white truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 rounded-xl bg-white/10 hover:bg-[#F4511E] text-white font-bold transition cursor-pointer">Sign Out</button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-4 pb-24 sm:p-6 sm:pb-24 lg:p-10 lg:pb-10 max-w-6xl w-full mx-auto min-w-0">
            @yield('content')
        </main>
    </div>

    @php
        $partnerMobileItems = [
            ['label' => 'Home', 'route' => 'partner.dashboard', 'match' => 'partner.dashboard', 'icon' => 'home'],
            ['label' => 'Referrals', 'route' => 'partner.customers.index', 'match' => ['partner.customers.index', 'partner.customers.show'], 'icon' => 'users'],
            ['label' => 'Add Client', 'route' => 'partner.customers.create', 'match' => 'partner.customers.create', 'icon' => 'user-plus'],
        ];
        $partnerMobileMore = [
            ['label' => 'Partner Dashboard', 'route' => 'partner.dashboard', 'match' => 'partner.dashboard'],
            ['label' => 'My Customers', 'route' => 'partner.customers.index', 'match' => ['partner.customers.index', 'partner.customers.show']],
            ['label' => 'Submit Customer', 'route' => 'partner.customers.create', 'match' => 'partner.customers.create'],
        ];
    @endphp
    <x-mobile-bottom-nav
        :items="$partnerMobileItems"
        :more-items="$partnerMobileMore"
        logout-route="logout"
        portal-label="Partner"
    />

    <script>
        (function () {
            var sidebar = document.getElementById('partnerSidebar');
            var backdrop = document.getElementById('partnerDrawerBackdrop');
            var openBtn = document.getElementById('partnerDrawerToggle');
            var closeBtn = document.getElementById('partnerDrawerClose');
            function toggleDrawer(open) {
                if (!sidebar || !backdrop) return;
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
            }
            if (openBtn) openBtn.addEventListener('click', function () { toggleDrawer(true); });
            if (closeBtn) closeBtn.addEventListener('click', function () { toggleDrawer(false); });
            if (backdrop) backdrop.addEventListener('click', function () { toggleDrawer(false); });
        })();
    </script>
</body>
</html>
