<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = $baseUrl . '/company/team';
        $heroImgUrl = asset('storage/uploads/cms/company/inner/team-hero.webp');
        $cultureImgUrl = asset('storage/uploads/cms/company/inner/team-culture.webp');

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                ['@type' => 'WebPage', '@id' => $pageUrl . '#webpage', 'url' => $pageUrl, 'name' => $seo['title'] ?? 'Our Team — Tech Googly', 'description' => $seo['description'] ?? ''],
                ['@type' => 'BreadcrumbList', '@id' => $pageUrl . '#breadcrumb', 'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Company', 'item' => $baseUrl . '/company'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Team', 'item' => $pageUrl],
                ]],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Our Team — Tech Googly' }}</x-slot:title>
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
                    <span class="text-[#0B1F3A] font-bold">Team</span>
                </nav>
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">OUR LEADERSHIP &amp; TEAM</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                    Meet the People <span class="text-[#F4511E]">Behind Tech Googly</span>
                </h1>
                <p class="text-base sm:text-lg text-[#667085] leading-relaxed">
                    A team of thinkers, designers and technology professionals working together to turn business ideas into meaningful digital solutions.
                </p>
                <div class="flex flex-wrap gap-3.5 pt-1">
                    <a href="{{ route('company.careers') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition">
                        <span>Join Our Team</span><span>&rarr;</span>
                    </a>
                    <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm transition">
                        <span>Contact Us</span><span>&rarr;</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5">
                    <img src="{{ $heroImgUrl }}" alt="Collaborative software engineering and design team" width="1400" height="933" fetchpriority="high" class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </section>

    {{-- LEADERSHIP TEAM (DYNAMIC CMS) --}}
    <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-2">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">LEADERSHIP TEAM</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Leadership &amp; <span class="text-[#F4511E]">Core Team</span></h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($teamMembers as $member)
                    <div class="group rounded-3xl bg-[#F5F6FC] hover:bg-white border border-[#E8ECF3] hover:border-[#F4511E]/35 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden">
                        <div class="p-3 pb-0">
                            <div class="aspect-square rounded-2xl overflow-hidden bg-gradient-to-br from-white to-[#EEF2FF] border border-[#E8ECF3] flex items-center justify-center">
                                @if($member->photo_url)
                                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }} — {{ $member->designation }}" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="text-center space-y-2 p-4">
                                        <div class="w-20 h-20 mx-auto rounded-full bg-[#0B1F3A] text-white flex items-center justify-center text-2xl font-extrabold">
                                            {{ collect(explode(' ', $member->name))->map(fn($p) => substr($p, 0, 1))->take(2)->implode('') }}
                                        </div>
                                        <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-[#667085]">Portrait Upload Pending</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-3">
                            <div class="space-y-1.5">
                                <h3 class="text-lg sm:text-[20px] font-extrabold text-[#0B1F3A] leading-snug">{{ $member->name }}</h3>
                                <div class="text-sm sm:text-[15px] font-bold text-[#F4511E]">{{ $member->designation }}</div>
                                @if($member->linkedin_url || $member->facebook_url || $member->instagram_url || $member->x_url || $member->social_url)
                                    <div class="flex items-center gap-2 pt-2">
                                        @if($member->linkedin_url)
                                            <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }} on LinkedIn" class="w-8 h-8 rounded-full bg-white border border-[#E8ECF3] hover:bg-[#0A66C2] text-[#0B1F3A] hover:text-white flex items-center justify-center transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77Z"/></svg>
                                            </a>
                                        @endif
                                        @if($member->facebook_url)
                                            <a href="{{ $member->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }} on Facebook" class="w-8 h-8 rounded-full bg-white border border-[#E8ECF3] hover:bg-[#1877F2] text-[#0B1F3A] hover:text-white flex items-center justify-center transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"/></svg>
                                            </a>
                                        @endif
                                        @if($member->instagram_url)
                                            <a href="{{ $member->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }} on Instagram" class="w-8 h-8 rounded-full bg-white border border-[#E8ECF3] hover:bg-[#E4405F] text-[#0B1F3A] hover:text-white flex items-center justify-center transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3Z"/></svg>
                                            </a>
                                        @endif
                                        @if($member->x_url)
                                            <a href="{{ $member->x_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }} on X" class="w-8 h-8 rounded-full bg-white border border-[#E8ECF3] hover:bg-[#0B1F3A] text-[#0B1F3A] hover:text-white flex items-center justify-center transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                                @if($member->bio)
                                    <p class="text-xs sm:text-[13px] text-[#667085] leading-relaxed pt-2">{{ $member->bio }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- WORKING CULTURE --}}
    <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-5">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">OUR WORKING CULTURE</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A] leading-tight">
                    Collaborative Engineering &amp; <span class="text-[#F4511E]">Shared Ownership</span>
                </h2>
                <p class="text-sm sm:text-base text-[#667085] leading-relaxed">
                    At Tech Googly, designers, software engineers, marketing strategists, and IT specialists collaborate closely on every client engagement—ensuring technical architecture, user experience, and business goals stay aligned.
                </p>
            </div>
            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-white border border-[#E8ECF3] p-2.5 sm:p-3.5 shadow-lg">
                    <img src="{{ $cultureImgUrl }}" alt="Modern workplace collaboration and open engineering culture" width="1400" height="933" loading="lazy" class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </section>

    <x-cta-banner
        heading="Want to Build With Us?"
        highlight="Explore Careers"
        description="We welcome passionate developers, UI/UX designers, and technology specialists."
        buttonText="View Careers"
        :buttonUrl="route('company.careers')"
    />
</x-app-layout>
