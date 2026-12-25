<?php

return [
    'menus' => [
        'work' => [
            'label' => 'Work',
            'route' => 'work.index',
            'groups' => [
                [
                    'title' => null,
                    'items' => [
                        ['label' => 'Case Studies', 'route' => 'work.case-studies'],
                        ['label' => 'Portfolio', 'route' => 'work.portfolio'],
                        ['label' => 'Featured Projects', 'route' => 'work.featured-projects'],
                        ['label' => 'Success Stories', 'route' => 'work.success-stories'],
                    ],
                ],
            ],
            'cta' => ['label' => 'Explore Portfolio', 'route' => 'work.portfolio'],
        ],

        'services' => [
            'label' => 'Services',
            'route' => 'services.index',
            'groups' => [
                [
                    'title' => 'Development',
                    'items' => [
                        ['label' => 'Website Development', 'route' => 'services.show', 'params' => ['website-development']],
                        ['label' => 'Mobile App Development', 'route' => 'services.show', 'params' => ['mobile-app-development']],
                        ['label' => 'Custom Software Engineering', 'route' => 'services.show', 'params' => ['custom-software-engineering']],
                        ['label' => 'SaaS Platform Development', 'route' => 'services.show', 'params' => ['saas-platform-development']],
                        ['label' => 'API & Backend Development', 'route' => 'services.show', 'params' => ['api-backend-development']],
                    ],
                ],
                [
                    'title' => 'AI & Automation',
                    'items' => [
                        ['label' => 'AI Development', 'route' => 'services.show', 'params' => ['ai-development']],
                        ['label' => 'Autonomous AI Agents', 'route' => 'services.show', 'params' => ['autonomous-ai-agents']],
                        ['label' => 'RAG & Knowledge Systems', 'route' => 'services.show', 'params' => ['rag-knowledge-systems']],
                        ['label' => 'AI Chatbots', 'route' => 'services.show', 'params' => ['ai-chatbots']],
                        ['label' => 'Workflow Automation', 'route' => 'services.show', 'params' => ['workflow-automation']],
                    ],
                ],
                [
                    'title' => 'Business Systems',
                    'items' => [
                        ['label' => 'CRM Development', 'route' => 'services.show', 'params' => ['crm-development']],
                        ['label' => 'ERP Development', 'route' => 'services.show', 'params' => ['erp-development']],
                        ['label' => 'Business Management Software', 'route' => 'services.show', 'params' => ['business-management-software']],
                        ['label' => 'Finance & Accounting Systems', 'route' => 'services.show', 'params' => ['finance-accounting-systems']],
                        ['label' => 'Inventory & POS Systems', 'route' => 'services.show', 'params' => ['inventory-pos-systems']],
                    ],
                ],
                [
                    'title' => 'Design & Growth',
                    'items' => [
                        ['label' => 'UI/UX Design', 'route' => 'services.show', 'params' => ['ui-ux-design']],
                        ['label' => 'Product Design', 'route' => 'services.show', 'params' => ['product-design']],
                        ['label' => 'Digital Marketing', 'route' => 'services.show', 'params' => ['digital-marketing']],
                        ['label' => 'Technical SEO', 'route' => 'services.show', 'params' => ['technical-seo']],
                        ['label' => 'Brand & Growth Strategy', 'route' => 'services.show', 'params' => ['brand-growth-strategy']],
                    ],
                ],
            ],
            'cta' => ['label' => 'View All Services', 'route' => 'services.index'],
        ],

        'solutions' => [
            'label' => 'Solutions',
            'route' => 'solutions.index',
            'groups' => [
                [
                    'title' => 'AI & Enterprise Solutions',
                    'items' => [
                        ['label' => 'AI Development & Automation', 'route' => 'solutions.show', 'params' => ['ai-development-automation']],
                        ['label' => 'Autonomous AI Agents', 'route' => 'solutions.show', 'params' => ['autonomous-ai-agents']],
                        ['label' => 'RAG & Knowledge Systems', 'route' => 'solutions.show', 'params' => ['rag-knowledge-systems']],
                        ['label' => 'AI Chatbots', 'route' => 'solutions.show', 'params' => ['ai-chatbots']],
                        ['label' => 'Computer Vision & Voice AI', 'route' => 'solutions.show', 'params' => ['computer-vision-voice-ai']],
                        ['label' => 'Business Automation', 'route' => 'solutions.show', 'params' => ['business-automation']],
                        ['label' => 'ERP & CRM Systems', 'route' => 'solutions.show', 'params' => ['erp-crm-systems']],
                        ['label' => 'Cloud Architecture', 'route' => 'solutions.show', 'params' => ['cloud-architecture']],
                        ['label' => 'AI Engineering Hub', 'route' => 'ai.index'],
                    ],
                ],
            ],
            'cta' => ['label' => 'View All Solutions', 'route' => 'solutions.index'],
        ],

        'industries' => [
            'label' => 'Industries',
            'route' => 'industries.index',
            'groups' => [
                [
                    'title' => null,
                    'items' => [
                        ['label' => 'Healthcare & Lifesciences', 'route' => 'industries.show', 'params' => ['healthcare-lifesciences']],
                        ['label' => 'Education & EdTech', 'route' => 'industries.show', 'params' => ['education-edtech']],
                        ['label' => 'E-Commerce & Retail', 'route' => 'industries.show', 'params' => ['ecommerce-retail']],
                        ['label' => 'Real Estate & Construction', 'route' => 'industries.show', 'params' => ['real-estate-construction']],
                        ['label' => 'Finance & FinTech', 'route' => 'industries.show', 'params' => ['finance-fintech']],
                        ['label' => 'Manufacturing & Supply Chain', 'route' => 'industries.show', 'params' => ['manufacturing-supply-chain']],
                        ['label' => 'Logistics & Transportation', 'route' => 'industries.show', 'params' => ['logistics-transportation']],
                        ['label' => 'Hospitality & Tourism', 'route' => 'industries.show', 'params' => ['hospitality-tourism']],
                        ['label' => 'Corporate & Legal Services', 'route' => 'industries.show', 'params' => ['corporate-legal-services']],
                        ['label' => 'Media & Entertainment', 'route' => 'industries.show', 'params' => ['media-entertainment']],
                        ['label' => 'Automotive & Mobility', 'route' => 'industries.show', 'params' => ['automotive-mobility']],
                        ['label' => 'Wellness & Lifestyle', 'route' => 'industries.show', 'params' => ['wellness-lifestyle']],
                    ],
                ],
            ],
            'cta' => ['label' => 'All Industries', 'route' => 'industries.index'],
        ],

        'company' => [
            'label' => 'Company',
            'route' => 'company.about',
            'groups' => [
                [
                    'title' => null,
                    'items' => [
                        ['label' => 'About Us', 'route' => 'company.about'],
                        ['label' => 'Our Approach', 'route' => 'company.approach'],
                        ['label' => 'Team', 'route' => 'company.team'],
                        ['label' => 'Careers', 'route' => 'company.careers'],
                        ['label' => 'Partners', 'route' => 'company.partners'],
                        ['label' => 'Our Clients', 'route' => 'company.clients'],
                        ['label' => 'Contact', 'route' => 'company.contact'],
                    ],
                ],
            ],
            'cta' => ['label' => 'About Tech Googly', 'route' => 'company.about'],
        ],

        'insights' => [
            'label' => 'Insights',
            'route' => 'insights.index',
            'groups' => [
                [
                    'title' => null,
                    'items' => [
                        ['label' => 'Insights & Journal', 'route' => 'insights.index'],
                        ['label' => 'Technology & AI Insights', 'route' => 'insights.technology'],
                        ['label' => 'Engineering & Development', 'route' => 'insights.engineering'],
                        ['label' => 'Business & Digital Growth', 'route' => 'insights.category', 'params' => ['slug' => 'business-digital-growth']],
                        ['label' => 'FAQs', 'route' => 'insights.faqs'],
                    ],
                ],
            ],
            'cta' => ['label' => 'View All Insights', 'route' => 'insights.index'],
        ],

        'pricing' => [
            'label' => 'Pricing',
            'route' => 'pricing.index',
            'groups' => [
                [
                    'title' => null,
                    'items' => [
                        ['label' => 'Pricing Models', 'route' => 'pricing.index'],
                        ['label' => 'Engagement Models', 'route' => 'pricing.engagement'],
                        ['label' => 'Request Custom Quote', 'route' => 'pricing.quote'],
                    ],
                ],
            ],
            'cta' => ['label' => 'Explore Pricing', 'route' => 'pricing.index'],
        ],
    ],
];
