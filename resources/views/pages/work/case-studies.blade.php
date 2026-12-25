<x-app-layout>
    <x-slot:title>{{ $seo['title'] ?? 'Case Studies | Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>

    {{-- 2-COLUMN PREMIUM HERO SECTION --}}
    <section class="relative bg-gradient-to-b from-[#F5F7FF] via-[#F9FAFF] to-white pt-12 pb-16 sm:pt-16 sm:pb-20 border-b border-slate-200/70 overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F4511E]/5 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <a href="{{ route('home') }}" class="hover:text-[#F4511E] transition-colors">Home</a>
                        <span class="text-slate-300">/</span>
                        <a href="{{ route('work.index') }}" class="hover:text-[#F4511E] transition-colors">Work</a>
                        <span class="text-slate-300">/</span>
                        <span class="text-[#0B1D3A] font-bold">Case Studies</span>
                    </nav>

                    <div class="inline-flex items-center gap-2.5">
                        <span class="w-6 h-0.5 rounded-full bg-[#F4511E]" aria-hidden="true"></span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase text-[#0B1D3A]">OUR WORK • CASE STUDIES</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-[#0B1D3A] tracking-tight leading-[1.15]">
                        Real Challenges. Thoughtful Engineering. <span class="text-[#F4511E]">Meaningful Outcomes.</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                        See how Tech Googly approaches complex business challenges through clean software architecture, intelligent automation, and digital transformation.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-2">
                        <a href="{{ route('contact.index') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/25 hover:-translate-y-0.5 transition-all duration-200">
                            <span>Discuss Your Project</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('work.portfolio') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white border border-slate-300 hover:border-[#F4511E] text-[#0B1D3A] hover:text-[#F4511E] font-bold text-sm shadow-xs transition-all duration-200">
                            <span>Explore Portfolio</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative rounded-3xl overflow-hidden border border-slate-200/90 shadow-2xl bg-white p-2.5">
                        <div class="relative rounded-2xl overflow-hidden aspect-[16/10] bg-slate-900">
                            <img src="{{ asset('storage/uploads/cms/mega-menu/menu-solutions.webp') }}"
                                 alt="Tech Googly enterprise software architecture and analytics case study showcase"
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1D3A]/85 via-[#0B1D3A]/20 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 flex flex-wrap items-center justify-between gap-3">
                                <div class="text-white">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Challenge &rarr; Solution &rarr; Result</div>
                                    <div class="text-sm sm:text-base font-extrabold">Verified Engineering Case Studies</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3-COLUMN DESKTOP / 2-COLUMN TABLET / 1-COLUMN MOBILE CASE STUDY GRID --}}
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            @if($projects->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($projects as $project)
                        <article class="group rounded-3xl bg-[#F7F9FC] border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                            <div>
                                @if(!empty($project->featured_image))
                                    <div class="aspect-video bg-slate-100 overflow-hidden relative">
                                        <img src="{{ Str::startsWith($project->featured_image, ['http://', 'https://', '/']) ? $project->featured_image : asset('storage/' . $project->featured_image) }}"
                                             alt="{{ $project->title }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 text-[#0B1D3A] text-[11px] font-bold shadow-xs">
                                            {{ $project->industry ?? $project->category ?? 'Enterprise' }}
                                        </span>
                                    </div>
                                @endif

                                <div class="p-6 space-y-3.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-bold text-[#F4511E] uppercase tracking-wider">
                                        <span>{{ $project->category ?? 'Digital Platform' }}</span>
                                        @if(!empty($project->client_name))
                                            <span class="text-slate-500">{{ $project->client_name }}</span>
                                        @endif
                                    </div>

                                    <h2 class="text-lg sm:text-xl font-extrabold text-[#0B1D3A] group-hover:text-[#F4511E] transition-colors leading-snug">
                                        {{ $project->title }}
                                    </h2>

                                    <div class="space-y-2 text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                                        <p>
                                            <strong class="text-[#0B1D3A]">Challenge:</strong>
                                            {{ Str::limit($project->challenge ?: $project->short_description, 115) }}
                                        </p>
                                        @if(!empty($project->solution))
                                            <p>
                                                <strong class="text-[#0B1D3A]">Solution:</strong>
                                                {{ Str::limit($project->solution, 115) }}
                                            </p>
                                        @endif
                                        @if(!empty($project->results) || !empty($project->business_value))
                                            <p>
                                                <strong class="text-emerald-700">Result:</strong>
                                                {{ Str::limit($project->results ?: $project->business_value, 100) }}
                                            </p>
                                        @endif
                                    </div>

                                    @if(!empty($project->technologies) && is_array($project->technologies))
                                        <div class="flex flex-wrap gap-1.5 pt-1">
                                            @foreach(array_slice($project->technologies, 0, 4) as $tech)
                                                <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[10px] font-bold text-[#0B1D3A]">{{ $tech }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="px-6 pb-6">
                                <a href="{{ route('work.show', $project->slug) }}"
                                   class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#F4511E] hover:text-[#D93D0E] transition-colors">
                                    <span>View Case Study</span>
                                    <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="p-12 rounded-3xl bg-[#F7F9FC] border border-slate-200 text-center space-y-2">
                    <h2 class="text-lg font-extrabold text-[#0B1D3A]">No Case Studies Assigned Yet</h2>
                    <p class="text-sm text-slate-600">Publish a project in Admin &rarr; CMS &rarr; Portfolio and enable “Case Studies” placement.</p>
                </div>
            @endif
        </div>
    </section>

    <x-cta-banner />
</x-app-layout>
