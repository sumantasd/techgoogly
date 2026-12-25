<x-app-layout>
    <x-slot:title>{{ $seo['title'] ?? 'Custom Software Development & AI Engineering Company | Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? 'Tech Googly builds custom software, scalable web & mobile apps, SaaS platforms, and intelligent AI agents designed for ambitious enterprises globally.' }}</x-slot:metaDescription>

    @php
        $heroSec = $homepageSections['hero'] ?? null;
        $stripSec = $homepageSections['capability_strip'] ?? null;
        $aboutSec = $homepageSections['editorial_banner'] ?? null;
        $whySec = $homepageSections['why_us'] ?? null;

        $servicesBySlug = $services->keyBy('slug');
        $aiBySlug = $aiSolutions->keyBy('slug');
        $industriesBySlug = $industries->keyBy('slug');

        // Verified CMS Capability Strip (no invented statistics)
        $capabilityCards = $stripSec ? $stripSec->getField('cards', []) : [];
        if (empty($capabilityCards)) {
            $capabilityCards = [
                ['title' => '01 Design', 'subtitle' => 'Human-Centered Product Design'],
                ['title' => '02 Engineer', 'subtitle' => 'Scalable Custom Software'],
                ['title' => '03 Integrate', 'subtitle' => 'AI, APIs & Workflows'],
                ['title' => '04 Scale', 'subtitle' => 'Cloud Infrastructure & Growth'],
            ];
        }

        $coreServicesList = [
            [
                'slug' => 'web-development',
                'title' => 'Website Development',
                'desc' => 'High-concurrency web platforms engineered with Laravel, Next.js and modern technologies.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
            ],
            [
                'slug' => 'mobile-app-development',
                'title' => 'Mobile App Development',
                'desc' => 'Cross-platform iOS and Android mobile solutions built with Flutter and React Native.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>',
            ],
            [
                'slug' => 'software-development',
                'title' => 'Custom Software Development',
                'desc' => 'Bespoke enterprise software tailored to your complex operational workflows.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>',
            ],
            [
                'slug' => 'digital-marketing',
                'title' => 'Digital Marketing & SEO',
                'desc' => 'Technical SEO optimization, speed enhancement and data-driven customer acquisition.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>',
            ],
            [
                'slug' => 'ecommerce-development',
                'title' => 'E-commerce Development',
                'desc' => 'Scalable omnichannel shopping platforms with automated payment checkout.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>',
            ],
            [
                'slug' => 'ai-development',
                'title' => 'AI & Business Automation',
                'desc' => 'Custom AI integrations, RAG systems, workflow automation and autonomous AI agents.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
            ],
            [
                'slug' => 'ui-ux-design',
                'title' => 'UI/UX Design',
                'desc' => 'Human-centric user interface designs and interactive product prototypes.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>',
            ],
            [
                'slug' => 'game-development',
                'title' => 'Game Development',
                'desc' => 'Engaging and high-performance games for web and mobile.',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            ],
        ];
    @endphp

    <div class="w-full overflow-x-hidden bg-white">

        <!-- =====================================================================
             HOME-1 | 01. PREMIUM CORPORATE HERO SECTION
             ===================================================================== -->
        @php
            $heroTrustItems = $heroSec ? $heroSec->getField('trust_items', []) : [];
            if (empty($heroTrustItems)) {
                $heroTrustItems = [
                    ['title' => '100% Custom Architecture', 'subtitle' => 'No rigid agency templates'],
                    ['title' => 'Autonomous AI Agents', 'subtitle' => 'Self-learning workflow nodes'],
                    ['title' => 'Enterprise Security Standards', 'subtitle' => 'Bank-grade system compliance'],
                ];
            }

            $heroMediaId = $heroSec ? $heroSec->getField('hero_image_media_id') : null;
            $heroMedia = $heroMediaId ? \App\Models\Media::find($heroMediaId) : null;
            $heroImgPath = $heroMedia?->path ?? ($heroSec ? $heroSec->getField('hero_image_path') : null) ?? 'uploads/cms/homepage/hero-indian-it-office.webp';
            $heroImgUrl = asset('storage/' . ltrim($heroImgPath, '/'));
            $heroImgAlt = $heroMedia?->alt_text ?? 'Indian software developers collaborating around a laptop in a modern corporate IT office';
        @endphp
        <section class="relative bg-[#F5F6FC] overflow-hidden pt-10 sm:pt-12 lg:pt-14 pb-10 lg:pb-0 lg:min-h-[590px] flex items-center">
            <!-- Right-Side Full-Bleed Slanted Photo & Large Curved Orange Diagonal Shape (Desktop) -->
            <div class="hidden lg:block absolute top-0 right-0 bottom-0 w-[50%] pointer-events-none">
                <!-- Large Curved Orange Abstract Diagonal Shape Behind Photo -->
                <div class="absolute top-5 -left-16 w-[320px] h-[93%] rounded-[4rem] bg-gradient-to-b from-[#FF6B1A] via-[#FF944D] to-[#FFE0C2]/40 -rotate-[12deg] transform origin-center"></div>

                <!-- Slanted Indian Corporate IT Developer Team Photograph -->
                <div class="relative w-full h-full overflow-hidden" style="clip-path: polygon(13% 0, 100% 0, 100% 100%, 2% 100%);">
                    <img src="{{ $heroImgUrl }}"
                         alt="{{ $heroImgAlt }}"
                         fetchpriority="high"
                         decoding="async"
                         width="1672"
                         height="941"
                         class="w-full h-full object-cover object-[42%_35%]">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#0B1F3A]/10 via-transparent to-transparent"></div>
                </div>

                <!-- Bottom-Right Orange Corner Curve -->
                <div class="absolute -bottom-8 -right-8 w-44 h-44 rounded-full bg-gradient-to-tl from-[#F4511E] to-[#FF8A3D] opacity-95"></div>

                <!-- 5 Floating Decorative UI Elements -->
                <!-- 1. Top-Left Purple Code Icon -->
                <div class="absolute top-12 left-6 w-16 h-16 rounded-2xl bg-gradient-to-br from-[#6366F1] to-[#7C3AED] text-white shadow-xl shadow-indigo-900/20 flex items-center justify-center font-mono font-bold text-xl -rotate-6">
                    &lt;/&gt;
                </div>

                <!-- 2. Mid-Left Wide Mobile App UI Card -->
                <div class="absolute top-[34%] -left-10 px-4 py-3 rounded-2xl bg-white/95 backdrop-blur-sm shadow-xl shadow-slate-900/10 border border-white flex items-center gap-3 w-48">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="flex-1 space-y-1.5">
                        <div class="h-2 w-20 rounded-full bg-slate-200"></div>
                        <div class="h-2 w-14 rounded-full bg-slate-200/80"></div>
                    </div>
                </div>

                <!-- 3. Lower-Left Announcement / Tech Icon -->
                <div class="absolute bottom-24 -left-4 w-14 h-14 rounded-2xl bg-white/95 backdrop-blur-sm shadow-xl shadow-slate-900/10 border border-white text-[#F4511E] flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </div>

                <!-- 4. Upper-Right Analytics Bar Chart Icon -->
                <div class="absolute top-[22%] right-8 w-16 h-16 rounded-2xl bg-white/95 backdrop-blur-sm shadow-xl shadow-slate-900/10 border border-white flex items-end justify-center gap-1.5 p-3.5 rotate-3">
                    <span class="w-2 h-3 rounded-sm bg-[#F4511E]"></span>
                    <span class="w-2 h-5 rounded-sm bg-[#FB923C]"></span>
                    <span class="w-2 h-7 rounded-sm bg-[#7C3AED]"></span>
                </div>

                <!-- 5. Mid-Right AI Floating Card -->
                <div class="absolute top-[52%] right-6 w-16 h-16 rounded-2xl bg-white/95 backdrop-blur-sm shadow-xl shadow-slate-900/10 border border-white flex items-center justify-center -rotate-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200 text-[#6366F1] font-extrabold text-sm flex items-center justify-center">
                        AI
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 py-6 lg:py-12">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

                    <!-- Left Content Area -->
                    <div class="lg:col-span-6 space-y-6 text-left">
                        <!-- Top Badge -->
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#EAF1FF] text-xs font-semibold text-[#0B1F3A]">
                            <svg class="w-4 h-4 text-[#F4511E] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            <span>Technology &amp; Digital Solutions Company</span>
                        </div>

                        <!-- Main Heading -->
                        <h1 class="text-3xl sm:text-5xl lg:text-[3.35rem] font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                            <span class="italic">Build <span class="text-[#F4511E]">&bull;</span> Grow <span class="text-[#F4511E]">&bull;</span> Automate</span><br>
                            Your Business with<br>
                            <span class="text-[#F4511E]">Tech Googly</span>
                        </h1>

                        <!-- Description -->
                        <p class="text-sm sm:text-base text-slate-700 max-w-lg leading-relaxed">
                            We design, develop and deliver powerful digital solutions &mdash; websites, mobile apps, custom software, digital marketing and AI automation to help your business grow in the digital world.
                        </p>

                        <!-- CTA Buttons -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-1">
                            <a href="{{ route('services.index') }}" class="px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#E04312] text-white font-bold text-sm sm:text-base shadow-lg shadow-orange-500/25 transition-all flex items-center justify-center gap-2">
                                <span>Explore Our Services</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>

                            <a href="{{ route('work.index') }}" class="px-7 py-3.5 rounded-full bg-white hover:bg-slate-50 text-[#0B1F3A] font-bold text-sm sm:text-base border-[1.5px] border-[#0B1F3A] transition-all flex items-center justify-center gap-2.5">
                                <svg class="w-4 h-4 text-[#0B1F3A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Watch Our Work</span>
                            </a>
                        </div>

                        <!-- Bottom 3-Column Capability Highlights -->
                        <div class="pt-4 grid grid-cols-1 sm:grid-cols-3 gap-5 max-w-xl">
                            @foreach(array_slice($heroTrustItems, 0, 3) as $tIdx => $tItem)
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-orange-50 border border-orange-100 text-[#F4511E] flex items-center justify-center shrink-0">
                                        @if($tIdx === 0)
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                                        @elseif($tIdx === 1)
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-extrabold text-[#0B1F3A] leading-tight">{{ is_array($tItem) ? ($tItem['title'] ?? '') : $tItem }}</div>
                                        @if(is_array($tItem) && !empty($tItem['subtitle']))
                                            <div class="text-[11px] font-medium text-slate-600 leading-tight mt-0.5">{{ $tItem['subtitle'] }}</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Mobile/Tablet Indian Corporate IT Office Photograph (stacked below text & buttons) -->
                    <div class="lg:hidden relative mt-4">
                        <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-[#F4511E] to-[#FF944D] p-1.5 shadow-xl">
                            <div class="relative rounded-[1.3rem] overflow-hidden aspect-[16/10] bg-[#0B1F3A]">
                                <img src="{{ $heroImgUrl }}"
                                     alt="{{ $heroImgAlt }}"
                                     fetchpriority="high"
                                     decoding="async"
                                     width="1672"
                                     height="941"
                                     class="w-full h-full object-cover object-[50%_35%]">
                            </div>
                        </div>
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-[#6366F1] to-[#7C3AED] text-white shadow-lg font-mono font-bold text-xs absolute -top-2 left-4">
                            &lt;/&gt;
                        </div>
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-white shadow-lg border border-slate-100 text-[#6366F1] font-extrabold text-xs absolute bottom-4 right-4">
                            AI
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- =====================================================================
             HOME-1 | 02. OUR PROCESS — FROM IDEA TO IMPACT (4-COL DESKTOP / 2x2 MOBILE)
             ===================================================================== -->
        <section class="relative bg-gradient-to-r from-[#EAF0FF] via-[#F3EEFF] to-[#FFF5ED] py-14 sm:py-20 overflow-hidden border-b border-slate-200/60">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-8 sm:space-y-10">

                <!-- Centered Section Header -->
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <div class="inline-flex items-center justify-center gap-3">
                        <span class="hidden sm:inline-block w-12 h-px bg-gradient-to-r from-transparent to-orange-300"></span>
                        <span class="px-4 py-1 rounded-full bg-orange-50 border border-orange-200/80 text-xs font-bold text-[#F4511E]">
                            Our Process
                        </span>
                        <span class="hidden sm:inline-block w-12 h-px bg-gradient-to-l from-transparent to-orange-300"></span>
                    </div>

                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1D3A] tracking-tight leading-tight">
                        From Idea to <span class="text-[#F4511E]">Impact</span>
                    </h2>

                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        A proven 4-step approach to build, launch and scale your digital products.
                    </p>
                </div>

                <!-- Unified Responsive 4-Step Container (2x2 Grid on Mobile -> 4-Col Row in White Card on Desktop) -->
                <div class="lg:bg-white lg:rounded-2xl lg:border lg:border-slate-200/80 lg:shadow-lg lg:shadow-slate-900/5 lg:px-4 lg:py-8">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 lg:gap-0 lg:divide-x lg:divide-slate-100">
                        @foreach($capabilityCards as $idx => $card)
                            <div class="relative bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-5 lg:bg-transparent lg:rounded-none lg:border-0 lg:shadow-none lg:px-6 lg:py-2 flex flex-col items-center text-center overflow-hidden lg:overflow-visible">

                                <!-- Mobile Card Subtle Corner Accent -->
                                <div class="lg:hidden absolute -bottom-4 -right-4 w-16 h-16 rounded-full {{ $idx % 2 === 0 ? 'bg-orange-100/80' : 'bg-blue-100/80' }} pointer-events-none"></div>

                                <!-- Step Icon -->
                                <div class="relative z-10 w-12 h-12 rounded-xl bg-orange-50 border border-orange-100/80 text-[#F4511E] flex items-center justify-center mb-3.5 shrink-0">
                                    @if($idx === 0)
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    @elseif($idx === 1)
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                                    @elseif($idx === 2)
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                    @endif
                                </div>

                                <!-- Step Title & Subtitle (Identical across Desktop & Mobile) -->
                                <h3 class="relative z-10 text-sm sm:text-base font-extrabold text-[#0B1D3A] leading-snug">
                                    {{ $card['title'] ?? '' }}
                                </h3>
                                <p class="relative z-10 text-xs sm:text-[13px] font-medium text-slate-600 leading-relaxed mt-1 max-w-[180px]">
                                    {{ $card['subtitle'] ?? '' }}
                                </p>

                                <!-- Desktop Step Connector Arrow -->
                                @if($idx < count($capabilityCards) - 1)
                                    <span aria-hidden="true" class="hidden lg:flex items-center justify-center w-6 h-6 rounded-full bg-orange-50 border border-orange-100 text-[#F4511E] text-xs font-bold absolute top-1/2 -right-3 -translate-y-1/2 z-20 shadow-xs">
                                        &rsaquo;
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </section>

        <!-- =====================================================================
             HOME-1 | 03. OUR SERVICES (4x2 DESKTOP / 2x4 MOBILE & TABLET)
             ===================================================================== -->
        <section class="relative bg-gradient-to-b from-[#F5F7FF] via-[#F7F5FF] to-[#FFF7F2] py-16 sm:py-20 overflow-hidden"
                 x-data="{
                    visible: false,
                    init() {
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                            this.visible = true;
                            return;
                        }
                        const observer = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting) {
                                this.visible = true;
                                observer.disconnect();
                            }
                        }, { threshold: 0.08 });
                        observer.observe(this.$el);
                    }
                 }">
            <!-- Subtle Background Decorative Gradients -->
            <div class="absolute -top-20 -left-20 w-72 h-72 rounded-full bg-indigo-200/35 blur-3xl pointer-events-none"></div>
            <div class="absolute -top-16 -right-16 w-72 h-72 rounded-full bg-orange-200/40 blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12 relative z-10">

                <!-- Centered Heading -->
                <div class="text-center max-w-3xl mx-auto space-y-3">
                    <div class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-wider text-[#F4511E]">
                        <span class="w-8 h-px bg-orange-300"></span>
                        <span>OUR SERVICES</span>
                        <span class="w-8 h-px bg-orange-300"></span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl lg:text-[2.65rem] font-extrabold text-[#0B1D3A] tracking-tight leading-tight">
                        Comprehensive Digital Solutions<br class="hidden sm:inline">
                        for <span class="text-[#F4511E]">Modern Businesses</span>
                    </h2>
                    <p class="text-xs sm:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto">
                        From idea to implementation, we provide end-to-end technology and marketing solutions to build, grow and automate your business.
                    </p>
                </div>

                <!-- 8 Service Cards: 2 cols on mobile/tablet, 4 cols on desktop -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                    @foreach($coreServicesList as $idx => $item)
                        @php
                            $dbService = $servicesBySlug->get($item['slug']);
                            $serviceUrl = $dbService ? route('services.show', $dbService->slug) : route('services.index');
                            $serviceDesc = $item['desc'];
                        @endphp
                        <a href="{{ $serviceUrl }}"
                           style="transition-delay: {{ $idx * 55 }}ms"
                           :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                           class="group relative bg-white/95 backdrop-blur-xs rounded-2xl p-4 sm:p-5 border border-slate-200/80 hover:border-[#F4511E]/50 shadow-sm hover:shadow-xl hover:shadow-slate-900/8 lg:hover:-translate-y-1.5 transition-all duration-300 motion-reduce:transition-none motion-reduce:transform-none flex flex-col justify-between min-h-[210px] sm:min-h-[235px] overflow-hidden">

                            <!-- Top Row: Icon Badge (left) + Unique 3D Illustration (right) -->
                            <div class="flex items-start justify-between gap-2 relative">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-orange-50 border border-orange-100 text-[#F4511E] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                        {!! $item['icon'] !!}
                                    </svg>
                                </div>

                                <div class="relative w-16 h-14 sm:w-24 sm:h-20 shrink-0 lg:group-hover:scale-105 lg:group-hover:-translate-y-0.5 transition-transform duration-300 motion-reduce:transform-none">
                                    <div class="absolute inset-1 rounded-full bg-gradient-to-br from-indigo-100/70 via-violet-100/50 to-orange-100/70 blur-xs"></div>
                                    <div class="relative w-full h-full">
                                        <x-service-illustration :slug="$item['slug']" />
                                    </div>
                                </div>
                            </div>

                            <!-- Middle: Bold Navy Title & Readable Description -->
                            <div class="mt-2 sm:mt-3 space-y-1.5">
                                <h3 class="text-sm sm:text-base font-extrabold text-[#0B1D3A] group-hover:text-[#F4511E] transition-colors leading-snug">
                                    {{ $item['title'] }}
                                </h3>
                                <p class="text-[11px] sm:text-xs text-slate-600 leading-relaxed">
                                    {{ $serviceDesc }}
                                </p>
                            </div>

                            <!-- Bottom-Right: Circular Orange Arrow Button -->
                            <div class="pt-3 flex justify-end">
                                <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-orange-50 text-[#F4511E] group-hover:bg-[#F4511E] group-hover:text-white flex items-center justify-center text-xs sm:text-sm font-bold transition-colors">
                                    <span class="group-hover:translate-x-0.5 transition-transform duration-200">&rarr;</span>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- =====================================================================
             HOME-1 | 04. WHY BUSINESSES CHOOSE TECH GOOGLY (NAVY BANNER)
             ===================================================================== -->
        <section class="bg-white py-8 sm:py-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-[#0B1D3A] text-white rounded-2xl px-6 py-7 sm:px-10 sm:py-8 shadow-lg grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 items-center">
                    <div class="lg:col-span-1">
                        <h2 class="text-lg sm:text-xl font-extrabold leading-snug text-white">
                            Why Businesses<br>Choose Tech Googly?
                        </h2>
                    </div>
                    <div class="flex flex-col items-start lg:items-center lg:text-center gap-2 sm:border-l sm:border-white/15 sm:pl-5">
                        <div class="text-white/90">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <span class="text-xs sm:text-sm font-semibold text-slate-100 leading-snug">Business-Focused<br class="hidden lg:inline"> Solutions</span>
                    </div>
                    <div class="flex flex-col items-start lg:items-center lg:text-center gap-2 lg:border-l lg:border-white/15 lg:pl-5">
                        <div class="text-white/90">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-xs sm:text-sm font-semibold text-slate-100 leading-snug">Experienced<br class="hidden lg:inline"> Team</span>
                    </div>
                    <div class="flex flex-col items-start lg:items-center lg:text-center gap-2 sm:border-l sm:border-white/15 sm:pl-5">
                        <div class="text-white/90">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <span class="text-xs sm:text-sm font-semibold text-slate-100 leading-snug">Reliable &amp;<br class="hidden lg:inline"> Secure</span>
                    </div>
                    <div class="flex flex-col items-start lg:items-center lg:text-center gap-2 lg:border-l lg:border-white/15 lg:pl-5">
                        <div class="text-white/90">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <span class="text-xs sm:text-sm font-semibold text-slate-100 leading-snug">Scalable for<br class="hidden lg:inline"> Growth</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- =====================================================================
             HOME-1 | 05. OUR CAPABILITIES / ABOUT TECH GOOGLY
             ===================================================================== -->
        @php
            $officialLogo = \App\Models\SiteSetting::get('header_logo');
        @endphp
        <section class="bg-white py-16 sm:py-20 overflow-hidden"
                 x-data="{
                    shown: false,
                    init() {
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                            this.shown = true;
                            return;
                        }
                        const io = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting) {
                                this.shown = true;
                                io.disconnect();
                            }
                        }, { threshold: 0.1 });
                        io.observe(this.$el);
                    }
                 }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-14 items-center">

                    <!-- Left: Official Tech Googly Office & Team Photo -->
                    <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-5'"
                         class="md:col-span-6 relative transition-all duration-500 motion-reduce:transition-none motion-reduce:transform-none">
                        <div class="relative rounded-3xl border border-[#F4511E]/30 bg-gradient-to-tr from-[#F4511E]/15 via-orange-50/70 to-white p-1.5 shadow-xl shadow-slate-900/8">
                            <div class="relative rounded-[1.35rem] overflow-hidden bg-slate-900 aspect-[3/2]">
                                <img src="{{ asset('images/techgoogly-office-team.webp') }}"
                                     alt="Tech Googly software development team collaborating at their desks in Ranaghat, Nadia, West Bengal"
                                     loading="lazy"
                                     width="960"
                                     height="640"
                                     class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#10264A]/65 via-transparent to-transparent"></div>

                                <!-- Official Tech Googly Office Branding Badge -->
                                <div class="absolute bottom-3.5 left-3.5 right-3.5 flex flex-wrap items-center justify-between gap-2">
                                    <div class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-white/95 backdrop-blur-sm shadow-md border border-slate-200/80">
                                        @if($officialLogo)
                                            <img src="{{ asset('storage/' . $officialLogo) }}" alt="Tech Googly — Innovation For You" class="h-6 w-auto">
                                        @else
                                            <x-logo type="full" class="h-6 w-auto" />
                                        @endif
                                    </div>
                                    <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#10264A]/90 text-white text-xs font-bold backdrop-blur-sm border border-white/15">
                                        <span class="w-2 h-2 rounded-full bg-[#F4511E]"></span>
                                        <span>Our Office | Ranaghat, Nadia</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Company Introduction, Mission, Vision, Values & CTA -->
                    <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-5'"
                         style="transition-delay: 90ms"
                         class="md:col-span-6 space-y-6 transition-all duration-500 motion-reduce:transition-none motion-reduce:transform-none">

                        <div class="inline-flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-[#10264A]">
                            <span class="w-7 h-0.5 bg-[#F4511E]"></span>
                            <span>OUR CAPABILITIES</span>
                            <span class="text-[#F4511E]">&rarr;</span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#10264A] tracking-tight leading-tight">
                            A Trusted Technology Partner for <span class="text-[#F4511E]">Your Business</span>
                        </h2>

                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            Tech Googly is a technology and digital solutions company based in Ranaghat, Nadia, West Bengal. We help businesses build a strong digital presence, streamline operations and achieve sustainable growth through innovative technology and reliable digital solutions.
                        </p>

                        <!-- Mission, Vision & Values Cards (Staggered Animation) -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-1">
                            @php
                                $aboutPillars = [
                                    [
                                        'title' => 'Our Mission',
                                        'desc' => 'To empower businesses with innovative, reliable and accessible technology solutions that support their growth.',
                                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
                                    ],
                                    [
                                        'title' => 'Our Vision',
                                        'desc' => 'To become a trusted technology and digital transformation partner for businesses across West Bengal and beyond.',
                                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>',
                                    ],
                                    [
                                        'title' => 'Our Values',
                                        'desc' => 'Innovation, quality, transparency, reliability and long-term client relationships.',
                                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                                    ],
                                ];
                            @endphp

                            @foreach($aboutPillars as $pIdx => $pillar)
                                <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                                     style="transition-delay: {{ 160 + ($pIdx * 80) }}ms"
                                     class="rounded-2xl bg-[#F8FAFC] border border-slate-200/80 p-4 space-y-2 transition-all duration-400 motion-reduce:transition-none motion-reduce:transform-none">
                                    <div class="w-8 h-8 rounded-lg bg-orange-50 border border-orange-100 text-[#F4511E] flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            {!! $pillar['icon'] !!}
                                        </svg>
                                    </div>
                                    <h3 class="text-sm font-extrabold text-[#10264A]">{{ $pillar['title'] }}</h3>
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ $pillar['desc'] }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('company.index') }}"
                               class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0C] text-white font-bold text-xs sm:text-sm shadow-lg shadow-orange-500/20 hover:-translate-y-0.5 transition-all motion-reduce:transform-none">
                                <span>Know More About Us</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- =====================================================================
             HOME-1 | 06. ENTERPRISE AI ENGINEERING FOR REAL BUSINESS IMPACT
             ===================================================================== -->
        <section class="bg-[#F4F6FA] py-14 sm:py-20 overflow-hidden"
                 x-data="{
                    aiVisible: false,
                    init() {
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                            this.aiVisible = true;
                            return;
                        }
                        const io = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting) {
                                this.aiVisible = true;
                                io.disconnect();
                            }
                        }, { threshold: 0.08 });
                        io.observe(this.$el);
                    }
                 }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative rounded-3xl bg-gradient-to-br from-[#F7F3FF] via-white to-[#EEF4FF] border border-slate-200/80 p-6 sm:p-10 lg:p-12 shadow-xl shadow-slate-900/5 overflow-hidden space-y-10">

                    <!-- Very Light Ambient Glows -->
                    <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-violet-200/35 blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-20 -left-20 w-72 h-72 rounded-full bg-blue-200/30 blur-3xl pointer-events-none"></div>

                    <!-- Top Row: Hero Content (Left) + 3D AI Chip Illustration (Right) -->
                    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                        <div :class="aiVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                             class="lg:col-span-7 space-y-4 transition-all duration-500 motion-reduce:transition-none motion-reduce:transform-none">
                            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-violet-50 border border-violet-200/80 text-xs font-bold text-violet-700">
                                <span>&#10022;</span>
                                <span>AI Solutions</span>
                            </div>

                            <h2 class="text-2xl sm:text-4xl lg:text-[2.6rem] font-extrabold text-[#0B1D3A] tracking-tight leading-[1.15]">
                                Enterprise AI Engineering<br>
                                for <span class="text-[#F4511E] relative inline-block">Real Business Impact
                                    <svg class="w-full h-2.5 text-[#F4511E]/75 -mt-1" viewBox="0 0 220 12" fill="none" preserveAspectRatio="none">
                                        <path d="M2 9C65 2 155 2 218 8" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                                    </svg>
                                </span>
                            </h2>

                            <p class="text-sm sm:text-base text-slate-600 max-w-xl leading-relaxed">
                                Build, automate and scale with practical AI solutions &mdash; from intelligent agents to enterprise knowledge systems.
                            </p>
                        </div>

                        <!-- Right: 3D AI Processor/Chip Illustration with Floating Nodes -->
                        <div class="lg:col-span-5 flex justify-center lg:justify-end">
                            <div class="relative w-64 h-52 sm:w-80 sm:h-60 flex items-center justify-center">
                                <!-- Soft Purple & Blue Glow -->
                                <div class="absolute inset-6 rounded-full bg-gradient-to-tr from-violet-400/35 via-indigo-300/30 to-cyan-300/35 blur-2xl animate-tg-glow pointer-events-none"></div>

                                <!-- Floating Tile 1: AI Chatbot / Robot (Top-Left) -->
                                <div class="absolute top-2 left-3 sm:left-5 w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white/95 border border-indigo-100 shadow-lg flex items-center justify-center text-indigo-600 -rotate-6 animate-tg-float" style="animation-delay: 0.2s;">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>

                                <!-- Floating Tile 2: Database & Knowledge System (Top-Right) -->
                                <div class="absolute top-2 right-3 sm:right-5 w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white/95 border border-violet-100 shadow-lg flex items-center justify-center text-violet-600 rotate-6 animate-tg-float" style="animation-delay: 0.8s;">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                                </div>

                                <!-- Floating Tile 3: Analytics (Bottom-Left) -->
                                <div class="absolute bottom-3 left-2 sm:left-4 w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white/95 border border-orange-100 shadow-lg flex items-center justify-center text-[#F4511E] rotate-3 animate-tg-float" style="animation-delay: 1.2s;">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                </div>

                                <!-- Floating Tile 4: Code Development (Bottom-Right) -->
                                <div class="absolute bottom-3 right-2 sm:right-4 w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white/95 border border-blue-100 shadow-lg flex items-center justify-center text-blue-600 font-mono font-extrabold text-sm -rotate-3 animate-tg-float" style="animation-delay: 1.6s;">
                                    &lt;/&gt;
                                </div>

                                <!-- Center 3D AI Chip on Pedestal -->
                                <div class="relative flex flex-col items-center animate-tg-float">
                                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-gradient-to-br from-[#1E3A8A] via-[#0B1D3A] to-[#4C1D95] border-2 border-indigo-300/60 shadow-2xl shadow-indigo-900/30 flex items-center justify-center relative z-10 -rotate-6">
                                        <span class="text-3xl sm:text-4xl font-black tracking-tight text-white">AI</span>
                                    </div>
                                    <div class="w-28 sm:w-32 h-5 rounded-xl bg-gradient-to-r from-[#F4511E] via-amber-400 to-violet-500 opacity-85 blur-[1px] -mt-2 shadow-lg"></div>
                                    <div class="w-32 sm:w-36 h-4 rounded-xl bg-[#0B1D3A] -mt-2 shadow-xl border border-indigo-400/30"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Row: Four Service Cards (2 cols on mobile/tablet, 4 cols on desktop) -->
                    @php
                        $aiCards = [
                            [
                                'slug' => 'ai-agents',
                                'title' => 'Autonomous AI Agents',
                                'desc' => 'AI agents that automate routine and complex tasks.',
                                'cardClass' => 'from-[#FFF7F2] to-white border-orange-200/80 hover:border-[#F4511E]/70',
                                'iconClass' => 'bg-orange-100/80 text-[#F4511E]',
                                'btnClass' => 'bg-[#F4511E] text-white',
                                'waveClass' => 'bg-orange-200/40',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
                            ],
                            [
                                'slug' => 'rag-knowledge-systems',
                                'title' => 'RAG & Knowledge Systems',
                                'desc' => 'Private knowledge search with enterprise data.',
                                'cardClass' => 'from-[#F2F7FF] to-white border-blue-200/80 hover:border-blue-500/70',
                                'iconClass' => 'bg-blue-100/80 text-blue-600',
                                'btnClass' => 'bg-blue-600 text-white',
                                'waveClass' => 'bg-blue-200/40',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>',
                            ],
                            [
                                'slug' => 'computer-vision',
                                'title' => 'Computer Vision',
                                'desc' => 'Image, document and visual data intelligence.',
                                'cardClass' => 'from-[#F8F3FF] to-white border-purple-200/80 hover:border-purple-500/70',
                                'iconClass' => 'bg-purple-100/80 text-purple-600',
                                'btnClass' => 'bg-purple-600 text-white',
                                'waveClass' => 'bg-purple-200/40',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
                            ],
                            [
                                'slug' => 'voice-ai',
                                'title' => 'Voice AI',
                                'desc' => 'Speech-to-text, text-to-speech and voice agents.',
                                'cardClass' => 'from-[#F0FDF4] to-white border-emerald-200/80 hover:border-emerald-600/70',
                                'iconClass' => 'bg-emerald-100/80 text-emerald-700',
                                'btnClass' => 'bg-emerald-600 text-white',
                                'waveClass' => 'bg-emerald-200/40',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>',
                            ],
                        ];
                    @endphp

                    <div class="relative z-10 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                        @foreach($aiCards as $idx => $aiCard)
                            @php
                                $dbAi = $aiBySlug->get($aiCard['slug']);
                                $aiUrl = $dbAi ? route('ai.show', $dbAi->slug) : route('ai.index');
                            @endphp
                            <a href="{{ $aiUrl }}"
                               aria-label="{{ $aiCard['title'] }}"
                               style="transition-delay: {{ $idx * 70 }}ms"
                               :class="aiVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                               class="group relative rounded-2xl bg-gradient-to-b {{ $aiCard['cardClass'] }} border p-4 sm:p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 motion-reduce:transition-none motion-reduce:transform-none flex flex-col justify-between min-h-[185px] sm:min-h-[210px] overflow-hidden">

                                <!-- Subtle Bottom Wave Accent -->
                                <div class="absolute -bottom-6 -left-6 w-28 h-16 rounded-full {{ $aiCard['waveClass'] }} blur-md pointer-events-none"></div>

                                <div class="relative z-10 space-y-3.5">
                                    <div class="w-11 h-11 rounded-xl {{ $aiCard['iconClass'] }} flex items-center justify-center group-hover:scale-105 transition-transform duration-200 motion-reduce:transform-none">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            {!! $aiCard['icon'] !!}
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm sm:text-base font-extrabold text-[#0B1D3A] leading-snug">
                                            {{ $aiCard['title'] }}
                                        </h3>
                                        <p class="text-[11px] sm:text-xs text-slate-600 mt-1.5 leading-relaxed">
                                            {{ $aiCard['desc'] }}
                                        </p>
                                    </div>
                                </div>

                                <div class="relative z-10 pt-4 flex justify-end">
                                    <span class="w-8 h-8 rounded-full {{ $aiCard['btnClass'] }} flex items-center justify-center text-xs sm:text-sm font-bold shadow-xs group-hover:scale-105 transition-transform duration-200">
                                        <span class="group-hover:translate-x-0.5 transition-transform duration-200">&rarr;</span>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>

                </div>
            </div>
        </section>

        <!-- =====================================================================
             HOME-2 | 07. FEATURED PROJECTS / OUR WORK (4-COL DESKTOP / 2-COL MOBILE)
             ===================================================================== -->
        @php
            $allProjects = $projects->values();
            $totalProjectsCount = $allProjects->count();
            $fallbackProjectImages = [
                'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1556742049-0a67daf40954?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=900&q=80',
            ];
            $badgeThemes = [
                ['bg' => 'bg-blue-50 text-blue-700 border-blue-100', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>'],
                ['bg' => 'bg-purple-50 text-purple-700 border-purple-100', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>'],
                ['bg' => 'bg-indigo-50 text-indigo-700 border-indigo-100', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>'],
                ['bg' => 'bg-emerald-50 text-emerald-700 border-emerald-100', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>'],
            ];
        @endphp
        <section class="bg-[#F8FAFC] py-16 sm:py-20 overflow-hidden"
                 x-data="{
                    workVisible: false,
                    offset: 0,
                    total: {{ $totalProjectsCount }},
                    perView: 4,
                    prev() {
                        if (this.total <= this.perView) return;
                        this.offset = this.offset > 0 ? this.offset - 1 : Math.max(0, this.total - this.perView);
                    },
                    next() {
                        if (this.total <= this.perView) return;
                        this.offset = (this.offset + this.perView < this.total) ? this.offset + 1 : 0;
                    },
                    isVisibleCard(index) {
                        return index >= this.offset && index < (this.offset + this.perView);
                    },
                    init() {
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                            this.workVisible = true;
                            return;
                        }
                        const io = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting) {
                                this.workVisible = true;
                                io.disconnect();
                            }
                        }, { threshold: 0.08 });
                        io.observe(this.$el);
                    }
                 }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

                <!-- Header Row: Title + Carousel Controls + View All Projects -->
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div class="space-y-2">
                        <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#10264A]">
                            <span class="w-6 h-0.5 bg-[#F4511E]"></span>
                            <span>OUR WORK</span>
                        </div>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-[#10264A] tracking-tight">
                            Featured <span class="text-[#F4511E]">Projects</span>
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600 max-w-2xl">
                            A selection of our recent projects that showcase our work, technology and industry expertise.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        @if($totalProjectsCount > 4)
                            <div class="flex items-center gap-2">
                                <button @click="prev()"
                                        type="button"
                                        aria-label="Previous Projects"
                                        class="w-10 h-10 rounded-full bg-white border border-slate-200 text-[#10264A] hover:border-[#F4511E] hover:text-[#F4511E] shadow-xs flex items-center justify-center transition cursor-pointer">
                                    &larr;
                                </button>
                                <button @click="next()"
                                        type="button"
                                        aria-label="Next Projects"
                                        class="w-10 h-10 rounded-full bg-white border border-slate-200 text-[#10264A] hover:border-[#F4511E] hover:text-[#F4511E] shadow-xs flex items-center justify-center transition cursor-pointer">
                                    &rarr;
                                </button>
                            </div>
                        @endif

                        <a href="{{ route('work.index') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white border border-[#F4511E] text-[#F4511E] hover:bg-[#F4511E] hover:text-white font-bold text-xs sm:text-sm transition-colors whitespace-nowrap">
                            <span>View All Projects</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- 4-Card Grid (2 cols on mobile/tablet, 4 cols on desktop) -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5">
                    @foreach($allProjects as $idx => $proj)
                        @php
                            $projImg = $proj->featured_image
                                ? (str_starts_with($proj->featured_image, 'http') ? $proj->featured_image : asset('storage/' . $proj->featured_image))
                                : ($fallbackProjectImages[$idx % 4]);
                            $theme = $badgeThemes[$idx % 4];
                            $badgeLabel = $proj->industry ? explode('&', $proj->industry)[0] : ($proj->category ?? 'Platform');
                        @endphp
                        <a href="{{ route('work.show', $proj->slug) }}"
                           x-show="isVisibleCard({{ $idx }})"
                           style="transition-delay: {{ ($idx % 4) * 60 }}ms"
                           :class="workVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                           class="group bg-white rounded-2xl border border-slate-200/90 hover:border-[#F4511E]/60 shadow-sm hover:shadow-xl lg:hover:-translate-y-1 transition-all duration-300 motion-reduce:transition-none motion-reduce:transform-none overflow-hidden flex flex-col justify-between">

                            <div>
                                <!-- Thumbnail with Floating Category Badge -->
                                <div class="relative aspect-[16/11] bg-slate-100 overflow-hidden">
                                    <img src="{{ $projImg }}"
                                         alt="{{ $proj->image_alt ?: $proj->title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 motion-reduce:transform-none">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#10264A]/25 via-transparent to-transparent pointer-events-none"></div>

                                    <span class="absolute top-2.5 left-2.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/95 backdrop-blur-xs border {{ $theme['bg'] }} text-[10px] sm:text-[11px] font-bold shadow-xs max-w-[85%] truncate">
                                        <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">{!! $theme['icon'] !!}</svg>
                                        <span class="truncate">{{ trim($badgeLabel) }}</span>
                                    </span>
                                </div>

                                <!-- Title & Short Description -->
                                <div class="p-3.5 sm:p-5 space-y-1.5">
                                    <h3 class="text-sm sm:text-base font-extrabold text-[#10264A] group-hover:text-[#F4511E] transition-colors leading-snug">
                                        {{ $proj->title }}
                                    </h3>
                                    <p class="text-[11px] sm:text-xs text-slate-600 leading-relaxed line-clamp-2">
                                        {{ $proj->short_description }}
                                    </p>
                                </div>
                            </div>

                            <!-- Bottom-Right Circular Orange Arrow -->
                            <div class="px-3.5 sm:px-5 pb-3.5 sm:pb-5 flex justify-end">
                                <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full border border-orange-200 bg-orange-50/70 text-[#F4511E] group-hover:bg-[#F4511E] group-hover:border-[#F4511E] group-hover:text-white flex items-center justify-center text-xs sm:text-sm font-bold transition-colors">
                                    <span class="group-hover:translate-x-0.5 transition-transform duration-200">&rarr;</span>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- =====================================================================
             HOME-2 | 08. ENGINEERING DIGITAL CERTAINTY ENTERPRISE CTA BANNER
             ===================================================================== -->
        <section class="bg-[#F8FAFC] pb-16 sm:pb-20 pt-2 overflow-hidden"
                 x-data="{
                    ctaVisible: false,
                    init() {
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                            this.ctaVisible = true;
                            return;
                        }
                        const io = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting) {
                                this.ctaVisible = true;
                                io.disconnect();
                            }
                        }, { threshold: 0.1 });
                        io.observe(this.$el);
                    }
                 }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div :class="ctaVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-5'"
                     class="relative rounded-3xl bg-gradient-to-r from-[#10264A] via-[#0B1D3A] to-[#10264A] text-white overflow-hidden shadow-2xl grid grid-cols-1 lg:grid-cols-12 items-stretch transition-all duration-500 motion-reduce:transition-none motion-reduce:transform-none">

                    <!-- Left: Enterprise CTA Content -->
                    <div class="lg:col-span-6 p-7 sm:p-10 lg:p-12 space-y-6 relative z-10 flex flex-col justify-center">
                        <div class="space-y-3">
                            <h2 class="text-2xl sm:text-3xl lg:text-[2.35rem] font-extrabold leading-[1.16] text-white">
                                Engineering Digital Certainty<br class="hidden sm:inline">
                                for <span class="text-[#F4511E] relative inline-block">Global Enterprise Leaders
                                    <svg class="w-full h-2.5 text-[#F4511E]/80 -mt-1" viewBox="0 0 220 12" fill="none" preserveAspectRatio="none">
                                        <path d="M2 9C65 2 155 2 218 8" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                                    </svg>
                                </span>
                            </h2>
                            <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-lg">
                                We design and engineer digital products, AI systems, and custom business platforms that solve real operational challenges for growing enterprises.
                            </p>
                        </div>

                        <!-- 3 Capability Highlights -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 py-2 border-y border-white/10">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-white/10 text-[#F4511E] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </span>
                                <span class="text-xs font-bold text-white leading-snug">Product Engineering</span>
                            </div>
                            <div class="flex items-center gap-2.5 sm:border-l sm:border-white/10 sm:pl-4">
                                <span class="w-8 h-8 rounded-lg bg-white/10 text-[#F4511E] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </span>
                                <span class="text-xs font-bold text-white leading-snug">AI &amp; Automation</span>
                            </div>
                            <div class="flex items-center gap-2.5 sm:border-l sm:border-white/10 sm:pl-4">
                                <span class="w-8 h-8 rounded-lg bg-white/10 text-[#F4511E] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                </span>
                                <span class="text-xs font-bold text-white leading-snug">Enterprise Solutions</span>
                            </div>
                        </div>

                        <!-- Dual CTA Buttons -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
                            <a href="{{ route('contact.index') }}"
                               class="px-6 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0C] text-white font-bold text-xs sm:text-sm shadow-lg shadow-orange-500/25 hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2 motion-reduce:transform-none">
                                <span>Let&rsquo;s Discuss Your Project</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a href="{{ route('work.index') }}"
                               class="px-6 py-3.5 rounded-full bg-transparent hover:bg-white/10 text-white font-bold text-xs sm:text-sm border border-white/60 transition-all flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Our Work</span>
                            </a>
                        </div>
                    </div>

                    <!-- Right: Office Team Collaboration Visual + Official Tech Googly Logo -->
                    <div class="lg:col-span-6 relative min-h-[260px] sm:min-h-[320px] lg:min-h-full overflow-hidden">
                        <img src="{{ asset('images/techgoogly-office-team.webp') }}"
                             alt="Software engineers collaborating on digital products in a modern IT office"
                             loading="lazy"
                             width="960"
                             height="640"
                             class="w-full h-full object-cover">

                        <!-- Dark Navy Gradient Blend into Left Text Area -->
                        <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-r from-[#10264A] via-[#10264A]/40 to-transparent pointer-events-none"></div>

                        <!-- Official Tech Googly Logo Emblem -->
                        <div class="absolute top-4 right-4 px-3.5 py-2 rounded-xl bg-white/95 backdrop-blur-sm shadow-lg border border-slate-200/80">
                            @if($officialLogo)
                                <img src="{{ asset('storage/' . $officialLogo) }}" alt="Tech Googly — Innovation For You" class="h-7 w-auto">
                            @else
                                <x-logo type="full" class="h-7 w-auto" />
                            @endif
                        </div>

                        <!-- Subtle Orange Decorative Curve -->
                        <div class="absolute -bottom-8 -right-8 w-44 h-20 rounded-full bg-gradient-to-tl from-[#F4511E] to-[#FF8A3D] opacity-90 pointer-events-none"></div>
                    </div>

                </div>
            </div>
        </section>

        <!-- =====================================================================
             HOME-2 | 09. INDUSTRIES WE SERVE (4-COL DESKTOP / 2-COL MOBILE)
             ===================================================================== -->
        <section class="relative bg-[#F5F7FC] py-16 sm:py-20 overflow-hidden"
                 x-data="{
                    indVisible: false,
                    init() {
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                            this.indVisible = true;
                            return;
                        }
                        const io = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting) {
                                this.indVisible = true;
                                io.disconnect();
                            }
                        }, { threshold: 0.08 });
                        io.observe(this.$el);
                    }
                 }">
            <!-- Subtle Corner Decorative Curve -->
            <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-gradient-to-bl from-orange-200/35 via-violet-200/25 to-transparent blur-2xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-10">

                <div class="space-y-2.5 max-w-2xl">
                    <div class="inline-flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-[#10264A]">
                        <span class="w-6 h-0.5 bg-[#F4511E]"></span>
                        <span>INDUSTRIES WE SERVE</span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#10264A] tracking-tight leading-tight">
                        Industry-Focused <span class="text-[#F4511E]">Digital Solutions</span>
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        Tailored technology solutions for diverse industries and business needs.
                    </p>
                </div>

                @php
                    $industriesList = [
                        [
                            'slug' => 'finance-fintech',
                            'name' => 'Finance & FinTech',
                            'desc' => 'Digital platforms for finance, loans and investment services.',
                            'iconClass' => 'bg-orange-50 border-orange-100 text-[#F4511E]',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                        ],
                        [
                            'slug' => 'ecommerce-retail',
                            'name' => 'E-commerce',
                            'desc' => 'Scalable online stores and marketplace solutions.',
                            'iconClass' => 'bg-blue-50 border-blue-100 text-blue-600',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>',
                        ],
                        [
                            'slug' => 'healthcare',
                            'name' => 'Healthcare',
                            'desc' => 'Patient, clinic and hospital management solutions.',
                            'iconClass' => 'bg-rose-50 border-rose-100 text-rose-600',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>',
                        ],
                        [
                            'slug' => 'real-estate',
                            'name' => 'Real Estate',
                            'desc' => 'Property listings, CRM and sales automation.',
                            'iconClass' => 'bg-purple-50 border-purple-100 text-purple-600',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
                        ],
                        [
                            'slug' => 'education',
                            'name' => 'Education',
                            'desc' => 'School, institute and eLearning management systems.',
                            'iconClass' => 'bg-indigo-50 border-indigo-100 text-indigo-600',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>',
                        ],
                        [
                            'slug' => 'travel-hospitality',
                            'name' => 'Travel',
                            'desc' => 'Travel booking, package and management platforms.',
                            'iconClass' => 'bg-emerald-50 border-emerald-100 text-emerald-600',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V8.065M12 3a9 9 0 100 18 9 9 0 000-18z"/>',
                        ],
                        [
                            'slug' => 'manufacturing',
                            'name' => 'Manufacturing',
                            'desc' => 'Production, inventory and operations management.',
                            'iconClass' => 'bg-sky-50 border-sky-100 text-sky-600',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1"/>',
                        ],
                        [
                            'slug' => 'logistics',
                            'name' => 'Logistics',
                            'desc' => 'Fleet, delivery and transport management.',
                            'iconClass' => 'bg-orange-50 border-orange-100 text-[#F4511E]',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1"/>',
                        ],
                    ];
                @endphp

                <!-- 8 Industry Cards: 2 cols on mobile/tablet, 4 cols on desktop -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5">
                    @foreach($industriesList as $idx => $ind)
                        @php
                            $dbInd = $industriesBySlug->get($ind['slug']);
                            $indUrl = $dbInd ? route('industries.show', $dbInd->slug) : route('industries.index');
                        @endphp
                        <a href="{{ $indUrl }}"
                           style="transition-delay: {{ $idx * 45 }}ms"
                           :class="indVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                           class="group bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200/80 hover:border-[#F4511E]/50 shadow-sm hover:shadow-lg lg:hover:-translate-y-1 transition-all duration-300 motion-reduce:transition-none motion-reduce:transform-none flex flex-col sm:flex-row sm:items-center justify-between gap-3 h-full">
                            <div class="flex flex-col sm:flex-row sm:items-start gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl border {{ $ind['iconClass'] }} flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform duration-200 motion-reduce:transform-none">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        {!! $ind['icon'] !!}
                                    </svg>
                                </div>
                                <div class="min-w-0 space-y-1">
                                    <h3 class="text-sm sm:text-base font-extrabold text-[#10264A] group-hover:text-[#F4511E] transition-colors leading-snug">
                                        {{ $ind['name'] }}
                                    </h3>
                                    <p class="text-[11px] sm:text-xs text-slate-600 leading-relaxed">
                                        {{ $ind['desc'] }}
                                    </p>
                                </div>
                            </div>
                            <span class="self-end sm:self-center w-7 h-7 rounded-full bg-orange-50 text-[#F4511E] group-hover:bg-[#F4511E] group-hover:text-white flex items-center justify-center text-xs font-bold shrink-0 transition-colors">
                                &rarr;
                            </span>
                        </a>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- =====================================================================
             HOME-2 | 10. OUR 6-STEP ENGINEERING PROCESS (6-COL DESKTOP / 3-COL TABLET / 2-COL MOBILE)
             ===================================================================== -->
        <section class="relative bg-gradient-to-b from-[#F3F0FF] via-[#F7F6FF] to-[#EEF4FF] py-16 sm:py-20 border-t border-slate-200/70 overflow-hidden"
                 x-data="{
                    procVisible: false,
                    init() {
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                            this.procVisible = true;
                            return;
                        }
                        const io = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting) {
                                this.procVisible = true;
                                io.disconnect();
                            }
                        }, { threshold: 0.08 });
                        io.observe(this.$el);
                    }
                 }">
            <!-- Subtle Ambient Background Accents -->
            <div class="absolute -bottom-16 -left-16 w-64 h-64 rounded-full bg-violet-200/35 blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -right-16 w-64 h-64 rounded-full bg-blue-200/35 blur-2xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-10">

                <div class="space-y-2.5 max-w-2xl">
                    <div class="inline-flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-[#10264A]">
                        <span class="w-6 h-0.5 bg-[#F4511E]"></span>
                        <span>OUR 6-STEP ENGINEERING PROCESS</span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#10264A] tracking-tight leading-tight">
                        A Proven <span class="text-[#F4511E]">Development Process</span>
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        A structured and transparent workflow to turn your ideas into reliable, scalable digital solutions.
                    </p>
                </div>

                @php
                    $stepsList = [
                        [
                            'num' => '01',
                            'title' => 'Discover',
                            'desc' => 'Understand your goals, requirements and opportunities.',
                            'cardBg' => 'from-[#FFF7F0] to-white border-orange-200/80',
                            'badgeBg' => 'bg-[#F4511E]',
                            'iconColor' => 'text-[#F4511E]',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>',
                        ],
                        [
                            'num' => '02',
                            'title' => 'Strategize',
                            'desc' => 'Plan the solution, architecture and roadmap.',
                            'cardBg' => 'from-[#F0F7FF] to-white border-blue-200/80',
                            'badgeBg' => 'bg-[#0284C7]',
                            'iconColor' => 'text-[#0284C7]',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>',
                        ],
                        [
                            'num' => '03',
                            'title' => 'Design',
                            'desc' => 'Create intuitive, user-centric and engaging experiences.',
                            'cardBg' => 'from-[#F7F2FF] to-white border-purple-200/80',
                            'badgeBg' => 'bg-[#7C3AED]',
                            'iconColor' => 'text-[#7C3AED]',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>',
                        ],
                        [
                            'num' => '04',
                            'title' => 'Build',
                            'desc' => 'Develop, test and integrate the solution.',
                            'cardBg' => 'from-[#F0FDF4] to-white border-emerald-200/80',
                            'badgeBg' => 'bg-[#16A34A]',
                            'iconColor' => 'text-[#16A34A]',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>',
                        ],
                        [
                            'num' => '05',
                            'title' => 'Launch',
                            'desc' => 'Deploy with confidence and stability.',
                            'cardBg' => 'from-[#FFF1F2] to-white border-rose-200/80',
                            'badgeBg' => 'bg-[#E11D48]',
                            'iconColor' => 'text-[#E11D48]',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
                        ],
                        [
                            'num' => '06',
                            'title' => 'Scale',
                            'desc' => 'Optimize, support and scale for long-term growth.',
                            'cardBg' => 'from-[#EFF6FF] to-white border-sky-200/80',
                            'badgeBg' => 'bg-[#2563EB]',
                            'iconColor' => 'text-[#2563EB]',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>',
                        ],
                    ];
                @endphp

                <!-- 6 Process Cards: 2 cols mobile, 3 cols tablet, 6 cols desktop -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3.5 sm:gap-4 items-stretch">
                    @foreach($stepsList as $idx => $step)
                        <div style="transition-delay: {{ $idx * 65 }}ms"
                             :class="procVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                             class="relative rounded-2xl bg-gradient-to-b {{ $step['cardBg'] }} border p-4 sm:p-5 shadow-sm hover:shadow-md transition-all duration-300 motion-reduce:transition-none motion-reduce:transform-none flex flex-col items-center text-center pt-7">

                            <!-- Top-Left Numbered Pill Badge -->
                            <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full {{ $step['badgeBg'] }} text-white text-[10px] font-extrabold tracking-wide shadow-xs">
                                {{ $step['num'] }}
                            </span>

                            <!-- Unique Step Icon -->
                            <div class="w-11 h-11 rounded-xl bg-white border border-slate-100 shadow-xs {{ $step['iconColor'] }} flex items-center justify-center mb-3 mt-1">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    {!! $step['icon'] !!}
                                </svg>
                            </div>

                            <h3 class="text-sm sm:text-base font-extrabold text-[#10264A]">{{ $step['title'] }}</h3>
                            <p class="text-[11px] sm:text-xs text-slate-600 leading-relaxed mt-1.5">{{ $step['desc'] }}</p>

                            <!-- Desktop Circular Connector Arrow -->
                            @if($idx < count($stepsList) - 1)
                                <span aria-hidden="true" class="hidden lg:flex items-center justify-center w-6 h-6 rounded-full bg-white border border-orange-200 text-[#F4511E] text-xs font-bold absolute top-1/2 -right-3 -translate-y-1/2 z-20 shadow-xs">
                                    &rarr;
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- =====================================================================
             HOME-2 | 11. TECHNOLOGY STACK (16 OFFICIAL ICONS: 8x2 DESKTOP / 4x4 MOBILE)
             ===================================================================== -->
        <section class="bg-[#F5F4FF] py-16 sm:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">

                <div class="space-y-3 max-w-4xl">
                    <div class="inline-flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">
                        <span class="w-7 h-0.5 bg-[#F4511E] rounded-full"></span>
                        <span>TECHNOLOGY STACK</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl lg:text-[2.5rem] font-extrabold text-[#0B1F3A] tracking-tight leading-tight">
                        Built with <span class="text-[#F4511E]">Modern, Reliable and Scalable</span> Technologies
                    </h2>
                    <p class="text-sm sm:text-base text-[#64748B] leading-relaxed max-w-3xl">
                        A modern and production-ready technology stack we use to build secure, high-performance and scalable digital solutions.
                    </p>
                </div>

                @php
                    $techStackLogos = [
                        ['key' => 'laravel', 'label' => 'Laravel', 'bg' => 'bg-rose-50/40'],
                        ['key' => 'react', 'label' => 'React', 'bg' => 'bg-cyan-50/40'],
                        ['key' => 'nextjs', 'label' => 'Next.js', 'bg' => 'bg-slate-50/70'],
                        ['key' => 'flutter', 'label' => 'Flutter', 'bg' => 'bg-sky-50/40'],
                        ['key' => 'nodejs', 'label' => 'Node.js', 'bg' => 'bg-emerald-50/40'],
                        ['key' => 'mysql', 'label' => 'MySQL', 'bg' => 'bg-blue-50/40'],
                        ['key' => 'aws', 'label' => 'AWS', 'bg' => 'bg-amber-50/40'],
                        ['key' => 'docker', 'label' => 'Docker', 'bg' => 'bg-sky-50/40'],
                        ['key' => 'tailwindcss', 'label' => 'Tailwind CSS', 'bg' => 'bg-cyan-50/40'],
                        ['key' => 'vuejs', 'label' => 'Vue.js', 'bg' => 'bg-emerald-50/40'],
                        ['key' => 'angular', 'label' => 'Angular', 'bg' => 'bg-rose-50/40'],
                        ['key' => 'python', 'label' => 'Python', 'bg' => 'bg-blue-50/40'],
                        ['key' => 'php', 'label' => 'PHP', 'bg' => 'bg-indigo-50/40'],
                        ['key' => 'redis', 'label' => 'Redis', 'bg' => 'bg-rose-50/40'],
                        ['key' => 'git', 'label' => 'Git', 'bg' => 'bg-orange-50/40'],
                        ['key' => 'kubernetes', 'label' => 'Kubernetes', 'bg' => 'bg-blue-50/40'],
                    ];
                @endphp

                <div class="grid grid-cols-4 lg:grid-cols-8 gap-3 sm:gap-4">
                    @foreach($techStackLogos as $tech)
                        <div title="{{ $tech['label'] }}"
                             aria-label="{{ $tech['label'] }}"
                             class="aspect-square rounded-2xl {{ $tech['bg'] }} bg-white/95 border border-slate-200/80 shadow-sm hover:shadow-lg hover:border-[#F4511E]/40 lg:hover:-translate-y-1 transition-all duration-300 motion-reduce:transition-none motion-reduce:transform-none flex items-center justify-center p-3.5 sm:p-5">
                            <x-tech-logo :name="$tech['key']" />
                        </div>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- =====================================================================
             HOME-2 | 12. INSIGHTS & RESOURCES (4-COL DESKTOP / 2-COL TABLET / 1-COL MOBILE)
             ===================================================================== -->
        <section class="relative bg-[#F7F8FC] py-16 sm:py-20 overflow-hidden"
                 x-data="{
                    insVisible: false,
                    init() {
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                            this.insVisible = true;
                            return;
                        }
                        const io = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting) {
                                this.insVisible = true;
                                io.disconnect();
                            }
                        }, { threshold: 0.08 });
                        io.observe(this.$el);
                    }
                 }">
            <!-- Subtle Ambient Top-Right Gradient -->
            <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-gradient-to-bl from-violet-200/35 via-orange-100/25 to-transparent blur-2xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-10">

                <!-- Section Heading -->
                <div class="space-y-3 max-w-4xl">
                    <div class="inline-flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-[#0D1B38]">
                        <span class="w-7 h-0.5 bg-[#F4511E] rounded-full"></span>
                        <span>INSIGHTS &amp; RESOURCES</span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0D1B38] tracking-tight leading-tight">
                        Ideas, Insights &amp; Knowledge to <span class="text-[#F4511E]">Help Your Business Grow</span>
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-3xl">
                        Explore practical guides, technology updates and expert insights to make smarter digital decisions and grow your business.
                    </p>
                </div>

                @php
                    $fallbackPosts = collect([
                        (object)[
                            'slug' => 'autonomous-ai-agents-rag-vector',
                            'title' => 'Building Autonomous AI Agents with RAG',
                            'excerpt' => 'A practical guide to creating business-ready AI agents.',
                            'category_name' => 'AI & AUTOMATION',
                            'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=900&q=80',
                            'is_cms' => false,
                        ],
                        (object)[
                            'slug' => 'scalable-multitenant-saas-laravel',
                            'title' => 'Scalable Multi-Tenant SaaS Architecture in Laravel 12',
                            'excerpt' => 'Architecture, best practices and implementation tips.',
                            'category_name' => 'SOFTWARE ENGINEERING',
                            'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=900&q=80',
                            'is_cms' => false,
                        ],
                        (object)[
                            'slug' => 'ai-transforming-business-operations',
                            'title' => 'How AI Is Transforming Business Operations',
                            'excerpt' => 'Real use cases, benefits and a practical roadmap.',
                            'category_name' => 'DIGITAL TRANSFORMATION',
                            'image' => 'https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&w=900&q=80',
                            'is_cms' => false,
                        ],
                    ]);

                    $displayPosts = $insights->count() >= 3
                        ? $insights->take(3)
                        : $insights->concat($fallbackPosts)->unique('slug')->take(3);

                    $catBadgeIcons = [
                        '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
                        '<path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>',
                        '<path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>',
                    ];
                @endphp

                <!-- 4-Column Equal-Height Grid: 1 col mobile, 2 cols tablet, 4 cols desktop -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch">
                    @foreach($displayPosts as $idx => $post)
                        @php
                            $defaultImg = $fallbackPosts[$idx % 3]->image;
                            $postImg = isset($post->featured_image) && $post->featured_image
                                ? (str_starts_with($post->featured_image, 'http') ? $post->featured_image : asset('storage/' . $post->featured_image))
                                : ($post->image ?? $defaultImg);
                            $catName = strtoupper($post->category->name ?? ($post->category_name ?? 'ENGINEERING'));
                            $postUrl = isset($post->id) ? route('insights.show', $post->slug) : route('insights.index');
                        @endphp
                        <a href="{{ $postUrl }}"
                           style="transition-delay: {{ $idx * 65 }}ms"
                           :class="insVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                           class="group bg-white rounded-2xl border border-slate-200/80 hover:border-[#F4511E]/50 shadow-sm hover:shadow-xl lg:hover:-translate-y-1.5 transition-all duration-300 motion-reduce:transition-none motion-reduce:transform-none overflow-hidden flex flex-col justify-between h-full">

                            <div>
                                <!-- 16:9 Featured Image + Floating Category Badge -->
                                <div class="relative aspect-video bg-slate-100 overflow-hidden">
                                    <img src="{{ $postImg }}"
                                         alt="{{ $post->title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 motion-reduce:transform-none">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0D1B38]/30 via-transparent to-transparent pointer-events-none"></div>

                                    <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 backdrop-blur-xs border border-slate-200/80 text-[10px] font-extrabold uppercase tracking-wider text-[#0D1B38] shadow-xs max-w-[85%] truncate">
                                        <svg class="w-3 h-3 text-[#F4511E] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            {!! $catBadgeIcons[$idx % 3] !!}
                                        </svg>
                                        <span class="truncate">{{ $catName }}</span>
                                    </span>
                                </div>

                                <!-- Title & Short Description -->
                                <div class="p-5 sm:p-6 space-y-2.5">
                                    <h3 class="text-base font-extrabold text-[#0D1B38] group-hover:text-[#F4511E] transition-colors leading-snug">
                                        {{ $post->title }}
                                    </h3>
                                    <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed line-clamp-2">
                                        {{ $post->excerpt }}
                                    </p>
                                </div>
                            </div>

                            <!-- Orange Read Article Link -->
                            <div class="px-5 sm:px-6 pb-5 sm:pb-6 pt-1">
                                <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#F4511E]">
                                    <span>Read Article</span>
                                    <span class="group-hover:translate-x-1 transition-transform duration-200" aria-hidden="true">&rarr;</span>
                                </span>
                            </div>
                        </a>
                    @endforeach

                    <!-- Card 4: Dark Navy Explore All Insights CTA Card -->
                    <a href="{{ route('insights.index') }}"
                       style="transition-delay: 195ms"
                       :class="insVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                       class="group relative rounded-2xl bg-gradient-to-br from-[#0D1B38] via-[#10264A] to-[#09142B] text-white p-6 sm:p-7 shadow-xl hover:shadow-2xl lg:hover:-translate-y-1.5 transition-all duration-300 motion-reduce:transition-none motion-reduce:transform-none overflow-hidden flex flex-col justify-between min-h-[260px] h-full">

                        <!-- Subtle Top-Right Dot Pattern -->
                        <div class="absolute top-4 right-4 grid grid-cols-5 gap-1.5 opacity-20 pointer-events-none">
                            @for($d = 0; $d < 15; $d++)
                                <span class="w-1 h-1 rounded-full bg-white"></span>
                            @endfor
                        </div>

                        <!-- Bottom-Right Orange Wave Accent -->
                        <div class="absolute -bottom-10 -right-10 w-44 h-28 rounded-full bg-gradient-to-tl from-[#F4511E] via-[#FF7A33] to-transparent opacity-90 pointer-events-none"></div>

                        <div class="relative z-10 space-y-4">
                            <div class="w-11 h-11 rounded-xl bg-white/10 border border-white/15 text-[#F4511E] flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-white leading-snug">
                                Explore<br>All Insights
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                Discover more articles, practical guides, technology updates and business insights from Tech Googly.
                            </p>
                        </div>

                        <div class="relative z-10 pt-6">
                            <span class="w-11 h-11 rounded-full bg-white text-[#F4511E] shadow-md flex items-center justify-center text-base font-bold group-hover:scale-105 transition-transform duration-200">
                                <span class="group-hover:translate-x-0.5 transition-transform duration-200">&rarr;</span>
                            </span>
                        </div>
                    </a>
                </div>

            </div>
        </section>

        <!-- =====================================================================
             HOME-2 | 12B. CLIENTS & PARTNERS LOGO SHOWCASE (8x2 DESKTOP / 4x4 TABLET & MOBILE)
             ===================================================================== -->
        @if(isset($clientLogos) && $clientLogos->isNotEmpty())
        <section id="clients"
                 class="relative bg-[#F5F6FC] py-14 sm:py-16 lg:py-20 border-t border-b border-[#E8ECF3] overflow-hidden"
                 x-data="{
                    visible: false,
                    init() {
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                            this.visible = true;
                            return;
                        }
                        const observer = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting) {
                                this.visible = true;
                                observer.disconnect();
                            }
                        }, { threshold: 0.1 });
                        observer.observe(this.$el);
                    }
                 }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-10">

                <!-- Centered Section Header -->
                <div class="text-center max-w-2xl mx-auto space-y-3 transition-all duration-700 motion-reduce:transition-none"
                     :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">
                    <div class="inline-flex items-center justify-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">
                            OUR CLIENTS &amp; PARTNERS
                        </span>
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0B1F3A] tracking-tight leading-tight">
                        Trusted by <span class="text-[#F4511E]">Businesses &amp; Growing Brands</span>
                    </h2>

                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        Proud to work with businesses across different industries, delivering technology-driven solutions for growth.
                    </p>
                </div>

                <!-- Client Logo Grid: 8x2 Desktop | 4x4 Tablet & Mobile -->
                <div class="grid grid-cols-4 lg:grid-cols-8 gap-2.5 sm:gap-3.5 lg:gap-4">
                    @foreach($clientLogos as $idx => $logo)
                        @php
                            $hasValidUrl = !empty($logo->website_url) && filter_var($logo->website_url, FILTER_VALIDATE_URL);
                        @endphp
                        @if($hasValidUrl)
                            <a href="{{ $logo->website_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="{{ $logo->name }}"
                               title="{{ $logo->name }}"
                               style="transition-delay: {{ min($idx * 25, 300) }}ms;"
                               :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-3'"
                               class="group bg-white border border-[#E8ECF3] rounded-xl sm:rounded-2xl shadow-xs hover:shadow-md hover:-translate-y-0.5 hover:border-[#F4511E]/35 transition-all duration-300 motion-reduce:transition-none h-16 sm:h-20 lg:h-[84px] p-2 sm:p-3.5 flex items-center justify-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#F4511E]">
                                <img src="{{ $logo->logo_url }}"
                                     alt="{{ $logo->name }}"
                                     loading="lazy"
                                     decoding="async"
                                     class="max-h-full max-w-full w-auto h-auto object-contain transition-transform duration-300 group-hover:scale-105 motion-reduce:transition-none">
                            </a>
                        @else
                            <div style="transition-delay: {{ min($idx * 25, 300) }}ms;"
                                 :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-3'"
                                 class="group bg-white border border-[#E8ECF3] rounded-xl sm:rounded-2xl shadow-xs hover:shadow-md hover:-translate-y-0.5 hover:border-[#F4511E]/35 transition-all duration-300 motion-reduce:transition-none h-16 sm:h-20 lg:h-[84px] p-2 sm:p-3.5 flex items-center justify-center">
                                <img src="{{ $logo->logo_url }}"
                                     alt="{{ $logo->name }}"
                                     loading="lazy"
                                     decoding="async"
                                     class="max-h-full max-w-full w-auto h-auto object-contain transition-transform duration-300 group-hover:scale-105 motion-reduce:transition-none">
                            </div>
                        @endif
                    @endforeach
                </div>

            </div>
        </section>
        @endif

        <!-- =====================================================================
             HOME-2 | 13. FREQUENTLY ASKED QUESTIONS (2-COL DESKTOP / STACKED MOBILE)
             ===================================================================== -->
        <section id="faq"
                 class="relative bg-gradient-to-b from-[#F8F7FF] via-white to-[#F5F4FF] py-16 sm:py-20 overflow-hidden"
                 x-data="{
                    openFaq: 0,
                    faqVisible: false,
                    init() {
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                            this.faqVisible = true;
                            return;
                        }
                        const io = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting) {
                                this.faqVisible = true;
                                io.disconnect();
                            }
                        }, { threshold: 0.08 });
                        io.observe(this.$el);
                    }
                 }">
            <!-- Subtle Ambient Background Glow -->
            <div class="absolute -bottom-16 -left-16 w-72 h-72 rounded-full bg-orange-100/40 blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-12">

                <!-- Centered Section Header -->
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <div class="inline-flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-[#0B1B3A]">
                        <span class="w-6 h-0.5 bg-[#F4511E] rounded-full"></span>
                        <span>FREQUENTLY ASKED QUESTIONS</span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1B3A] tracking-tight leading-tight">
                        Answers to Your <span class="text-[#F4511E]">Common Questions</span>
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        Clear answers to common questions about our services, process and solutions.
                    </p>
                </div>

                @php
                    $defaultFaqs = collect([
                        (object)['question' => 'How quickly can Tech Googly start our engineering project?', 'answer' => 'We can typically start within 1–3 business days after finalizing your requirements, scope and initial documentation.'],
                        (object)['question' => 'What does Tech Googly do?', 'answer' => 'Tech Googly is a custom software development and AI engineering company building web platforms, mobile apps, SaaS systems, and AI automation.'],
                        (object)['question' => 'Do we own 100% of the custom source code and intellectual property?', 'answer' => 'Yes. Upon completion and milestone settlement, full custom source code and intellectual property belong to your organization.'],
                        (object)['question' => 'What is custom software development?', 'answer' => 'Custom software development is designing and building applications tailored specifically to your business operations and workflows.'],
                        (object)['question' => 'What technologies do your software teams specialize in?', 'answer' => 'Our teams specialize in Laravel, PHP, React, Next.js, Flutter, Node.js, Python, MySQL, AWS, and modern AI/RAG stacks.'],
                    ]);
                    $displayFaqs = $faqs->isNotEmpty() ? $faqs->take(5) : $defaultFaqs;
                    $faqIcons = [
                        '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
                        '<path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>',
                        '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
                        '<path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>',
                        '<path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
                    ];
                @endphp

                <!-- Two-Column FAQ Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                    <!-- Left Column: Question Illustration + Copy -->
                    <div :class="faqVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                         class="lg:col-span-4 flex flex-col items-center lg:items-start text-center lg:text-left space-y-4 bg-white/70 lg:bg-transparent rounded-3xl p-6 lg:p-2 border border-slate-200/60 lg:border-0 transition-all duration-500 motion-reduce:transition-none motion-reduce:transform-none">
                        <div class="w-36 h-36 rounded-full bg-gradient-to-br from-slate-100 to-indigo-50/80 flex items-center justify-center relative">
                            <svg viewBox="0 0 120 120" fill="none" class="w-28 h-28 drop-shadow-md" aria-hidden="true">
                                <path d="M22 30C22 22 28 16 36 16H74C82 16 88 22 88 30V58C88 66 82 72 74 72H44L26 84V72H36C28 72 22 66 22 58V30Z" fill="#F4511E"/>
                                <text x="55" y="54" text-anchor="middle" fill="#FFFFFF" font-family="sans-serif" font-weight="900" font-size="34">?</text>
                                <path d="M56 62C56 56 61 51 67 51H94C100 51 105 56 105 62V80C105 86 100 91 94 91H86V100L74 91H67C61 91 56 86 56 80V62Z" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2"/>
                                <circle cx="72" cy="71" r="3" fill="#64748B"/>
                                <circle cx="81" cy="71" r="3" fill="#64748B"/>
                                <circle cx="90" cy="71" r="3" fill="#64748B"/>
                                <path d="M92 24L102 18M96 34L108 32M93 43L102 48" stroke="#F4511E" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                        </div>

                        <div class="space-y-2">
                            <h3 class="text-xl sm:text-2xl font-extrabold text-[#0B1B3A]">Have a Question?</h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-xs">
                                Find quick answers about our services, technology, process and working model.
                            </p>
                            <div class="w-10 h-1 rounded-full bg-[#F4511E] mx-auto lg:mx-0 pt-0.5"></div>
                        </div>
                    </div>

                    <!-- Right Column: Modern Accordion -->
                    <div :class="faqVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                         style="transition-delay: 100ms"
                         class="lg:col-span-8 space-y-3.5 transition-all duration-500 motion-reduce:transition-none motion-reduce:transform-none">
                        @foreach($displayFaqs as $idx => $faq)
                            <div :class="openFaq === {{ $idx }} ? 'bg-[#FFF8F4] border-[#F4511E]/40 shadow-md' : 'bg-white border-slate-200/80 shadow-xs hover:shadow-md hover:-translate-y-0.5'"
                                 class="rounded-2xl border overflow-hidden transition-all duration-200 motion-reduce:transform-none">
                                <button @click="openFaq = (openFaq === {{ $idx }} ? null : {{ $idx }})"
                                        type="button"
                                        :aria-expanded="openFaq === {{ $idx }} ? 'true' : 'false'"
                                        aria-controls="faq-panel-{{ $idx }}"
                                        class="w-full px-4 sm:px-6 py-4 text-left flex items-center justify-between gap-4 transition focus-visible:outline-2 focus-visible:outline-[#F4511E]">
                                    <span class="flex items-center gap-3.5 min-w-0">
                                        <span :class="openFaq === {{ $idx }} ? 'bg-orange-100 text-[#F4511E]' : 'bg-slate-100 text-[#0B1B3A]'"
                                              class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                {!! $faqIcons[$idx % 5] !!}
                                            </svg>
                                        </span>
                                        <span class="text-sm sm:text-base font-bold text-[#0B1B3A] leading-snug">{{ $faq->question }}</span>
                                    </span>

                                    <span :class="openFaq === {{ $idx }} ? 'bg-[#F4511E] text-white' : 'bg-orange-50 text-[#F4511E]'"
                                          class="w-7 h-7 rounded-full flex items-center justify-center text-base font-bold shrink-0 transition-colors"
                                          x-text="openFaq === {{ $idx }} ? '−' : '+'">+</span>
                                </button>
                                <div id="faq-panel-{{ $idx }}"
                                     x-show="openFaq === {{ $idx }}"
                                     x-cloak
                                     x-collapse
                                     class="px-4 sm:px-6 pb-5 pl-[4.25rem] sm:pl-[4.75rem] text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    {{ $faq->answer }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>

            </div>
        </section>

        <!-- =====================================================================
             HOME-2 | 14. FINAL CONVERSION CTA BANNER
             ===================================================================== -->
        <section class="bg-[#F5F4FF] pb-16 sm:pb-20 pt-2 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative rounded-3xl bg-gradient-to-r from-[#071A38] via-[#0B1B3A] to-[#071A38] text-white px-6 py-8 sm:px-10 sm:py-10 lg:px-12 lg:py-11 shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-center gap-6 lg:gap-8">

                    <!-- Orange Accent Waves on Bottom-Right -->
                    <div class="absolute -bottom-12 -right-10 w-56 h-32 rounded-full bg-gradient-to-tl from-[#F4511E] via-[#FF7A33] to-transparent opacity-90 pointer-events-none"></div>
                    <div class="absolute -top-16 -left-16 w-48 h-48 rounded-full bg-indigo-500/15 blur-2xl pointer-events-none"></div>

                    <!-- Left: Software / Laptop 3D Illustration -->
                    <div class="lg:col-span-3 flex justify-center">
                        <svg viewBox="0 0 180 140" fill="none" class="w-40 h-32 sm:w-44 sm:h-36 drop-shadow-xl" aria-hidden="true">
                            <rect x="34" y="18" width="104" height="72" rx="10" fill="#1E293B" stroke="#64748B" stroke-width="2"/>
                            <rect x="42" y="26" width="88" height="56" rx="6" fill="#0F172A"/>
                            <rect x="42" y="26" width="88" height="56" rx="6" fill="url(#ctaLapGrad)" opacity="0.2"/>
                            <text x="86" y="61" text-anchor="middle" fill="#FFFFFF" font-family="monospace" font-weight="800" font-size="22">&lt;/&gt;</text>
                            <path d="M24 92H148L162 114H10L24 92Z" fill="#CBD5E1"/>
                            <rect x="64" y="98" width="44" height="8" rx="3" fill="#94A3B8"/>
                            <defs>
                                <linearGradient id="ctaLapGrad" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#38BDF8"/>
                                    <stop offset="100%" stop-color="#F4511E"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>

                    <!-- Center: Heading & Description -->
                    <div class="lg:col-span-6 space-y-2.5 text-center lg:text-left lg:border-l lg:border-white/10 lg:pl-8 relative z-10">
                        <h2 class="text-xl sm:text-3xl font-extrabold text-white leading-tight">
                            Have a software or AI requirement<br class="hidden sm:inline">
                            <span class="text-[#F4511E]">worth building?</span>
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-xl mx-auto lg:mx-0">
                            Let&rsquo;s engineer the solution together and turn your idea into a scalable, high-performing product.
                        </p>
                    </div>

                    <!-- Right: Bright Orange CTA Button -->
                    <div class="lg:col-span-3 flex justify-center lg:justify-end relative z-10">
                        <a href="{{ route('contact.index') }}"
                           class="group inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0C] text-white font-bold text-sm shadow-lg shadow-orange-500/30 hover:-translate-y-0.5 transition-all motion-reduce:transform-none whitespace-nowrap">
                            <span>Start Your Project</span>
                            <span class="group-hover:translate-x-1 transition-transform duration-200" aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                </div>
            </div>
        </section>
        </section>

    </div>
</x-app-layout>
