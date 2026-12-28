<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Tech Googly Admin</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* ADMIN SHELL & GRID SYSTEM - TECH GOOGLY ENTERPRISE ARCHITECTURE */
        .admin-shell {
            min-height: 100vh;
            width: 100%;
            background-color: #F5F6FC;
        }

        .mobile-backdrop {
            position: fixed;
            inset: 0;
            z-index: 40;
            background-color: rgba(11, 31, 58, 0.55);
            backdrop-filter: blur(4px);
        }

        .admin-layout-grid {
            display: grid;
            grid-template-columns: 1fr;
            min-height: 100vh;
            width: 100%;
        }

        @media (min-width: 1024px) {
            .mobile-backdrop {
                display: none !important;
            }
            .admin-layout-grid {
                grid-template-columns: 270px minmax(0, 1fr) !important;
            }
        }

        .admin-sidebar {
            width: 270px;
            background-color: #0B1F3A;
            color: #cbd5e1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Mobile drawer behavior */
        @media (max-width: 1023.98px) {
            .admin-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 50;
                height: 100vh;
                transition: transform 0.3s ease-in-out;
            }
            .admin-sidebar.sidebar-closed {
                transform: translateX(-100%);
            }
            .admin-sidebar.sidebar-open {
                transform: translateX(0);
            }
        }

        /* Desktop static/sticky behavior - ALWAYS stationary in Column 1 */
        @media (min-width: 1024px) {
            .admin-sidebar {
                position: sticky !important;
                top: 0 !important;
                height: 100vh !important;
                align-self: start !important;
                width: 270px !important;
                min-width: 270px !important;
                max-width: 270px !important;
                z-index: 30 !important;
                transform: none !important;
            }
        }

        .admin-main-column {
            min-width: 0;
            width: 100%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #F5F6FC;
        }

        .admin-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #E8ECF3;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 20;
            height: 4rem;
            width: 100%;
        }
        @media (min-width: 640px) {
            .admin-topbar {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }

        .admin-main-content {
            flex: 1 1 0%;
            padding: 1.5rem;
            max-width: 80rem;
            margin-left: auto;
            margin-right: auto;
            width: 100%;
        }
        @media (min-width: 640px) {
            .admin-main-content {
                padding: 2rem;
            }
        }

        .admin-footer {
            background-color: #ffffff;
            border-top: 1px solid #E8ECF3;
            padding: 1rem 1.5rem;
            font-size: 0.75rem;
            color: #64748b;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-top: auto;
        }
        @media (min-width: 640px) {
            .admin-footer {
                flex-direction: row;
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }
    </style>
</head>
<body class="h-full font-sans antialiased text-[#172B45] bg-[#F5F6FC] selection:bg-[#F4511E] selection:text-white"
      x-data="{ sidebarOpen: false, searchOpen: false, profileOpen: false, notifOpen: false }"
      @keydown.window.meta.k.prevent="searchOpen = true"
      @keydown.window.ctrl.k.prevent="searchOpen = true">

    <!-- ADMIN SHELL -->
    <div class="admin-shell">

        <!-- MOBILE BACKDROP - OUTSIDE GRID CONTAINER -->
        <div x-show="sidebarOpen" 
             x-cloak 
             @click="sidebarOpen = false" 
             class="mobile-backdrop"></div>

        <!-- MAIN LAYOUT GRID (Column 1: Sidebar 270px | Column 2: Main Column) -->
        <div class="admin-layout-grid">

            <!-- STRUCTURAL CHILD 1: SIDEBAR (270px) -->
            <aside class="admin-sidebar"
                   :class="sidebarOpen ? 'sidebar-open' : 'sidebar-closed'">

                <!-- Sidebar Header & Official Logo -->
                <div class="px-5 border-b border-white/10 flex items-center justify-between shrink-0 h-16">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center focus:outline-none">
                        <x-admin-logo :dark="true" class="h-8 w-auto" />
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-slate-300 hover:text-white p-1.5 rounded-lg" aria-label="Close sidebar">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                @php
                    $u = Auth::user();
                    $canCms = $u && ($u->hasPermission('cms.view') || $u->hasPermission('cms.manage'));
                    $canCmsManage = $u && $u->hasPermission('cms.manage');
                    $canLeads = $u && $u->hasPermission('leads.view');
                    $canCustomers = $u && $u->hasPermission('customers.view');
                    $canPartners = $u && $u->hasPermission('partners.view');
                    $canProjects = $u && $u->hasPermission('projects.view');
                    $canStaff = $u && $u->hasPermission('staff.view');
                    $canQuotations = $u && $u->hasPermission('quotations.view');
                    $canInvoices = $u && $u->hasPermission('invoices.view');
                    $canPayments = $u && $u->hasPermission('payments.view');
                    $canExpenses = $u && $u->hasPermission('expenses.view');
                    $canVendors = $u && $u->hasPermission('vendors.view');
                    $canCommissions = $u && $u->hasPermission('commissions.view');
                    $canRenewals = $u && $u->hasPermission('renewals.view');
                    $canTickets = $u && $u->hasPermission('tickets.view');
                    $canKyc = $u && $u->hasPermission('kyc.view');
                    $canDomains = $u && $u->hasPermission('domains.view');
                    $canHosting = $u && $u->hasPermission('hosting.view');
                    $canIntegrations = $u && $u->hasPermission('integrations.view');
                    $canAmc = $u && $u->hasPermission('amc.view');
                    $canContracts = $u && $u->hasPermission('contracts.view');
                    $canReports = $u && $u->hasPermission('reports.view');
                    $isAdminUser = $u && $u->isAdmin();

                    $websiteActive = request()->routeIs('admin.cms.pages.*', 'admin.cms.homepage.*', 'admin.cms.navigation.*', 'admin.cms.header-footer.*', 'admin.cms.media.*');
                    $contentActive = request()->routeIs('admin.cms.services.*', 'admin.cms.service-categories.*', 'admin.cms.solutions.*', 'admin.cms.industries.*', 'admin.cms.ai.*', 'admin.cms.testimonials.*', 'admin.cms.client-logos.*', 'admin.cms.team-members.*', 'admin.cms.faqs.*', 'admin.cms.faq-categories.*', 'admin.cms.pricing.*');
                    $workCmsActive = request()->routeIs('admin.cms.work.*', 'admin.cms.portfolio.*', 'admin.cms.case-studies.*', 'admin.cms.success-stories.*');
                    $journalCmsActive = request()->routeIs('admin.cms.journal.*', 'admin.cms.blog-posts.*', 'admin.cms.blog-categories.*', 'admin.cms.blog-tags.*', 'admin.cms.blog-authors.*');
                    $crmActive = request()->routeIs('admin.leads.*', 'admin.quotations.*');
                    $businessActive = request()->routeIs('admin.customers.*', 'admin.kyc.*', 'admin.projects.*', 'admin.domains.*', 'admin.hosting.*', 'admin.integrations.*', 'admin.amc.*', 'admin.contracts.*');
                    $supportActive = request()->routeIs('admin.tickets.*');
                    $partnerActive = request()->routeIs('admin.partners.*', 'admin.cms.partners.*');
                    $financeActive = request()->routeIs('admin.finance.*', 'admin.invoices.*', 'admin.payments.*', 'admin.receipts.*', 'admin.payment-gateway.*', 'admin.expenses.*', 'admin.vendors.*', 'admin.vendor-bills.*', 'admin.recurring-expenses.*', 'admin.commissions.*');
                    $paymentGatewayActive = request()->routeIs('admin.payment-gateway.*');
                    $expenseVendorActive = request()->routeIs('admin.expenses.*', 'admin.vendors.*', 'admin.vendor-bills.*', 'admin.recurring-expenses.*');
                    $commissionActive = request()->routeIs('admin.commissions.*');
                    $hrActive = request()->routeIs('admin.staff.*', 'admin.access.users.*', 'admin.cms.careers.*');
                    $commActive = request()->routeIs('admin.communications.*');
                    $seoActive = request()->routeIs('admin.cms.settings.*') || ($canLeads && request('type') === 'newsletter');
                    $reportsActive = request()->routeIs('admin.projects.dashboard');
                    $systemActive = request()->routeIs('admin.access.roles.*', 'admin.access.activity-logs', 'admin.profile');
                @endphp

                <!-- Scrollable Sidebar Navigation -->
                <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-3 tg-sidebar-scroll" aria-label="Admin Navigation">

                    <!-- 1. OVERVIEW -->
                    <div class="space-y-1">
                        <div class="px-3 text-[10px] font-bold tracking-[0.14em] text-slate-400 uppercase">Overview</div>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold text-[13px] transition {{ request()->routeIs('admin.dashboard') ? 'tg-nav-active' : 'tg-nav-item' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                            <span>Dashboard</span>
                        </a>
                        @if($canProjects)
                            <a href="{{ route('admin.projects.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl font-semibold text-xs transition {{ request()->routeIs('admin.projects.dashboard') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
                                <span>Project Dashboard</span>
                            </a>
                        @endif
                    </div>

                    <!-- 2. WEBSITE MANAGEMENT -->
                    @if($canCms)
                        <div class="space-y-1" x-data="{ open: {{ $websiteActive ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>Website Management</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                <a href="{{ route('admin.cms.pages.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.pages.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Pages</span>
                                </a>
                                <a href="{{ route('admin.cms.homepage.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.homepage.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3"/></svg>
                                    <span>Homepage Management</span>
                                </a>
                                <a href="{{ route('admin.cms.navigation.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.navigation.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
                                    <span>Header &amp; Navigation</span>
                                </a>
                                <a href="{{ route('admin.cms.header-footer.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.header-footer.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 15h18"/></svg>
                                    <span>Footer Management</span>
                                </a>
                                <a href="{{ route('admin.cms.media.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.media.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                                    <span>Media Library</span>
                                </a>
                            </div>
                        </div>

                        <!-- 3. CONTENT MANAGEMENT -->
                        <div class="space-y-1" x-data="{ open: {{ $contentActive ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>Content Management</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                <a href="{{ route('admin.cms.services.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.services.*', 'admin.cms.service-categories.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                    <span>Services</span>
                                </a>
                                <a href="{{ route('admin.cms.solutions.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.solutions.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                                    <span>Solutions</span>
                                </a>
                                <a href="{{ route('admin.cms.industries.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.industries.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    <span>Industries</span>
                                </a>
                                <a href="{{ route('admin.cms.portfolio.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.portfolio.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/></svg>
                                    <span>Portfolio / Projects</span>
                                </a>
                                <a href="{{ route('admin.cms.case-studies.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.case-studies.*', 'admin.cms.success-stories.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    <span>Case Studies &amp; Stories</span>
                                </a>
                                <a href="{{ route('admin.cms.ai.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.ai.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    <span>AI Solutions</span>
                                </a>
                                <a href="{{ route('admin.cms.blog-posts.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.blog-posts.*', 'admin.cms.blog-categories.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/></svg>
                                    <span>Insights / Blog</span>
                                </a>
                                <a href="{{ route('admin.cms.testimonials.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.testimonials.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                    <span>Testimonials</span>
                                </a>
                                <a href="{{ route('admin.cms.client-logos.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.client-logos.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>Client Logos</span>
                                </a>
                                <a href="{{ route('admin.cms.team-members.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.team-members.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
                                    <span>Team Members</span>
                                </a>
                                <a href="{{ route('admin.cms.faqs.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.faqs.*', 'admin.cms.faq-categories.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3m.08 4h.01"/></svg>
                                    <span>FAQs</span>
                                </a>
                                <a href="{{ route('admin.cms.pricing.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.pricing.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Pricing</span>
                                </a>
                            </div>
                        </div>

                        <!-- 3B. WORK MANAGEMENT -->
                        <div class="space-y-1" x-data="{ open: {{ $workCmsActive ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>Work Management</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                <a href="{{ route('admin.cms.work.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.work.dashboard') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>Work Dashboard</span>
                                </a>
                                <a href="{{ route('admin.cms.portfolio.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.portfolio.*') && !request('classification') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>All Projects</span>
                                </a>
                                <a href="{{ route('admin.cms.portfolio.index', ['classification' => 'portfolio']) }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request('classification') === 'portfolio' ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>Portfolio Management</span>
                                </a>
                                <a href="{{ route('admin.cms.case-studies.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.case-studies.*', 'admin.cms.success-stories.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>Case Studies</span>
                                </a>
                                <a href="{{ route('admin.cms.work.featured') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.work.featured') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>Featured Projects</span>
                                </a>
                                <a href="{{ route('admin.cms.work.taxonomy') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.work.taxonomy') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>Industries &amp; Categories</span>
                                </a>
                            </div>
                        </div>

                        <!-- 3C. INSIGHTS & JOURNAL -->
                        <div class="space-y-1" x-data="{ open: {{ $journalCmsActive ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>Insights &amp; Journal</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                <a href="{{ route('admin.cms.journal.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.journal.dashboard') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>Journal Dashboard</span>
                                </a>
                                <a href="{{ route('admin.cms.blog-posts.create') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.blog-posts.create') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>Create New Post</span>
                                </a>
                                <a href="{{ route('admin.cms.blog-posts.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.blog-posts.index', 'admin.cms.blog-posts.edit') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>All Posts</span>
                                </a>
                                <a href="{{ route('admin.cms.blog-categories.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.blog-categories.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>Categories</span>
                                </a>
                                <a href="{{ route('admin.cms.blog-tags.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.blog-tags.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>Tags</span>
                                </a>
                                <a href="{{ route('admin.cms.blog-authors.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.blog-authors.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>Authors</span>
                                </a>
                                <a href="{{ route('admin.cms.blog-posts.scheduled') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.blog-posts.scheduled') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <span>Scheduled Posts</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- 4. CRM & SALES -->
                    @if($canLeads || $canQuotations || $isAdminUser)
                        <div class="space-y-1" x-data="{ open: {{ $crmActive ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>CRM &amp; Sales</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                @if($canLeads)
                                    <a href="{{ route('admin.leads.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.leads.*') && !request()->filled('type') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span>Leads &amp; Enquiries</span>
                                    </a>
                                    <a href="{{ route('admin.leads.index', ['type' => 'contact']) }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.leads.*') && request('type') === 'contact' ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        <span>Contact Messages</span>
                                    </a>
                                @endif
                                @if($canQuotations)
                                    <a href="{{ route('admin.quotations.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.quotations.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Quotations</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- 5. BUSINESS MANAGEMENT -->
                    @if($canCustomers || $canProjects || $canDomains || $canHosting || $canIntegrations || $canAmc || $canContracts || $canTickets)
                        <div class="space-y-1" x-data="{ open: {{ $businessActive ? 'true' : 'true' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>Business Management</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                @if($canCustomers)
                                    <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.customers.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <span>Customers</span>
                                    </a>
                                @endif
                                @if($canProjects)
                                    <a href="{{ route('admin.projects.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.projects.index', 'admin.projects.create', 'admin.projects.show', 'admin.projects.edit') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                                        <span>Projects</span>
                                    </a>
                                    <a href="{{ route('admin.projects.kanban') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.projects.kanban') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h4v12H4V6zm6 0h4v8h-4V6zm6 0h4v10h-4V6z"/></svg>
                                        <span>Kanban Board</span>
                                    </a>
                                @endif
                                @if($canDomains)
                                    <a href="{{ route('admin.domains.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.domains.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                                        <span>Domains</span>
                                    </a>
                                @endif
                                @if($canHosting)
                                    <a href="{{ route('admin.hosting.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.hosting.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="7" rx="2"/><rect x="2" y="14" width="20" height="7" rx="2"/><path stroke-linecap="round" d="M6 6.5h.01M6 17.5h.01"/></svg>
                                        <span>Hosting &amp; Servers</span>
                                    </a>
                                @endif
                                @if($canIntegrations)
                                    <a href="{{ route('admin.integrations.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.integrations.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        <span>API &amp; Integrations</span>
                                    </a>
                                @endif
                                @if($canAmc)
                                    <a href="{{ route('admin.amc.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.amc.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        <span>Maintenance &amp; AMC</span>
                                    </a>
                                @endif
                                @if($canContracts)
                                    <a href="{{ route('admin.contracts.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.contracts.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Contracts &amp; Agreements</span>
                                    </a>
                                @endif
                                @if($canKyc || $isAdminUser)
                                    <a href="{{ route('admin.kyc.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.kyc.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        <span>KYC Management</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- 5B. SUPPORT MANAGEMENT -->
                    @if($canTickets || $isAdminUser)
                        <div class="space-y-1" x-data="{ open: {{ $supportActive ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>Support Management</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                <a href="{{ route('admin.tickets.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.tickets.dashboard') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h2l2-7 4 14 3-9 2 2h5"/></svg>
                                    <span>Support Dashboard</span>
                                </a>
                                <a href="{{ route('admin.tickets.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.tickets.index') && !request('preset') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                    <span>All Tickets</span>
                                </a>
                                <a href="{{ route('admin.tickets.index', ['preset' => 'open']) }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request('preset') === 'open' ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/></svg>
                                    <span>Open Tickets</span>
                                </a>
                                <a href="{{ route('admin.tickets.index', ['preset' => 'unassigned']) }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request('preset') === 'unassigned' ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Unassigned Tickets</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- 6. PARTNER MANAGEMENT -->
                    @if($canPartners || $canCms)
                        <div class="space-y-1" x-data="{ open: {{ $partnerActive ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>Partner Management</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                @if($canPartners)
                                    <a href="{{ route('admin.partners.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.partners.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M12 14a4 4 0 100-8 4 4 0 000 8z"/></svg>
                                        <span>Channel Partners</span>
                                    </a>
                                @endif
                                @if($canCms)
                                    <a href="{{ route('admin.cms.partners.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.partners.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3"/></svg>
                                        <span>Public Ecosystem Partners</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- 7. FINANCE & ACCOUNTING -->
                    @if($isAdminUser || $canInvoices || $canPayments)
                        <div class="space-y-1" x-data="{ open: {{ $financeActive ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>Finance &amp; Accounting</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                @if($canInvoices)
                                    <a href="{{ route('admin.finance.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.finance.dashboard') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <span>Finance Dashboard</span>
                                    </a>
                                    <a href="{{ route('admin.invoices.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.invoices.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <span>Invoices &amp; Billing</span>
                                    </a>
                                    <a href="{{ route('admin.finance.dues') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.finance.dues') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <span>Outstanding Dues</span>
                                    </a>
                                @endif
                                @if($canPayments)
                                    <div class="space-y-0.5" x-data="{ open: {{ $paymentGatewayActive ? 'true' : 'false' }} }">
                                        <button type="button" @click="open = !open"
                                                class="w-full flex items-center justify-between px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $paymentGatewayActive ? 'bg-white/10 text-white' : 'tg-nav-item' }}">
                                            <span class="flex items-center gap-2.5">
                                                <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                                <span>Payment Gateway</span>
                                            </span>
                                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                        </button>
                                        <div x-show="open" x-collapse class="space-y-0.5 pl-4 border-l border-white/10 ml-3">
                                            <a href="{{ route('admin.payment-gateway.dashboard') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.payment-gateway.dashboard') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                                <span>Gateway Dashboard</span>
                                            </a>
                                            <a href="{{ route('admin.payment-gateway.settings') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.payment-gateway.settings') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                                <span>Gateway Settings</span>
                                            </a>
                                            <a href="{{ route('admin.payment-gateway.fees') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.payment-gateway.fees') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                                <span>Platform Fee Settings</span>
                                            </a>
                                            <a href="{{ route('admin.payment-gateway.transactions') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.payment-gateway.transactions') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                                <span>Online Transactions</span>
                                            </a>
                                            <a href="{{ route('admin.payment-gateway.refunds') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.payment-gateway.refunds') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                                <span>Refund Management</span>
                                            </a>
                                            <a href="{{ route('admin.payment-gateway.milestones') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.payment-gateway.milestones') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                                <span>Project Milestones</span>
                                            </a>
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.payments.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <span>Payments</span>
                                    </a>
                                    <a href="{{ route('admin.receipts.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.receipts.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <span>Receipts</span>
                                    </a>
                                    <a href="{{ route('admin.billing-settings.edit') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.billing-settings.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <span>Invoice &amp; Bank Settings</span>
                                    </a>
                                @endif
                                @if($canExpenses || $canVendors || $isAdminUser)
                                    <div class="space-y-0.5" x-data="{ open: {{ $expenseVendorActive ? 'true' : 'false' }} }">
                                        <button type="button" @click="open = !open"
                                                class="w-full flex items-center justify-between px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $expenseVendorActive ? 'bg-white/10 text-white' : 'tg-nav-item' }}">
                                            <span class="flex items-center gap-2.5">
                                                <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                                <span>Expenses &amp; Vendors</span>
                                            </span>
                                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                        </button>
                                        <div x-show="open" x-collapse class="space-y-0.5 pl-4 border-l border-white/10 ml-3">
                                            @if($canExpenses || $isAdminUser)
                                                <a href="{{ route('admin.expenses.dashboard') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.expenses.dashboard') ? 'tg-nav-active' : 'tg-nav-item' }}"><span>Expense Dashboard</span></a>
                                                <a href="{{ route('admin.expenses.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.expenses.index', 'admin.expenses.show', 'admin.expenses.edit') ? 'tg-nav-active' : 'tg-nav-item' }}"><span>All Expenses</span></a>
                                                <a href="{{ route('admin.expenses.create') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.expenses.create') ? 'tg-nav-active' : 'tg-nav-item' }}"><span>Add Expense</span></a>
                                                <a href="{{ route('admin.expenses.categories') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.expenses.categories') ? 'tg-nav-active' : 'tg-nav-item' }}"><span>Expense Categories</span></a>
                                            @endif
                                            @if($canVendors || $isAdminUser)
                                                <a href="{{ route('admin.vendors.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.vendors.*') ? 'tg-nav-active' : 'tg-nav-item' }}"><span>Vendors</span></a>
                                                <a href="{{ route('admin.vendor-bills.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.vendor-bills.*') ? 'tg-nav-active' : 'tg-nav-item' }}"><span>Vendor Bills</span></a>
                                            @endif
                                            @if($canExpenses || $isAdminUser)
                                                <a href="{{ route('admin.recurring-expenses.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.recurring-expenses.*') ? 'tg-nav-active' : 'tg-nav-item' }}"><span>Recurring Expenses</span></a>
                                                <a href="{{ route('admin.expenses.reports') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.expenses.reports') ? 'tg-nav-active' : 'tg-nav-item' }}"><span>Expense Reports</span></a>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                                @if($canCommissions || $isAdminUser)
                                    <div class="space-y-0.5" x-data="{ open: {{ $commissionActive ? 'true' : 'false' }} }">
                                        <button type="button" @click="open = !open"
                                                class="w-full flex items-center justify-between px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $commissionActive ? 'bg-white/10 text-white' : 'tg-nav-item' }}">
                                            <span class="flex items-center gap-2.5">
                                                <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 10v1m9-6a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <span>Commissions &amp; Payouts</span>
                                            </span>
                                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                        </button>
                                        <div x-show="open" x-collapse class="space-y-0.5 pl-4 border-l border-white/10 ml-3">
                                            <a href="{{ route('admin.commissions.dashboard') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.commissions.dashboard') ? 'tg-nav-active' : 'tg-nav-item' }}"><span>Commission Dashboard</span></a>
                                            <a href="{{ route('admin.commissions.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.commissions.index', 'admin.commissions.show') ? 'tg-nav-active' : 'tg-nav-item' }}"><span>All Commissions</span></a>
                                            @if($isAdminUser || ($u && $u->hasPermission('commissions.configure')))
                                                <a href="{{ route('admin.commissions.create') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.commissions.create') ? 'tg-nav-active' : 'tg-nav-item' }}"><span>Generate Commission</span></a>
                                            @endif
                                            <a href="{{ route('admin.commissions.payouts') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('admin.commissions.payouts*') ? 'tg-nav-active' : 'tg-nav-item' }}"><span>Payout Management</span></a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- 8. HR & STAFF MANAGEMENT -->
                    @if($isAdminUser || $canStaff || $canCms)
                        <div class="space-y-1" x-data="{ open: {{ $hrActive ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>HR &amp; Staff Management</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                @if($isAdminUser || $canStaff)
                                    <a href="{{ route('admin.staff.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.staff.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span>Staff Directory</span>
                                    </a>
                                @endif
                                @if($isAdminUser)
                                    <a href="{{ route('admin.access.users.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.access.users.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
                                        <span>Users &amp; Portal Accounts</span>
                                    </a>
                                @endif
                                @if($canCms)
                                    <a href="{{ route('admin.cms.careers.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.careers.index', 'admin.cms.careers.create', 'admin.cms.careers.edit') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        <span>Careers &amp; Openings</span>
                                    </a>
                                    <a href="{{ route('admin.cms.careers.applications') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.careers.applications') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Job Applications</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- 9. RENEWALS & SUBSCRIPTIONS -->
                    @if($isAdminUser || $canRenewals)
                        <div class="space-y-1" x-data="{ open: {{ request()->routeIs('admin.renewals.*') ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>Renewals &amp; Subscriptions</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                <a href="{{ route('admin.renewals.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.renewals.index', 'admin.renewals.show') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>Renewal Dashboard</span>
                                </a>
                                <a href="{{ route('admin.renewals.index', ['tab' => 'overdue']) }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.renewals.index') && request('tab') === 'overdue' ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Overdue Renewals</span>
                                </a>
                                @if($isAdminUser || ($u && $u->hasPermission('renewals.manage')))
                                    <a href="{{ route('admin.renewals.settings') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.renewals.settings') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <span>Reminder Settings</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- 10. COMMUNICATIONS -->
                    @if($isAdminUser)
                        <div class="space-y-1" x-data="{ open: {{ $commActive ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>Communications</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                <a href="{{ route('admin.communications.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.communications.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <span>Communication Center</span>
                                </a>
                                <a href="{{ route('admin.communications.index') }}#rules" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:bg-white/10 hover:text-white transition">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6z"/></svg>
                                    <span>Email Templates &amp; Events</span>
                                </a>
                                <a href="{{ route('admin.communications.index') }}#logs" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:bg-white/10 hover:text-white transition">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    <span>Email Logs</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- 11. SEO & MARKETING -->
                    @if($canCmsManage || $canLeads)
                        <div class="space-y-1" x-data="{ open: {{ $seoActive ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>SEO &amp; Marketing</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                @if($canCmsManage)
                                    <a href="{{ route('admin.cms.settings.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.settings.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                        <span>SEO &amp; Site Metadata</span>
                                    </a>
                                @endif
                                @if($canLeads)
                                    <a href="{{ route('admin.leads.index', ['type' => 'newsletter']) }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.leads.*') && request('type') === 'newsletter' ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7"/></svg>
                                        <span>Newsletter</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- 12. REPORTS & ANALYTICS -->
                    @if($canProjects || $isAdminUser || $canReports)
                        <div class="space-y-1" x-data="{ open: {{ $reportsActive ? 'true' : 'false' }} }">
                            <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                                <span>Reports &amp; Analytics</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                                @if($canProjects)
                                    <a href="{{ route('admin.projects.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.projects.dashboard') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                        <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                        <span>Project &amp; Workload</span>
                                    </a>
                                @endif
                                <div class="flex items-center justify-between px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-500 cursor-default">
                                    <span>Financial Reports</span>
                                    <span class="text-[9px] uppercase px-1.5 py-0.5 rounded bg-white/5 text-slate-400">Soon</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- 13. SYSTEM & SETTINGS -->
                    <div class="space-y-1 pt-2 border-t border-white/10" x-data="{ open: {{ $systemActive ? 'true' : 'false' }} }">
                        <button type="button" @click="open = !open" class="w-full flex items-center justify-between px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-[#8FA3BD] hover:text-white uppercase transition-colors">
                            <span>System &amp; Settings</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-collapse x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-0.5 pl-0.5">
                            @if($isAdminUser)
                                <a href="{{ route('admin.access.roles.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.access.roles.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    <span>Roles &amp; Permissions</span>
                                </a>
                                <a href="{{ route('admin.access.activity-logs') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.access.activity-logs') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Activity Logs</span>
                                </a>
                            @endif
                            <a href="{{ route('admin.profile') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.profile') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                <span>Security Settings</span>
                            </a>
                            @if($canCmsManage)
                                <a href="{{ route('admin.cms.settings.index') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.cms.settings.*') ? 'tg-nav-active' : 'tg-nav-item' }}">
                                    <svg class="w-4 h-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>General Settings</span>
                                </a>
                            @endif
                        </div>
                    </div>

                </nav>

                <!-- Sidebar User Profile Footer -->
                <div class="px-4 py-3 border-t border-white/[0.08] bg-[#07162B]/90 flex items-center justify-between gap-2 shrink-0 h-16">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-white/10 border border-white/15 text-white font-bold text-sm flex items-center justify-center shrink-0">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-white truncate leading-tight">{{ Auth::user()->name ?? 'Admin User' }}</div>
                            <div class="text-[11px] text-[#A9B8CC] truncate mt-0.5">{{ Auth::user()->role ?? 'Super Admin' }}</div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" title="Sign Out" aria-label="Sign Out" class="p-2 rounded-lg text-[#A9B8CC] hover:text-[#FF8A65] hover:bg-white/10 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>

            </aside>

            <!-- STRUCTURAL CHILD 2: MAIN COLUMN (Topbar + Main Content + Footer) -->
            <div class="admin-main-column pb-24 lg:pb-0">
                
                <!-- TOPBAR HEADER -->
                <header class="admin-topbar shadow-xs">
                    
                    <!-- Left: Mobile Toggle & Page Breadcrumbs -->
                    <div class="flex items-center gap-4">
                        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition min-h-[40px] min-w-[40px] flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>

                        <div class="space-y-0.5">
                            <div class="flex items-center gap-2 text-xs text-slate-400 font-medium">
                                <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition">Admin</a>
                                <span>/</span>
                                <span class="text-slate-700 font-semibold">@yield('title', 'Dashboard')</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Search, Status, Notifications & User Menu -->
                    <div class="flex items-center gap-3">

                        <!-- Global Search Button -->
                        <button @click="searchOpen = true" class="hidden sm:flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200/80 border border-slate-200 text-xs text-slate-500 font-medium transition cursor-pointer">
                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <span>Search admin...</span>
                            <kbd class="font-mono text-[10px] bg-white border border-slate-300 px-1.5 py-0.5 rounded text-slate-500 shadow-xs">⌘K</kbd>
                        </button>

                        <!-- Realtime System Status Pill -->
                        <div class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-mono font-semibold">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>System Healthy</span>
                        </div>

                        <!-- Notifications Dropdown -->
                        <div class="relative">
                            <button @click="notifOpen = !notifOpen" @click.outside="notifOpen = false" class="p-2 rounded-xl text-slate-600 hover:bg-[#F5F6FC] hover:text-[#0B1F3A] transition relative cursor-pointer" aria-label="Notifications">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-[#F4511E]"></span>
                            </button>

                            <div x-show="notifOpen" x-cloak
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-80 bg-white rounded-2xl border border-[#E8ECF3] shadow-2xl p-4 space-y-3 z-50">
                                <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-2">
                                    <span class="text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider">Notifications</span>
                                    <span class="text-[10px] text-[#F4511E] font-bold">System Status</span>
                                </div>
                                <div class="space-y-2 text-xs">
                                    <div class="p-2.5 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-[#0B1F3A]">
                                        <div class="font-bold">Admin Session Active</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">Authenticated via protected session gate.</div>
                                    </div>
                                    <div class="p-2.5 rounded-xl bg-emerald-50/70 border border-emerald-200/70 text-emerald-900">
                                        <div class="font-bold">CMS &amp; Portal Operational</div>
                                        <div class="text-[11px] text-emerald-700 mt-0.5">All modules and media library ready.</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- User Profile Dropdown -->
                        <div class="relative">
                            <button @click="profileOpen = !profileOpen" @click.outside="profileOpen = false" class="flex items-center gap-2 p-1 rounded-xl hover:bg-[#F5F6FC] transition cursor-pointer" aria-label="User menu">
                                <div class="w-8 h-8 rounded-xl bg-[#0B1F3A] text-white font-extrabold text-xs flex items-center justify-center shadow-xs">
                                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                                </div>
                                <svg class="w-4 h-4 text-slate-400 transition-transform duration-150" :class="profileOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <div x-show="profileOpen" x-cloak
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-56 bg-white rounded-2xl border border-[#E8ECF3] shadow-2xl p-2 z-50 text-xs">
                                <div class="px-3 py-2 border-b border-[#E8ECF3]">
                                    <div class="font-bold text-[#0B1F3A]">{{ Auth::user()->name }}</div>
                                    <div class="text-slate-500 font-mono text-[11px] truncate">{{ Auth::user()->email }}</div>
                                </div>
                                <a href="{{ route('admin.profile') }}" class="block px-3 py-2 rounded-xl text-[#172B45] hover:bg-[#F5F6FC] font-semibold transition">
                                    My Profile &amp; Settings
                                </a>
                                <a href="{{ route('admin.profile') }}#password" class="block px-3 py-2 rounded-xl text-[#172B45] hover:bg-[#F5F6FC] font-semibold transition">
                                    Change Password
                                </a>
                                <div class="border-t border-[#E8ECF3] my-1"></div>
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-rose-700 hover:bg-rose-50 font-bold transition cursor-pointer">
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>

                </header>

                <!-- FLASH TOAST ALERTS -->
                @if (session('status'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition
                         class="mx-6 sm:mx-8 mt-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between shadow-xs tg-toast-enter">
                        <span class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>{{ session('status') }}</span>
                        </span>
                        <button @click="show = false" class="text-emerald-600 hover:text-emerald-900 font-bold cursor-pointer">&times;</button>
                    </div>
                @endif

                <!-- MAIN CONTENT AREA -->
                <main class="admin-main-content">
                    <div class="tg-page-enter space-y-8">
                        @yield('content')
                    </div>
                </main>

                <!-- FOOTER -->
                <footer class="admin-footer">
                    <div>
                        &copy; 2026 Tech Googly. All Rights Reserved. &bull; Enterprise Administration System
                    </div>
                    <div class="font-mono text-[11px]">
                        Laravel {{ app()->version() }} &bull; PHP {{ PHP_VERSION }}
                    </div>
                </footer>

            </div>

        </div>

    </div>

    <!-- GLOBAL SEARCH MODAL -->
    <div x-show="searchOpen" x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="searchOpen = false"
         class="fixed inset-0 z-[999] bg-[#0B1F3A]/60 backdrop-blur-xs flex items-start justify-center p-4 pt-20">
        <div @click.outside="searchOpen = false"
             x-data="{
                 q: '',
                 links: [
                     { label: 'Admin Dashboard', url: '{{ route('admin.dashboard') }}' },
                     { label: 'Work Dashboard', url: '{{ route('admin.cms.work.dashboard') }}' },
                     { label: 'All Portfolio Projects', url: '{{ route('admin.cms.portfolio.index') }}' },
                     { label: 'Journal Dashboard', url: '{{ route('admin.cms.journal.dashboard') }}' },
                     { label: 'All Blog Posts', url: '{{ route('admin.cms.blog-posts.index') }}' },
                     { label: 'Services CMS', url: '{{ route('admin.cms.services.index') }}' },
                     { label: 'Central Media Library', url: '{{ route('admin.cms.media.index') }}' },
                     { label: 'Leads Manager', url: '{{ route('admin.leads.index') }}' },
                     { label: 'Profile Settings', url: '{{ route('admin.profile') }}' }
                 ]
             }"
             class="w-full max-w-xl bg-white rounded-3xl border border-[#E8ECF3] shadow-2xl p-6 space-y-4 tg-toast-enter">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <div class="flex items-center gap-2 text-sm font-bold text-[#0B1F3A]">
                    <svg class="w-5 h-5 text-[#F4511E]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Quick Jump</span>
                </div>
                <button @click="searchOpen = false" class="text-slate-400 hover:text-[#0B1F3A] text-xs font-bold cursor-pointer">ESC</button>
            </div>
            <input type="text" x-model="q" placeholder="Filter admin modules..." class="w-full px-4 py-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] text-sm font-medium focus:outline-none focus:border-[#0B1F3A]">
            <div class="flex flex-wrap gap-2 pt-1">
                <template x-for="item in links.filter(l => !q || l.label.toLowerCase().includes(q.toLowerCase()))" :key="item.url">
                    <a :href="item.url" class="px-3 py-1.5 rounded-xl bg-[#F5F6FC] hover:bg-[#F4511E] hover:text-white text-[#0B1F3A] text-xs font-bold transition" x-text="item.label"></a>
                </template>
            </div>
        </div>
    </div>

    @php
        $adminMobileItems = [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'home'],
        ];
        if (($canProjects ?? false) || ($isAdminUser ?? false)) {
            $adminMobileItems[] = ['label' => 'Projects', 'route' => 'admin.projects.index', 'match' => ['admin.projects.index', 'admin.projects.show', 'admin.projects.create', 'admin.projects.edit', 'admin.projects.dashboard'], 'icon' => 'folder'];
            $adminMobileItems[] = ['label' => 'Tasks', 'route' => 'admin.projects.kanban', 'match' => 'admin.projects.kanban', 'icon' => 'kanban'];
        }
        if (($canTickets ?? false) && count($adminMobileItems) < 4) {
            $adminMobileItems[] = ['label' => 'Tickets', 'route' => 'admin.tickets.index', 'match' => 'admin.tickets.*', 'icon' => 'support'];
        }
        if (($canLeads ?? false) && count($adminMobileItems) < 4) {
            $adminMobileItems[] = ['label' => 'Leads', 'route' => 'admin.leads.index', 'match' => 'admin.leads.*', 'icon' => 'users'];
        }
        if (($canCustomers ?? false) && count($adminMobileItems) < 4) {
            $adminMobileItems[] = ['label' => 'Customers', 'route' => 'admin.customers.index', 'match' => 'admin.customers.*', 'icon' => 'users'];
        }
        if ((($canInvoices ?? false) || ($isAdminUser ?? false)) && count($adminMobileItems) < 4) {
            $adminMobileItems[] = ['label' => 'Finance', 'route' => 'admin.finance.dashboard', 'match' => ['admin.finance.*', 'admin.invoices.*', 'admin.payments.*', 'admin.receipts.*', 'admin.payment-gateway.*'], 'icon' => 'wallet'];
        } elseif (($canExpenses ?? false) && count($adminMobileItems) < 4) {
            $adminMobileItems[] = ['label' => 'Expenses', 'route' => 'admin.expenses.dashboard', 'match' => ['admin.expenses.*', 'admin.vendors.*'], 'icon' => 'wallet'];
        }
        $adminMobileMore = [];
        if (($canCustomers ?? false) || ($isAdminUser ?? false)) { $adminMobileMore[] = ['label' => 'Customers', 'route' => 'admin.customers.index', 'match' => 'admin.customers.*']; }
        if (($canKyc ?? false) || ($isAdminUser ?? false)) { $adminMobileMore[] = ['label' => 'KYC Management', 'route' => 'admin.kyc.dashboard', 'match' => 'admin.kyc.*']; }
        if (($canTickets ?? false) || ($isAdminUser ?? false)) { $adminMobileMore[] = ['label' => 'Support Tickets', 'route' => 'admin.tickets.dashboard', 'match' => 'admin.tickets.*']; }
        if (($canLeads ?? false) || ($isAdminUser ?? false)) { $adminMobileMore[] = ['label' => 'Leads & Enquiries', 'route' => 'admin.leads.index', 'match' => 'admin.leads.*']; }
        if (($canQuotations ?? false) || ($isAdminUser ?? false)) { $adminMobileMore[] = ['label' => 'Quotations', 'route' => 'admin.quotations.index', 'match' => 'admin.quotations.*']; }
        if (($canExpenses ?? false) || ($isAdminUser ?? false)) { $adminMobileMore[] = ['label' => 'Expenses & Vendors', 'route' => 'admin.expenses.dashboard', 'match' => ['admin.expenses.*', 'admin.vendors.*', 'admin.vendor-bills.*']]; }
        if (($canPartners ?? false) || ($isAdminUser ?? false)) { $adminMobileMore[] = ['label' => 'Channel Partners', 'route' => 'admin.partners.index', 'match' => 'admin.partners.*']; }
        if (($canStaff ?? false) || ($isAdminUser ?? false)) { $adminMobileMore[] = ['label' => 'Staff Directory', 'route' => 'admin.staff.index', 'match' => 'admin.staff.*']; }
    @endphp
    <x-mobile-bottom-nav
        :items="$adminMobileItems"
        :more-items="$adminMobileMore"
        logout-route="admin.logout"
        portal-label="Admin"
        profile-route="admin.profile"
    />

    @stack('scripts')
</body>
</html>
