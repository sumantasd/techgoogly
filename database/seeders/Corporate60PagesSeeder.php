<?php

namespace Database\Seeders;

use App\Models\Industry;
use App\Models\NavigationItem;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Solution;
use Illuminate\Database\Seeder;

class Corporate60PagesSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure Service Categories exist
        $cats = [
            'development'      => ServiceCategory::firstOrCreate(['slug' => 'development'], ['name' => 'Development', 'status' => 'published', 'sort_order' => 1]),
            'ai-automation'    => ServiceCategory::firstOrCreate(['slug' => 'ai-automation'], ['name' => 'AI & Automation', 'status' => 'published', 'sort_order' => 2]),
            'business-systems' => ServiceCategory::firstOrCreate(['slug' => 'business-systems'], ['name' => 'Business Systems', 'status' => 'published', 'sort_order' => 3]),
            'design-growth'    => ServiceCategory::firstOrCreate(['slug' => 'design-growth'], ['name' => 'Design & Growth', 'status' => 'published', 'sort_order' => 4]),
        ];

        // 1. ALL 20 SERVICES
        $servicesData = [
            // Development (5)
            [
                'slug' => 'website-development',
                'title' => 'Website Development',
                'cat' => 'development',
                'short' => 'High-concurrency corporate websites and custom web applications built with Laravel, Next.js, and Tailwind CSS.',
                'problem' => 'Slow, template-bound websites fail to convert enterprise visitors and struggle with Core Web Vitals, security, and CMS flexibility.',
                'solution' => 'We architect fast, SEO-ready Laravel and modern JS web platforms with clean CMS controls, hardened security, and sub-second page delivery.',
                'tech' => ['Laravel 12', 'Next.js', 'Tailwind CSS', 'MySQL', 'Redis', 'Cloudflare'],
            ],
            [
                'slug' => 'mobile-app-development',
                'title' => 'Mobile App Development',
                'cat' => 'development',
                'short' => 'Cross-platform iOS and Android applications engineered with Flutter and React Native for reliability and speed.',
                'problem' => 'Maintaining separate native codebases doubles engineering costs while inconsistent mobile UX lowers user retention.',
                'solution' => 'We deliver unified Flutter and React Native apps backed by resilient REST/GraphQL APIs, offline sync, and automated store release pipelines.',
                'tech' => ['Flutter', 'React Native', 'Dart', 'Firebase', 'REST APIs', 'App Store / Play'],
            ],
            [
                'slug' => 'custom-software-engineering',
                'title' => 'Custom Software Engineering',
                'cat' => 'development',
                'short' => 'Bespoke enterprise software tailored to complex operational workflows, compliance, and high-volume data.',
                'problem' => 'Off-the-shelf tools force teams into brittle spreadsheets and manual workarounds that break as the business scales.',
                'solution' => 'We engineer modular, domain-driven software systems built around your exact business rules, role permissions, and reporting needs.',
                'tech' => ['Laravel', 'PHP 8.3', 'PostgreSQL', 'MySQL', 'Redis', 'Docker'],
            ],
            [
                'slug' => 'saas-platform-development',
                'title' => 'SaaS Platform Development',
                'cat' => 'development',
                'short' => 'Multi-tenant SaaS products with subscription billing, tenant isolation, usage metering, and role-based access.',
                'problem' => 'Early-stage SaaS architectures often collapse under tenant data isolation issues, billing edge cases, and queue bottlenecks.',
                'solution' => 'We build production-grade multi-tenant SaaS platforms with clean billing hooks, audit logs, and horizontally scalable queues.',
                'tech' => ['Laravel', 'React', 'Stripe / Razorpay', 'Redis Queues', 'AWS', 'Docker'],
            ],
            [
                'slug' => 'api-backend-development',
                'title' => 'API & Backend Development',
                'cat' => 'development',
                'short' => 'Secure, documented REST and webhook backend services connecting mobile apps, web portals, and third-party ERPs.',
                'problem' => 'Fragmented integrations and unversioned endpoints create data drift, latency spikes, and fragile third-party syncs.',
                'solution' => 'We design versioned, rate-limited APIs with token authentication, idempotent webhooks, and observable background job pipelines.',
                'tech' => ['Laravel Sanctum', 'REST / JSON', 'OpenAPI', 'Redis', 'MySQL', 'Webhooks'],
            ],

            // AI & Automation (5)
            [
                'slug' => 'ai-development',
                'title' => 'AI Development',
                'cat' => 'ai-automation',
                'short' => 'Practical enterprise AI engineering integrating LLMs, semantic search, and intelligent automation into core software.',
                'problem' => 'Generic AI demos rarely handle real company permissions, hallucination guardrails, or cost predictability in production.',
                'solution' => 'We engineer grounded, auditable AI features embedded directly into your existing web, CRM, and operational workflows.',
                'tech' => ['OpenAI / Gemini', 'Python', 'Laravel AI', 'Vector DB', 'Redis', 'Guardrails'],
            ],
            [
                'slug' => 'autonomous-ai-agents',
                'title' => 'Autonomous AI Agents',
                'cat' => 'ai-automation',
                'short' => 'Goal-driven AI agents that triage enquiries, execute multi-step tool calls, and coordinate operational tasks.',
                'problem' => 'Teams spend hours on repetitive triage, data entry, and cross-system lookups across CRM, email, and internal tools.',
                'solution' => 'We deploy supervised AI agents with strict tool-call boundaries, human-in-the-loop approvals, and full execution audit trails.',
                'tech' => ['Tool Calling', 'Python', 'Laravel Queues', 'Structured Outputs', 'Webhooks'],
            ],
            [
                'slug' => 'rag-knowledge-systems',
                'title' => 'RAG & Knowledge Systems',
                'cat' => 'ai-automation',
                'short' => 'Private Retrieval-Augmented Generation search over internal SOPs, PDFs, policies, and enterprise knowledge bases.',
                'problem' => 'Critical company knowledge is locked inside thousands of PDFs, manuals, and tickets that employees struggle to search.',
                'solution' => 'We build permission-aware RAG pipelines with citation-backed answers so teams retrieve verified facts in seconds.',
                'tech' => ['Embeddings', 'Vector Search', 'PDF Parsing', 'Hybrid Retrieval', 'Citations'],
            ],
            [
                'slug' => 'ai-chatbots',
                'title' => 'AI Chatbots',
                'cat' => 'ai-automation',
                'short' => 'Context-aware website and WhatsApp/support assistants that answer questions and qualify leads 24/7.',
                'problem' => 'Rule-based bots frustrate visitors while unguided chat widgets give inaccurate answers about pricing and services.',
                'solution' => 'We train page-aware conversational assistants grounded in your verified catalog, FAQs, and CRM lead capture flows.',
                'tech' => ['NLP', 'RAG Grounding', 'CRM Lead Sync', 'Alpine.js', 'Laravel'],
            ],
            [
                'slug' => 'workflow-automation',
                'title' => 'Workflow Automation',
                'cat' => 'ai-automation',
                'short' => 'Automated approvals, document processing, notifications, and cross-app pipelines that eliminate manual handoffs.',
                'problem' => 'Manual copy-pasting between forms, spreadsheets, billing, and messaging tools creates delays and human errors.',
                'solution' => 'We connect your business systems with event-driven triggers, scheduled jobs, and intelligent document extraction.',
                'tech' => ['Laravel Queues', 'Webhooks', 'REST APIs', 'OCR', 'Scheduled Jobs'],
            ],

            // Business Systems (5)
            [
                'slug' => 'crm-development',
                'title' => 'CRM Development',
                'cat' => 'business-systems',
                'short' => 'Custom Customer Relationship Management platforms built around your sales pipeline, follow-ups, and team roles.',
                'problem' => 'Bloated off-the-shelf CRMs charge per seat for unused features while missing your specific lead qualification stages.',
                'solution' => 'We build tailored CRMs with pipeline stages, automated lead routing, activity timelines, and zero per-seat licensing lock-in.',
                'tech' => ['Laravel', 'MySQL', 'Alpine.js', 'Tailwind CSS', 'Role Permissions'],
            ],
            [
                'slug' => 'erp-development',
                'title' => 'ERP Development',
                'cat' => 'business-systems',
                'short' => 'Unified Enterprise Resource Planning software connecting procurement, inventory, production, HR, and finance.',
                'problem' => 'Disconnected departmental tools prevent leadership from seeing real-time stock, costs, and order fulfillment status.',
                'solution' => 'We engineer modular ERP platforms with centralized master data, multi-branch controls, and live executive dashboards.',
                'tech' => ['Laravel', 'PostgreSQL', 'MySQL', 'RBAC', 'Audit Logs', 'PDF Exports'],
            ],
            [
                'slug' => 'business-management-software',
                'title' => 'Business Management Software',
                'cat' => 'business-systems',
                'short' => 'All-in-one operational portals for projects, clients, billing, renewals, and team task accountability.',
                'problem' => 'Growing service businesses lose visibility when client onboarding, tasks, invoices, and renewals live in separate apps.',
                'solution' => 'We craft custom business management suites unifying client portals, project tracking, and automated renewal alerts.',
                'tech' => ['Laravel', 'Tailwind CSS', 'MySQL', 'Notifications', 'PDF Reports'],
            ],
            [
                'slug' => 'finance-accounting-systems',
                'title' => 'Finance & Accounting Systems',
                'cat' => 'business-systems',
                'short' => 'GST-ready invoicing, ledger tracking, expense approvals, and automated financial reconciliation platforms.',
                'problem' => 'Manual invoice generation, tax calculations, and payment tracking lead to reconciliation errors and delayed cashflow.',
                'solution' => 'We develop compliant billing, ledger, and payment-gateway-integrated accounting workflows with immutable audit trails.',
                'tech' => ['Laravel', 'MySQL', 'GST Invoicing', 'Payment Gateways', 'Ledger Engine'],
            ],
            [
                'slug' => 'inventory-pos-systems',
                'title' => 'Inventory & POS Systems',
                'cat' => 'business-systems',
                'short' => 'Multi-store Point of Sale, barcode billing, stock alerts, and warehouse transfer management software.',
                'problem' => 'Out-of-sync warehouse and retail counters cause stockouts, over-ordering, and slow checkout queues.',
                'solution' => 'We build fast, barcode-ready POS and real-time inventory platforms supporting multi-location stock and supplier orders.',
                'tech' => ['Laravel', 'PWA / Web POS', 'Barcode / Thermal Print', 'MySQL', 'Redis'],
            ],

            // Design & Growth (5)
            [
                'slug' => 'ui-ux-design',
                'title' => 'UI/UX Design',
                'cat' => 'design-growth',
                'short' => 'Human-centered interface systems, wireframes, and interactive prototypes crafted for clarity and conversion.',
                'problem' => 'Confusing navigation and cluttered dashboards increase user drop-offs and support tickets.',
                'solution' => 'We design clean, accessible component systems and user journeys validated against real customer workflows.',
                'tech' => ['Figma', 'Design Systems', 'Prototyping', 'WCAG Accessibility', 'Tailwind'],
            ],
            [
                'slug' => 'product-design',
                'title' => 'Product Design',
                'cat' => 'design-growth',
                'short' => 'End-to-end digital product architecture from user discovery and information architecture to high-fidelity UI.',
                'problem' => 'Building features without product-level UX validation wastes engineering cycles on low-adoption screens.',
                'solution' => 'We partner with founders to map user flows, test interactive prototypes, and hand off developer-ready design specs.',
                'tech' => ['Product Discovery', 'User Flows', 'Figma', 'Component Specs', 'UX Audits'],
            ],
            [
                'slug' => 'digital-marketing',
                'title' => 'Digital Marketing',
                'cat' => 'design-growth',
                'short' => 'Data-driven acquisition campaigns, conversion landing pages, and measurable lead generation for growing brands.',
                'problem' => 'Ad spend without conversion-optimized landing pages and attribution tracking yields high acquisition costs.',
                'solution' => 'We pair targeted digital campaigns with fast landing experiences and CRM lead attribution.',
                'tech' => ['Performance Campaigns', 'GA4 Analytics', 'Conversion Funnels', 'CRM Attribution'],
            ],
            [
                'slug' => 'technical-seo',
                'title' => 'Technical SEO',
                'cat' => 'design-growth',
                'short' => 'Core Web Vitals optimization, structured schema markup, crawl architecture, and clean semantic HTML.',
                'problem' => 'Crawl traps, slow pages, missing canonical tags, and weak schema prevent strong products from being indexed properly.',
                'solution' => 'We audit and fix site speed, XML sitemaps, JSON-LD structured data, and internal linking architecture.',
                'tech' => ['JSON-LD Schema', 'Core Web Vitals', 'XML Sitemaps', 'Canonical Architecture'],
            ],
            [
                'slug' => 'brand-growth-strategy',
                'title' => 'Brand & Growth Strategy',
                'cat' => 'design-growth',
                'short' => 'Digital positioning, messaging architecture, and technology-led growth roadmaps for ambitious businesses.',
                'problem' => 'Disconnected branding and ad-hoc digital tools dilute trust with enterprise buyers.',
                'solution' => 'We align your digital identity, website experience, and customer acquisition funnel into one cohesive growth engine.',
                'tech' => ['Brand Positioning', 'Content Strategy', 'Conversion UX', 'Growth Roadmaps'],
            ],
        ];

        foreach ($servicesData as $idx => $s) {
            Service::updateOrCreate(
                ['slug' => $s['slug']],
                [
                    'category_id' => $cats[$s['cat']]->id,
                    'title' => $s['title'],
                    'eyebrow' => 'OUR SERVICES',
                    'short_description' => $s['short'],
                    'description' => $s['short'] . ' Engineered by Tech Googly for reliability, maintainability, and measurable business outcomes.',
                    'business_value' => $s['problem'],
                    'technical_approach' => $s['solution'],
                    'features' => [
                        'Tailored architecture aligned with your business workflows',
                        'Responsive desktop, tablet, and mobile user experience',
                        'Role-based access control and hardened security practices',
                        'Clean API & CMS integration with maintainable codebase',
                    ],
                    'benefits' => [
                        'Faster operational turnaround and reduced manual work',
                        '100% ownership of custom source code and IP',
                        'Scalable foundation ready for future integrations',
                    ],
                    'process' => [
                        ['title' => 'Discover & Scope', 'description' => 'Audit goals, workflows, and technical constraints.'],
                        ['title' => 'Architect & Design', 'description' => 'Define data models, UX wireframes, and milestones.'],
                        ['title' => 'Engineer & Test', 'description' => 'Iterative development with automated and manual QA.'],
                        ['title' => 'Launch & Scale', 'description' => 'Production deployment, monitoring, and ongoing support.'],
                    ],
                    'technologies' => $s['tech'],
                    'use_cases' => [
                        ['title' => 'Growing SMBs & Enterprises', 'description' => 'Modernizing legacy operations into unified digital systems.'],
                        ['title' => 'Customer-Facing Platforms', 'description' => 'Delivering fast, intuitive web and mobile experiences.'],
                    ],
                    'cta_title' => "Ready to build {$s['title']}?",
                    'cta_text' => 'Discuss Your Project',
                    'cta_url' => '/contact',
                    'seo_title' => "{$s['title']} Services | Tech Googly",
                    'seo_description' => $s['short'],
                    'status' => 'published',
                    'is_featured' => $idx < 8,
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // 2. ALL 8 SOLUTIONS PAGES (+ /ai Hub = 9 pages)
        $solutionsData = [
            [
                'slug' => 'ai-development-automation',
                'title' => 'AI Development & Automation',
                'short' => 'End-to-end enterprise AI integration combining custom LLMs, intelligent workflows, and operational automation.',
                'tech' => ['OpenAI / Gemini', 'Laravel', 'Python', 'Vector DB', 'Redis'],
            ],
            [
                'slug' => 'autonomous-ai-agents',
                'title' => 'Autonomous AI Agents',
                'short' => 'Supervised task agents capable of triaging enquiries, querying databases, and executing multi-step workflows.',
                'tech' => ['Function Calling', 'Python', 'Laravel Queues', 'Audit Logs'],
            ],
            [
                'slug' => 'rag-knowledge-systems',
                'title' => 'RAG & Knowledge Systems',
                'short' => 'Private enterprise knowledge search over internal PDFs, SOPs, and databases with citation-backed answers.',
                'tech' => ['Vector Embeddings', 'Hybrid Search', 'Document Chunking', 'RBAC'],
            ],
            [
                'slug' => 'ai-chatbots',
                'title' => 'AI Chatbots',
                'short' => 'Domain-grounded conversational assistants for customer support, lead qualification, and internal helpdesks.',
                'tech' => ['LLM Grounding', 'CRM Webhooks', 'Tailwind / Alpine', 'Laravel'],
            ],
            [
                'slug' => 'computer-vision-voice-ai',
                'title' => 'Computer Vision & Voice AI',
                'short' => 'Document OCR, visual inspection intelligence, speech-to-text transcription, and voice-enabled workflows.',
                'tech' => ['OCR Pipelines', 'Vision Models', 'Speech-to-Text', 'Python APIs'],
            ],
            [
                'slug' => 'business-automation',
                'title' => 'Business Automation',
                'short' => 'Eliminate repetitive manual processes across approvals, notifications, invoicing, and cross-system syncing.',
                'tech' => ['Laravel Queues', 'Webhooks', 'REST APIs', 'Scheduled Jobs'],
            ],
            [
                'slug' => 'erp-crm-systems',
                'title' => 'ERP & CRM Systems',
                'short' => 'Unified sales, customer management, inventory, procurement, and financial operations in one custom platform.',
                'tech' => ['Laravel', 'MySQL / PostgreSQL', 'RBAC', 'Reporting'],
            ],
            [
                'slug' => 'cloud-architecture',
                'title' => 'Cloud Architecture',
                'short' => 'Resilient cloud infrastructure, CI/CD pipelines, caching layers, and hardened security for mission-critical apps.',
                'tech' => ['AWS', 'Docker', 'Nginx', 'Redis', 'Automated Backups'],
            ],
        ];

        foreach ($solutionsData as $idx => $sol) {
            Solution::updateOrCreate(
                ['slug' => $sol['slug']],
                [
                    'title' => $sol['title'],
                    'short_description' => $sol['short'],
                    'description' => $sol['short'] . ' Built by Tech Googly with strict data security, clean system integrations, and scalable cloud architecture.',
                    'features' => [
                        'Enterprise-grade architecture with clear permission boundaries',
                        'Seamless integration with existing CRM, ERP, and web platforms',
                        'Observable logging, error handling, and performance monitoring',
                        'Modular design that scales as your team and data grow',
                    ],
                    'benefits' => [
                        'Reduce manual operational bottlenecks',
                        'Improve data accuracy and decision speed',
                        'Full control over infrastructure and data privacy',
                    ],
                    'use_cases' => [
                        'Automated customer & internal operations',
                        'Real-time executive reporting and workflow orchestration',
                    ],
                    'industries' => ['Healthcare & Lifesciences', 'Finance & FinTech', 'E-Commerce & Retail', 'Logistics & Transportation'],
                    'technologies' => $sol['tech'],
                    'cta_title' => "Ready to deploy {$sol['title']}?",
                    'cta_text' => 'Schedule Architecture Call',
                    'cta_url' => '/contact',
                    'status' => 'published',
                    'is_featured' => true,
                    'sort_order' => $idx + 1,
                    'seo_title' => "{$sol['title']} Solutions | Tech Googly",
                    'seo_description' => $sol['short'],
                ]
            );
        }

        // 3. ALL 12 APPROVED INDUSTRIES (Cleanly replacing older list)
        $industriesData = [
            [
                'slug' => 'healthcare-lifesciences',
                'title' => 'Healthcare & Lifesciences',
                'short' => 'Patient portals, clinic & hospital management systems, appointment workflows, and compliant digital health platforms.',
                'challenges' => ['Fragmented patient records across departments', 'Manual appointment scheduling and follow-up delays', 'Strict role-based access and patient data privacy requirements'],
                'solutions' => ['Unified clinic & patient portal with appointment automation', 'Digital prescription, lab report, and billing workflows', 'AI-assisted patient triage and knowledge retrieval'],
                'services' => ['Custom Software Engineering', 'Mobile App Development', 'AI Chatbots'],
                'tech' => ['Laravel', 'Flutter', 'MySQL', 'RBAC Encryption'],
            ],
            [
                'slug' => 'education-edtech',
                'title' => 'Education & EdTech',
                'short' => 'LMS platforms, institute management ERPs, online assessments, student portals, and interactive learning apps.',
                'challenges' => ['Disconnected admissions, fee collection, and attendance tracking', 'Low engagement on outdated web portals', 'Manual certificate and exam result workflows'],
                'solutions' => ['All-in-one school & coaching institute ERP', 'Interactive LMS with video courses, quizzes, and progress tracking', 'Automated fee reminders and parent communication portals'],
                'services' => ['Website Development', 'Mobile App Development', 'Business Management Software'],
                'tech' => ['Laravel', 'React / Next.js', 'Flutter', 'Cloud Storage'],
            ],
            [
                'slug' => 'ecommerce-retail',
                'title' => 'E-Commerce & Retail',
                'short' => 'High-converting online storefronts, multi-vendor marketplaces, POS billing, and omnichannel inventory platforms.',
                'challenges' => ['Out-of-sync stock across online store and retail counters', 'Slow mobile checkout hurting conversion rates', 'Manual order tracking and GST invoicing'],
                'solutions' => ['Fast custom e-commerce storefronts with automated checkout', 'Unified inventory & POS synchronization across branches', 'AI product search and customer support assistants'],
                'services' => ['Website Development', 'Inventory & POS Systems', 'Digital Marketing'],
                'tech' => ['Laravel', 'Tailwind CSS', 'Payment Gateways', 'Redis'],
            ],
            [
                'slug' => 'real-estate-construction',
                'title' => 'Real Estate & Construction',
                'short' => 'Property listing portals, broker & developer CRMs, site-visit scheduling, and project milestone tracking.',
                'challenges' => ['Lead leakage across portals, WhatsApp, and spreadsheets', 'Lack of real-time visibility into unit availability and payment schedules', 'Slow follow-ups with prospective buyers'],
                'solutions' => ['Custom Real Estate CRM with automated lead capture and follow-up', 'Interactive property showcase portals with map & filter search', 'Construction milestone and installment billing dashboards'],
                'services' => ['Website Development', 'CRM Development', 'Technical SEO'],
                'tech' => ['Laravel', 'Alpine.js', 'MySQL', 'Maps API'],
            ],
            [
                'slug' => 'finance-fintech',
                'title' => 'Finance & FinTech',
                'short' => 'Loan management workflows, wealth & portfolio portals, KYC document automation, and secure financial dashboards.',
                'challenges' => ['Manual KYC verification and document processing bottlenecks', 'Legacy reporting tools with slow reconciliation', 'High security and audit-trail expectations'],
                'solutions' => ['Automated loan & application processing portals', 'AI document extraction for KYC and financial statements', 'Role-secured executive analytics and ledger systems'],
                'services' => ['Finance & Accounting Systems', 'Custom Software Engineering', 'AI Development'],
                'tech' => ['Laravel', 'PostgreSQL', 'Document OCR', 'Audit Logging'],
            ],
            [
                'slug' => 'manufacturing-supply-chain',
                'title' => 'Manufacturing & Supply Chain',
                'short' => 'Production planning, raw material inventory, vendor procurement, quality checklists, and factory ERP software.',
                'challenges' => ['Blind spots between raw material stock and production batches', 'Paper-based quality inspection and dispatch logs', 'Delayed supplier coordination'],
                'solutions' => ['Custom Manufacturing ERP covering BOM, batches, and dispatch', 'Vendor portal with automated purchase orders and GRN tracking', 'Real-time production and stock alert dashboards'],
                'services' => ['ERP Development', 'Workflow Automation', 'API & Backend Development'],
                'tech' => ['Laravel', 'MySQL', 'Barcode / QR', 'REST APIs'],
            ],
            [
                'slug' => 'logistics-transportation',
                'title' => 'Logistics & Transportation',
                'short' => 'Fleet operations, consignment tracking, route & dispatch management, and automated proof-of-delivery apps.',
                'challenges' => ['Manual trip sheets and delayed consignment status updates', 'Fuel, maintenance, and driver settlement tracking errors', 'Lack of real-time customer shipment visibility'],
                'solutions' => ['End-to-end fleet & dispatch management platform', 'Driver mobile app for live status and digital POD capture', 'Automated client tracking links and invoicing'],
                'services' => ['Mobile App Development', 'Custom Software Engineering', 'Business Management Software'],
                'tech' => ['Laravel', 'Flutter', 'GPS / Maps', 'Redis Queues'],
            ],
            [
                'slug' => 'hospitality-tourism',
                'title' => 'Hospitality & Tourism',
                'short' => 'Hotel & tour booking engines, itinerary builders, channel management, and guest experience portals.',
                'challenges' => ['High commission dependency on third-party aggregators', 'Manual package customization and booking confirmations', 'Outdated mobile booking experiences'],
                'solutions' => ['Direct booking website with dynamic package & room availability', 'Custom tour CRM for enquiry-to-itinerary conversion', 'Automated booking vouchers and payment links'],
                'services' => ['Website Development', 'UI/UX Design', 'Digital Marketing'],
                'tech' => ['Laravel', 'Tailwind CSS', 'Payment Gateways', 'SEO Schema'],
            ],
            [
                'slug' => 'corporate-legal-services',
                'title' => 'Corporate & Legal Services',
                'short' => 'Client portals, case & matter management, document repositories, and AI-powered contract knowledge search.',
                'challenges' => ['Searching across thousands of legal drafts, notices, and client files', 'Manual billing for retainers and milestone deliverables', 'Disorganized client document exchange'],
                'solutions' => ['Private RAG knowledge base over firm precedents and SOPs', 'Secure client portal for document sharing and matter updates', 'Automated retainer invoicing and task deadlines'],
                'services' => ['RAG & Knowledge Systems', 'Business Management Software', 'Website Development'],
                'tech' => ['Laravel', 'Vector Search', 'RBAC Security', 'PDF Workflows'],
            ],
            [
                'slug' => 'media-entertainment',
                'title' => 'Media & Entertainment',
                'short' => 'High-traffic digital news portals, content publishing CMS, subscription paywalls, and mobile reader apps.',
                'challenges' => ['Traffic spikes slowing down article and video pages', 'Clunky editorial workflows for reporters and editors', 'Weak Core Web Vitals and Google News indexing'],
                'solutions' => ['High-concurrency editorial CMS with instant cache invalidation', 'SEO-first article schema, AMP/fast mobile rendering, and push alerts', 'Ad-slot management and subscriber analytics'],
                'services' => ['Website Development', 'Technical SEO', 'Mobile App Development'],
                'tech' => ['Laravel', 'Redis Cache', 'Cloudflare CDN', 'News Schema'],
            ],
            [
                'slug' => 'automotive-mobility',
                'title' => 'Automotive & Mobility',
                'short' => 'Dealership management, service booking portals, spare-parts inventory, and vehicle fleet maintenance platforms.',
                'challenges' => ['Disconnected showroom enquiries and service-center bookings', 'Manual spare-parts stock and warranty tracking', 'Low repeat service retention'],
                'solutions' => ['Dealership & service-bay scheduling software', 'Automated service reminder notifications and job cards', 'Spare-parts inventory and GST billing platform'],
                'services' => ['CRM Development', 'Inventory & POS Systems', 'Mobile App Development'],
                'tech' => ['Laravel', 'MySQL', 'Flutter', 'Automated Alerts'],
            ],
            [
                'slug' => 'wellness-lifestyle',
                'title' => 'Wellness & Lifestyle',
                'short' => 'Membership portals, studio & appointment booking apps, subscription plans, and personalized brand storefronts.',
                'challenges' => ['Manual membership renewals and class/session scheduling', 'High drop-off in mobile booking flows', 'Fragmented customer loyalty and D2C sales'],
                'solutions' => ['Unified booking, membership renewal, and payment portal', 'Branded mobile app for schedules, reminders, and progress', 'High-converting D2C storefront and retention automation'],
                'services' => ['Mobile App Development', 'UI/UX Design', 'E-Commerce & Retail'],
                'tech' => ['Laravel', 'Flutter', 'Stripe / Razorpay', 'Tailwind CSS'],
            ],
        ];

        $approvedIndustrySlugs = collect($industriesData)->pluck('slug')->toArray();
        Industry::whereNotIn('slug', $approvedIndustrySlugs)->delete();

        foreach ($industriesData as $idx => $ind) {
            Industry::updateOrCreate(
                ['slug' => $ind['slug']],
                [
                    'title' => $ind['title'],
                    'short_description' => $ind['short'],
                    'description' => $ind['short'] . ' Tech Googly partners with organizations in ' . $ind['title'] . ' to build dependable, scalable software and AI automation.',
                    'challenges' => $ind['challenges'],
                    'solutions' => $ind['solutions'],
                    'services' => $ind['services'],
                    'technologies' => $ind['tech'],
                    'cta_title' => 'Transform Your ' . $ind['title'] . ' Operations',
                    'cta_text' => 'Discuss Your Project',
                    'cta_url' => '/contact',
                    'status' => 'published',
                    'is_featured' => $idx < 8,
                    'sort_order' => $idx + 1,
                    'seo_title' => "{$ind['title']} Software & AI Solutions | Tech Googly",
                    'seo_description' => $ind['short'],
                ]
            );
        }

        // 4. UPDATE FOOTER NAVIGATION ITEMS (Company order: About Us -> Our Approach -> Team -> Careers -> Partners -> Our Clients -> Contact)
        $companyCol = NavigationItem::where('menu_location', 'footer')->whereNull('parent_id')->where('label', 'Company')->first();
        if ($companyCol) {
            $companyCol->children()->delete();
            $companyLinks = [
                ['label' => 'About Us',     'url' => '/company/about-us',     'sort' => 1],
                ['label' => 'Our Approach', 'url' => '/company/our-approach', 'sort' => 2],
                ['label' => 'Team',         'url' => '/company/team',         'sort' => 3],
                ['label' => 'Careers',      'url' => '/company/careers',      'sort' => 4],
                ['label' => 'Partners',     'url' => '/company/partners',     'sort' => 5],
                ['label' => 'Our Clients',  'url' => '/company/our-clients',  'sort' => 6],
                ['label' => 'Contact',      'url' => '/company/contact',      'sort' => 7],
            ];
            foreach ($companyLinks as $cl) {
                NavigationItem::create([
                    'menu_location' => 'footer',
                    'parent_id' => $companyCol->id,
                    'label' => $cl['label'],
                    'url' => $cl['url'],
                    'status' => 'published',
                    'sort_order' => $cl['sort'],
                ]);
            }
        }

        $workCol = NavigationItem::where('menu_location', 'footer')->whereNull('parent_id')->where('label', 'Explore')->first();
        if ($workCol) {
            $workCol->children()->delete();
            $exploreLinks = [
                ['label' => 'Case Studies',        'url' => '/work/case-studies',         'sort' => 1],
                ['label' => 'Portfolio',           'url' => '/work/portfolio',            'sort' => 2],
                ['label' => 'Insights & Journal',  'url' => '/insights/insights-journal', 'sort' => 3],
                ['label' => 'Pricing Models',      'url' => '/pricing/pricing-models',    'sort' => 4],
                ['label' => 'FAQs',                'url' => '/insights/faqs',             'sort' => 5],
                ['label' => "Let's Talk",          'url' => '/company/contact',           'sort' => 6],
            ];
            foreach ($exploreLinks as $el) {
                NavigationItem::create([
                    'menu_location' => 'footer',
                    'parent_id' => $workCol->id,
                    'label' => $el['label'],
                    'url' => $el['url'],
                    'status' => 'published',
                    'sort_order' => $el['sort'],
                ]);
            }
        }

        $indCol = NavigationItem::where('menu_location', 'footer')->whereNull('parent_id')->where('label', 'Industries')->first();
        if ($indCol) {
            $indCol->children()->delete();
            foreach (array_slice($industriesData, 0, 8) as $iIdx => $ind) {
                NavigationItem::create([
                    'menu_location' => 'footer',
                    'parent_id' => $indCol->id,
                    'label' => $ind['title'],
                    'url' => '/industries/' . $ind['slug'],
                    'status' => 'published',
                    'sort_order' => $iIdx + 1,
                ]);
            }
        }

        $solCol = NavigationItem::where('menu_location', 'footer')->whereNull('parent_id')->where('label', 'AI & Solutions')->first();
        if ($solCol) {
            $solCol->children()->delete();
            foreach ($solutionsData as $sIdx => $sol) {
                NavigationItem::create([
                    'menu_location' => 'footer',
                    'parent_id' => $solCol->id,
                    'label' => $sol['title'],
                    'url' => '/solutions/' . $sol['slug'],
                    'status' => 'published',
                    'sort_order' => $sIdx + 1,
                ]);
            }
        }

        $srvCol = NavigationItem::where('menu_location', 'footer')->whereNull('parent_id')->where('label', 'Services')->first();
        if ($srvCol) {
            $srvCol->children()->delete();
            $featuredFooterServices = [
                ['label' => 'Website Development',        'url' => '/services/website-development'],
                ['label' => 'Mobile App Development',     'url' => '/services/mobile-app-development'],
                ['label' => 'Custom Software Engineering','url' => '/services/custom-software-engineering'],
                ['label' => 'SaaS Platform Development',  'url' => '/services/saas-platform-development'],
                ['label' => 'UI/UX Design',               'url' => '/services/ui-ux-design'],
                ['label' => 'Digital Marketing',          'url' => '/services/digital-marketing'],
                ['label' => 'CRM Development',            'url' => '/services/crm-development'],
                ['label' => 'ERP Development',            'url' => '/services/erp-development'],
            ];
            foreach ($featuredFooterServices as $fsIdx => $fs) {
                NavigationItem::create([
                    'menu_location' => 'footer',
                    'parent_id' => $srvCol->id,
                    'label' => $fs['label'],
                    'url' => $fs['url'],
                    'status' => 'published',
                    'sort_order' => $fsIdx + 1,
                ]);
            }
        }
    }
}
