<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F5F6FC]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Set Up Your Password — Tech Googly Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans antialiased text-[#0B1F3A] bg-[#F5F6FC] flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-3xl border border-[#E8ECF3] shadow-xl p-8 space-y-6">
        <div class="space-y-2 text-center">
            <a href="{{ route('home') }}" class="inline-flex justify-center">
                <x-admin-logo class="h-11 w-auto" />
            </a>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] pt-2">Set Up Your Account Password</h1>
            @if($valid)
                <p class="text-sm text-slate-600">Welcome, <span class="font-semibold text-[#0B1F3A]">{{ $userName }}</span> ({{ $email }}). Choose a strong password to activate your portal access.</p>
            @endif
        </div>

        @if(!$valid)
            <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                This invitation link is invalid, expired, or has already been used. Please contact Tech Googly Support for a fresh invitation.
            </div>
            <a href="{{ route('login') }}" class="block w-full text-center py-3 rounded-full bg-[#0B1F3A] text-white font-bold text-sm hover:bg-[#F4511E] transition">
                Return to Sign In
            </a>
        @else
            @if($errors->any())
                <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700 space-y-1">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('portal.setup-password.submit') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">New Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password"
                               class="w-full rounded-xl border border-[#E8ECF3] pl-4 pr-11 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#F4511E]">
                        <button type="button" data-password-toggle="password" aria-label="Show password" title="Show password" aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-[#0B1F3A] focus:outline-none cursor-pointer">
                            <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.829M9.363 5.365A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.748 9.748 0 01-2.162 3.516M6.228 6.228A9.956 9.956 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.48 0 2.885-.322 4.15-.9" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Confirm Password</label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                               class="w-full rounded-xl border border-[#E8ECF3] pl-4 pr-11 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#F4511E]">
                        <button type="button" data-password-toggle="password_confirmation" aria-label="Show password" title="Show password" aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-[#0B1F3A] focus:outline-none cursor-pointer">
                            <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.829M9.363 5.365A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.748 9.748 0 01-2.162 3.516M6.228 6.228A9.956 9.956 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.48 0 2.885-.322 4.15-.9" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-full bg-[#F4511E] hover:bg-[#E04312] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition cursor-pointer">
                    Activate Account &amp; Sign In
                </button>
            </form>

            <script>
                document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var input = document.getElementById(btn.getAttribute('data-password-toggle'));
                        if (!input) return;
                        var show = input.type === 'password';
                        input.type = show ? 'text' : 'password';
                        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                        btn.setAttribute('title', show ? 'Hide password' : 'Show password');
                        btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                        var openIcon = btn.querySelector('[data-eye-open]');
                        var closedIcon = btn.querySelector('[data-eye-closed]');
                        if (openIcon && closedIcon) {
                            openIcon.classList.toggle('hidden', show);
                            closedIcon.classList.toggle('hidden', !show);
                        }
                    });
                });
            </script>
        @endif
    </div>
</body>
</html>
