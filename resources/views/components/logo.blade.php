@props(['type' => 'full', 'class' => 'h-10 w-auto', 'dark' => false])

@if($type === 'icon')
    <!-- Multi-Color Brand Emblem Icon Only -->
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none" class="{{ $class }}">
        <path d="M 12 24 C 12 12, 28 8, 40 16 C 46 20, 48 28, 40 34 C 34 38, 24 36, 20 28" stroke="#6D28D9" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M 40 16 C 50 10, 58 20, 52 32 C 48 38, 40 44, 30 48" stroke="#EC4899" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M 16 38 C 12 46, 22 56, 36 54 C 48 52, 54 44, 48 34" stroke="#06B6D4" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="32" cy="32" r="5" fill="#10B981"/>
    </svg>
@else
    <!-- Full Logo (Emblem + Logotype) -->
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 280 64" fill="none" class="{{ $class }}">
        <path d="M 12 24 C 12 12, 28 8, 40 16 C 46 20, 48 28, 40 34 C 34 38, 24 36, 20 28" stroke="#6D28D9" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M 40 16 C 50 10, 58 20, 52 32 C 48 38, 40 44, 30 48" stroke="#EC4899" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M 16 38 C 12 46, 22 56, 36 54 C 48 52, 54 44, 48 34" stroke="#06B6D4" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="32" cy="32" r="5" fill="#10B981"/>
        <text x="72" y="34" font-family="'Plus Jakarta Sans', system-ui, sans-serif" font-weight="800" font-size="22" letter-spacing="-0.5" fill="{{ $dark ? '#FFFFFF' : '#0F172A' }}">
            TECH GOOGLY
        </text>
        <text x="72.5" y="49" font-family="'Plus Jakarta Sans', system-ui, sans-serif" font-weight="700" font-size="9" letter-spacing="1.8" fill="{{ $dark ? '#C4B5FD' : '#6D28D9' }}">
            DIGITAL &amp; AI SYSTEMS
        </text>
    </svg>
@endif
