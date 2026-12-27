<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F5F6FC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — Tech Googly</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen font-sans antialiased text-[#172B45] bg-[#F5F6FC] selection:bg-[#F4511E] selection:text-white overflow-x-hidden">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- LEFT PANEL: Enterprise Navy Branding (Desktop Split + Compact Mobile Header) -->
        <aside class="lg:w-[47%] bg-[#0B1F3A] text-white px-6 py-7 sm:px-10 sm:py-10 lg:px-14 lg:py-14 flex flex-col justify-between relative overflow-hidden">

            <!-- Subtle Abstract Tech Background -->
            <div class="pointer-events-none absolute inset-0 opacity-20 bg-[radial-gradient(rgba(255,255,255,0.14)_1px,transparent_1px)] [background-size:20px_20px]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -top-28 -right-24 w-80 h-80 rounded-full bg-[#F4511E]/20 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 w-96 h-96 rounded-full bg-sky-500/10 blur-3xl" aria-hidden="true"></div>

            <!-- Top Logo & Badge -->
            <div class="relative z-10 flex flex-col sm:flex-row lg:flex-col sm:items-center lg:items-start justify-between gap-4">
                <a href="{{ route('home') }}" class="inline-flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F4511E] rounded-xl">
                    <x-admin-logo :dark="true" class="h-8 sm:h-9 w-auto" />
                </a>
                <div>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-[#FF8A65] text-[11px] font-bold uppercase tracking-[0.14em]">
                        <span class="w-2 h-2 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span>ENTERPRISE CONTROL PANEL</span>
                    </span>
                </div>
            </div>

            <!-- Middle Value Statement (Full on Tablet/Desktop, Compact on Mobile) -->
            <div class="relative z-10 my-6 lg:my-10 max-w-lg">
                <div class="rounded-3xl bg-white/[0.05] border border-white/10 p-5 sm:p-7 lg:p-8 shadow-2xl backdrop-blur-md space-y-4">
                    <div class="hidden sm:flex w-11 h-11 rounded-2xl bg-[#F4511E]/15 border border-[#F4511E]/35 text-[#FF8A65] items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                    </div>
                    <h2 class="text-xl sm:text-2xl lg:text-[28px] font-extrabold tracking-tight text-white leading-snug">
                        Enterprise Digital Engineering &amp; AI Control Center
                    </h2>
                    <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                        Manage your digital operations, projects, business systems and intelligent automation from one centralized platform.
                    </p>
                    <div class="hidden sm:flex pt-4 border-t border-white/10 items-center justify-between text-xs text-slate-300">
                        <span class="inline-flex items-center gap-2 font-medium">
                            <span class="w-2 h-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
                            <span>Authenticated Session Gate</span>
                        </span>
                        <span class="font-mono text-[11px] text-slate-400">CSRF &amp; Rate-Limited</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright & Version -->
            <div class="relative z-10 hidden sm:flex items-center justify-between gap-2 text-xs text-slate-400 pt-2 border-t border-white/10">
                <div>&copy; 2026 Tech Googly. All Rights Reserved.</div>
                <div class="font-mono text-[11px] text-slate-400">Laravel v{{ app()->version() }}</div>
            </div>
        </aside>

        <!-- RIGHT PANEL: Spacious White Login Card -->
        <main class="lg:w-[53%] bg-[#F5F6FC] px-4 py-8 sm:px-10 sm:py-12 lg:px-16 flex items-center justify-center flex-1">
            <div class="w-full max-w-[440px]" x-data="{ showPass: false, loading: false }">

                <div class="bg-white rounded-3xl border border-[#E8ECF3] shadow-xl shadow-[#0B1F3A]/[0.05] p-6 sm:p-9 space-y-6">

                    <!-- Card Header -->
                    <div class="space-y-1.5">
                        <h1 class="text-2xl sm:text-[28px] font-extrabold text-[#0B1F3A] tracking-tight">
                            Welcome Back
                        </h1>
                        <p class="text-sm text-slate-500 leading-relaxed">
                            Sign in to your Tech Googly workspace.
                        </p>
                    </div>

                    <!-- Session / Status Messages -->
                    @if (session('status'))
                        <div role="status" class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                            @foreach ($errors->all() as $error)
                                <p class="flex items-start gap-2 font-semibold">
                                    <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                    </svg>
                                    <span>{{ $error }}</span>
                                </p>
                            @endforeach
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('admin.login.attempt') }}" @submit="loading = true" class="space-y-5" novalidate>
                        @csrf

                        <!-- Admin Email Address (No credential prefill) -->
                        <div class="space-y-1.5">
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#172B45]">
                                Admin Email Address
                            </label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus
                                   autocomplete="username"
                                   placeholder="you@techgoogly.com"
                                   class="w-full min-h-[48px] px-4 py-3 rounded-xl bg-white border border-[#E8ECF3] text-[#172B45] placeholder-slate-400 hover:border-slate-300 focus:outline-none focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/15 text-sm font-medium transition">
                        </div>

                        <!-- Password with Visibility Toggle -->
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#172B45]">
                                    Password
                                </label>
                                <a href="{{ route('admin.password.request') }}" class="text-xs font-bold text-[#F4511E] hover:text-[#D93D0E] transition focus:outline-none focus-visible:underline">
                                    Forgot Password?
                                </a>
                            </div>
                            <div class="relative">
                                <input :type="showPass ? 'text' : 'password'"
                                       id="password"
                                       name="password"
                                       required
                                       autocomplete="current-password"
                                       placeholder="Enter your password"
                                       class="w-full min-h-[48px] px-4 py-3 pr-16 rounded-xl bg-white border border-[#E8ECF3] text-[#172B45] placeholder-slate-400 hover:border-slate-300 focus:outline-none focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/15 text-sm font-medium transition">
                                <button type="button"
                                        @click="showPass = !showPass"
                                        :aria-label="showPass ? 'Hide password' : 'Show password'"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 px-2 py-1 rounded-lg text-xs font-bold text-slate-500 hover:text-[#0B1F3A] hover:bg-[#F5F6FC] transition cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F4511E]">
                                    <span x-text="showPass ? 'Hide' : 'Show'">Show</span>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center justify-between pt-0.5">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none min-h-[32px]">
                                <input type="checkbox"
                                       name="remember"
                                       value="1"
                                       class="w-4 h-4 rounded border-slate-300 text-[#F4511E] focus:ring-[#F4511E]/30 cursor-pointer">
                                <span class="text-xs sm:text-sm font-medium text-[#172B45]">Remember me on this device</span>
                            </label>
                        </div>

                        <!-- Sign In Button -->
                        <button type="submit"
                                :disabled="loading"
                                class="w-full min-h-[48px] py-3.5 px-6 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] disabled:opacity-75 text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0B1F3A]">
                            <template x-if="!loading">
                                <span class="inline-flex items-center gap-2">
                                    <span>Sign In</span>
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </span>
                            </template>
                            <template x-if="loading">
                                <span class="inline-flex items-center gap-2">
                                    <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                    </svg>
                                    <span>Signing In...</span>
                                </span>
                            </template>
                        </button>
                    </form>

                    <!-- Support / Help Footer -->
                    <div class="pt-5 border-t border-[#E8ECF3] text-center text-xs text-slate-500">
                        Need help accessing your workspace? Contact
                        <a href="mailto:support@techgoogly.com" class="text-[#0B1F3A] font-bold hover:text-[#F4511E] transition-colors">
                            System Engineering
                        </a>.
                    </div>
                </div>

                <!-- Mobile Copyright -->
                <p class="mt-6 text-center text-[11px] text-slate-400 sm:hidden">
                    &copy; 2026 Tech Googly. All Rights Reserved.
                </p>
            </div>
        </main>

    </div>

</body>
</html>
