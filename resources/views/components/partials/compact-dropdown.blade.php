@php
    $compactMenus = [
        'work' => [
            ['label' => 'Case Studies', 'desc' => 'Deep-dive architecture & outcomes', 'url' => route('work.case-studies')],
            ['label' => 'Portfolio', 'desc' => 'All delivered digital products', 'url' => route('work.portfolio')],
            ['label' => 'Featured Projects', 'desc' => 'Flagship enterprise platforms', 'url' => route('work.featured-projects')],
            ['label' => 'Success Stories', 'desc' => 'Measurable client transformations', 'url' => route('work.success-stories')],
        ],
        'insights' => [
            ['label' => 'Insights & Journal', 'desc' => 'Technology, engineering & business perspectives', 'url' => route('insights.index')],
            ['label' => 'Technology & AI Insights', 'desc' => 'AI, cloud & emerging technology', 'url' => route('insights.technology')],
            ['label' => 'Engineering & Development', 'desc' => 'Software engineering & development guides', 'url' => route('insights.engineering')],
            ['label' => 'Business & Digital Growth', 'desc' => 'Business technology, digital transformation & growth strategies', 'url' => route('insights.category', 'business-digital-growth')],
            ['label' => 'FAQs', 'desc' => 'Common questions about our services', 'url' => route('insights.faqs')],
        ],
        'pricing' => [
            ['label' => 'Pricing Models', 'desc' => 'Explore service-wise pricing and packages.', 'url' => route('pricing.index')],
            ['label' => 'Engagement Models', 'desc' => 'Flexible ways to work with our engineering team.', 'url' => route('pricing.engagement')],
            ['label' => 'Request Custom Quote', 'desc' => 'Get a tailored estimate for your project.', 'url' => route('pricing.quote')],
        ],
    ];
    $items = $compactMenus[$menuKey] ?? [];
@endphp

@if(!empty($items))
    <div x-show="activeMenu === '{{ $menuKey }}'"
         x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 translate-y-1.5"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-1.5"
         class="absolute top-full left-0 pt-2 w-80 z-50">
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xl shadow-slate-900/10 p-2 space-y-0.5 max-h-[80vh] overflow-y-auto">
            @foreach($items as $item)
                <a href="{{ $item['url'] }}"
                   class="group block px-3.5 py-2.5 rounded-xl hover:bg-orange-50/70 transition-colors focus-visible:outline-2 focus-visible:outline-[#F4511E]">
                    <div class="text-sm font-bold text-[#0B1D3A] group-hover:text-[#F4511E] transition-colors">
                        {{ $item['label'] }}
                    </div>
                    <div class="text-xs text-slate-500 mt-0.5">
                        {{ $item['desc'] }}
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endif
