<x-app-layout>
    @include('pages.insights._archive-layout', [
        'eyebrow' => 'INSIGHTS • CATEGORY ARCHIVE',
        'headingPrefix' => $activeCategory?->name ?? 'Category',
        'headingHighlight' => '',
        'pageTitle' => ($activeCategory?->name ?? 'Insights Category') . ' — Tech Googly',
        'pageSubtitle' => $activeCategory?->description ?: 'Discover how technology, automation and digital strategies help businesses grow.',
        'breadcrumbLabel' => $activeCategory?->name ?? 'Category',
        'relatedServices' => [
            ['title' => 'CRM Development', 'slug' => 'crm-development', 'desc' => 'Custom sales pipeline & customer systems.'],
            ['title' => 'ERP Development', 'slug' => 'erp-development', 'desc' => 'Integrated operations, finance & inventory.'],
            ['title' => 'Workflow Automation', 'slug' => 'workflow-automation', 'desc' => 'Eliminate manual handoffs across teams.'],
            ['title' => 'Digital Marketing & SEO', 'slug' => 'digital-marketing', 'desc' => 'Measurable search visibility & growth.'],
        ],
    ])
</x-app-layout>
