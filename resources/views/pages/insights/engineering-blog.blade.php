<x-app-layout>
    @include('pages.insights._archive-layout', [
        'eyebrow' => 'INSIGHTS • ENGINEERING & DEVELOPMENT',
        'headingPrefix' => 'Engineering &',
        'headingHighlight' => 'Development',
        'pageTitle' => 'Engineering & Development — Tech Googly',
        'pageSubtitle' => 'Technical knowledge, Laravel & PHP architecture, API security, database design, performance optimization, and DevOps guides.',
        'breadcrumbLabel' => 'Engineering & Development',
        'relatedServices' => [
            ['title' => 'Website Development', 'slug' => 'website-development', 'desc' => 'High-speed corporate & custom web platforms.'],
            ['title' => 'Mobile App Development', 'slug' => 'mobile-app-development', 'desc' => 'Cross-platform & native mobile applications.'],
            ['title' => 'Custom Software Engineering', 'slug' => 'custom-software-engineering', 'desc' => 'Tailored systems built for scale & reliability.'],
            ['title' => 'API & Backend Development', 'slug' => 'api-backend-development', 'desc' => 'Secure REST/GraphQL APIs & microservices.'],
        ],
    ])
</x-app-layout>
