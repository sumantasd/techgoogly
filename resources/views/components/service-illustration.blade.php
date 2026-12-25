@props(['slug' => 'web-development'])

@if($slug === 'web-development')
    {{-- 1. Website Development: 3D Desktop Monitor Mockup --}}
    <svg viewBox="0 0 120 96" fill="none" class="w-full h-full drop-shadow-md">
        <defs>
            <linearGradient id="webGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#3B82F6"/>
                <stop offset="100%" stop-color="#6366F1"/>
            </linearGradient>
        </defs>
        <rect x="14" y="10" width="92" height="60" rx="8" fill="#0B1D3A"/>
        <rect x="18" y="14" width="84" height="50" rx="5" fill="#F8FAFC"/>
        <rect x="18" y="14" width="84" height="10" rx="3" fill="url(#webGrad)"/>
        <circle cx="23" cy="19" r="1.5" fill="#FFFFFF" opacity="0.8"/>
        <circle cx="28" cy="19" r="1.5" fill="#FFFFFF" opacity="0.8"/>
        <rect x="23" y="29" width="24" height="28" rx="3" fill="#E0E7FF"/>
        <rect x="51" y="29" width="22" height="16" rx="3" fill="#DBEAFE"/>
        <rect x="77" y="29" width="20" height="16" rx="3" fill="#EDE9FE"/>
        <rect x="51" y="49" width="46" height="8" rx="2.5" fill="#CBD5E1"/>
        <path d="M50 70H70L74 82H46L50 70Z" fill="#94A3B8"/>
        <rect x="40" y="82" width="40" height="4" rx="2" fill="#CBD5E1"/>
    </svg>
@elseif($slug === 'mobile-app-development')
    {{-- 2. Mobile App Development: Dual Overlapping 3D Smartphones --}}
    <svg viewBox="0 0 120 96" fill="none" class="w-full h-full drop-shadow-md">
        <defs>
            <linearGradient id="mobGrad1" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#8B5CF6"/>
                <stop offset="100%" stop-color="#6366F1"/>
            </linearGradient>
        </defs>
        <rect x="56" y="8" width="42" height="74" rx="8" fill="#1E1B4B" transform="rotate(6 77 45)"/>
        <rect x="59" y="12" width="36" height="66" rx="5" fill="url(#mobGrad1)" transform="rotate(6 77 45)"/>
        <rect x="30" y="18" width="42" height="70" rx="8" fill="#0B1D3A"/>
        <rect x="33" y="22" width="36" height="62" rx="5" fill="#FFFFFF"/>
        <rect x="37" y="27" width="28" height="14" rx="3" fill="#3B82F6"/>
        <rect x="37" y="45" width="12" height="12" rx="3" fill="#FDBA74"/>
        <rect x="53" y="45" width="12" height="12" rx="3" fill="#A5B4FC"/>
        <rect x="37" y="61" width="28" height="6" rx="2" fill="#E2E8F0"/>
        <rect x="37" y="70" width="20" height="6" rx="2" fill="#E2E8F0"/>
    </svg>
@elseif($slug === 'software-development')
    {{-- 3. Custom Software Development: 3D Code Editor & </> Badge --}}
    <svg viewBox="0 0 120 96" fill="none" class="w-full h-full drop-shadow-md">
        <rect x="16" y="14" width="76" height="58" rx="8" fill="#0B1D3A"/>
        <rect x="16" y="14" width="76" height="12" rx="6" fill="#1E293B"/>
        <circle cx="24" cy="20" r="2" fill="#F4511E"/>
        <circle cx="31" cy="20" r="2" fill="#FBBF24"/>
        <circle cx="38" cy="20" r="2" fill="#34D399"/>
        <rect x="24" y="32" width="30" height="4" rx="2" fill="#60A5FA"/>
        <rect x="24" y="40" width="46" height="4" rx="2" fill="#A78BFA"/>
        <rect x="30" y="48" width="34" height="4" rx="2" fill="#34D399"/>
        <rect x="24" y="56" width="24" height="4" rx="2" fill="#FDBA74"/>
        <rect x="66" y="46" width="40" height="34" rx="8" fill="#6366F1"/>
        <text x="86" y="68" text-anchor="middle" fill="#FFFFFF" font-family="monospace" font-weight="800" font-size="14">&lt;/&gt;</text>
    </svg>
@elseif($slug === 'digital-marketing')
    {{-- 4. Digital Marketing & SEO: 3D Bar Chart + Rising Orange Growth Arrow --}}
    <svg viewBox="0 0 120 96" fill="none" class="w-full h-full drop-shadow-md">
        <defs>
            <linearGradient id="barGrad" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#6366F1"/>
                <stop offset="100%" stop-color="#3B82F6"/>
            </linearGradient>
        </defs>
        <rect x="22" y="56" width="14" height="24" rx="4" fill="#93C5FD"/>
        <rect x="42" y="44" width="14" height="36" rx="4" fill="url(#barGrad)"/>
        <rect x="62" y="32" width="14" height="48" rx="4" fill="url(#barGrad)"/>
        <rect x="82" y="20" width="14" height="60" rx="4" fill="#4F46E5"/>
        <path d="M18 46C40 44 62 34 86 14" stroke="#F4511E" stroke-width="5" stroke-linecap="round"/>
        <path d="M76 12H89V25" stroke="#F4511E" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
@elseif($slug === 'ecommerce-development')
    {{-- 5. E-commerce Development: 3D Storefront Awning & Shopping Cart --}}
    <svg viewBox="0 0 120 96" fill="none" class="w-full h-full drop-shadow-md">
        <path d="M26 22H94L98 34H22L26 22Z" fill="#F4511E"/>
        <rect x="30" y="34" width="60" height="40" rx="4" fill="#EEF2FF"/>
        <path d="M20 42H34L42 66H78L84 48H40" stroke="#3B82F6" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="46" y="44" width="20" height="16" rx="3" fill="#FDBA74"/>
        <circle cx="46" cy="76" r="5" fill="#0B1D3A"/>
        <circle cx="74" cy="76" r="5" fill="#0B1D3A"/>
        <rect x="82" y="54" width="22" height="24" rx="4" fill="#FB923C"/>
    </svg>
@elseif($slug === 'ai-development')
    {{-- 6. AI & Business Automation: 3D Glowing AI Chip --}}
    <svg viewBox="0 0 120 96" fill="none" class="w-full h-full drop-shadow-md">
        <defs>
            <linearGradient id="aiChip" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#3B82F6"/>
                <stop offset="100%" stop-color="#7C3AED"/>
            </linearGradient>
        </defs>
        <path d="M44 12V22M60 12V22M76 12V22M44 74V84M60 74V84M76 74V84M22 36H32M22 48H32M22 60H32M88 36H98M88 48H98M88 60H98" stroke="#60A5FA" stroke-width="4" stroke-linecap="round"/>
        <rect x="32" y="22" width="56" height="52" rx="12" fill="url(#aiChip)"/>
        <rect x="38" y="28" width="44" height="40" rx="8" fill="#0B1D3A" opacity="0.25"/>
        <text x="60" y="55" text-anchor="middle" fill="#FFFFFF" font-family="sans-serif" font-weight="900" font-size="22">AI</text>
    </svg>
@elseif($slug === 'ui-ux-design')
    {{-- 7. UI/UX Design: 3D Layered Artboards & Cursor --}}
    <svg viewBox="0 0 120 96" fill="none" class="w-full h-full drop-shadow-md">
        <rect x="42" y="12" width="56" height="62" rx="8" fill="#4F46E5"/>
        <rect x="48" y="18" width="44" height="24" rx="4" fill="#93C5FD"/>
        <rect x="48" y="48" width="18" height="18" rx="4" fill="#FBBF24"/>
        <rect x="70" y="48" width="22" height="18" rx="4" fill="#C4B5FD"/>
        <rect x="18" y="30" width="38" height="48" rx="7" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
        <rect x="24" y="38" width="26" height="12" rx="3" fill="#A855F7"/>
        <rect x="24" y="55" width="26" height="5" rx="2" fill="#CBD5E1"/>
        <rect x="24" y="64" width="18" height="5" rx="2" fill="#CBD5E1"/>
        <path d="M78 60L92 72L84 74L80 82L78 60Z" fill="#0B1D3A"/>
    </svg>
@else
    {{-- 8. Game Development: 3D Game Controller --}}
    <svg viewBox="0 0 120 96" fill="none" class="w-full h-full drop-shadow-md">
        <path d="M28 38C28 28 36 24 46 24H74C84 24 92 28 92 38L98 62C100 72 90 78 82 72L72 62H48L38 72C30 78 20 72 22 62L28 38Z" fill="#E0E7FF" stroke="#818CF8" stroke-width="2.5"/>
        <path d="M40 38V50M34 44H46" stroke="#4F46E5" stroke-width="4.5" stroke-linecap="round"/>
        <circle cx="76" cy="40" r="3.5" fill="#F4511E"/>
        <circle cx="84" cy="46" r="3.5" fill="#3B82F6"/>
        <circle cx="76" cy="52" r="3.5" fill="#10B981"/>
        <circle cx="68" cy="46" r="3.5" fill="#F59E0B"/>
    </svg>
@endif
