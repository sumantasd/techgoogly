<x-app-layout>
    <x-slot:title>{{ $seo['title'] ?? 'Featured Projects | Tech Googly' }}</x-slot:title>
    <x-slot:metaDescription>{{ $seo['description'] ?? '' }}</x-slot:metaDescription>

    @php
        $heroImg = $workSection ? $workSection->getField('featured_hero_image', 'uploads/cms/mega-menu/menu-industries.webp') : 'uploads/cms/mega-menu/menu-industries.webp';
        $heroAlt = $workSection ? $workSection->getField('featured_hero_alt', 'Flagship enterprise platforms and digital business solutions by Tech Googly') : 'Flagship enterprise platforms and digital business solutions by Tech Googly';
        $heroFocal = $workSection ? $workSection->getField('featured_hero_focal', 'object-center') : 'object-center';
    @endphp

    <x-split-hero
        eyebrow="OUR WORK • FEATURED PROJECTS"
        title="Explore the Projects"
        highlight="Shaping Digital Business."
        subtitle="Selected flagship web platforms, commerce ecosystems, and AI automation systems engineered by Tech Googly."
        :breadcrumbs="[['label' => 'Work', 'url' => route('work.index')], ['label' => 'Featured Projects']]"
        primaryText="Explore Full Portfolio"
        :primaryUrl="route('work.portfolio')"
        secondaryText="Start Your Project"
        :secondaryUrl="route('contact.index')"
        :image="$heroImg"
        :imageAlt="$heroAlt"
        :focalClass="$heroFocal"
        badgeLabel="Flagship Builds"
        badgeTitle="Scalable Enterprise Platforms"
    />

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            @forelse($projects as $idx => $project)
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center rounded-3xl bg-[#F7F9FC] border border-slate-200/80 p-6 sm:p-8 lg:p-10 shadow-xs">
                    <div class="lg:col-span-6 {{ $idx % 2 === 1 ? 'lg:order-2' : '' }}">
                        <a href="{{ route('work.show', $project->slug) }}" class="block rounded-2xl overflow-hidden border border-slate-200 shadow-md aspect-video bg-slate-900 group">
                            @if(!empty($project->featured_image))
                                <img src="{{ Str::startsWith($project->featured_image, ['http://', 'https://', '/']) ? $project->featured_image : asset('storage/' . $project->featured_image) }}"
                                     alt="{{ $project->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @endif
                        </a>
                    </div>

                    <div class="lg:col-span-6 {{ $idx % 2 === 1 ? 'lg:order-1' : '' }} space-y-5">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="px-3 py-1 rounded-full bg-orange-50 border border-orange-200/80 text-[#F4511E] text-xs font-bold">
                                {{ $project->category ?? 'Flagship Project' }}
                            </span>
                            @if(!empty($project->client_name))
                                <span class="text-xs font-semibold text-slate-500">{{ $project->client_name }}</span>
                            @endif
                        </div>

                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1D3A] leading-tight">
                            {{ $project->title }}
                        </h2>

                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            {{ $project->short_description }}
                        </p>

                        @if(!empty($project->technologies) && is_array($project->technologies))
                            <div class="flex flex-wrap gap-2">
                                @foreach($project->technologies as $tech)
                                    <span class="px-3 py-1 rounded-lg bg-white border border-slate-200 text-xs font-bold text-[#0B1D3A]">{{ $tech }}</span>
                                @endforeach
                            </div>
                        @endif

                        <div class="pt-2">
                            <a href="{{ route('work.show', $project->slug) }}"
                               class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-xs sm:text-sm shadow-md shadow-[#F4511E]/20 transition-all">
                                <span>View Project Case Study</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-3xl border border-[#E8ECF3] bg-[#F5F6FC] p-10 text-center max-w-2xl mx-auto">
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#F4511E]">FEATURED WORK</span>
                    <h2 class="mt-2 text-2xl font-extrabold text-[#0B1F3A]">Featured Projects Coming Soon</h2>
                    <p class="mt-2 text-sm text-[#4B5563]">
                        We are curating our flagship engineering engagements. Explore our full portfolio or case studies in the meantime.
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('work.portfolio') }}" class="px-5 py-2.5 rounded-full bg-[#F4511E] text-white text-xs font-bold hover:bg-[#d94112] transition-colors">
                            View Portfolio
                        </a>
                        <a href="{{ route('work.case-studies') }}" class="px-5 py-2.5 rounded-full border border-[#0B1F3A] text-[#0B1F3A] text-xs font-bold hover:bg-[#0B1F3A] hover:text-white transition-colors">
                            View Case Studies
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <x-cta-banner />
</x-app-layout>
