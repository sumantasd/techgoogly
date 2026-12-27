<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F5F6FC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Sign In — Tech Googly</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased text-[#0B1F3A] bg-[#F5F6FC] selection:bg-[#F4511E] selection:text-white overflow-x-hidden">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- LEFT PANEL: Real Corporate Photography + Navy Overlay -->
        <aside class="relative lg:w-[48%] min-h-[220px] sm:min-h-[260px] lg:min-h-screen bg-[#0B1F3A] text-white flex flex-col justify-between overflow-hidden">
            <img src="{{ asset('storage/uploads/cms/homepage/hero-indian-it-office.webp') }}"
                 alt="Tech Googly team collaborating in modern office"
                 class="absolute inset-0 w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-br from-[#0B1F3A]/92 via-[#0B1F3A]/82 to-[#0B1F3A]/70"></div>

            <div class="relative z-10 p-6 sm:p-10 lg:p-12 flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center focus:outline-none">
                    <x-admin-logo :dark="true" class="h-8 sm:h-9 w-auto" />
                </a>
                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[11px] font-bold uppercase tracking-wider text-orange-300">
                    Customer, Staff &amp; Partner Portal
                </span>
            </div>

            <div class="relative z-10 p-6 sm:p-10 lg:p-12 space-y-4 max-w-xl">
                <div class="w-12 h-1 rounded-full bg-[#F4511E]"></div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight leading-tight text-white">
                    Your Business. Our Technology.
                </h2>
                <p class="text-xs sm:text-sm lg:text-base text-slate-200 leading-relaxed">
                    Manage your projects, quotations, invoices and payments from one secure place.
                </p>
            </div>

            <div class="relative z-10 hidden lg:flex items-center justify-between px-12 py-6 border-t border-white/15 text-xs text-slate-300">
                <span>&copy; {{ date('Y') }} Tech Googly. All Rights Reserved.</span>
                <span class="text-slate-400">Encrypted &amp; Role-Protected</span>
            </div>
        </aside>

        <!-- RIGHT PANEL: Clean Login Form -->
        <main class="flex-1 bg-[#F5F6FC] px-4 py-8 sm:px-10 sm:py-12 lg:px-16 flex items-center justify-center">
            <div class="w-full max-w-[440px]">
                <div class="bg-white rounded-3xl border border-[#E8ECF3] shadow-lg shadow-[#0B1F3A]/[0.04] p-6 sm:p-9 space-y-6">
                    <div class="space-y-3">
                        <a href="{{ route('home') }}" class="inline-flex items-center">
                            <x-admin-logo class="h-9 w-auto" />
                        </a>
                        <div>
                            <h1 class="text-2xl sm:text-[26px] font-extrabold text-[#0B1F3A] tracking-tight">Welcome Back</h1>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1">Sign in to your Customer, Staff or Partner account.</p>
                        </div>
                    </div>

                    @if(session('status'))
                        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-medium text-emerald-800">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs sm:text-sm text-rose-700 space-y-1">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                        @csrf

                        <div class="space-y-1.5">
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">Email Address</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                                   placeholder="you@company.com"
                                   class="w-full h-11 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-4 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">Password</label>
                                <a href="{{ route('admin.password.request') }}" class="text-xs font-semibold text-[#F4511E] hover:underline">
                                    Forgot Password?
                                </a>
                            </div>
                            <div class="relative">
                                <input id="password" type="password" name="password" required autocomplete="current-password"
                                       placeholder="Enter your password"
                                       class="w-full h-11 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] pl-4 pr-11 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                                <button type="button" id="toggleLoginPassword" aria-label="Show password" title="Show password" aria-pressed="false"
                                        class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-[#0B1F3A] focus:outline-none cursor-pointer">
                                    <svg id="loginEyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg id="loginEyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.829M9.363 5.365A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.748 9.748 0 01-2.162 3.516M6.228 6.228A9.956 9.956 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.48 0 2.885-.322 4.15-.9" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <label class="inline-flex items-center gap-2.5 text-xs font-medium text-slate-600 cursor-pointer select-none pt-1">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-[#F4511E] focus:ring-[#F4511E]">
                            <span>Remember me on this device</span>
                        </label>

                        <button type="submit"
                                class="w-full h-11 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition cursor-pointer">
                            Sign In
                        </button>
                    </form>
                </div>

                <p class="text-center text-xs text-slate-500 mt-5">
                    Need portal access? Contact <a href="{{ url('/contact') }}" class="font-semibold text-[#0B1F3A] hover:text-[#F4511E]">Tech Googly Support</a>.
                </p>
            </div>
        </main>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('toggleLoginPassword');
            var input = document.getElementById('password');
            var eyeOpen = document.getElementById('loginEyeOpen');
            var eyeClosed = document.getElementById('loginEyeClosed');
            if (!btn || !input) return;
            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                btn.setAttribute('title', show ? 'Hide password' : 'Show password');
                btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                if (eyeOpen && eyeClosed) {
                    eyeOpen.classList.toggle('hidden', show);
                    eyeClosed.classList.toggle('hidden', !show);
                }
            });
        })();
    </script>
</body>
</html>
