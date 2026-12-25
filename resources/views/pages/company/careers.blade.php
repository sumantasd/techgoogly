<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = $baseUrl . '/company/careers';
        $heroImgUrl = asset('storage/uploads/cms/company/inner/careers-hero.webp');
        $cultureImgUrl = asset('storage/uploads/cms/company/inner/careers-culture.webp');

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                ['@type' => 'WebPage', '@id' => $pageUrl . '#webpage', 'url' => $pageUrl, 'name' => $seo['title'] ?? 'Careers at Tech Googly', 'description' => $seo['description'] ?? ''],
                ['@type' => 'BreadcrumbList', '@id' => $pageUrl . '#breadcrumb', 'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Company', 'item' => $baseUrl . '/company'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Careers', 'item' => $pageUrl],
                ]],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Careers at Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>
    <x-slot:canonical>{{ $pageUrl }}</x-slot:canonical>
    <x-slot:ogImage>{{ $heroImgUrl }}</x-slot:ogImage>

    @push('schema')
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- HERO --}}
    <section class="bg-gradient-to-b from-[#F5F6FC] via-[#FAF9FF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#667085]">
                    <a href="{{ route('home') }}" class="hover:text-[#F4511E]">Home</a>
                    <span class="text-slate-300">/</span>
                    <a href="{{ route('company.index') }}" class="hover:text-[#F4511E]">Company</a>
                    <span class="text-slate-300">/</span>
                    <span class="text-[#0B1F3A] font-bold">Careers</span>
                </nav>
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">CAREERS AT TECH GOOGLY</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                    Build Meaningful Software &amp; <span class="text-[#F4511E]">Grow Your Craft</span>
                </h1>
                <p class="text-base sm:text-lg text-[#667085] leading-relaxed">
                    Join an engineering-led team building web platforms, mobile apps, custom ERP/CRM systems, and practical AI solutions for real-world businesses.
                </p>
                <div class="flex flex-wrap gap-3.5 pt-1">
                    <a href="#open-positions" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition">
                        <span>View Open Positions</span><span>&rarr;</span>
                    </a>
                    <a href="#apply-form" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm transition">
                        <span>Submit Application</span><span>&rarr;</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5">
                    <img src="{{ $heroImgUrl }}" alt="Software developer working in a focused modern workspace" width="1400" height="933" fetchpriority="high" class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </section>

    {{-- WHY WORK WITH US & CULTURE --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-lg">
                    <img src="{{ $cultureImgUrl }}" alt="Product and engineering team members discussing new features" width="1400" height="933" loading="lazy" class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
            <div class="lg:col-span-6 space-y-5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">WORK CULTURE &amp; VALUES</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                    Real Engineering Ownership &amp; <span class="text-[#F4511E]">Continuous Learning</span>
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                    @foreach([
                        ['title' => 'Production Projects', 'desc' => 'Work directly on real client platforms across Laravel, React, Flutter, and AI.'],
                        ['title' => 'Clean Code Culture', 'desc' => 'Thoughtful architecture, peer reviews, and maintainable engineering standards.'],
                        ['title' => 'Cross-Functional Teams', 'desc' => 'Collaborate closely with designers, strategists, and leadership.'],
                        ['title' => 'Skill Growth', 'desc' => 'Expand across backend, cloud, UI/UX, and modern AI tooling.'],
                    ] as $perk)
                        <div class="p-4 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] space-y-1">
                            <div class="text-xs font-extrabold text-[#0B1F3A]">{{ $perk['title'] }}</div>
                            <p class="text-xs text-[#667085] leading-relaxed">{{ $perk['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- CURRENT OPEN POSITIONS (DYNAMIC CMS) --}}
    <section id="open-positions" class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OPEN OPPORTUNITIES</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Current <span class="text-[#F4511E]">Open Positions</span></h2>
            </div>

            @if($jobs->isNotEmpty())
                <div class="space-y-5">
                    @foreach($jobs as $job)
                        <div class="rounded-3xl bg-white border border-[#E8ECF3] p-6 sm:p-8 shadow-sm space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#F4511E]">{{ $job->department ?: 'Engineering' }}</span>
                                    <h3 class="text-xl font-extrabold text-[#0B1F3A]">{{ $job->title }}</h3>
                                </div>
                                <div class="flex flex-wrap gap-2 text-xs font-bold">
                                    <span class="px-3 py-1 rounded-full bg-[#F5F6FC] text-[#0B1F3A]">{{ $job->employment_type }}</span>
                                    <span class="px-3 py-1 rounded-full bg-[#F5F6FC] text-[#667085]">{{ $job->work_location }}</span>
                                </div>
                            </div>
                            <p class="text-sm text-[#667085] leading-relaxed">{{ $job->description }}</p>
                            @if($job->required_skills || $job->experience_requirements)
                                <div class="flex flex-wrap items-center justify-between gap-4 pt-2 border-t border-[#E8ECF3] text-xs">
                                    <div class="text-[#0B1F3A]">
                                        @if($job->experience_requirements)<span class="font-bold">Experience:</span> {{ $job->experience_requirements }}@endif
                                        @if($job->required_skills)<span class="ml-3 font-bold">Skills:</span> {{ $job->required_skills }}@endif
                                    </div>
                                    <a href="#apply-form" onclick="document.getElementById('job_listing_id').value='{{ $job->id }}'"
                                       class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold transition">
                                        <span>Apply Now</span><span>&rarr;</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-3xl bg-white border border-[#E8ECF3] p-8 sm:p-10 text-center space-y-3 shadow-sm">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-[#F5F6FC] text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A]">Open Applications Welcome</span>
                    <h3 class="text-xl font-extrabold text-[#0B1F3A]">No Specific Openings Listed Right Now</h3>
                    <p class="text-sm text-[#667085] max-w-2xl mx-auto">
                        We are always glad to hear from talented Laravel developers, React/Flutter engineers, UI/UX designers, and AI specialists. Submit an open application below and our team will reach out when a suitable role opens.
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- APPLICATION FORM --}}
    <section id="apply-form" class="py-16 sm:py-20 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 sm:p-10 space-y-6 shadow-lg">
                <div class="space-y-1">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">APPLY TO TECH GOOGLY</span>
                    <h2 class="text-2xl font-extrabold text-[#0B1F3A]">Submit Your Application</h2>
                </div>

                @if(session('career_success'))
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
                        {{ session('career_success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                        @foreach($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('company.careers.apply') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="hidden" aria-hidden="true"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>

                    @if($jobs->isNotEmpty())
                        <div>
                            <label for="job_listing_id" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Position</label>
                            <select id="job_listing_id" name="job_listing_id" class="w-full rounded-xl bg-white border border-[#E8ECF3] px-4 py-3 text-sm text-[#0B1F3A]">
                                <option value="">Open / General Application</option>
                                @foreach($jobs as $job)
                                    <option value="{{ $job->id }}">{{ $job->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="c_name" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Full Name *</label>
                            <input type="text" id="c_name" name="name" value="{{ old('name') }}" required class="w-full rounded-xl bg-white border border-[#E8ECF3] px-4 py-3 text-sm text-[#0B1F3A]">
                        </div>
                        <div>
                            <label for="c_email" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Email Address *</label>
                            <input type="email" id="c_email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl bg-white border border-[#E8ECF3] px-4 py-3 text-sm text-[#0B1F3A]">
                        </div>
                        <div>
                            <label for="c_phone" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Phone Number</label>
                            <input type="text" id="c_phone" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl bg-white border border-[#E8ECF3] px-4 py-3 text-sm text-[#0B1F3A]">
                        </div>
                        <div>
                            <label for="c_linkedin" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-1.5">LinkedIn / Portfolio URL</label>
                            <input type="url" id="c_linkedin" name="linkedin_url" value="{{ old('linkedin_url') }}" placeholder="https://..." class="w-full rounded-xl bg-white border border-[#E8ECF3] px-4 py-3 text-sm text-[#0B1F3A]">
                        </div>
                    </div>

                    <div>
                        <label for="c_resume" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Upload CV / Resume (PDF, DOC, DOCX — Max 5MB) *</label>
                        <input type="file" id="c_resume" name="resume" accept=".pdf,.doc,.docx" required class="w-full rounded-xl bg-white border border-[#E8ECF3] px-4 py-2.5 text-xs text-[#0B1F3A]">
                    </div>

                    <div>
                        <label for="c_note" class="block text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider mb-1.5">Cover Note</label>
                        <textarea id="c_note" name="cover_note" rows="3" placeholder="Tell us about your skills, experience, and what you'd like to build..." class="w-full rounded-xl bg-white border border-[#E8ECF3] px-4 py-3 text-sm text-[#0B1F3A]">{{ old('cover_note') }}</textarea>
                    </div>

                    <button type="submit" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition">
                        <span>Submit Application</span><span>&rarr;</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
