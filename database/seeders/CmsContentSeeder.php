<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\AiSolution;
use App\Models\Solution;
use App\Models\Industry;
use App\Models\PortfolioProject;
use App\Models\CaseStudy;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Testimonial;
use App\Models\FaqCategory;
use App\Models\Faq;
use App\Models\PricingPlan;
use App\Models\SiteSetting;
use App\Models\NavigationItem;
use App\Models\Page;

class CmsContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. SITE SETTINGS
        $settings = [
            ['group' => 'general', 'key' => 'site_name', 'value' => 'Tech Googly', 'type' => 'text', 'label' => 'Website Name'],
            ['group' => 'general', 'key' => 'tagline', 'value' => 'Digital & AI Enterprise Systems', 'type' => 'text', 'label' => 'Tagline'],
            ['group' => 'general', 'key' => 'hero_heading', 'value' => 'Architecting High-Scale Digital Products & Autonomous AI Agents', 'type' => 'text', 'label' => 'Homepage Hero Heading'],
            ['group' => 'contact', 'key' => 'contact_email', 'value' => 'info@techgoogly.com', 'type' => 'text', 'label' => 'Contact Email'],
            ['group' => 'contact', 'key' => 'contact_phone', 'value' => '+91 6295710238', 'type' => 'text', 'label' => 'Contact Phone'],
            ['group' => 'contact', 'key' => 'contact_whatsapp', 'value' => '+916295710238', 'type' => 'text', 'label' => 'WhatsApp Number'],
            ['group' => 'contact', 'key' => 'office_address', 'value' => '2 No. Park Street Road, Near Surendra Cinema Hall, Ranaghat - 741201, West Bengal, India', 'type' => 'text', 'label' => 'Office Address'],
            ['group' => 'social', 'key' => 'social_linkedin', 'value' => 'https://www.linkedin.com/company/techgoogly/', 'type' => 'text', 'label' => 'LinkedIn URL'],
            ['group' => 'social', 'key' => 'social_youtube', 'value' => 'https://www.youtube.com/@TechGooglyIndia', 'type' => 'text', 'label' => 'YouTube URL'],
            ['group' => 'social', 'key' => 'social_instagram', 'value' => 'https://www.instagram.com/tech.googly/', 'type' => 'text', 'label' => 'Instagram URL'],
            ['group' => 'social', 'key' => 'social_facebook', 'value' => 'https://www.facebook.com/techgoogly/', 'type' => 'text', 'label' => 'Facebook URL'],
            ['group' => 'social', 'key' => 'social_twitter', 'value' => 'https://x.com/techgooglyindia', 'type' => 'text', 'label' => 'X/Twitter URL'],
            ['group' => 'social', 'key' => 'google_play_url', 'value' => 'https://play.google.com/store/apps/dev?id=7955434625989911934', 'type' => 'text', 'label' => 'Google Play Developer URL'],
            ['group' => 'seo', 'key' => 'seo_default_title', 'value' => 'Tech Googly — Enterprise Digital & AI Engineering', 'type' => 'text', 'label' => 'Default SEO Title'],
            ['group' => 'seo', 'key' => 'seo_default_description', 'value' => 'Architecting high-scale digital platforms, autonomous AI agents, multi-tenant SaaS, and cloud enterprise software.', 'type' => 'textarea', 'label' => 'Default SEO Description'],
            ['group' => 'footer', 'key' => 'footer_about', 'value' => 'Tech Googly is a global digital engineering and AI consultancy delivering mission-critical web applications, cloud platforms, and autonomous AI capabilities.', 'type' => 'textarea', 'label' => 'Footer About Text'],
            ['group' => 'footer', 'key' => 'footer_copyright', 'value' => '© 2026 Tech Googly. All Rights Reserved. Enterprise Administration & Public Systems.', 'type' => 'text', 'label' => 'Footer Copyright'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 2. SERVICE CATEGORIES
        $categoriesData = [
            ['name' => 'Development', 'slug' => 'development', 'description' => 'Custom Web, Mobile & Software Engineering', 'icon' => 'code', 'sort_order' => 1],
            ['name' => 'AI & Automation', 'slug' => 'ai-automation', 'description' => 'Autonomous Agents & LLM Pipelines', 'icon' => 'sparkles', 'sort_order' => 2],
            ['name' => 'Business Systems', 'slug' => 'business-systems', 'description' => 'Enterprise CRM, ERP & SaaS Solutions', 'icon' => 'database', 'sort_order' => 3],
            ['name' => 'Design & Product', 'slug' => 'design-product', 'description' => 'UI/UX Design & Digital Strategy', 'icon' => 'palette', 'sort_order' => 4],
            ['name' => 'Digital Growth', 'slug' => 'digital-growth', 'description' => 'Technical SEO & Performance Marketing', 'icon' => 'trending-up', 'sort_order' => 5],
            ['name' => 'Cloud & Infra', 'slug' => 'cloud-infra', 'description' => 'DevOps, Microservices & Security', 'icon' => 'cloud', 'sort_order' => 6],
        ];

        $categoryModels = [];
        foreach ($categoriesData as $cat) {
            $categoryModels[$cat['slug']] = ServiceCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. SERVICES (10)
        $servicesData = [
            [
                'slug' => 'web-development',
                'category_id' => $categoryModels['development']->id,
                'title' => 'Website Development & Platforms',
                'short_description' => 'High-concurrency web platforms engineered with Laravel, Next.js, and Redis.',
                'description' => 'We engineer enterprise-grade web applications with modern decoupled architectures, robust REST/GraphQL APIs, and sub-second load performance.',
                'icon' => 'code',
                'service_type' => 'Web Engineering',
                'features' => ['Decoupled Architecture', 'Sub-second Response Times', 'Role-Based Access Control', 'Automated CI/CD Deployment'],
                'technologies' => ['Laravel 12', 'Vue.js', 'React', 'Tailwind CSS', 'Redis', 'MySQL'],
                'benefits' => ['Infinite Horizontal Scalability', 'Zero Downtime Deployments', 'Enterprise Security Compliance'],
                'process' => ['Requirement Gathering', 'Architecture Blueprint', 'Agile Sprints & TDD', 'Staging QA & Launch'],
                'cta_title' => 'Ready to build your next web platform?',
                'cta_text' => 'Consult our senior software architects today.',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'mobile-app-development',
                'category_id' => $categoryModels['development']->id,
                'title' => 'Mobile App Development',
                'short_description' => 'Cross-platform iOS and Android mobile solutions built with Flutter & React Native.',
                'description' => 'Native-performing mobile applications with offline-first local storage, real-time WebSocket sync, and biometrics authentication.',
                'icon' => 'smartphone',
                'service_type' => 'Mobile Engineering',
                'features' => ['iOS & Android Unified Codebase', 'Biometric Security Sync', 'Offline First Architecture'],
                'technologies' => ['Flutter', 'React Native', 'Swift', 'Kotlin', 'Firebase'],
                'benefits' => ['50% Faster Time to Market', 'Consistent Cross-Platform UX'],
                'process' => ['UX Prototype', 'API Integration', 'App Store / Play Store Release'],
                'cta_title' => 'Launch your mobile app idea',
                'cta_text' => 'Get a full technical proposal.',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'software-development',
                'category_id' => $categoryModels['development']->id,
                'title' => 'Custom Software Engineering',
                'short_description' => 'Bespoke enterprise software tailored to your complex operational workflows.',
                'description' => 'End-to-end custom software development addressing unique business requirements, legacy system modernization, and API integrations.',
                'icon' => 'cpu',
                'service_type' => 'Custom Software',
                'features' => ['Custom Workflow Engines', 'Legacy Data Migration', 'High Security Audit Standards'],
                'technologies' => ['PHP / Laravel', 'Node.js', 'Python', 'PostgreSQL'],
                'benefits' => ['100% Owned Intellectual Property', 'Tailored Operational Fit'],
                'process' => ['Business Analysis', 'Domain Modeling', 'Incremental Delivery'],
                'cta_title' => 'Streamline operational software',
                'cta_text' => 'Speak with an engineer.',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'saas-development',
                'category_id' => $categoryModels['business-systems']->id,
                'title' => 'SaaS & Cloud Solutions',
                'short_description' => 'Multi-tenant commercial SaaS products built for global subscription revenue.',
                'description' => 'Complete SaaS product engineering including automated tenant provisioning, Stripe billing webhooks, custom domain routing, and usage analytics.',
                'icon' => 'layers',
                'service_type' => 'SaaS Engineering',
                'features' => ['Multi-Tenant Data Isolation', 'Subscription & Usage Billing', 'Custom Domain Routing'],
                'technologies' => ['Laravel Cashier', 'Stripe API', 'Docker', 'AWS'],
                'benefits' => ['Recurring Monetization Ready', 'Automated Onboarding'],
                'process' => ['SaaS Architecture Design', 'Billing Integration', 'Launch & Scale'],
                'cta_title' => 'Build a commercial SaaS product',
                'cta_text' => 'Start your product roadmap.',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'ai-development',
                'category_id' => $categoryModels['ai-automation']->id,
                'title' => 'AI Development & Automation',
                'short_description' => 'Custom LLM integrations, RAG vector pipelines, and autonomous AI agents.',
                'description' => 'Leverage state-of-the-art LLMs, vector database retrieval, and function-calling agents to automate complex administrative and customer tasks.',
                'icon' => 'sparkles',
                'service_type' => 'Artificial Intelligence',
                'features' => ['Autonomous AI Agents', 'Vector RAG Search', 'Structured JSON Output'],
                'technologies' => ['Python', 'Google Gemini API', 'OpenAI', 'Pinecone', 'LangChain'],
                'benefits' => ['70% Reduced Processing Time', '24/7 Intelligent Automation'],
                'process' => ['AI Feasibility Audit', 'Pipeline Prototype', 'Production Agent Deployment'],
                'cta_title' => 'Empower your systems with AI',
                'cta_text' => 'Schedule an AI consultation.',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'slug' => 'ecommerce-development',
                'category_id' => $categoryModels['development']->id,
                'title' => 'E-commerce Platforms',
                'short_description' => 'Scalable omnichannel shopping platforms with automated payment checkout.',
                'description' => 'Custom commerce solutions equipped with dynamic cart management, multi-vendor inventory synchronization, and localized multi-currency pricing.',
                'icon' => 'shopping-cart',
                'service_type' => 'Digital Commerce',
                'features' => ['Multi-Vendor Synchronization', 'Instant Checkout Webhooks', 'Inventory Race-Condition Prevention'],
                'technologies' => ['Laravel', 'Vue.js', 'Stripe', 'PayPal', 'Redis'],
                'benefits' => ['Higher Conversion Rates', 'Seamless Mobile Shopping'],
                'process' => ['Store UX Design', 'Payment & Logistics Integration', 'Load Testing & Go-Live'],
                'cta_title' => 'Scale your e-commerce operations',
                'cta_text' => 'Explore commerce solutions.',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'slug' => 'crm-erp-solutions',
                'category_id' => $categoryModels['business-systems']->id,
                'title' => 'Enterprise CRM & ERP Systems',
                'short_description' => 'Integrated business management software unifying sales, inventory, and operations.',
                'description' => 'Custom CRM and ERP systems designed to streamline sales pipelines, automated invoicing, inventory tracking, and executive analytics.',
                'icon' => 'briefcase',
                'service_type' => 'Enterprise Systems',
                'features' => ['Pipeline Lead Tracking', 'Automated Financial Reporting', 'Custom Departmental Dashboards'],
                'technologies' => ['Laravel', 'PostgreSQL', 'Chart.js', 'Alpine.js'],
                'benefits' => ['Centralized Operations', 'Zero Data Silos'],
                'process' => ['Process Mapping', 'System Configuration', 'Staff Onboarding'],
                'cta_title' => 'Unify your business operations',
                'cta_text' => 'Request an ERP demo.',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => false,
                'sort_order' => 7,
            ],
            [
                'slug' => 'cloud-solutions',
                'category_id' => $categoryModels['cloud-infra']->id,
                'title' => 'Cloud Architecture & DevOps',
                'short_description' => 'AWS/DigitalOcean infrastructure setup, Docker containerization, and CI/CD pipelines.',
                'description' => 'Robust cloud hosting architectures engineered for high availability, auto-scaling, automated database backups, and zero-downtime deployments.',
                'icon' => 'cloud',
                'service_type' => 'Cloud Infrastructure',
                'features' => ['Infrastructure as Code', 'Automated Database Backups', 'Zero Downtime Deployment Pipelines'],
                'technologies' => ['AWS', 'Docker', 'Nginx', 'GitHub Actions', 'Cloudflare'],
                'benefits' => ['99.99% Guaranteed Uptime', 'Reduced Infrastructure Overheads'],
                'process' => ['Cloud Audit', 'Migration Strategy', 'Monitoring & Tuning'],
                'cta_title' => 'Optimize your cloud infrastructure',
                'cta_text' => 'Talk to a DevOps specialist.',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => false,
                'sort_order' => 8,
            ],
            [
                'slug' => 'ui-ux-design',
                'category_id' => $categoryModels['design-product']->id,
                'title' => 'UI/UX & Product Design',
                'short_description' => 'Human-centric user interface designs and interactive product prototypes.',
                'description' => 'Beautiful, accessible design systems crafted with high visual fidelity, user journey mapping, and conversion-focused micro-interactions.',
                'icon' => 'palette',
                'service_type' => 'Product Design',
                'features' => ['Design System Component Library', 'Interactive Figma Prototypes', 'WCAG Accessibility Compliance'],
                'technologies' => ['Figma', 'Tailwind CSS', 'Alpine.js', 'Framer Motion'],
                'benefits' => ['Delightful User Impressions', 'Higher User Engagement'],
                'process' => ['User Research', 'Wireframing', 'UI Design System', 'Developer Handoff'],
                'cta_title' => 'Elevate your product visual experience',
                'cta_text' => 'View design portfolios.',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => false,
                'sort_order' => 9,
            ],
            [
                'slug' => 'digital-marketing',
                'category_id' => $categoryModels['digital-growth']->id,
                'title' => 'Digital Marketing & Growth',
                'short_description' => 'Technical SEO optimization, speed enhancement, and data-driven customer acquisition.',
                'description' => 'Maximize web visibility and inbound prospect conversion through technical Core Web Vitals optimization, programmatic SEO, and analytics tracking.',
                'icon' => 'trending-up',
                'service_type' => 'Digital Growth',
                'features' => ['Core Web Vitals 95+ Score', 'Structured Schema Markup', 'Analytics Funnel Tracking'],
                'technologies' => ['Google Analytics 4', 'Search Console', 'Schema.org', 'Lighthouse'],
                'benefits' => ['Organic Search Dominance', 'Lower Customer Acquisition Cost'],
                'process' => ['SEO Audit', 'Speed Optimization', 'Content Marketing Setup'],
                'cta_title' => 'Drive organic client leads',
                'cta_text' => 'Get a free technical audit.',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => false,
                'sort_order' => 10,
            ],
        ];

        foreach ($servicesData as $serv) {
            Service::updateOrCreate(['slug' => $serv['slug']], $serv);
        }

        // 4. AI SOLUTIONS (8)
        $aiData = [
            [
                'slug' => 'ai-agents',
                'title' => 'Autonomous AI Task Agents',
                'short_description' => 'Intelligent multi-step task agents executing backend API actions dynamically.',
                'description' => 'Custom AI agents capable of reasoning, executing database queries, calling external webhooks, and interacting with team members autonomously.',
                'icon' => 'bot',
                'capabilities' => ['Multi-Step Reasoning', 'Tool & Function Calling', 'Background Execution'],
                'use_cases' => ['Customer Support Automation', 'Data Enrichment', 'Lead Qualification'],
                'technologies' => ['Python', 'Gemini API', 'LangChain', 'Laravel'],
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'rag-knowledge-systems',
                'title' => 'RAG & Vector Knowledge Systems',
                'short_description' => 'Turn your private enterprise documentation into instant AI semantic search.',
                'description' => 'Retrieval-Augmented Generation (RAG) architecture indexing PDF manuals, policy docs, and databases into high-dimensional vector embeddings.',
                'icon' => 'database',
                'capabilities' => ['Vector Embeddings', 'Semantic Similarity Search', 'Strict Hallucination Guards'],
                'use_cases' => ['Internal Knowledge Base', 'Policy Q&A Bot', 'Technical Documentation Search'],
                'technologies' => ['Pinecone', 'pgvector', 'OpenAI Embeddings', 'Laravel'],
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'ai-chatbots',
                'title' => 'Page-Aware AI Chatbots',
                'short_description' => 'Real-time client assistance bots embedded directly into web & mobile interfaces.',
                'description' => 'Stateful conversational bots that understand current user context, route inquiries to live reps, and record lead details instantly.',
                'icon' => 'message-square',
                'capabilities' => ['Page Context Awareness', 'Instant Lead Capture', 'Hand-off to Human Support'],
                'use_cases' => ['Website Visitor Assistant', 'Product Recommendation Bot'],
                'technologies' => ['WebSockets', 'Alpine.js', 'Gemini API', 'Laravel'],
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'workflow-automation',
                'title' => 'AI Workflow Automation',
                'short_description' => 'Automate repetitive data parsing and document processing with LLMs.',
                'description' => 'Connect disparate software systems using intelligent AI decision gates that replace manual spreadsheet data entry.',
                'icon' => 'zap',
                'capabilities' => ['PDF Data Extraction', 'JSON Schema Validation', 'Webhook Event Triggers'],
                'use_cases' => ['Invoice Processing', 'Contract Summarization', 'Email Routing'],
                'technologies' => ['Python', 'Gemini 1.5 Flash', 'Laravel Queues'],
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'computer-vision',
                'title' => 'Computer Vision & OCR',
                'short_description' => 'Image analysis, optical character recognition, and visual quality inspection.',
                'description' => 'High-accuracy OCR pipelines extracting structured metadata from scanned physical documents, receipts, and identity verification cards.',
                'icon' => 'eye',
                'status' => 'published',
                'sort_order' => 5,
            ],
            [
                'slug' => 'voice-ai',
                'title' => 'Voice AI & Speech Models',
                'short_description' => 'Natural voice synthesis and speech-to-text transcription APIs.',
                'description' => 'Sub-second voice transcription and realistic AI voice generation for automated phone dispatch and voice note processing.',
                'icon' => 'mic',
                'status' => 'published',
                'sort_order' => 6,
            ],
            [
                'slug' => 'predictive-analytics',
                'title' => 'Predictive Business Analytics',
                'short_description' => 'Machine learning models forecasting customer churn and demand trends.',
                'description' => 'Harness historical business data to predict inventory depletion, customer drop-off, and optimal pricing strategies.',
                'icon' => 'line-chart',
                'status' => 'published',
                'sort_order' => 7,
            ],
            [
                'slug' => 'document-intelligence',
                'title' => 'AI Document Intelligence',
                'short_description' => 'Automated scanning and extraction of complex medical and legal PDFs.',
                'description' => 'Transform multi-page unstructured PDF files into validated relational database records automatically.',
                'icon' => 'file-text',
                'status' => 'published',
                'sort_order' => 8,
            ],
        ];

        foreach ($aiData as $ai) {
            AiSolution::updateOrCreate(['slug' => $ai['slug']], $ai);
        }

        // 5. SOLUTIONS (8)
        $solutionsData = [
            ['slug' => 'business-automation', 'title' => 'Business Process Automation', 'short_description' => 'Eliminate manual administrative bottlenecks with custom software workflow engines.', 'icon' => 'cog', 'status' => 'published', 'sort_order' => 1],
            ['slug' => 'crm-solutions', 'title' => 'Enterprise CRM Platforms', 'short_description' => 'Custom sales pipeline tracking and automated lead nurturing portals.', 'icon' => 'users', 'status' => 'published', 'sort_order' => 2],
            ['slug' => 'erp-solutions', 'title' => 'Custom ERP Systems', 'short_description' => 'Centralized resource planning connecting inventory, HR, and financials.', 'icon' => 'box', 'status' => 'published', 'sort_order' => 3],
            ['slug' => 'digital-transformation', 'title' => 'Digital Transformation Architecture', 'short_description' => 'Modernizing legacy paper operations into cloud-native digital APIs.', 'icon' => 'refresh-cw', 'status' => 'published', 'sort_order' => 4],
            ['slug' => 'ecommerce-solutions', 'title' => 'Omnichannel Commerce Solutions', 'short_description' => 'Connecting physical store POS software with global web inventory.', 'icon' => 'shopping-bag', 'status' => 'published', 'sort_order' => 5],
            ['slug' => 'saas-business-platforms', 'title' => 'Commercial SaaS Platforms', 'short_description' => 'Turn internal software tools into scalable multi-tenant subscription products.', 'icon' => 'cloud-rain', 'status' => 'published', 'sort_order' => 6],
            ['slug' => 'workflow-automation', 'title' => 'Workflow & Task Queues', 'short_description' => 'Background job processing executing millions of asynchronous events reliably.', 'icon' => 'sliders', 'status' => 'published', 'sort_order' => 7],
            ['slug' => 'data-analytics', 'title' => 'Enterprise Data Analytics', 'short_description' => 'Real-time telemetry and executive business intelligence dashboards.', 'icon' => 'pie-chart', 'status' => 'published', 'sort_order' => 8],
        ];

        foreach ($solutionsData as $sol) {
            Solution::updateOrCreate(['slug' => $sol['slug']], $sol);
        }

        // 6. INDUSTRIES (8)
        $industriesData = [
            ['slug' => 'finance-fintech', 'title' => 'Finance & FinTech Solutions', 'short_description' => 'Wealth analytics, secure payments, and banking software compliance.', 'icon' => 'dollar-sign', 'status' => 'published', 'sort_order' => 1],
            ['slug' => 'ecommerce-retail', 'title' => 'E-commerce & Retail Technology', 'short_description' => 'High-conversion storefronts, multi-vendor marketplaces, and inventory sync.', 'icon' => 'shopping-cart', 'status' => 'published', 'sort_order' => 2],
            ['slug' => 'healthcare', 'title' => 'Healthcare & Life Sciences', 'short_description' => 'HIPAA-compliant portals, patient scheduling, and OCR medical record analysis.', 'icon' => 'heart', 'status' => 'published', 'sort_order' => 3],
            ['slug' => 'real-estate', 'title' => 'Real Estate & PropTech', 'short_description' => 'Property management portals, tenant portals, and digital lease execution.', 'icon' => 'home', 'status' => 'published', 'sort_order' => 4],
            ['slug' => 'education', 'title' => 'Education & EdTech Solutions', 'short_description' => 'Learning management systems (LMS), video streaming, and automated grading.', 'icon' => 'book-open', 'status' => 'published', 'sort_order' => 5],
            ['slug' => 'travel-hospitality', 'title' => 'Travel & Hospitality Tech', 'short_description' => 'Booking engines, hotel reservation portals, and dynamic pricing APIs.', 'icon' => 'globe', 'status' => 'published', 'sort_order' => 6],
            ['slug' => 'manufacturing', 'title' => 'Manufacturing & Industry 4.0', 'short_description' => 'IoT telemetry dashboards, factory inventory tracking, and supply chain software.', 'icon' => 'tool', 'status' => 'published', 'sort_order' => 7],
            ['slug' => 'logistics', 'title' => 'Logistics & Supply Chain', 'short_description' => 'Real-time fleet tracking, dispatch control panels, and mobile driver applications.', 'icon' => 'truck', 'status' => 'published', 'sort_order' => 8],
        ];

        foreach ($industriesData as $ind) {
            Industry::updateOrCreate(['slug' => $ind['slug']], $ind);
        }

        // 7. PORTFOLIO PROJECTS & CASE STUDIES
        $portfolioData = [
            [
                'slug' => 'fintech-wealth-analytics',
                'title' => 'FinTech Wealth Analytics Platform',
                'client_name' => 'Apex Wealth Global',
                'category' => 'Web & Platforms',
                'industry' => 'Finance & FinTech',
                'short_description' => 'High-concurrency wealth reporting platform concept engineered with Laravel 12 and React.',
                'description' => 'Delivering sub-second portfolio analytics across multi-currency assets with decoupled Redis caching.',
                'featured_image' => 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=1200&q=80',
                'technologies' => ['Laravel 12', 'React', 'Redis', 'MySQL', 'REST API'],
                'services' => ['Web Development', 'Custom Software Engineering'],
                'challenge' => 'Financial advisors required instantaneous portfolio valuation summaries across diverse multi-currency asset classes without experiencing database locks during peak market open hours.',
                'solution' => 'Decoupled architecture featuring Redis cache layers for price feeds, indexed MySQL database schemas, and background queue workers handling dynamic PDF statement rendering.',
                'results' => 'Achieved 99.99% uptime and sub-200ms page load times across 100,000+ daily active advisor sessions.',
                'project_url' => 'https://example.com/fintech',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'global-ecommerce-platform',
                'title' => 'Global E-commerce Commerce Platform',
                'client_name' => 'OmniRetail International',
                'category' => 'Web & Platforms',
                'industry' => 'E-commerce & Retail',
                'short_description' => 'Scalable digital commerce platform featuring dynamic cart checkout and multi-vendor inventory management.',
                'featured_image' => 'https://images.unsplash.com/photo-1556742049-0a67daf40954?auto=format&fit=crop&w=1200&q=80',
                'technologies' => ['Laravel', 'Vue.js', 'Tailwind', 'Stripe API'],
                'services' => ['E-commerce Platforms', 'UI/UX Design'],
                'challenge' => 'Unifying online storefront orders with physical retail point-of-sale inventory while preventing stock race conditions.',
                'solution' => 'Centralized REST API sync engine with atomic database transactions, inventory locking, and webhook event queues.',
                'results' => 'Handled 50,000+ simultaneous Black Friday orders with zero stock over-allocations.',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'ai-document-intelligence',
                'title' => 'AI Document Intelligence Platform',
                'client_name' => 'HealthData Systems',
                'category' => 'AI & Automation',
                'industry' => 'Healthcare & Life Sciences',
                'short_description' => 'OCR and LLM-powered document extraction prototype converting unstructured medical records into validated JSON schemas.',
                'featured_image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'technologies' => ['Python', 'OCR', 'Laravel', 'Gemini API', 'Pinecone'],
                'services' => ['AI Development & Automation'],
                'challenge' => 'Processing high volumes of multi-page PDF medical records and paper invoices containing variable formats.',
                'solution' => 'Integrated OCR pipeline with Google Gemini LLM reasoning models and Pinecone vector search.',
                'results' => 'Reduced document review duration from 45 minutes to under 12 seconds per file.',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'logistics-fleet-management',
                'title' => 'Logistics Fleet Management Portal',
                'client_name' => 'TransRoute Global',
                'category' => 'SaaS & Enterprise',
                'industry' => 'Logistics & Supply Chain',
                'short_description' => 'Realtime fleet telemetry and dispatch portal concept connecting mobile driver applications with central dispatch control.',
                'featured_image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
                'technologies' => ['Laravel', 'Flutter', 'PostgreSQL', 'WebSockets'],
                'services' => ['Mobile App Development', 'Custom Software Engineering'],
                'challenge' => 'Tracking hundreds of active transit vehicles in real time while maintaining low data consumption.',
                'solution' => 'WebSocket event broadcasting layer integrated with PostgreSQL spatial GIS indexing.',
                'results' => 'Cut fleet fuel overheads by 18% through automated optimal dispatch routing.',
                'status' => 'published',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'slug' => 'proptech-property-management',
                'title' => 'PropTech Property Management Platform',
                'client_name' => 'UrbanEstate Group',
                'category' => 'SaaS & Enterprise',
                'industry' => 'Real Estate & PropTech',
                'short_description' => 'Multi-tenant real estate management platform concept featuring digital lease execution and tenant maintenance tracking.',
                'featured_image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=80',
                'technologies' => ['Laravel', 'Vue.js', 'AWS S3', 'MySQL'],
                'services' => ['SaaS & Cloud Solutions'],
                'status' => 'published',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'slug' => 'enterprise-learning-platform',
                'title' => 'Enterprise Learning Management Platform',
                'client_name' => 'EduCorp Global',
                'category' => 'SaaS & Enterprise',
                'industry' => 'Education & EdTech Solutions',
                'short_description' => 'Scalable course delivery and student assessment platform featuring automated quiz grading pipelines and video streaming.',
                'featured_image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=80',
                'technologies' => ['Laravel', 'Next.js', 'Redis', 'Cloudflare'],
                'services' => ['Custom Software Engineering'],
                'status' => 'published',
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($portfolioData as $proj) {
            $portfolioModel = PortfolioProject::updateOrCreate(['slug' => $proj['slug']], $proj);

            // Create connected Case Study record
            CaseStudy::updateOrCreate(
                ['slug' => $proj['slug']],
                [
                    'portfolio_project_id' => $portfolioModel->id,
                    'title' => $proj['title'],
                    'client' => $proj['client_name'],
                    'industry' => $proj['industry'],
                    'service' => implode(', ', $proj['services'] ?? []),
                    'hero_image' => $proj['featured_image'],
                    'challenge' => $proj['challenge'] ?? $proj['short_description'] ?? 'Technical challenge summary.',
                    'solution' => $proj['solution'] ?? $proj['description'] ?? $proj['short_description'] ?? 'Engineering solution architecture.',
                    'approach' => 'Decoupled API & Modern Architecture',
                    'technology' => $proj['technologies'],
                    'results' => [$proj['results'] ?? 'Sub-second load times & 99.99% uptime.'],
                    'metrics' => [
                        ['label' => 'Performance Boost', 'value' => '120%'],
                        ['label' => 'Process Automation', 'value' => '65%'],
                        ['label' => 'Cost Reduction', 'value' => '40%'],
                    ],
                    'testimonial' => [
                        'quote' => 'Tech Googly delivered our enterprise software platform flawlessly within aggressive deadlines.',
                        'author' => $proj['client_name'] . ' Leadership',
                        'role' => 'Executive Director',
                    ],
                    'project_url' => $proj['project_url'] ?? null,
                    'status' => 'published',
                    'is_featured' => $proj['is_featured'],
                    'sort_order' => $proj['sort_order'],
                ]
            );
        }

        // 8. BLOG / INSIGHTS CATEGORIES & POSTS
        $blogCat = BlogCategory::updateOrCreate(['slug' => 'engineering'], ['name' => 'Software Engineering', 'description' => 'Architecture and TDD']);

        $blogPosts = [
            [
                'slug' => 'scalable-multitenant-saas-laravel',
                'category_id' => $blogCat->id,
                'title' => 'Scalable Multi-Tenant SaaS Architecture in Laravel 12',
                'excerpt' => 'Architecting robust multi-tenant databases, custom domain routing, and isolated tenant caching.',
                'content' => 'Building enterprise commercial SaaS applications requires rigorous multi-tenant data isolation. In this deep dive, we explore how Laravel handles dynamic tenant connections, Redis caching key prefixes, and Stripe subscription webhooks cleanly.',
                'featured_image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1200&q=80',
                'author' => 'Sumanta Das',
                'tags' => ['Laravel', 'SaaS', 'Architecture', 'Redis'],
                'reading_time' => '6 min read',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now(),
            ],
            [
                'slug' => 'autonomous-ai-agents-rag-vector',
                'category_id' => $blogCat->id,
                'title' => 'Building Autonomous AI Agents with RAG Vector Memory',
                'excerpt' => 'Connecting LLM function calling with Pinecone vector database retrieval for zero-hallucination agents.',
                'content' => 'Autonomous AI task agents rely on structured tool calling and vector retrieval. Learn how we engineer background queue workers that process unstructured company documents and execute database actions accurately.',
                'featured_image' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=1200&q=80',
                'author' => 'AI Engineering Team',
                'tags' => ['AI', 'Python', 'Gemini API', 'Vector DB'],
                'reading_time' => '8 min read',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(2),
            ],
        ];

        foreach ($blogPosts as $post) {
            BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
        }

        // 9. TESTIMONIALS (4)
        $testimonials = [
            [
                'client_name' => 'Marcus Vance',
                'designation' => 'Chief Technology Officer',
                'company' => 'Apex Wealth Global',
                'testimonial' => 'Tech Googly rebuilt our financial analytics platform from scratch. Their senior Laravel and AI engineers delivered sub-second response times across millions of data rows.',
                'rating' => 5,
                'project' => 'FinTech Wealth Analytics',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'client_name' => 'Elena Rostova',
                'designation' => 'VP of Digital Product',
                'company' => 'OmniRetail International',
                'testimonial' => 'The multi-vendor e-commerce sync engine built by Tech Googly handled our Black Friday traffic without a single glitch or stock over-allocation.',
                'rating' => 5,
                'project' => 'Global E-commerce',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'client_name' => 'Dr. Aris Thorne',
                'designation' => 'Director of Medical AI',
                'company' => 'HealthData Systems',
                'testimonial' => 'Their AI document intelligence pipeline reduced document processing duration from 45 minutes to under 12 seconds per file. Truly exceptional engineering.',
                'rating' => 5,
                'project' => 'AI Document Intelligence',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $test) {
            Testimonial::updateOrCreate(['client_name' => $test['client_name'], 'company' => $test['company']], $test);
        }

        // 10. FAQS & CATEGORIES
        $faqCat = FaqCategory::updateOrCreate(['slug' => 'general'], ['name' => 'General Enquiries', 'sort_order' => 1]);

        $faqs = [
            [
                'category_id' => $faqCat->id,
                'question' => 'What does Tech Googly do?',
                'answer' => 'Tech Googly is a custom software development and AI engineering company. We help startups, SMEs, and global enterprises design, build, and scale custom digital products, web and mobile applications, SaaS platforms, intelligent AI agents, CRM/ERP solutions, and cloud infrastructure.',
                'status' => 'published',
                'sort_order' => 1,
            ],
            [
                'category_id' => $faqCat->id,
                'question' => 'What is custom software development?',
                'answer' => 'Custom software development is the process of designing, building, and maintaining software applications tailored specifically to your business operations, workflows, and commercial goals. Unlike generic off-the-shelf software or rigid agency templates, custom software scales cleanly with your business.',
                'status' => 'published',
                'sort_order' => 2,
            ],
            [
                'category_id' => $faqCat->id,
                'question' => 'Can Tech Googly build AI-powered applications?',
                'answer' => 'Yes. Tech Googly embeds autonomous AI agents, Retrieval-Augmented Generation (RAG) vector search engines, document intelligence tools, and custom machine learning workflows into enterprise web, mobile, and backend database systems.',
                'status' => 'published',
                'sort_order' => 3,
            ],
            [
                'category_id' => $faqCat->id,
                'question' => 'Can you develop SaaS platforms?',
                'answer' => 'Yes. We engineer scalable multi-tenant SaaS platforms featuring automated subscription billing, role-based access control, tenant isolation, dynamic user onboarding, and high-availability cloud deployment.',
                'status' => 'published',
                'sort_order' => 4,
            ],
            [
                'category_id' => $faqCat->id,
                'question' => 'Can you integrate AI into existing software?',
                'answer' => 'Yes. We seamlessly connect AI reasoning, natural language processing, vector search, and automated agent tools to your existing database models, CRM/ERP platforms, and third-party APIs.',
                'status' => 'published',
                'sort_order' => 5,
            ],
            [
                'category_id' => $faqCat->id,
                'question' => 'Do you develop CRM and ERP systems?',
                'answer' => 'Yes. We build custom CRM and ERP software tailored to your company\'s exact sales pipelines, inventory workflows, customer portals, billing processes, and operational reporting requirements.',
                'status' => 'published',
                'sort_order' => 6,
            ],
            [
                'category_id' => $faqCat->id,
                'question' => 'Can you build web and mobile applications?',
                'answer' => 'Yes. We build high-performance web applications using modern stacks like Laravel, React, Next.js, and Tailwind CSS, as well as cross-platform iOS and Android mobile apps using Flutter and native SDKs.',
                'status' => 'published',
                'sort_order' => 7,
            ],
            [
                'category_id' => $faqCat->id,
                'question' => 'How does a software development project start?',
                'answer' => 'Every engagement begins with an initial Discovery & Technical Audit. We align on your business goals, user personas, data requirements, and architecture scope to define a clear product roadmap.',
                'status' => 'published',
                'sort_order' => 8,
            ],
            [
                'category_id' => $faqCat->id,
                'question' => 'How long does custom software development take?',
                'answer' => 'Project timelines depend on scope complexity. Minimum Viable Products (MVPs) or focused modules typically take 4 to 8 weeks, while full enterprise SaaS platforms or complex ERP systems take 12 to 24 weeks.',
                'status' => 'published',
                'sort_order' => 9,
            ],
            [
                'category_id' => $faqCat->id,
                'question' => 'Do you provide ongoing maintenance and support?',
                'answer' => 'Yes. We provide continuous maintenance, SLA support, security updates, server monitoring, and feature enhancements to ensure your digital products remain secure, fast, and up to date.',
                'status' => 'published',
                'sort_order' => 10,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq);
        }

        // 11. PRICING PLANS (3)
        $plans = [
            [
                'slug' => 'growth-tier',
                'name' => 'Growth Engineering Pod',
                'description' => 'Dedicated engineering squad for scaling SaaS startups & enterprise digital products.',
                'price' => '$4,950',
                'billing_period' => 'monthly',
                'currency' => 'USD',
                'features' => ['1 Senior Full-Stack Engineer', 'UI/UX Design Support', 'Daily Standups & Slack Channel', 'Agile Tiers & Code Audit', '100% IP Transfer'],
                'cta_text' => 'Deploy Growth Pod',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => false,
                'sort_order' => 1,
            ],
            [
                'slug' => 'scale-tier',
                'name' => 'Scale & AI Enterprise Pod',
                'description' => 'Complete multidisciplinary team delivering rapid product launches and AI autonomous pipelines.',
                'price' => '$9,800',
                'billing_period' => 'monthly',
                'currency' => 'USD',
                'features' => ['2 Senior Software Engineers', '1 AI Specialist Engineer', '1 Dedicated Product Manager', 'DevOps & AWS Cloud Setup', 'Priority 24/7 SLA Support'],
                'cta_text' => 'Deploy Scale Pod',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'custom-enterprise',
                'name' => 'Custom Enterprise System',
                'description' => 'Tailored software architecture for large-scale digital transformation initiatives.',
                'price' => 'Custom Quote',
                'billing_period' => 'project',
                'currency' => 'USD',
                'features' => ['Dedicated Multi-Disciplinary Team', 'Custom SLA & On-Premise Support', 'Security & SOC2 Audit Compliance', 'Legacy Database Migration'],
                'cta_text' => 'Consult Enterprise Architects',
                'cta_url' => '/contact',
                'status' => 'published',
                'is_featured' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            PricingPlan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }

        // ==========================================
        // SEED HEADER & FOOTER NAVIGATION ITEMS
        // ==========================================
        $navItems = [
            // Top-Level Header Navigation
            ['menu_location' => 'header', 'label' => 'Work', 'route_name' => 'work.index', 'url' => '/work', 'sort_order' => 1, 'status' => 'published'],
            ['menu_location' => 'header', 'label' => 'Services', 'route_name' => 'services.index', 'url' => '/services', 'sort_order' => 2, 'status' => 'published'],
            ['menu_location' => 'header', 'label' => 'AI Solutions', 'route_name' => 'ai.index', 'url' => '/ai', 'sort_order' => 3, 'status' => 'published'],
            ['menu_location' => 'header', 'label' => 'Solutions', 'route_name' => 'solutions.index', 'url' => '/solutions', 'sort_order' => 4, 'status' => 'published'],
            ['menu_location' => 'header', 'label' => 'Industries', 'route_name' => 'industries.index', 'url' => '/industries', 'sort_order' => 5, 'status' => 'published'],
            ['menu_location' => 'header', 'label' => 'Company', 'route_name' => 'company.index', 'url' => '/company', 'sort_order' => 6, 'status' => 'published'],
            ['menu_location' => 'header', 'label' => 'Insights', 'route_name' => 'insights.index', 'url' => '/insights', 'sort_order' => 7, 'status' => 'published'],
            ['menu_location' => 'header', 'label' => 'Pricing', 'route_name' => 'pricing.index', 'url' => '/pricing', 'sort_order' => 8, 'status' => 'published'],

            // Footer Column 1: Company
            ['menu_location' => 'footer_company', 'label' => 'About Us', 'route_name' => 'company.index', 'url' => '/company', 'sort_order' => 1, 'status' => 'published'],
            ['menu_location' => 'footer_company', 'label' => 'Our Approach', 'url' => '/company#approach', 'sort_order' => 2, 'status' => 'published'],
            ['menu_location' => 'footer_company', 'label' => 'Team', 'route_name' => 'company.index', 'url' => '/company', 'sort_order' => 3, 'status' => 'published'],
            ['menu_location' => 'footer_company', 'label' => 'Careers', 'url' => '/company#careers', 'sort_order' => 4, 'status' => 'published'],
            ['menu_location' => 'footer_company', 'label' => 'Partners', 'route_name' => 'company.index', 'url' => '/company', 'sort_order' => 5, 'status' => 'published'],
            ['menu_location' => 'footer_company', 'label' => 'Contact', 'route_name' => 'contact.index', 'url' => '/contact', 'sort_order' => 6, 'status' => 'published'],

            // Footer Column 2: Services
            ['menu_location' => 'footer_services', 'label' => 'Web Development', 'url' => '/services/web-development', 'sort_order' => 1, 'status' => 'published'],
            ['menu_location' => 'footer_services', 'label' => 'Mobile App Dev', 'url' => '/services/mobile-app-development', 'sort_order' => 2, 'status' => 'published'],
            ['menu_location' => 'footer_services', 'label' => 'Software Engineering', 'url' => '/services/software-development', 'sort_order' => 3, 'status' => 'published'],
            ['menu_location' => 'footer_services', 'label' => 'SaaS Platforms', 'url' => '/services/saas-development', 'sort_order' => 4, 'status' => 'published'],
            ['menu_location' => 'footer_services', 'label' => 'UI/UX Design', 'url' => '/services/ui-ux-design', 'sort_order' => 5, 'status' => 'published'],
            ['menu_location' => 'footer_services', 'label' => 'Digital Marketing', 'route_name' => 'services.index', 'url' => '/services', 'sort_order' => 6, 'status' => 'published'],
            ['menu_location' => 'footer_services', 'label' => 'Cloud & DevOps', 'url' => '/services/cloud-solutions', 'sort_order' => 7, 'status' => 'published'],
            ['menu_location' => 'footer_services', 'label' => 'Enterprise Security', 'route_name' => 'services.index', 'url' => '/services', 'sort_order' => 8, 'status' => 'published'],

            // Footer Column 3: AI & Solutions
            ['menu_location' => 'footer_ai', 'label' => 'AI Development', 'route_name' => 'ai.index', 'url' => '/ai', 'sort_order' => 1, 'status' => 'published'],
            ['menu_location' => 'footer_ai', 'label' => 'Autonomous AI Agents', 'url' => '/ai/ai-agents', 'sort_order' => 2, 'status' => 'published'],
            ['menu_location' => 'footer_ai', 'label' => 'RAG & Vector Systems', 'url' => '/ai/rag-knowledge-systems', 'sort_order' => 3, 'status' => 'published'],
            ['menu_location' => 'footer_ai', 'label' => 'AI Chatbots', 'route_name' => 'ai.index', 'url' => '/ai', 'sort_order' => 4, 'status' => 'published'],
            ['menu_location' => 'footer_ai', 'label' => 'Computer Vision', 'url' => '/ai/computer-vision', 'sort_order' => 5, 'status' => 'published'],
            ['menu_location' => 'footer_ai', 'label' => 'Voice AI', 'url' => '/ai/voice-ai', 'sort_order' => 6, 'status' => 'published'],
            ['menu_location' => 'footer_ai', 'label' => 'Business Automation', 'url' => '/solutions/business-automation', 'sort_order' => 7, 'status' => 'published'],
            ['menu_location' => 'footer_ai', 'label' => 'ERP & CRM Systems', 'url' => '/solutions/erp-crm-solutions', 'sort_order' => 8, 'status' => 'published'],

            // Footer Column 4: Industries
            ['menu_location' => 'footer_industries', 'label' => 'Finance & FinTech', 'url' => '/industries/finance-fintech', 'sort_order' => 1, 'status' => 'published'],
            ['menu_location' => 'footer_industries', 'label' => 'E-commerce', 'url' => '/industries/ecommerce-retail', 'sort_order' => 2, 'status' => 'published'],
            ['menu_location' => 'footer_industries', 'label' => 'Healthcare', 'url' => '/industries/healthcare', 'sort_order' => 3, 'status' => 'published'],
            ['menu_location' => 'footer_industries', 'label' => 'Real Estate', 'url' => '/industries/real-estate', 'sort_order' => 4, 'status' => 'published'],
            ['menu_location' => 'footer_industries', 'label' => 'Education', 'route_name' => 'industries.index', 'url' => '/industries', 'sort_order' => 5, 'status' => 'published'],
            ['menu_location' => 'footer_industries', 'label' => 'Travel', 'route_name' => 'industries.index', 'url' => '/industries', 'sort_order' => 6, 'status' => 'published'],
            ['menu_location' => 'footer_industries', 'label' => 'Manufacturing', 'route_name' => 'industries.index', 'url' => '/industries', 'sort_order' => 7, 'status' => 'published'],
            ['menu_location' => 'footer_industries', 'label' => 'Logistics', 'url' => '/industries/logistics', 'sort_order' => 8, 'status' => 'published'],

            // Footer Column 5: Explore
            ['menu_location' => 'footer_explore', 'label' => 'Work / Case Studies', 'route_name' => 'work.index', 'url' => '/work', 'sort_order' => 1, 'status' => 'published'],
            ['menu_location' => 'footer_explore', 'label' => 'Insights & Journal', 'route_name' => 'insights.index', 'url' => '/insights', 'sort_order' => 2, 'status' => 'published'],
            ['menu_location' => 'footer_explore', 'label' => 'Pricing Models', 'route_name' => 'pricing.index', 'url' => '/pricing', 'sort_order' => 3, 'status' => 'published'],
            ['menu_location' => 'footer_explore', 'label' => 'Technology Stack', 'url' => '/#stack', 'sort_order' => 4, 'status' => 'published'],
            ['menu_location' => 'footer_explore', 'label' => 'FAQ', 'url' => '/#faq', 'sort_order' => 5, 'status' => 'published'],
            ['menu_location' => 'footer_explore', 'label' => "Let's Talk", 'route_name' => 'contact.index', 'url' => '/contact', 'sort_order' => 6, 'status' => 'published'],

            // Footer Legal Bar Links
            ['menu_location' => 'footer_legal', 'label' => 'Privacy Policy', 'url' => '/pages/privacy-policy', 'sort_order' => 1, 'status' => 'published'],
            ['menu_location' => 'footer_legal', 'label' => 'Terms of Service', 'url' => '/pages/terms-of-service', 'sort_order' => 2, 'status' => 'published'],
            ['menu_location' => 'footer_legal', 'label' => 'Security Standards', 'url' => '/pages/security-standards', 'sort_order' => 3, 'status' => 'published'],
        ];

        foreach ($navItems as $item) {
            NavigationItem::updateOrCreate(
                [
                    'menu_location' => $item['menu_location'],
                    'label' => $item['label'],
                ],
                $item
            );
        }

        // ==========================================
        // SEED HEADER & FOOTER SITE SETTINGS
        // ==========================================
        $settings = [
            // Header Settings
            'header_logo_url' => '/',
            'header_cta_text' => "Let's Talk",
            'header_cta_url' => '/contact',
            'header_cta_enabled' => true,

            // Footer Settings
            'footer_tagline' => 'Digital Technology • AI • Business Solutions',
            'footer_about' => 'Tech Googly designs, engineers and scales digital products, intelligent AI systems, and custom business software for ambitious companies.',
            'footer_status_text' => 'AI Enterprise Systems Operational',
            'footer_cta_title' => 'Have a business problem worth solving?',
            'footer_cta_desc' => 'Let’s build the custom digital product, AI system, or business software that solves it.',
            'footer_cta_text' => 'Start a Project →',
            'footer_cta_url' => '/contact',
            'footer_cta_enabled' => true,
            'footer_copyright' => '© {year} Tech Googly. All Rights Reserved. • Digital Technology • AI • Business Solutions',

            // Social & Contact Settings
            'social_linkedin' => 'https://www.linkedin.com/company/techgoogly/',
            'social_twitter' => 'https://x.com/techgooglyindia',
            'social_facebook' => 'https://www.facebook.com/techgoogly/',
            'social_youtube' => 'https://www.youtube.com/@TechGooglyIndia',
            'social_instagram' => 'https://www.instagram.com/tech.googly/',
            'google_play_url' => 'https://play.google.com/store/apps/dev?id=7955434625989911934',
            'contact_email' => 'info@techgoogly.com',
            'contact_phone' => '+91 6295710238',
        ];

        foreach ($settings as $key => $val) {
            SiteSetting::set($key, $val);
        }
    }
}
