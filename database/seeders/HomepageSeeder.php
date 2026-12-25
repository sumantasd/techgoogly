<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomepageSection;
use App\Models\Service;
use App\Models\AiSolution;
use App\Models\Solution;
use App\Models\Industry;
use App\Models\PortfolioProject;
use App\Models\BlogPost;
use App\Models\Faq;

class HomepageSeeder extends Seeder
{
    public function run(): void
    {
        // 1. HERO SECTION
        HomepageSection::updateOrCreate(
            ['section_key' => 'hero'],
            [
                'title' => 'Hero Section',
                'sort_order' => 1,
                'is_active' => true,
                'content' => [
                    'eyebrow' => 'Digital Technology • AI • Enterprise Engineering',
                    'heading' => 'Custom Software & AI Solutions Built for Business Growth',
                    'heading_highlight' => 'Business Growth',
                    'description' => 'Tech Googly engineers scalable web applications, mobile platforms, enterprise SaaS, and intelligent AI agents that automate complex business workflows.',
                    'primary_cta_text' => 'Start Your Project',
                    'primary_cta_url' => '/contact',
                    'secondary_cta_text' => 'Explore Our Solutions',
                    'secondary_cta_url' => '/services',
                    'trust_point_1' => '100% Custom Architecture',
                    'trust_point_2' => 'Autonomous AI Agents',
                    'trust_point_3' => 'Enterprise Security Standards',
                    'trust_items' => [
                        ['title' => '100% Custom Architecture', 'subtitle' => 'No rigid agency templates'],
                        ['title' => 'Autonomous AI Agents', 'subtitle' => 'Self-learning workflow nodes'],
                        ['title' => 'Enterprise Security Standards', 'subtitle' => 'Bank-grade system compliance'],
                    ],
                    'mockup_title' => 'Tech Googly Enterprise Suite',
                    'mockup_badge' => 'Enterprise Node Active',
                    'mockup_tag1' => 'Active Workflows',
                    'mockup_tag2' => 'AI Cluster',
                    'mobile_title' => 'Mobile App Portal',
                    'mobile_subtitle' => 'Realtime Task Sync',
                    'mobile_alert' => 'Push Alert: Project milestone approved.',
                ],
            ]
        );

        // 2. CAPABILITY STRIP
        HomepageSection::updateOrCreate(
            ['section_key' => 'capability_strip'],
            [
                'title' => 'Capability Strip',
                'sort_order' => 2,
                'is_active' => true,
                'content' => [
                    'cards' => [
                        ['title' => '01 Design', 'subtitle' => 'Human-Centered Product Design', 'color' => 'violet'],
                        ['title' => '02 Engineer', 'subtitle' => 'Scalable Custom Software', 'color' => 'cyan'],
                        ['title' => '03 Integrate', 'subtitle' => 'AI, APIs & Workflows', 'color' => 'emerald'],
                        ['title' => '04 Scale', 'subtitle' => 'Cloud Infrastructure & Growth', 'color' => 'amber'],
                    ]
                ],
            ]
        );

        // 3. EDITORIAL BANNER & 4 PILLARS
        HomepageSection::updateOrCreate(
            ['section_key' => 'editorial_banner'],
            [
                'title' => 'Editorial Banner & 4 Pillars',
                'sort_order' => 3,
                'is_active' => true,
                'content' => [
                    'badge' => 'GLOBAL ENGINEERING STUDIO',
                    'heading' => 'Engineering Digital Certainty For Global Enterprise Leaders',
                    'description' => 'Tech Googly designs and engineers digital products, AI systems, and custom business software that solve real operational challenges for growing enterprises in India, Dubai, UAE, and worldwide.',
                    'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80',
                    'pillars' => [
                        ['number' => '01', 'title' => 'Design', 'subtitle' => 'Human-Centered UI/UX', 'color' => 'violet'],
                        ['number' => '02', 'title' => 'Engineer', 'subtitle' => 'Robust Custom Code', 'color' => 'cyan'],
                        ['number' => '03', 'title' => 'Integrate', 'subtitle' => 'APIs & AI Workflows', 'color' => 'emerald'],
                        ['number' => '04', 'title' => 'Scale', 'subtitle' => 'Cloud Infrastructure', 'color' => 'amber'],
                    ]
                ],
            ]
        );

        // 4. SERVICES SECTION
        $serviceIds = Service::where('status', 'published')->orderBy('sort_order', 'asc')->pluck('id')->toArray();
        HomepageSection::updateOrCreate(
            ['section_key' => 'services'],
            [
                'title' => 'Our Services',
                'sort_order' => 4,
                'is_active' => true,
                'entity_ids' => $serviceIds,
                'content' => [
                    'pill' => 'OUR SERVICES',
                    'heading' => 'Custom Digital & Software Engineering Capabilities',
                    'subtitle' => 'From high-performance web applications and mobile apps to custom AI models, SaaS platforms, and enterprise software, we engineer tailored technology solutions around your commercial goals.',
                ],
            ]
        );

        // 5. CAPABILITIES MATRIX
        HomepageSection::updateOrCreate(
            ['section_key' => 'capabilities_matrix'],
            [
                'title' => 'Capabilities Spectrum Matrix',
                'sort_order' => 5,
                'is_active' => true,
                'content' => [
                    'pill' => 'Capabilities Spectrum',
                    'heading' => 'Our Expanded Digital Capabilities',
                    'heading_highlight' => 'Digital Capabilities',
                    'subtitle' => 'Explore our core engineering capabilities built for global enterprise scale.',
                    'preview_label' => 'Interactive Capability Preview',
                    'preview_title' => 'Scalable Web Applications Built Around Your Business',
                    'preview_description' => 'Build fast, secure, and maintainable web platforms using modern frontend frameworks, robust backend API architecture, and automated cloud infrastructure.',
                    'preview_support_label' => 'Tailored Code & API Integration',
                    'preview_cta_text' => 'Explore Services →',
                    'preview_cta_url' => '/services',
                    'tabs' => [
                        ['number' => '01', 'title' => 'Web Development', 'subtitle' => 'Laravel & React'],
                        ['number' => '02', 'title' => 'Mobile Applications', 'subtitle' => 'iOS & Android'],
                        ['number' => '03', 'title' => 'Custom Software', 'subtitle' => 'Enterprise Architecture'],
                        ['number' => '04', 'title' => 'SaaS Platforms', 'subtitle' => 'Multi-Tenant Engine'],
                    ]
                ],
            ]
        );

        // 6. AI CORE
        HomepageSection::updateOrCreate(
            ['section_key' => 'ai_core'],
            [
                'title' => 'AI Core & Intelligent Systems',
                'sort_order' => 6,
                'is_active' => true,
                'content' => [
                    'pill' => 'ENTERPRISE AI CORE',
                    'heading' => 'AI engineering that operates inside your workflows.',
                    'heading_highlight' => 'inside your workflows.',
                    'subtitle' => 'We embed autonomous AI agents, private RAG vector knowledge search, and intelligent workflow automation into core enterprise business systems.',
                    'cards' => [
                        ['badge' => 'AI Agents', 'title' => 'Autonomous Task Agents', 'description' => 'Autonomous workflows that handle multi-step lead processing, CRM entries, and team notifications.'],
                        ['badge' => 'RAG Systems', 'title' => 'Knowledge Search', 'description' => 'AI systems grounded in private company knowledge, vector databases, and trusted internal docs.'],
                        ['badge' => 'Automation', 'title' => 'Workflow Automation', 'description' => 'Connecting AI reasoning directly to database models, APIs, and operational processes to reduce manual effort.'],
                    ]
                ],
            ]
        );

        // 7. AI USE CASES
        HomepageSection::updateOrCreate(
            ['section_key' => 'ai_use_cases'],
            [
                'title' => 'AI Use Cases',
                'sort_order' => 7,
                'is_active' => true,
                'content' => [
                    'pill' => 'Practical AI Impact',
                    'heading' => 'AI Use Cases That Generate Real Commercial Value',
                    'heading_highlight' => 'Real Commercial Value',
                    'subtitle' => 'Specific operational use cases engineered by Tech Googly for measurable business impact.',
                    'cases' => [
                        ['number' => '01', 'title' => 'AI Lead Qualification', 'description' => 'Automated evaluation of incoming inquiries and qualification before sales routing.'],
                        ['number' => '02', 'title' => 'Customer Support Automation', 'description' => 'Context-aware chat assistants providing accurate answers grounded in technical documentation.'],
                        ['number' => '03', 'title' => 'Document Intelligence', 'description' => 'Extracting structured JSON data from invoices, contracts, and internal business files.'],
                        ['number' => '04', 'title' => 'Sales & Quote Automation', 'description' => 'Generating customized PDF proposals dynamically based on customer scope inputs.'],
                        ['number' => '05', 'title' => 'Internal Knowledge Assistant', 'description' => 'Empowering employees with instant vector search across company SOPs and technical documentation.'],
                        ['number' => '06', 'title' => 'Predictive Business Analytics', 'description' => 'Forecasting operational bottlenecks and inventory demand using custom machine learning.'],
                    ]
                ],
            ]
        );

        // 8. FEATURED WORK SHOWCASE (WITH INDIVIDUAL CASE STUDY IMAGES & CONTENT)
        $projectIds = PortfolioProject::where('status', 'published')->orderBy('sort_order', 'asc')->pluck('id')->toArray();
        HomepageSection::updateOrCreate(
            ['section_key' => 'featured_work'],
            [
                'title' => 'Featured Work Showcase',
                'sort_order' => 8,
                'is_active' => true,
                'entity_ids' => $projectIds,
                'content' => [
                    'pill' => 'Featured Work',
                    'heading' => 'Representative Case Studies & Digital Systems',
                    'heading_highlight' => 'Digital Systems',
                    'subtitle' => 'Detailed technical breakdowns of custom digital products and enterprise platforms built by Tech Googly.',
                    'items' => [
                        [
                            'title' => 'FinTech Wealth Analytics Platform',
                            'category' => 'FinTech & Capital Markets',
                            'description' => 'High-concurrency portfolio reporting platform engineered for secure multi-account analytics, automated ledger audits, and real-time financial data workflows.',
                            'tech_stack' => 'Laravel 12 / React / PostgreSQL / Redis',
                            'image' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80',
                            'image_alt' => 'FinTech wealth analytics platform dashboard developed by Tech Googly',
                            'cta_text' => 'Read Technical Case Study →',
                            'url' => '/work/fintech-wealth-analytics',
                        ],
                        [
                            'title' => 'Retail Inventory & Order Sync Engine',
                            'category' => 'E-Commerce & Retail',
                            'description' => 'Distributed e-commerce inventory sync engine connecting physical retail point-of-sale terminals with digital storefronts to eliminate stock allocation races.',
                            'tech_stack' => 'Laravel / Vue.js / WebSockets / MySQL',
                            'image' => 'https://images.unsplash.com/photo-1556742049-0a67ba626159?auto=format&fit=crop&w=1200&q=80',
                            'image_alt' => 'Retail inventory and order sync engine dashboard developed by Tech Googly',
                            'cta_text' => 'Read Technical Case Study →',
                            'url' => '/work/e-commerce-inventory-sync',
                        ],
                        [
                            'title' => 'AI Document Intelligence Platform',
                            'category' => 'AI & Automation',
                            'description' => 'Context-aware medical and legal document processing pipeline converting multi-page PDFs and invoices into validated JSON database schemas using Gemini LLMs.',
                            'tech_stack' => 'Python / Gemini LLM / Pinecone RAG / Laravel',
                            'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                            'image_alt' => 'AI document intelligence platform interface developed by Tech Googly',
                            'cta_text' => 'Read Technical Case Study →',
                            'url' => '/work/ai-document-intelligence',
                        ],
                        [
                            'title' => 'Logistics Fleet Management Portal',
                            'category' => 'Logistics & Supply Chain',
                            'description' => 'Real-time telemetry and automated dispatch portal connecting mobile driver applications with central dispatch control and route optimization algorithms.',
                            'tech_stack' => 'Laravel / Flutter / GIS Indexing / AWS',
                            'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
                            'image_alt' => 'Logistics fleet management portal dashboard developed by Tech Googly',
                            'cta_text' => 'Read Technical Case Study →',
                            'url' => '/work/logistics-fleet-management',
                        ],
                        [
                            'title' => 'PropTech Property Management Platform',
                            'category' => 'Real Estate & PropTech',
                            'description' => 'Multi-tenant commercial real estate platform featuring automated lease execution, digital tenant onboarding, and automated maintenance workflow tracking.',
                            'tech_stack' => 'Laravel / Vue.js / AWS S3 / MySQL',
                            'image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=80',
                            'image_alt' => 'PropTech property management platform interface developed by Tech Googly',
                            'cta_text' => 'Read Technical Case Study →',
                            'url' => '/work/proptech-property-management',
                        ],
                        [
                            'title' => 'Enterprise Learning Management Platform',
                            'category' => 'EdTech & Enterprise Learning',
                            'description' => 'Scalable course delivery and employee skill assessment platform featuring automated quiz grading pipelines, video streaming, and corporate compliance analytics.',
                            'tech_stack' => 'Laravel / Next.js / Redis / Cloudflare',
                            'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=80',
                            'image_alt' => 'Enterprise learning management platform dashboard developed by Tech Googly',
                            'cta_text' => 'Read Technical Case Study →',
                            'url' => '/work/enterprise-learning-platform',
                        ],
                    ]
                ],
            ]
        );

        // 9. TECHNOLOGY STACK
        HomepageSection::updateOrCreate(
            ['section_key' => 'tech_stack'],
            [
                'title' => 'Technology Stack',
                'sort_order' => 9,
                'is_active' => true,
                'content' => [
                    'pill' => 'Technology Stack',
                    'heading' => 'Engineered With Modern Enterprise Stack',
                    'heading_highlight' => 'Enterprise Stack',
                    'subtitle' => 'We utilize proven open-source frameworks, cloud infrastructure, and state-of-the-art AI models.',
                    'stacks' => [
                        ['category' => 'Backend', 'tech' => 'Laravel 12 / PHP 8.3 / Node.js', 'color' => 'violet'],
                        ['category' => 'Frontend', 'tech' => 'React / Next.js / Tailwind CSS', 'color' => 'cyan'],
                        ['category' => 'Mobile', 'tech' => 'Flutter / iOS Native / Android', 'color' => 'emerald'],
                        ['category' => 'Database', 'tech' => 'MySQL / PostgreSQL / Redis', 'color' => 'amber'],
                        ['category' => 'Cloud', 'tech' => 'AWS / Cloudflare / Docker', 'color' => 'blue'],
                        ['category' => 'AI Systems', 'tech' => 'OpenAI / Gemini / Pinecone RAG', 'color' => 'purple'],
                    ]
                ],
            ]
        );

        // 10. SECTOR SWITCHER
        $industryIds = Industry::where('status', 'published')->orderBy('sort_order', 'asc')->pluck('id')->toArray();
        HomepageSection::updateOrCreate(
            ['section_key' => 'sector_switcher'],
            [
                'title' => 'Industry Sector Specialization',
                'sort_order' => 10,
                'is_active' => true,
                'entity_ids' => $industryIds,
                'content' => [
                    'pill' => 'Sector Specialization',
                    'heading' => 'Target Industry Solutions',
                    'heading_highlight' => 'Solutions',
                    'subtitle' => 'Explore specialized digital platforms, custom software, and AI solutions across key business sectors.',
                    'sector_badge' => 'Sector 01 • Finance & FinTech',
                    'sector_title' => 'Secure Digital Financial Products & Realtime Analytics',
                    'sector_desc' => 'Build secure digital financial products, customer portals, analytics systems, and workflow automation tailored to modern financial businesses.',
                    'sector_cta_text' => 'Explore FinTech Solutions →',
                    'sector_cta_url' => '/industries/finance-fintech',
                    'image' => 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=800&q=80',
                ],
            ]
        );

        // 11. ENGINEERING PROCESS
        HomepageSection::updateOrCreate(
            ['section_key' => 'process'],
            [
                'title' => '6-Step Engineering Process',
                'sort_order' => 11,
                'is_active' => true,
                'content' => [
                    'pill' => 'Methodology',
                    'heading' => 'Our 6-Step Engineering Methodology',
                    'heading_highlight' => 'Methodology',
                    'subtitle' => 'Structured software execution ensuring architectural certainty, clean code quality, and fast time to market.',
                    'steps' => [
                        ['step' => '01', 'title' => 'Discover', 'desc' => 'Understand business goals, users, workflows, and technical requirements.', 'color' => 'violet'],
                        ['step' => '02', 'title' => 'Strategize', 'desc' => 'Define product scope, technology architecture, and delivery roadmap.', 'color' => 'cyan'],
                        ['step' => '03', 'title' => 'Design', 'desc' => 'Create intuitive interfaces, design systems, and product experiences.', 'color' => 'emerald'],
                        ['step' => '04', 'title' => 'Build', 'desc' => 'Develop production-ready software using modern engineering practices.', 'color' => 'amber'],
                        ['step' => '05', 'title' => 'Launch', 'desc' => 'Test, optimize, and deploy with security, performance, and reliability.', 'color' => 'blue'],
                        ['step' => '06', 'title' => 'Scale', 'desc' => 'Continuously improve products, cloud infrastructure, and automation.', 'color' => 'purple'],
                    ]
                ],
            ]
        );

        // 12. WHY TECH GOOGLY
        HomepageSection::updateOrCreate(
            ['section_key' => 'why_us'],
            [
                'title' => 'Why Partner With Tech Googly',
                'sort_order' => 12,
                'is_active' => true,
                'content' => [
                    'pill' => 'WHY PARTNER WITH US',
                    'heading' => 'Why ambitious businesses choose Tech Googly.',
                    'heading_highlight' => 'Tech Googly.',
                    'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=80',
                    'reasons' => [
                        ['number' => '01', 'title' => 'Business-First Engineering', 'desc' => 'We align software architecture directly with commercial objectives and ROI.', 'color' => 'violet'],
                        ['number' => '02', 'title' => 'Custom Architecture', 'desc' => 'No bloated agency templates—100% custom code built specifically to scale.', 'color' => 'cyan'],
                        ['number' => '03', 'title' => 'AI-Ready Systems', 'desc' => 'Embedding vector search and LLM agents into core database workflows.', 'color' => 'emerald'],
                    ]
                ],
            ]
        );

        // 13. BLUEPRINT
        HomepageSection::updateOrCreate(
            ['section_key' => 'blueprint'],
            [
                'title' => 'System Architecture Blueprint',
                'sort_order' => 13,
                'is_active' => true,
                'content' => [
                    'pill' => 'Full-Stack Architecture',
                    'heading' => 'Full-Stack System Architecture Blueprint',
                    'heading_highlight' => 'Blueprint',
                    'subtitle' => 'How user requests flow seamlessly through our web & mobile frontend, Laravel API services, database layers, and cloud AI infrastructure.',
                    'nodes' => [
                        ['title' => 'USER'],
                        ['title' => 'WEB / MOBILE'],
                        ['title' => 'LARAVEL API'],
                        ['title' => 'AI & CLOUD']
                    ]
                ],
            ]
        );

        // 14. INSIGHTS & JOURNAL
        $postIds = BlogPost::where('status', 'published')->orderBy('published_at', 'desc')->take(3)->pluck('id')->toArray();
        HomepageSection::updateOrCreate(
            ['section_key' => 'insights'],
            [
                'title' => 'Tech Googly Journal & Insights',
                'sort_order' => 14,
                'is_active' => true,
                'entity_ids' => $postIds,
                'content' => [
                    'pill' => 'Tech Googly Journal',
                    'heading' => 'Technology Insights & Engineering Knowledge',
                    'heading_highlight' => 'Engineering Knowledge',
                    'subtitle' => 'Deep technical perspectives published by Tech Googly\'s architecture team.',
                ],
            ]
        );

        // 15. FAQ SECTION
        $faqIds = Faq::where('status', 'published')->orderBy('sort_order', 'asc')->pluck('id')->toArray();
        HomepageSection::updateOrCreate(
            ['section_key' => 'faq'],
            [
                'title' => 'Enterprise FAQ Section',
                'sort_order' => 15,
                'is_active' => true,
                'entity_ids' => $faqIds,
                'content' => [
                    'pill' => 'Frequently Asked Questions',
                    'heading' => 'Custom Software & AI Engineering FAQ',
                    'heading_highlight' => 'FAQ',
                    'subtitle' => 'Clear technical answers regarding project scope, AI integration, CRM platforms, and SLAs.',
                    'reasons' => []
                ],
            ]
        );

        // 16. DARK CONVERSION CTA
        HomepageSection::updateOrCreate(
            ['section_key' => 'cta'],
            [
                'title' => 'Dark Conversion CTA Banner',
                'sort_order' => 16,
                'is_active' => true,
                'content' => [
                    'heading' => 'Have a software or AI requirement worth building?',
                    'heading_highlight' => 'Let’s engineer the solution together.',
                    'subtitle' => 'Speak directly with our technology architects to discuss your digital product, AI workflows, or enterprise software.',
                    'button_text' => 'Start Your Project →',
                    'button_url' => '/contact',
                ],
            ]
        );
    }
}
