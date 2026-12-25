<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F5F6FC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Partner Portal') — Tech Googly</title>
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
                    <a href="{{ route('partner.dashboard') }}" class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('partner.dashboard') ? 'bg-[#F4511E] text-white' : 'text-slate-200 hover:bg-white/10' }}">Dashboard</a>
                    <a href="{{ route('partner.customers.index') }}" class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('partner.customers.*') ? 'bg-[#F4511E] text-white' : 'text-slate-200 hover:bg-white/10' }}">My Customers</a>
                    <a href="{{ route('partner.customers.create') }}" class="block px-4 py-2.5 rounded-xl transition text-slate-200 hover:bg-white/10">+ Submit Customer</a>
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
