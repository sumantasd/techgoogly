<x-app-layout>
    <x-slot name="title">{{ $meta['title'] }} — Tech Googly</x-slot>
    <x-slot name="description">{{ $meta['subtitle'] }}</x-slot>

    <section class="bg-[#0B1F3A] text-white py-14 sm:py-16 border-b border-white/10 overflow-x-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
            <span class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-[#FF8A65]">
                Legal &amp; Compliance
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">{{ $meta['title'] }}</h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-3xl">{{ $meta['subtitle'] }}</p>
            <div class="flex flex-wrap items-center gap-3 pt-1 text-xs text-slate-300">
                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15 font-semibold">Last Updated: {{ $lastUpdated }}</span>
                <span>{{ $business['name'] ?? 'Tech Googly' }} &bull; {{ $officeAddress }}</span>
            </div>
        </div>
    </section>

    <section class="bg-[#F5F6FC] py-12 sm:py-16 overflow-x-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
            <!-- Legal Sidebar Navigation -->
            <aside class="lg:col-span-1 space-y-4 lg:sticky lg:top-24 min-w-0">
                <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs space-y-1.5">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 px-2 pb-1">Legal &amp; Policies</p>
                    @php
                        $routeMap = [
                            'privacy' => 'legal.privacy',
                            'terms' => 'legal.terms',
                            'refund' => 'legal.refund',
                            'cancellation' => 'legal.cancellation',
                            'disclaimer' => 'legal.disclaimer',
                            'cookies' => 'legal.cookies',
                        ];
                    @endphp
                    @foreach($policies as $pKey => $pInfo)
                        <a href="{{ route($routeMap[$pKey]) }}"
                           class="block px-3 py-2.5 rounded-xl text-xs font-bold transition {{ $type === $pKey ? 'bg-[#0B1F3A] text-white shadow-xs' : 'text-[#172B45] hover:bg-[#F5F6FC] hover:text-[#F4511E]' }}">
                            {{ $pInfo['title'] }}
                        </a>
                    @endforeach
                </div>

                <!-- Table of Contents -->
                <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4 shadow-xs space-y-2 max-h-96 overflow-y-auto hidden lg:block">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 px-1">Table of Contents</p>
                    <ul class="space-y-1 text-xs text-slate-600">
                        @foreach($meta['sections'] as $idx => $sec)
                            <li>
                                <a href="#section-{{ $idx + 1 }}" class="block px-1 py-1 rounded hover:text-[#F4511E] transition truncate">
                                    {{ $sec['heading'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

            <!-- Policy Content -->
            <article class="lg:col-span-3 min-w-0 bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-10 shadow-xs space-y-8 text-sm text-[#172B45] leading-relaxed break-words">
                <!-- Mobile Table of Contents -->
                <details class="lg:hidden rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] p-4">
                    <summary class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A] cursor-pointer">Table of Contents ({{ count($meta['sections']) }} Sections)</summary>
                    <ul class="mt-3 space-y-1.5 text-xs text-slate-600">
                        @foreach($meta['sections'] as $idx => $sec)
                            <li><a href="#section-{{ $idx + 1 }}" class="hover:text-[#F4511E]">{{ $sec['heading'] }}</a></li>
                        @endforeach
                    </ul>
                </details>

                @foreach($meta['sections'] as $idx => $sec)
                    <section id="section-{{ $idx + 1 }}" class="scroll-mt-24 space-y-3 {{ $idx > 0 ? 'pt-6 border-t border-[#E8ECF3]' : '' }}">
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#0B1F3A]">{{ $sec['heading'] }}</h2>
                        @foreach($sec['paragraphs'] ?? [] as $para)
                            <p>{{ $para }}</p>
                        @endforeach
                        @if(!empty($sec['bullets']))
                            <ul class="list-disc pl-5 space-y-1.5 text-slate-700">
                                @foreach($sec['bullets'] as $bullet)
                                    <li>{{ $bullet }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endforeach

                <!-- Grievance & Official Contact Card -->
                <div class="mt-8 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-5 sm:p-6 space-y-2 text-xs">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#F4511E]">Grievance Redressal &amp; Official Contact</p>
                    <p class="font-extrabold text-sm text-[#0B1F3A]">{{ $business['grievance_designation'] ?? 'Grievance Officer, Tech Googly' }}</p>
                    <p class="text-slate-600">{{ $business['name'] ?? 'Tech Googly' }}, {{ $officeAddress }}</p>
                    <p class="text-slate-600">
                        Email: <a href="mailto:{{ $contactEmail }}" class="text-[#F4511E] font-bold hover:underline">{{ $contactEmail }}</a>
                        &bull; Phone: <a href="tel:{{ preg_replace('/[^+\d]/', '', $contactPhone) }}" class="font-bold text-[#0B1F3A] hover:underline">{{ $contactPhone }}</a>
                        &bull; Website: <a href="{{ $business['website'] ?? 'https://techgoogly.com' }}" class="font-bold text-[#0B1F3A] hover:underline">{{ $business['website'] ?? 'https://techgoogly.com' }}</a>
                    </p>
                </div>
            </article>
        </div>
    </section>
</x-app-layout>
