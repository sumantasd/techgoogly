<x-app-layout>
    @php
        $baseUrl = rtrim(config('app.url'), '/');
        $pageUrl = $baseUrl . '/company/our-clients';
        $heroImgUrl = asset('storage/uploads/cms/company/inner/clients-hero.webp');

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                ['@type' => 'WebPage', '@id' => $pageUrl . '#webpage', 'url' => $pageUrl, 'name' => $seo['title'] ?? 'Our Clients — Tech Googly', 'description' => $seo['description'] ?? ''],
                ['@type' => 'BreadcrumbList', '@id' => $pageUrl . '#breadcrumb', 'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Company', 'item' => $baseUrl . '/company'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Our Clients', 'item' => $pageUrl],
                ]],
            ],
        ];
    @endphp

    <x-slot:title>{{ $seo['title'] ?? 'Our Clients — Tech Googly' }}</x-slot:title>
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
                    <span class="text-[#0B1F3A] font-bold">Our Clients</span>
                </nav>
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-6 h-0.5 rounded-full bg-[#F4511E]"></span>
                    <span class="text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1F3A]">OUR CLIENTS</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#0B1F3A] tracking-tight leading-[1.12]">
                    Trusted by Businesses &amp; <span class="text-[#F4511E]">Growing Brands</span>
                </h1>
                <p class="text-base sm:text-lg text-[#667085] leading-relaxed">
                    We work closely with organizations across industries to engineer websites, mobile applications, custom business software, and AI automation systems built for long-term value.
                </p>
                <div class="flex flex-wrap gap-3.5 pt-1">
                    <a href="{{ route('work.case-studies') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 transition">
                        <span>View Case Studies</span><span>&rarr;</span>
                    </a>
                    <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1F3A] hover:text-[#F4511E] font-bold text-sm transition">
                        <span>Work With Us</span><span>&rarr;</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5">
                    <img src="{{ $heroImgUrl }}" alt="Client and engineering stakeholders aligning on digital goals" width="1400" height="933" fetchpriority="high" class="w-full aspect-[3/2] rounded-2xl object-cover object-center">
                </div>
            </div>
        </div>
    </section>

    {{-- CLIENT LOGO SHOWCASE (DYNAMIC CMS) --}}
    @if($clientLogos->isNotEmpty())
        <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="text-center max-w-2xl mx-auto space-y-2">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">CLIENT SHOWCASE</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Organizations We Have <span class="text-[#F4511E]">Supported</span></h2>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-4 gap-5">
                    @foreach($clientLogos as $logo)
                        <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 flex flex-col items-center justify-center gap-3 hover:bg-white hover:shadow-md transition">
                            <div class="h-14 w-full flex items-center justify-center">
                                <img src="{{ $logo->logo_url }}" alt="{{ $logo->name }}" loading="lazy" class="max-h-12 max-w-full object-contain">
                            </div>
                            <span class="text-xs font-bold text-[#0B1F3A] text-center">{{ $logo->name }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- SELECTED CLIENT PROJECTS --}}
    @if($projects->isNotEmpty())
        <section class="py-16 sm:py-20 bg-[#F5F6FC] border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">SELECTED WORK</span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0B1F3A]">Featured <span class="text-[#F4511E]">Client Projects</span></h2>
                    </div>
                    <a href="{{ route('work.portfolio') }}" class="text-xs font-bold text-[#F4511E] hover:underline">Explore Portfolio &rarr;</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($projects as $proj)
                        @php $pImgUrl = $proj->featured_image ? (\Illuminate\Support\Str::startsWith($proj->featured_image, ['http://', 'https://']) ? $proj->featured_image : asset('storage/' . ltrim($proj->featured_image, '/'))) : null; @endphp
                        <a href="{{ route('work.show', $proj->slug) }}" class="group rounded-3xl bg-white border border-[#E8ECF3] overflow-hidden shadow-xs hover:shadow-xl transition-all flex flex-col justify-between">
                            <div>
                                <div class="aspect-[16/10] bg-[#0B1F3A] overflow-hidden">
                                    @if($pImgUrl)<img src="{{ $pImgUrl }}" alt="{{ $proj->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">@endif
                                </div>
                                <div class="p-6 space-y-2">
                                    @if($proj->category)<span class="inline-block px-2.5 py-0.5 rounded-full bg-[#F5F6FC] text-[10px] font-extrabold uppercase text-[#F4511E]">{{ $proj->category }}</span>@endif
                                    <h3 class="text-base font-extrabold text-[#0B1F3A] group-hover:text-[#F4511E]">{{ $proj->title }}</h3>
                                    <p class="text-xs text-[#667085] line-clamp-2">{{ $proj->short_description }}</p>
                                </div>
                            </div>
                            <div class="px-6 pb-6 text-xs font-bold text-[#F4511E]">View Case Study &rarr;</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- VERIFIED TESTIMONIALS (IF AVAILABLE IN CMS) --}}
    @if(isset($testimonials) && $testimonials->isNotEmpty())
        <section class="py-16 sm:py-20 bg-white border-b border-[#E8ECF3]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] text-center">Client <span class="text-[#F4511E]">Feedback</span></h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($testimonials as $t)
                        <div class="rounded-3xl bg-[#F5F6FC] border border-[#E8ECF3] p-6 space-y-4">
                            <p class="text-sm text-[#0B1F3A] leading-relaxed">“{{ $t->testimonial }}”</p>
                            <div class="pt-3 border-t border-[#E8ECF3]">
                                <div class="text-sm font-extrabold text-[#0B1F3A]">{{ $t->client_name }}</div>
                                <div class="text-xs text-[#667085]">{{ trim(($t->designation ?? '') . ($t->company ? ' • ' . $t->company : ''), ' •') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner
        heading="Ready to Become Our Next"
        highlight="Success Story?"
        description="Discuss your digital product, custom software, or AI automation project with our team."
        buttonText="Discuss Your Project"
        :buttonUrl="route('contact.index')"
    />
</x-app-layout>
