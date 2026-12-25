@props(['name' => 'laravel'])

@switch($name)
    @case('laravel')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M41.5 16.4l-6.2-3.6c-.4-.2-.9-.2-1.3 0l-6.2 3.6c-.4.2-.6.6-.6 1.1v6.9l-5.6 3.2V12.2c0-.5-.2-.9-.6-1.1l-6.2-3.6c-.4-.2-.9-.2-1.3 0L7.3 11.1c-.4.2-.6.6-.6 1.1v17.7c0 .5.2.9.6 1.1l12.4 7.2c.4.2.9.2 1.3 0l6.2-3.6 6.2 3.6c.4.2.9.2 1.3 0l6.2-3.6c.4-.2.6-.6.6-1.1V17.5c0-.5-.2-.9-.6-1.1z" stroke="#FF2D20" stroke-width="2.6" stroke-linejoin="round"/>
            <path d="M7.3 11.5l6.8 3.9 6.8-3.9M14.1 15.4v18.1M27.2 17.5l6.8 3.9 6.8-3.9M34 21.4v12.9M20.9 28.4l6.3 3.6" stroke="#FF2D20" stroke-width="2.4" stroke-linejoin="round"/>
        </svg>
        @break

    @case('react')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <circle cx="24" cy="24" r="3.4" fill="#00D8FF"/>
            <ellipse cx="24" cy="24" rx="18" ry="7" stroke="#00D8FF" stroke-width="2.2"/>
            <ellipse cx="24" cy="24" rx="18" ry="7" stroke="#00D8FF" stroke-width="2.2" transform="rotate(60 24 24)"/>
            <ellipse cx="24" cy="24" rx="18" ry="7" stroke="#00D8FF" stroke-width="2.2" transform="rotate(120 24 24)"/>
        </svg>
        @break

    @case('nextjs')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <circle cx="24" cy="24" r="18" fill="#000000"/>
            <path d="M18 32V16l14 18" stroke="#FFFFFF" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M30 16v10" stroke="#FFFFFF" stroke-width="2.8" stroke-linecap="round"/>
        </svg>
        @break

    @case('flutter')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M26.5 6L10 22.5l5.1 5.1L36.7 6H26.5z" fill="#47C5FB"/>
            <path d="M26.5 23.2l-8.9 8.9 5.1 5.1 14-14H26.5z" fill="#47C5FB"/>
            <path d="M22.7 37.2l4.2 4.2h9.8l-8.9-8.9-5.1 4.7z" fill="#00569E"/>
            <path d="M17.6 32.1l5.1-5.1 5.1 5.1-5.1 5.1-5.1-5.1z" fill="#00B5F8"/>
        </svg>
        @break

    @case('nodejs')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M24 5l16 9.2v19.6L24 43 8 33.8V14.2L24 5z" stroke="#5FA04E" stroke-width="2.8" stroke-linejoin="round"/>
            <text x="24" y="29" text-anchor="middle" fill="#5FA04E" font-family="sans-serif" font-weight="900" font-size="14">JS</text>
        </svg>
        @break

    @case('mysql')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M12 31c3-8 9-15 17-16 4-.5 7 1.5 8 4-3 1-5 3-5 6 0 4 4 7 7 9-5 0-9-2-12-5-3 3-8 4-15 2z" stroke="#00758F" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="31" cy="19" r="1.4" fill="#F29111"/>
            <path d="M14 35h20" stroke="#F29111" stroke-width="2.4" stroke-linecap="round"/>
        </svg>
        @break

    @case('aws')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <text x="24" y="24" text-anchor="middle" fill="#232F3E" font-family="sans-serif" font-weight="900" font-size="14" letter-spacing="-0.5">aws</text>
            <path d="M10 30c7.5 5 20.5 5 28 0" stroke="#FF9900" stroke-width="2.8" stroke-linecap="round"/>
            <path d="M35 28l4 1.2-1.5 4" stroke="#FF9900" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('docker')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M8 25h28c2 0 4-1 5-3-1.5-1-3-1-4 0-1-3-3-4-5-4-1 2-1 4 0 5H8c0 8 6 14 15 14 9 0 16-5 19-12H8z" fill="#2496ED"/>
            <rect x="13" y="19" width="4.5" height="4.5" rx="0.8" fill="#2496ED"/>
            <rect x="19" y="19" width="4.5" height="4.5" rx="0.8" fill="#2496ED"/>
            <rect x="25" y="19" width="4.5" height="4.5" rx="0.8" fill="#2496ED"/>
            <rect x="19" y="13.5" width="4.5" height="4.5" rx="0.8" fill="#2496ED"/>
            <rect x="25" y="13.5" width="4.5" height="4.5" rx="0.8" fill="#2496ED"/>
        </svg>
        @break

    @case('tailwindcss')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M16 19c1.8-6 6-9 12-9 6 0 9 3.5 10.5 7.5-2.2-1.8-4.8-2.5-7.5-1.8-2 .5-3.2 2-4.5 3.6-2.2 2.7-4.8 5.7-10.5 5.7-6 0-9-3.5-10.5-7.5 2.2 1.8 4.8 2.5 7.5 1.8 1.5-.4 2.4-1.3 3-2.3zm-6 11c1.8-6 6-9 12-9 6 0 9 3.5 10.5 7.5-2.2-1.8-4.8-2.5-7.5-1.8-2 .5-3.2 2-4.5 3.6-2.2 2.7-4.8 5.7-10.5 5.7-6 0-9-3.5-10.5-7.5 2.2 1.8 4.8 2.5 7.5 1.8 1.5-.4 2.4-1.3 3-2.3z" fill="#06B6D4"/>
        </svg>
        @break

    @case('vuejs')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M6 10h8l10 17.5L34 10h8L24 41 6 10z" fill="#41B883"/>
            <path d="M14 10h6.5L24 16.5 27.5 10H34L24 27.5 14 10z" fill="#35495E"/>
        </svg>
        @break

    @case('angular')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M24 6L8 11.8l2.5 21.2L24 42l13.5-9L40 11.8 24 6z" fill="#DD0031"/>
            <path d="M24 6v36l13.5-9L40 11.8 24 6z" fill="#C3002F"/>
            <path d="M24 13l-8.5 19h3.2l1.7-4.3h7.2l1.7 4.3h3.2L24 13zm-2.3 11.8L24 19.2l2.3 5.6h-4.6z" fill="#FFFFFF"/>
        </svg>
        @break

    @case('python')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M23.8 7c-7.5 0-7 3.2-7 3.2v3.4h7.2v1.2H13.8S8.5 14.2 8.5 22c0 7.8 4.6 7.5 4.6 7.5h2.8v-3.8s-.2-4.6 4.5-4.6h7.4s4.2.1 4.2-4.1v-6.9S32.6 7 23.8 7zm-4 2.3a1.4 1.4 0 110 2.8 1.4 1.4 0 010-2.8z" fill="#3776AB"/>
            <path d="M24.2 41c7.5 0 7-3.2 7-3.2v-3.4H24v-1.2h10.2s5.3.6 5.3-7.2c0-7.8-4.6-7.5-4.6-7.5h-2.8v3.8s.2 4.6-4.5 4.6h-7.4s-4.2-.1-4.2 4.1v6.9S15.4 41 24.2 41zm4-2.3a1.4 1.4 0 110-2.8 1.4 1.4 0 010 2.8z" fill="#FFD43B"/>
        </svg>
        @break

    @case('php')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <ellipse cx="24" cy="24" rx="19" ry="11" fill="#777BB4"/>
            <text x="24" y="28" text-anchor="middle" fill="#FFFFFF" font-family="sans-serif" font-style="italic" font-weight="900" font-size="13">php</text>
        </svg>
        @break

    @case('redis')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M24 37L8 30.5 24 24l16 6.5L24 37z" fill="#A41E11"/>
            <path d="M24 31L8 24.5 24 18l16 6.5L24 31z" fill="#DC382D"/>
            <path d="M24 25L8 18.5 24 12l16 6.5L24 25z" fill="#EF4444"/>
            <circle cx="24" cy="18.5" r="2.2" fill="#FFFFFF"/>
            <rect x="16" y="17.5" width="3.5" height="2" fill="#FFFFFF"/>
        </svg>
        @break

    @case('git')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <rect x="24" y="5" width="26.8" height="26.8" rx="4" transform="rotate(45 24 5)" fill="#F05032"/>
            <circle cx="20" cy="21" r="2.5" fill="#FFFFFF"/>
            <circle cx="20" cy="31" r="2.5" fill="#FFFFFF"/>
            <circle cx="29" cy="25" r="2.5" fill="#FFFFFF"/>
            <path d="M16 17l4 4v10M20 21l9 4" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round"/>
        </svg>
        @break

    @case('javascript')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <rect x="6" y="6" width="36" height="36" rx="6" fill="#F7DF1E"/>
            <text x="30" y="36" text-anchor="middle" fill="#000000" font-family="sans-serif" font-weight="900" font-size="18">JS</text>
        </svg>
        @break

    @case('html5')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M9 7h30l-2.7 30.2L24 41l-12.3-3.8L9 7z" fill="#E34F26"/>
            <path d="M24 10v28.3l9.9-3.1L36 10H24z" fill="#EF652A"/>
            <path d="M15.5 16h17l-.5 4.2H19.8l.4 4.3h11.3l-.9 9.5-6.6 2-6.6-2-.4-4.8h4.2l.2 2.1 2.6.8 2.6-.8.3-3.4H16.3L15.5 16z" fill="#FFFFFF"/>
        </svg>
        @break

    @case('css3')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M9 7h30l-2.7 30.2L24 41l-12.3-3.8L9 7z" fill="#1572B6"/>
            <path d="M24 10v28.3l9.9-3.1L36 10H24z" fill="#33A9DC"/>
            <path d="M15.5 16h17l-.5 4.2H24l-.1 0h8.1l-.9 9.8-7.1 2.1-7.1-2.1-.4-4.6h4.2l.2 2 3.1.9 3.1-.9.3-3.5H16.2l-.7-7.9z" fill="#FFFFFF"/>
        </svg>
        @break

    @case('wordpress')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <circle cx="24" cy="24" r="18" stroke="#21759B" stroke-width="2.6"/>
            <path d="M12.5 17.5l6.8 18.5 4.7-13.5 4.7 13.5 6.8-18.5M10.5 17.5h5M21.5 17.5h5" stroke="#21759B" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('kubernetes')
        <svg viewBox="0 0 48 48" fill="none" class="w-10 h-10 sm:w-12 sm:h-12" aria-hidden="true">
            <path d="M24 6l14 6.5 3.5 15L32 39.5H16L6.5 27.5 10 12.5 24 6z" fill="#326CE5"/>
            <circle cx="24" cy="24" r="7.5" stroke="#FFFFFF" stroke-width="2.2"/>
            <circle cx="24" cy="24" r="2.4" fill="#FFFFFF"/>
            <path d="M24 13v11M24 24l9.5 5.5M24 24l-9.5 5.5M24 24l9.5-5.5M24 24l-9.5-5.5M24 24v11" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
        </svg>
        @break
@endswitch
