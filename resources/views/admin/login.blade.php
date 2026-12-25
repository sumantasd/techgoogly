<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — Tech Googly</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full font-sans antialiased text-slate-900 bg-slate-50 selection:bg-violet-600 selection:text-white">

    <div class="min-h-screen flex flex-col lg:flex-row">
        
        <!-- LEFT PANEL: Enterprise Branding & Tech Graphic (Desktop Split) -->
        <div class="lg:w-1/2 bg-[#0B1F3A] text-white p-8 lg:p-16 flex flex-col justify-between relative overflow-hidden">
            
            <!-- Subtle Grid Overlay -->
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#F4511E_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none"></div>

            <!-- Top Logo & Brand -->
            <div class="relative z-10 space-y-3">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                    <x-admin-logo :dark="true" class="h-9 w-auto" />
                </a>
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-orange-300 text-xs font-mono font-semibold uppercase tracking-widest">
                        <span class="w-2 h-2 rounded-full bg-[#F4511E] animate-pulse"></span>
                        <span>ENTERPRISE CONTROL PANEL</span>
                    </div>
                </div>
            </div>

            <!-- Middle Value Statement Card -->
            <div class="relative z-10 my-12 space-y-6 max-w-lg">
                <div class="p-6 sm:p-8 rounded-3xl bg-slate-900/80 border border-slate-800/80 shadow-2xl backdrop-blur-xl space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-violet-600/20 border border-violet-500/30 text-violet-400 flex items-center justify-center font-extrabold text-xl shadow-inner">
                        ⚡
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white leading-tight">
                        Enterprise Digital Engineering &amp; AI Control Center
                    </h2>
                    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                        Manage custom software solutions, autonomous AI agents, enterprise CRM/ERP workflows, and website content operations with real-time telemetry.
                    </p>
                    <div class="pt-4 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400 font-mono">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>System Operational</span>
                        </span>
                        <span>AES-256 Protected</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="relative z-10 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <div>&copy; 2026 Tech Googly. All Rights Reserved.</div>
                <div class="font-mono text-[11px]">VERSION 2.4.0</div>
            </div>

        </div>

        <!-- RIGHT PANEL: Clean Light Login Card -->
        <div class="lg:w-1/2 bg-slate-50 p-6 sm:p-12 lg:p-16 flex items-center justify-center">
            <div class="w-full max-w-md space-y-8" x-data="{ showPass: false, loading: false }">
                
                <!-- Card Header -->
                <div class="space-y-2 text-center lg:text-left">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Welcome back
                    </h1>
                    <p class="text-slate-500 text-xs sm:text-sm leading-relaxed">
                        Sign in to Tech Googly Admin to access your control panel.
                    </p>
                </div>

                <!-- Session / Status Messages -->
                @if (session('status'))
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                        <span>✅</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <p class="flex items-center gap-1.5 font-semibold">
                                <span>⚠️</span>
                                <span>{{ $error }}</span>
                            </p>
                        @endforeach
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('admin.login') }}" @submit="loading = true" class="space-y-5">
                    @csrf

                    <!-- Email Input -->
                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-mono font-bold uppercase tracking-wider text-slate-700">
                            Admin Email Address
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', 'admin@techgoogly.com') }}" 
                               required 
                               autofocus 
                               placeholder="admin@techgoogly.com"
                               class="w-full px-4 py-3.5 rounded-xl bg-white border border-slate-300 text-slate-900 placeholder-slate-400 focus:outline-none focus:border-violet-600 focus:ring-2 focus:ring-violet-600/20 text-sm font-medium transition shadow-xs">
                    </div>

                    <!-- Password Input with Show/Hide Toggle -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-xs font-mono font-bold uppercase tracking-wider text-slate-700">
                                Password
                            </label>
                            <a href="{{ route('admin.password.request') }}" class="text-xs font-bold text-violet-700 hover:text-violet-900 transition">
                                Forgot password?
                            </a>
                        </div>
                        <div class="relative">
                            <input :type="showPass ? 'text' : 'password'" 
                                   id="password" 
                                   name="password" 
                                   required 
                                   placeholder="••••••••••••"
                                   class="w-full px-4 py-3.5 pr-12 rounded-xl bg-white border border-slate-300 text-slate-900 placeholder-slate-400 focus:outline-none focus:border-violet-600 focus:ring-2 focus:ring-violet-600/20 text-sm font-medium transition shadow-xs">
                            <button type="button" 
                                    @click="showPass = !showPass"
                                    class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 hover:text-slate-700 transition px-1 py-0.5 rounded">
                                <span x-text="showPass ? 'Hide' : 'Show'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between text-xs text-slate-600 pt-1">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-violet-600 focus:ring-violet-500 w-4 h-4">
                            <span class="font-medium text-slate-700">Remember session</span>
                        </label>
                        <span class="font-mono text-[11px] font-bold text-slate-400">ROLE: SUPER ADMIN</span>
                    </div>

                    <!-- Sign In Submit Button -->
                    <button type="submit" 
                            :disabled="loading"
                            class="w-full py-4 rounded-xl bg-violet-700 hover:bg-violet-800 disabled:opacity-75 text-white font-extrabold text-sm shadow-xl shadow-violet-200 transition duration-200 flex items-center justify-center gap-2 cursor-pointer">
                        <template x-if="!loading">
                            <span class="flex items-center gap-2">
                                <span>Sign In to Admin</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </span>
                        </template>
                        <template x-if="loading">
                            <span class="flex items-center gap-2">
                                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                <span>Authenticating...</span>
                            </span>
                        </template>
                    </button>
                </form>

                <!-- Help / Support Footer -->
                <div class="pt-6 border-t border-slate-200 text-center text-xs text-slate-500">
                    Need help accessing your control panel? Contact <a href="mailto:support@techgoogly.com" class="text-violet-700 font-bold hover:underline">System Engineering</a>.
                </div>

            </div>
        </div>

    </div>

</body>
</html>
