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
<body class="min-h-full font-sans antialiased text-[#172B45] bg-[#F5F6FC] overflow-x-hidden">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Top Bar -->
        <header class="lg:hidden bg-[#0B1F3A] text-white px-4 py-2.5 flex items-center justify-between border-b border-white/10 sticky top-0 z-30 shadow-sm">
            <div class="flex items-center gap-2.5">
                <button type="button" id="partnerDrawerToggle" aria-label="Toggle navigation menu"
                        class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white focus:outline-none cursor-pointer transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <a href="{{ route('partner.dashboard') }}" class="inline-flex items-center">
                    <x-admin-logo :dark="true" class="h-7 w-auto" />
                </a>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('partner.kyc.index') }}" aria-label="KYC Verification"
                   class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition" title="KYC Management">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </a>
                <a href="{{ route('partner.notifications.index') }}" aria-label="Notifications"
                   class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition" title="Notifications">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </a>
                <a href="{{ route('partner.profile.edit') }}" aria-label="Partner Profile"
                   class="w-8 h-8 rounded-full bg-[#F4511E] text-white text-xs font-extrabold flex items-center justify-center uppercase shadow-xs">
                    {{ substr((string) auth()->user()->name, 0, 1) }}
                </a>
            </div>
        </header>

        <!-- Mobile Backdrop -->
        <div id="partnerDrawerBackdrop" class="hidden fixed inset-0 bg-[#0B1F3A]/60 backdrop-blur-xs z-40 lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="partnerSidebar"
               class="fixed inset-y-0 left-0 z-50 w-72 lg:w-[270px] bg-[#0B1F3A] text-white flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen transition-transform duration-200 ease-out border-r border-white/10">
            <div class="px-3.5 py-4 space-y-3 overflow-y-auto flex-1">
                <div class="flex items-center justify-between pb-3.5 px-1.5 border-b border-white/10">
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

                @php
                    $navLink = fn (string $label, string $route, array $params = [], bool $active = false) =>
                        '<a href="' . e(route($route, $params)) . '" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[12.5px] font-semibold transition-all ' . ($active ? 'bg-[#F4511E] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white') . '">'
                        . '<span class="w-1.5 h-1.5 rounded-full shrink-0 ' . ($active ? 'bg-white' : 'bg-slate-500') . '"></span>'
                        . '<span class="truncate">' . e($label) . '</span></a>';

                    $groups = [
                        [
                            'id' => 'dashboard',
                            'title' => 'Dashboard',
                            'open' => request()->routeIs('partner.dashboard'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
                            'items' => [
                                ['Partner Dashboard', 'partner.dashboard', [], request()->routeIs('partner.dashboard')],
                            ],
                        ],
                        [
                            'id' => 'customers',
                            'title' => 'Customer Management',
                            'open' => request()->routeIs('partner.customers.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>',
                            'items' => [
                                ['My Customers', 'partner.customers.index', [], request()->routeIs('partner.customers.index') && !request('approval_status') && !request('status')],
                                ['Submit New Customer', 'partner.customers.create', [], request()->routeIs('partner.customers.create')],
                                ['Pending Approvals', 'partner.customers.index', ['approval_status' => 'pending_approval'], request('approval_status') === 'pending_approval' || request('approval_status') === 'pending'],
                                ['Active Customers', 'partner.customers.index', ['status' => 'active'], request('status') === 'active'],
                            ],
                        ],
                        [
                            'id' => 'projects',
                            'title' => 'Projects',
                            'open' => request()->routeIs('partner.projects.*', 'partner.milestones.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
                            'items' => [
                                ['My Projects', 'partner.projects.index', [], request()->routeIs('partner.projects.index') && !request('status')],
                                ['Active Projects', 'partner.projects.index', ['status' => 'in_progress'], request()->routeIs('partner.projects.index') && request('status') === 'in_progress'],
                                ['Completed Projects', 'partner.projects.index', ['status' => 'completed'], request()->routeIs('partner.projects.index') && request('status') === 'completed'],
                                ['Project Milestones', 'partner.milestones.index', [], request()->routeIs('partner.milestones.index')],
                                ['Project Progress', 'partner.projects.progress', [], request()->routeIs('partner.projects.progress')],
                            ],
                        ],
                        [
                            'id' => 'services',
                            'title' => 'Services & Renewals',
                            'open' => request()->routeIs('partner.services.*', 'partner.payments.*', 'partner.renewals.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2"/>',
                            'items' => [
                                ['Customer Services', 'partner.services.index', [], request()->routeIs('partner.services.index') && !request('category')],
                                ['Domain Renewals', 'partner.services.index', ['category' => 'domain'], request('category') === 'domain'],
                                ['Hosting & Server Renewals', 'partner.services.index', ['category' => 'hosting'], request('category') === 'hosting'],
                                ['SSL Renewals', 'partner.services.index', ['category' => 'ssl'], request('category') === 'ssl'],
                                ['API & Integration Renewals', 'partner.services.index', ['category' => 'api_integration'], request('category') === 'api_integration'],
                                ['Maintenance & AMC Renewals', 'partner.services.index', ['category' => 'amc'], request('category') === 'amc'],
                                ['Upcoming Renewals', 'partner.services.renewals', ['filter' => 'upcoming'], request()->routeIs('partner.services.renewals') && request('filter') === 'upcoming'],
                                ['Overdue Renewals', 'partner.services.renewals', ['filter' => 'overdue'], request()->routeIs('partner.services.renewals') && request('filter') === 'overdue'],
                                ['Renewal History', 'partner.services.renewals', ['filter' => 'history'], request()->routeIs('partner.services.renewals') && request('filter') === 'history'],
                            ],
                        ],
                        [
                            'id' => 'commissions',
                            'title' => 'Finance & Commission',
                            'open' => request()->routeIs('partner.commissions.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                            'items' => [
                                ['Commission Dashboard', 'partner.commissions.index', [], request()->routeIs('partner.commissions.index') && !request('status')],
                                ['My Commissions', 'partner.commissions.index', ['status' => ''], false],
                                ['Pending Commissions', 'partner.commissions.index', ['status' => 'pending'], request('status') === 'pending'],
                                ['Approved Commissions', 'partner.commissions.index', ['status' => 'approved'], request('status') === 'approved'],
                                ['Paid Commissions', 'partner.commissions.index', ['status' => 'paid'], request('status') === 'paid'],
                                ['Payout History', 'partner.commissions.payouts', [], request()->routeIs('partner.commissions.payouts')],
                                ['Outstanding Balance', 'partner.commissions.outstanding', [], request()->routeIs('partner.commissions.outstanding')],
                            ],
                        ],
                        [
                            'id' => 'kyc',
                            'title' => 'KYC Management',
                            'open' => request()->routeIs('partner.kyc.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
                            'items' => [
                                ['KYC Dashboard', 'partner.kyc.index', [], request()->routeIs('partner.kyc.index')],
                                ['Submit KYC', 'partner.kyc.submit', [], request()->routeIs('partner.kyc.submit')],
                                ['KYC History', 'partner.kyc.history', [], request()->routeIs('partner.kyc.history')],
                            ],
                        ],
                        [
                            'id' => 'support',
                            'title' => 'Support & Communication',
                            'open' => request()->routeIs('partner.tickets.*', 'partner.notifications.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>',
                            'items' => [
                                ['Support Tickets', 'partner.tickets.index', [], request()->routeIs('partner.tickets.index', 'partner.tickets.show')],
                                ['Create Support Ticket', 'partner.tickets.create', [], request()->routeIs('partner.tickets.create')],
                                ['Notifications', 'partner.notifications.index', [], request()->routeIs('partner.notifications.index')],
                            ],
                        ],
                        [
                            'id' => 'account',
                            'title' => 'Account',
                            'open' => request()->routeIs('partner.profile.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
                            'items' => [
                                ['Partner Profile', 'partner.profile.edit', [], request()->routeIs('partner.profile.edit') && request('tab') !== 'password'],
                                ['Profile & Security', 'partner.profile.edit', ['tab' => 'security'], request('tab') === 'security'],
                                ['Change Password', 'partner.profile.edit', ['tab' => 'password'], request('tab') === 'password'],
                            ],
                        ],
                    ];
                @endphp

                <nav class="space-y-1.5" aria-label="Partner Portal Navigation">
                    @foreach($groups as $group)
                        <details class="group/nav rounded-xl" @if($group['open']) open @endif>
                            <summary class="flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl text-[11px] font-bold uppercase tracking-[0.08em] text-slate-300 hover:bg-white/5 hover:text-white cursor-pointer list-none select-none transition">
                                <span class="flex items-center gap-2 min-w-0">
                                    <svg class="w-4 h-4 text-[#F4511E] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        {!! $group['icon'] !!}
                                    </svg>
                                    <span class="truncate">{{ $group['title'] }}</span>
                                </span>
                                <svg class="w-3.5 h-3.5 text-slate-400 transition-transform group-open/nav:rotate-180 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </summary>
                            <div class="mt-1 space-y-0.5 pl-2">
                                @foreach($group['items'] as [$label, $routeName, $params, $isActive])
                                    {!! $navLink($label, $routeName, $params, $isActive) !!}
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </nav>
            </div>

            <div class="p-4 border-t border-white/10 text-xs space-y-3 bg-[#091930]">
                <a href="{{ route('partner.profile.edit') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-full bg-[#F4511E]/20 border border-[#F4511E]/40 text-orange-300 font-extrabold flex items-center justify-center shrink-0 uppercase group-hover:bg-[#F4511E] group-hover:text-white transition">
                        {{ substr((string) auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-white truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</div>
                    </div>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 rounded-xl bg-white/10 hover:bg-[#F4511E] text-white font-bold transition cursor-pointer">Sign Out</button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-4 pb-24 sm:p-6 sm:pb-24 lg:p-8 lg:pb-8 max-w-7xl w-full mx-auto min-w-0">
            @yield('content')
        </main>
    </div>

    @php
        $partnerMobileItems = [
            ['label' => 'Home', 'route' => 'partner.dashboard', 'match' => 'partner.dashboard', 'icon' => 'home'],
            ['label' => 'Customers', 'route' => 'partner.customers.index', 'match' => ['partner.customers.*'], 'icon' => 'users'],
            ['label' => 'Services', 'route' => 'partner.services.index', 'match' => ['partner.services.index', 'partner.services.show'], 'icon' => 'kanban'],
            ['label' => 'Commission', 'route' => 'partner.commissions.index', 'match' => ['partner.commissions.*'], 'icon' => 'wallet'],
        ];
        $partnerMobileMore = [
            ['label' => 'Projects', 'route' => 'partner.projects.index', 'match' => ['partner.projects.*', 'partner.milestones.*']],
            ['label' => 'Renewals', 'route' => 'partner.services.renewals', 'match' => ['partner.services.renewals', 'partner.payments.*']],
            ['label' => 'KYC', 'route' => 'partner.kyc.index', 'match' => 'partner.kyc.*'],
            ['label' => 'Support Tickets', 'route' => 'partner.tickets.index', 'match' => 'partner.tickets.*'],
            ['label' => 'Notifications', 'route' => 'partner.notifications.index', 'match' => 'partner.notifications.*'],
        ];
    @endphp
    <x-mobile-bottom-nav
        :items="$partnerMobileItems"
        :more-items="$partnerMobileMore"
        logout-route="logout"
        portal-label="Partner"
        profile-route="partner.profile.edit"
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
    @stack('scripts')
</body>
</html>
