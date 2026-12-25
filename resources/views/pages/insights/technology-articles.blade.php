<x-app-layout>
    @include('pages.insights._archive-layout', [
        'eyebrow' => 'INSIGHTS • TECHNOLOGY & AI',
        'headingPrefix' => 'Technology &',
        'headingHighlight' => 'AI Insights',
        'pageTitle' => 'Technology & AI Insights — Tech Googly',
        'pageSubtitle' => 'Explore AI, machine learning, RAG knowledge systems, cloud computing, SaaS platforms, and digital innovation.',
        'breadcrumbLabel' => 'Technology & AI Insights',
        'relatedServices' => [
            ['title' => 'AI Development', 'slug' => 'ai-development', 'desc' => 'Custom ML, LLM & intelligent enterprise systems.'],
            ['title' => 'Autonomous AI Agents', 'slug' => 'autonomous-ai-agents', 'desc' => 'Multi-step reasoning & workflow agents.'],
            ['title' => 'RAG & Knowledge Systems', 'slug' => 'rag-knowledge-systems', 'desc' => 'Private enterprise document & vector search.'],
            ['title' => 'Cloud Architecture', 'slug' => 'cloud-solutions', 'desc' => 'Scalable AWS & cloud-native infrastructure.'],
        ],
    ])
</x-app-layout>
