<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password — Tech Googly Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full flex items-center justify-center font-sans antialiased text-slate-900 bg-slate-50 selection:bg-violet-600 selection:text-white p-6">

    <div class="w-full max-w-md space-y-8" x-data="{ loading: false }">
        
        <!-- Header -->
        <div class="text-center space-y-3">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 justify-center">
                <x-admin-logo class="h-10 w-auto mx-auto" />
            </a>
            <h1 class="text-2xl font-extrabold text-slate-900">Set New Password</h1>
            <p class="text-slate-500 text-xs sm:text-sm">
                Enter your account email and choose a new secure password.
            </p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xl space-y-6">
            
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

            <form method="POST" action="{{ route('admin.password.update') }}" @submit="loading = true" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-mono font-bold uppercase tracking-wider text-slate-700">
                        Admin Email Address
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email', $email ?? '') }}" 
                           required 
                           autofocus 
                           class="w-full px-4 py-3.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-violet-600 focus:ring-2 focus:ring-violet-600/20 text-sm font-medium transition shadow-xs">
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-mono font-bold uppercase tracking-wider text-slate-700">
                        New Password
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="••••••••••••"
                           class="w-full px-4 py-3.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-violet-600 focus:ring-2 focus:ring-violet-600/20 text-sm font-medium transition shadow-xs">
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-xs font-mono font-bold uppercase tracking-wider text-slate-700">
                        Confirm New Password
                    </label>
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           required 
                           placeholder="••••••••••••"
                           class="w-full px-4 py-3.5 rounded-xl bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-violet-600 focus:ring-2 focus:ring-violet-600/20 text-sm font-medium transition shadow-xs">
                </div>

                <button type="submit" 
                        :disabled="loading"
                        class="w-full py-4 rounded-xl bg-violet-700 hover:bg-violet-800 disabled:opacity-75 text-white font-extrabold text-sm shadow-xl shadow-violet-200 transition duration-200 flex items-center justify-center gap-2 cursor-pointer">
                    <template x-if="!loading">
                        <span>Reset &amp; Save Password &rarr;</span>
                    </template>
                    <template x-if="loading">
                        <span>Updating Password...</span>
                    </template>
                </button>
            </form>

        </div>

    </div>

</body>
</html>
