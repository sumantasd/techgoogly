<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Tech Googly — Digital Technology, AI & Business Solutions' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Tech Googly builds enterprise digital products, custom software, high-impact AI agents, business automation platforms, and scalable cloud solutions.' }}">
    <link rel="canonical" href="{{ $canonical ?? rtrim(config('app.url'), '/') . '/' . ltrim(request()->path(), '/') }}">

    <!-- Open Graph & Social Sharing -->
    <meta property="og:title" content="{{ $title ?? 'Tech Googly — Digital Technology, AI & Business Solutions' }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'Enterprise digital products, custom software, AI engineering, and business transformation solutions.' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonical ?? rtrim(config('app.url'), '/') . '/' . ltrim(request()->path(), '/') }}">
    @if(!empty($ogImage))
        <meta property="og:image" content="{{ $ogImage }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'Tech Googly — Digital Technology, AI & Business Solutions' }}">
    <meta name="twitter:description" content="{{ $metaDescription ?? 'Enterprise digital products, custom software, AI engineering, and business transformation solutions.' }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('schema')
</head>
<body x-data="{ activeMenu: null, mobileOpen: false, scrolled: false }"
      x-effect="document.body.style.overflow = mobileOpen ? 'hidden' : ''"
      @keydown.escape.window="mobileOpen = false"
      class="bg-[#FAFAF9] text-[#0F172A] font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-[#6D28D9] selection:text-white">

    <!-- Top-Level Root Mobile Overlay Drawer (z-[9999], 100% Solid White Backdrop) -->
    <x-mobile-menu />

    <!-- Desktop Header Navigation -->
    <x-header />

    <!-- Main Content -->
    <main class="flex-grow pt-[96px] lg:pt-[100px]">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- TG AI Floating Visitor Widget -->
    <x-tg-ai-widget />

    <!-- Master Footer -->
    <x-footer />

</body>
</html>
