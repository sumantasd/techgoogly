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
                <x-logo type="full" class="h-9 w-auto" />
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
                    <input id="password" type="password" name="password" required minlength="8"
                           class="w-full rounded-xl border border-[#E8ECF3] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#F4511E]">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                           class="w-full rounded-xl border border-[#E8ECF3] px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#F4511E]">
                </div>

                <button type="submit" class="w-full py-3.5 rounded-full bg-[#F4511E] hover:bg-[#E04312] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition">
                    Activate Account &amp; Sign In
                </button>
            </form>
        @endif
    </div>
</body>
</html>
