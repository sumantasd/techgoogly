<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F5F6FC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Client Portal') — Tech Googly</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans antialiased text-[#0B1F3A] bg-[#F5F6FC] overflow-x-hidden">
    @php
        $navItems = [
            ['route' => 'client.dashboard', 'match' => 'client.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
            ['route' => 'client.quotations.index', 'match' => 'client.quotations.*', 'label' => 'My Quotations', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ['route' => 'client.projects.index', 'match' => 'client.projects.*', 'label' => 'My Projects', 'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
            ['route' => 'client.invoices.index', 'match' => 'client.invoices.*', 'label' => 'My Invoices', 'icon' => 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z'],
            ['route' => 'client.payments.index', 'match' => 'client.payments.*', 'label' => 'My Payments', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
            ['route' => 'client.receipts.index', 'match' => 'client.receipts.*', 'label' => 'My Receipts', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
            ['route' => 'client.dues.index', 'match' => 'client.dues.*', 'label' => 'Outstanding Dues', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['route' => 'client.milestones.index', 'match' => 'client.milestones.*', 'label' => 'Project Milestones', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
            ['route' => 'client.renewals.index', 'match' => 'client.renewals.*', 'label' => 'My Renewals', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
            ['route' => 'client.kyc.index', 'match' => 'client.kyc.*', 'label' => 'My KYC', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
            ['route' => 'client.tickets.index', 'match' => 'client.tickets.*', 'label' => 'Support Tickets', 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
            ['route' => 'client.profile.edit', 'match' => 'client.profile.*', 'label' => 'Profile & Security', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
        ];
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Top Bar -->
        <header class="lg:hidden bg-[#0B1F3A] text-white px-4 py-2.5 flex items-center justify-between border-b border-white/10 sticky top-0 z-30">
            <div class="flex items-center gap-2.5">
                <button type="button" id="clientDrawerToggle" aria-label="Toggle navigation menu"
                        class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white focus:outline-none cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <a href="{{ route('client.dashboard') }}" class="inline-flex items-center">
                    <x-admin-logo :dark="true" class="h-7 w-auto" />
                </a>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('client.dues.index') }}" aria-label="Outstanding Dues"
                   class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </a>
                <a href="{{ route('client.profile.edit') }}" aria-label="Profile & Security"
                   class="w-8 h-8 rounded-full bg-[#F4511E] text-white text-xs font-extrabold flex items-center justify-center uppercase">
                    {{ substr((string) auth()->user()->name, 0, 1) }}
                </a>
            </div>
        </header>

        <!-- Mobile Backdrop -->
        <div id="clientDrawerBackdrop" class="hidden fixed inset-0 bg-[#0B1F3A]/60 backdrop-blur-xs z-40 lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="clientSidebar"
               class="fixed inset-y-0 left-0 z-50 w-72 lg:w-64 bg-[#0B1F3A] text-white flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen transition-transform duration-200 ease-out">
            <div class="p-5 space-y-5 overflow-y-auto flex-1">
                <div class="flex items-center justify-between pb-4 border-b border-white/10">
                    <a href="{{ route('client.dashboard') }}" class="inline-flex items-center">
                        <x-admin-logo :dark="true" class="h-8 w-auto" />
                    </a>
                    <button type="button" id="clientDrawerClose" aria-label="Close navigation menu"
                            class="lg:hidden p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav class="space-y-1 text-xs sm:text-[13px] font-semibold" aria-label="Client Portal Navigation">
                    @foreach($navItems as $item)
                        @php $isActive = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ $isActive ? 'bg-[#F4511E] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                            </svg>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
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
                    <button type="submit"
                            class="w-full py-2 rounded-xl bg-white/10 hover:bg-[#F4511E] text-white font-bold transition flex items-center justify-center gap-2 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <!-- Desktop Top Bar -->
            <div class="hidden lg:flex items-center justify-between bg-white border-b border-[#E8ECF3] px-8 py-3.5 sticky top-0 z-20">
                <div class="text-xs font-semibold text-slate-500">
                    Client Portal <span class="mx-1.5 text-slate-300">/</span> <span class="text-[#0B1F3A] font-bold">@yield('title', 'Dashboard')</span>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <a href="{{ route('client.dues.index') }}" class="px-3 py-1.5 rounded-xl bg-[#F5F6FC] hover:bg-slate-200 font-bold text-[#0B1F3A] transition">Outstanding Dues</a>
                    <a href="{{ route('client.profile.edit') }}" class="px-3 py-1.5 rounded-xl border border-[#E8ECF3] hover:border-[#F4511E] font-bold text-[#0B1F3A] transition">Account</a>
                </div>
            </div>

            <main class="flex-1 p-4 pb-24 sm:p-6 sm:pb-24 lg:p-8 lg:pb-8 max-w-7xl w-full mx-auto min-w-0">
                @if(session('success'))
                    <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs sm:text-sm font-semibold text-rose-800">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    @php
        $clientMobileItems = [
            ['label' => 'Home', 'route' => 'client.dashboard', 'match' => 'client.dashboard', 'icon' => 'home'],
            ['label' => 'Projects', 'route' => 'client.projects.index', 'match' => 'client.projects.*', 'icon' => 'folder'],
            ['label' => 'Invoices', 'route' => 'client.invoices.index', 'match' => 'client.invoices.*', 'icon' => 'receipt'],
            ['label' => 'Support', 'route' => 'client.tickets.index', 'match' => 'client.tickets.*', 'icon' => 'support'],
        ];
        $clientMobileMore = [
            ['label' => 'My Quotations', 'route' => 'client.quotations.index', 'match' => 'client.quotations.*'],
            ['label' => 'My Payments', 'route' => 'client.payments.index', 'match' => 'client.payments.*'],
            ['label' => 'My Receipts', 'route' => 'client.receipts.index', 'match' => 'client.receipts.*'],
            ['label' => 'Outstanding Dues', 'route' => 'client.dues.index', 'match' => 'client.dues.*'],
            ['label' => 'Project Milestones', 'route' => 'client.milestones.index', 'match' => 'client.milestones.*'],
            ['label' => 'My Renewals', 'route' => 'client.renewals.index', 'match' => 'client.renewals.*'],
            ['label' => 'My KYC', 'route' => 'client.kyc.index', 'match' => 'client.kyc.*'],
        ];
    @endphp
    <x-mobile-bottom-nav
        :items="$clientMobileItems"
        :more-items="$clientMobileMore"
        logout-route="logout"
        portal-label="Client"
        profile-route="client.profile.edit"
    />

    <script>
        (function () {
            var sidebar = document.getElementById('clientSidebar');
            var backdrop = document.getElementById('clientDrawerBackdrop');
            var openBtn = document.getElementById('clientDrawerToggle');
            var closeBtn = document.getElementById('clientDrawerClose');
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
