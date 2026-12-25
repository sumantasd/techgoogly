<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F5F6FC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Client Portal') — Tech Googly</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans antialiased text-[#0B1F3A] bg-[#F5F6FC]">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="w-full lg:w-64 bg-[#0B1F3A] text-white flex flex-col justify-between shrink-0">
            <div class="p-6 space-y-6">
                <a href="{{ route('home') }}" class="inline-block bg-white rounded-xl px-3 py-2">
                    <x-logo type="full" class="h-7 w-auto" />
                </a>
                <nav class="space-y-1.5 text-sm font-semibold">
                    <a href="{{ route('client.dashboard') }}" class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('client.dashboard') ? 'bg-[#F4511E] text-white' : 'text-slate-200 hover:bg-white/10' }}">Dashboard</a>
                    <a href="{{ route('client.quotations.index') }}" class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('client.quotations.*') ? 'bg-[#F4511E] text-white' : 'text-slate-200 hover:bg-white/10' }}">My Quotations</a>
                    <a href="{{ route('client.invoices.index') }}" class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('client.invoices.*') ? 'bg-[#F4511E] text-white' : 'text-slate-200 hover:bg-white/10' }}">My Invoices</a>
                    <a href="{{ route('client.payments.index') }}" class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('client.payments.*') ? 'bg-[#F4511E] text-white' : 'text-slate-200 hover:bg-white/10' }}">My Payments</a>
                    <a href="{{ route('client.receipts.index') }}" class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('client.receipts.*') ? 'bg-[#F4511E] text-white' : 'text-slate-200 hover:bg-white/10' }}">My Receipts</a>
                    <a href="{{ route('client.dues.index') }}" class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('client.dues.*') ? 'bg-[#F4511E] text-white' : 'text-slate-200 hover:bg-white/10' }}">Outstanding Dues</a>
                    <a href="{{ route('client.profile.edit') }}" class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('client.profile.*') ? 'bg-[#F4511E] text-white' : 'text-slate-200 hover:bg-white/10' }}">Profile &amp; Security</a>
                </nav>
            </div>
            <div class="p-6 border-t border-white/10 text-xs space-y-3">
                <div>
                    <div class="font-bold text-white">{{ auth()->user()->name }}</div>
                    <div class="text-slate-300">{{ auth()->user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 rounded-xl bg-white/10 hover:bg-[#F4511E] text-white font-bold transition">Sign Out</button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-6 sm:p-8 lg:p-10 max-w-6xl w-full">
            @yield('content')
        </main>
    </div>
</body>
</html>
