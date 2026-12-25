<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicePages19Seeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // DEVELOPMENT (4)
            'mobile-app-development' => [
                'eyebrow' => 'MOBILE APP DEVELOPMENT SERVICES',
                'hero_h1' => 'Mobile App Development Built for Speed, Reliability & Scale.',
                'highlight' => 'Mobile App Development',
                'hero_img' => 'uploads/cms/services/mobile-apps-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-landing.jpg',
                'short' => 'Tech Googly designs and engineers cross-platform iOS and Android mobile applications using Flutter and React Native—connected seamlessly to your backend APIs and business systems.',
                'seo_title' => 'Mobile App Development Company | iOS & Android Apps – Tech Googly',
                'seo_desc' => 'Tech Googly builds cross-platform Flutter and React Native mobile apps for iOS and Android with offline sync, push notifications, and secure API integration.',
                'kw' => 'Mobile App Development Company',
                'tech' => ['Flutter', 'React Native', 'Laravel', 'Node.js', 'MySQL', 'AWS', 'Docker', 'Git'],
                'types' => [
                    [
                        'eyebrow' => '01 • CROSS-PLATFORM APPS',
                        'title' => 'Cross-Platform Flutter & React Native Apps',
                        'desc' => 'Launch on both Google Play and the Apple App Store from a unified, high-performance codebase without doubling engineering overhead.',
                        'use_cases' => ['Consumer & D2C mobile apps', 'On-demand service booking apps', 'Customer loyalty & membership apps'],
                        'features' => ['60fps smooth animations', 'Push notifications & deep linking', 'Unified iOS & Android UI'],
                        'tech' => 'Flutter, Dart, React Native, REST APIs',
                        'img' => 'uploads/cms/services/mobile-apps-hero.jpg',
                    ],
                    [
                        'eyebrow' => '02 • ENTERPRISE & FIELD APPS',
                        'title' => 'Enterprise Workforce, Driver & Field Operations Apps',
                        'desc' => 'Equip sales reps, delivery drivers, and technicians with mobile tools featuring offline data sync, GPS check-ins, and instant CRM/ERP updates.',
                        'use_cases' => ['Logistics & POD driver apps', 'Field sales & order booking apps', 'Inspection & attendance apps'],
                        'features' => ['Offline-first local caching', 'QR/barcode scanning & camera upload', 'Role-based authentication'],
                        'tech' => 'Flutter, Laravel Sanctum, MySQL, Redis',
                        'img' => 'uploads/cms/services/web-dev/webdev-webapp.jpg',
                    ],
                    [
                        'eyebrow' => '03 • MOBILE COMMERCE APPS',
                        'title' => 'E-Commerce & Marketplace Mobile Applications',
                        'desc' => 'Deliver fast mobile shopping experiences with real-time catalogue sync, saved carts, payment gateway checkout, and live order tracking.',
                        'use_cases' => ['Retail & grocery mobile stores', 'B2B wholesale ordering apps', 'Multi-vendor marketplaces'],
                        'features' => ['Instant product search & filters', 'UPI, card & wallet checkout', 'Live order & delivery alerts'],
                        'tech' => 'Flutter, Laravel API, Payment Gateways',
                        'img' => 'uploads/cms/services/web-dev/webdev-ecommerce.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Do you build both Android and iOS mobile apps?', 'a' => 'Yes. We use Flutter and React Native to deliver native-grade Android and iOS applications from a single maintainable codebase.'],
                    ['q' => 'Can the mobile app connect to our existing website or ERP?', 'a' => 'Yes. We build secure REST APIs so your mobile app, web portal, and admin dashboard share real-time data.'],
                    ['q' => 'Do you assist with Google Play and Apple App Store publishing?', 'a' => 'Yes. Where included in scope, we prepare store builds, assets, and release submissions for both stores.'],
                    ['q' => 'How much does mobile app development cost?', 'a' => 'Cost depends on screen count, backend API complexity, offline sync, and third-party integrations. Request a custom quote for a scope-based estimate.'],
                ],
            ],

            'custom-software-engineering' => [
                'eyebrow' => 'CUSTOM SOFTWARE ENGINEERING',
                'hero_h1' => 'Custom Software Engineering Tailored to Your Exact Workflows.',
                'highlight' => 'Custom Software Engineering',
                'hero_img' => 'uploads/cms/services/custom-software-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-dynamic.jpg',
                'short' => 'Replace fragmented spreadsheets and rigid off-the-shelf tools with bespoke enterprise software engineered around your business rules, permissions, and reporting.',
                'seo_title' => 'Custom Software Engineering Company | Bespoke Systems – Tech Googly',
                'seo_desc' => 'Tech Googly engineers bespoke custom software, internal portals, and scalable enterprise platforms with 100% source code ownership.',
                'kw' => 'Custom Software Engineering',
                'tech' => ['Laravel', 'PHP', 'React', 'Next.js', 'MySQL', 'Redis', 'Docker', 'AWS'],
                'types' => [
                    [
                        'eyebrow' => '01 • INTERNAL OPERATIONS PLATFORMS',
                        'title' => 'Bespoke Operations & Workflow Management Software',
                        'desc' => 'Centralize approvals, task handoffs, client records, and departmental reporting inside one secure browser-based platform.',
                        'use_cases' => ['Multi-branch operations tracking', 'Approval & compliance workflows', 'Custom billing & reporting portals'],
                        'features' => ['Granular role-based access control', 'Immutable audit trails', 'Automated PDF & Excel exports'],
                        'tech' => 'Laravel 12, MySQL, Tailwind CSS, Redis',
                        'img' => 'uploads/cms/services/custom-software-hero.jpg',
                    ],
                    [
                        'eyebrow' => '02 • LEGACY MODERNIZATION',
                        'title' => 'Legacy Desktop & Spreadsheet Modernization',
                        'desc' => 'Migrate slow, error-prone Excel workbooks or aging desktop tools into fast, cloud-ready web applications accessible anywhere.',
                        'use_cases' => ['Excel-to-web migrations', 'Aging PHP/legacy system upgrades', 'Multi-user cloud consolidation'],
                        'features' => ['Structured data migration', 'Zero-per-seat licensing lock-in', 'Automated daily backups'],
                        'tech' => 'Laravel, PHP, MySQL, Docker',
                        'img' => 'uploads/cms/services/web-dev/webdev-redesign.jpg',
                    ],
                    [
                        'eyebrow' => '03 • CLIENT & PARTNER PORTALS',
                        'title' => 'Self-Service Client, Vendor & Partner Portals',
                        'desc' => 'Give customers and suppliers dedicated portals to track orders, download invoices, raise tickets, and manage documents.',
                        'use_cases' => ['B2B dealer & distributor portals', 'Client project & invoice portals', 'Vendor procurement dashboards'],
                        'features' => ['Secure portal authentication', 'Document & invoice downloads', 'Real-time status notifications'],
                        'tech' => 'Laravel, React, REST APIs, AWS',
                        'img' => 'uploads/cms/services/web-dev/webdev-webapp.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Do we own 100% of the custom software source code?', 'a' => 'Yes. Upon milestone completion and settlement, full custom source code and intellectual property belong to your organization.'],
                    ['q' => 'Can custom software integrate with our accounting or CRM tools?', 'a' => 'Yes. We design clean REST APIs and webhooks to exchange data with your existing tools.'],
                    ['q' => 'How do you handle security and user permissions?', 'a' => 'We implement role-based access control (RBAC), encrypted credentials, CSRF/XSS protection, and activity audit logs.'],
                ],
            ],

            'saas-platform-development' => [
                'eyebrow' => 'SAAS PLATFORM DEVELOPMENT',
                'hero_h1' => 'SaaS Platform Development Engineered for Multi-Tenant Scale.',
                'highlight' => 'SaaS Platform Development',
                'hero_img' => 'uploads/cms/services/web-dev/webdev-webapp.jpg',
                'intro_img' => 'uploads/cms/services/custom-software-hero.jpg',
                'short' => 'Launch commercial multi-tenant SaaS products with tenant isolation, subscription billing, usage metering, and clean onboarding flows.',
                'seo_title' => 'SaaS Platform Development Company | Multi-Tenant Apps – Tech Googly',
                'seo_desc' => 'Build scalable multi-tenant SaaS platforms with subscription billing, tenant isolation, role permissions, and API-first architecture.',
                'kw' => 'SaaS Platform Development',
                'tech' => ['Laravel', 'React', 'Next.js', 'Vue.js', 'MySQL', 'Redis', 'Docker', 'AWS'],
                'types' => [
                    [
                        'eyebrow' => '01 • MULTI-TENANT ARCHITECTURE',
                        'title' => 'Isolated Multi-Tenant SaaS Foundations',
                        'desc' => 'Ensure every customer organization operates in a clean, isolated workspace with custom roles, branding, and data boundaries.',
                        'use_cases' => ['B2B SaaS vertical tools', 'Agency white-label platforms', 'Team collaboration suites'],
                        'features' => ['Strict tenant data scoping', 'Custom subdomains & team invites', 'Per-tenant audit logging'],
                        'tech' => 'Laravel, MySQL, Redis, Tailwind CSS',
                        'img' => 'uploads/cms/services/web-dev/webdev-webapp.jpg',
                    ],
                    [
                        'eyebrow' => '02 • SUBSCRIPTIONS & METERING',
                        'title' => 'Subscription Billing, Plans & Usage Metering',
                        'desc' => 'Automate trial periods, tiered plan upgrades, GST/tax invoicing, and webhook-driven payment renewals.',
                        'use_cases' => ['Monthly/annual SaaS plans', 'Seat-based or usage-based billing', 'Self-serve plan upgrades'],
                        'features' => ['Razorpay / Stripe webhooks', 'Automated invoice PDFs', 'Feature-flag plan gating'],
                        'tech' => 'Laravel, Payment Gateways, Queues',
                        'img' => 'uploads/cms/services/custom-software-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Can you build an MVP SaaS first and scale it later?', 'a' => 'Yes. We structure modular codebases so you can launch core features fast and add modules without rewriting the foundation.'],
                    ['q' => 'Which payment gateways do you support for SaaS billing?', 'a' => 'We integrate Razorpay, Stripe, and other standard payment gateways depending on your target region.'],
                ],
            ],

            'api-backend-development' => [
                'eyebrow' => 'API & BACKEND DEVELOPMENT',
                'hero_h1' => 'API & Backend Development Built for Reliability & Security.',
                'highlight' => 'API & Backend Development',
                'hero_img' => 'uploads/cms/services/custom-software-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-dynamic.jpg',
                'short' => 'Power web portals, mobile apps, and third-party ERPs with versioned REST APIs, token authentication, webhooks, and resilient background queues.',
                'seo_title' => 'API & Backend Development Services | Scalable REST APIs – Tech Googly',
                'seo_desc' => 'Secure, documented REST API and backend engineering using Laravel, Node.js, MySQL, Redis, and Docker.',
                'kw' => 'API & Backend Development',
                'tech' => ['Laravel', 'PHP', 'Node.js', 'MySQL', 'Redis', 'Docker', 'AWS', 'Git'],
                'types' => [
                    [
                        'eyebrow' => '01 • VERSIONED REST APIS',
                        'title' => 'Mobile & Frontend Backend APIs',
                        'desc' => 'Clean, predictable JSON endpoints with token authentication, rate limiting, and structured error handling.',
                        'use_cases' => ['Flutter & React Native backends', 'Single-page React/Next.js apps', 'Partner developer APIs'],
                        'features' => ['Token & OAuth authentication', 'Rate limiting & request validation', 'OpenAPI/Swagger documentation'],
                        'tech' => 'Laravel Sanctum, Node.js, MySQL, Redis',
                        'img' => 'uploads/cms/services/custom-software-hero.jpg',
                    ],
                    [
                        'eyebrow' => '02 • WEBHOOKS & QUEUE PIPELINES',
                        'title' => 'Third-Party Integrations & Event Queues',
                        'desc' => 'Connect payment, shipping, WhatsApp, and ERP webhooks with idempotent retry queues so no business event is lost.',
                        'use_cases' => ['Payment & shipping sync', 'CRM lead webhooks', 'Scheduled data imports'],
                        'features' => ['Idempotent webhook handlers', 'Redis background job queues', 'Structured failure logging'],
                        'tech' => 'Laravel Queues, Redis, REST Webhooks',
                        'img' => 'uploads/cms/services/web-dev/webdev-dynamic.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Do you document the APIs for our frontend or mobile team?', 'a' => 'Yes. Every endpoint includes clear request/response schemas and authentication instructions.'],
                    ['q' => 'How do you prevent duplicate webhook processing?', 'a' => 'We use idempotency keys, signature verification, and database transactions.'],
                ],
            ],

            // AI & AUTOMATION (5)
            'ai-development' => [
                'eyebrow' => 'AI DEVELOPMENT SERVICES',
                'hero_h1' => 'Enterprise AI Development for Practical Business Impact.',
                'highlight' => 'Enterprise AI Development',
                'hero_img' => 'uploads/cms/services/ai-automation-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-webapp.jpg',
                'short' => 'Integrate custom LLMs, semantic search, intelligent document parsing, and workflow automation directly into your business software.',
                'seo_title' => 'AI Development Company | Custom Enterprise AI Solutions – Tech Googly',
                'seo_desc' => 'Tech Googly builds practical AI solutions including autonomous agents, RAG knowledge systems, AI chatbots, and workflow automation.',
                'kw' => 'AI Development Company',
                'tech' => ['Python', 'Laravel', 'Node.js', 'React', 'Redis', 'MySQL', 'Docker', 'AWS'],
                'types' => [
                    [
                        'eyebrow' => '01 • GROUNDED AI APPLICATIONS',
                        'title' => 'Custom LLM & Semantic Search Features',
                        'desc' => 'Embed AI summarization, classification, and natural-language search directly inside your CRM, ERP, or customer portal.',
                        'use_cases' => ['Automated ticket & enquiry triage', 'Internal knowledge assistants', 'Smart content & report drafting'],
                        'features' => ['Strict prompt & output guardrails', 'Citation-backed responses', 'Role-scoped data access'],
                        'tech' => 'Python, Laravel AI, Embeddings, Redis',
                        'img' => 'uploads/cms/services/ai-automation-hero.jpg',
                    ],
                    [
                        'eyebrow' => '02 • INTELLIGENT DOCUMENT PROCESSING',
                        'title' => 'AI Document & Invoice Extraction Pipelines',
                        'desc' => 'Convert PDFs, invoices, and scanned forms into structured database records with human review checkpoints.',
                        'use_cases' => ['KYC & onboarding extraction', 'Invoice & PO digitization', 'Contract clause indexing'],
                        'features' => ['Structured JSON extraction', 'Confidence flagging', 'Human-in-the-loop review'],
                        'tech' => 'Python, OCR, Laravel Queues, MySQL',
                        'img' => 'uploads/cms/services/custom-software-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'How do you keep our company data private when using AI?', 'a' => 'We enforce strict permission boundaries, avoid public model training on your private data, and log all AI queries.'],
                    ['q' => 'Can AI features be added to our existing Laravel or web app?', 'a' => 'Yes. We expose AI pipelines as clean internal APIs integrated into your existing software.'],
                ],
            ],

            'autonomous-ai-agents' => [
                'eyebrow' => 'AUTONOMOUS AI AGENTS',
                'hero_h1' => 'Autonomous AI Agents Built with Clear Guardrails & Auditability.',
                'highlight' => 'Autonomous AI Agents',
                'hero_img' => 'uploads/cms/services/ai-automation-hero.jpg',
                'intro_img' => 'uploads/cms/services/custom-software-hero.jpg',
                'short' => 'Deploy goal-driven AI agents that triage enquiries, query internal databases, draft responses, and coordinate multi-step tool calls safely.',
                'seo_title' => 'Autonomous AI Agents Development | Enterprise Workflows – Tech Googly',
                'seo_desc' => 'Build supervised autonomous AI agents with structured tool calling, human approvals, and full execution audit logs.',
                'kw' => 'Autonomous AI Agents',
                'tech' => ['Python', 'Laravel', 'Redis', 'MySQL', 'Docker', 'AWS', 'Git'],
                'types' => [
                    [
                        'eyebrow' => '01 • SUPERVISED TASK AGENTS',
                        'title' => 'Lead Qualification & Support Triage Agents',
                        'desc' => 'Automatically classify incoming enquiries, look up service/order context, and route high-priority leads to the right team.',
                        'use_cases' => ['24/7 enquiry qualification', 'Support ticket routing', 'Appointment & quote pre-screening'],
                        'features' => ['Deterministic tool-call schemas', 'Human approval gates', 'Complete action audit trail'],
                        'tech' => 'Python, Tool Calling, Laravel CRM',
                        'img' => 'uploads/cms/services/ai-automation-hero.jpg',
                    ],
                    [
                        'eyebrow' => '02 • MULTI-SYSTEM ORCHESTRATION',
                        'title' => 'Cross-App Operations Agents',
                        'desc' => 'Coordinate multi-step lookups across inventory, CRM, and reporting APIs while respecting user permissions.',
                        'use_cases' => ['Automated ops summaries', 'Vendor follow-up drafting', 'Data hygiene & validation'],
                        'features' => ['Permission-scoped API tools', 'Rate & budget limits', 'Fallback escalation'],
                        'tech' => 'Python, REST APIs, Redis Queues',
                        'img' => 'uploads/cms/services/web-dev/webdev-webapp.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Can an AI agent act without human approval?', 'a' => 'You control the autonomy level—read-only lookups can run automatically while sensitive actions require human confirmation.'],
                ],
            ],

            'rag-knowledge-systems' => [
                'eyebrow' => 'RAG & KNOWLEDGE SYSTEMS',
                'hero_h1' => 'RAG & Knowledge Systems for Verified Enterprise Search.',
                'highlight' => 'RAG & Knowledge Systems',
                'hero_img' => 'uploads/cms/services/ai-automation-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-dynamic.jpg',
                'short' => 'Turn internal PDFs, SOPs, product manuals, and policy documents into an instant, citation-backed private search assistant.',
                'seo_title' => 'RAG & Enterprise Knowledge Systems | Private AI Search – Tech Googly',
                'seo_desc' => 'Private Retrieval-Augmented Generation (RAG) knowledge bases with document chunking, hybrid search, and source citations.',
                'kw' => 'RAG & Knowledge Systems',
                'tech' => ['Python', 'Laravel', 'MySQL', 'Redis', 'Docker', 'AWS'],
                'types' => [
                    [
                        'eyebrow' => '01 • PRIVATE DOCUMENT SEARCH',
                        'title' => 'Citation-Backed Internal Knowledge Assistants',
                        'desc' => 'Employees ask natural questions and receive accurate answers citing the exact page and document from your private repository.',
                        'use_cases' => ['HR & SOP policy assistants', 'Technical & engineering manuals', 'Legal & compliance precedent search'],
                        'features' => ['Hybrid keyword + vector search', 'Source document citations', 'Department-level access control'],
                        'tech' => 'Python, Vector Embeddings, Laravel',
                        'img' => 'uploads/cms/services/ai-automation-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'How do RAG systems reduce AI hallucinations?', 'a' => 'Answers are strictly grounded in retrieved chunks from your verified documents, with source citations shown alongside the response.'],
                ],
            ],

            'ai-chatbots' => [
                'eyebrow' => 'AI CHATBOTS',
                'hero_h1' => 'AI Chatbots Grounded in Your Business Catalog & Workflows.',
                'highlight' => 'AI Chatbots',
                'hero_img' => 'uploads/cms/services/ai-automation-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-landing.jpg',
                'short' => 'Deploy context-aware website and support assistants that answer visitor questions accurately and capture qualified leads 24/7.',
                'seo_title' => 'AI Chatbot Development | Website & Support Bots – Tech Googly',
                'seo_desc' => 'Custom AI chatbots grounded in your verified services, FAQs, and CRM lead capture workflows.',
                'kw' => 'AI Chatbots',
                'tech' => ['Laravel', 'Python', 'React', 'Tailwind CSS', 'Redis', 'MySQL'],
                'types' => [
                    [
                        'eyebrow' => '01 • WEBSITE CONVERSION BOTS',
                        'title' => 'Page-Aware Sales & Enquiry Assistants',
                        'desc' => 'Guide website visitors to the right service, answer common questions, and capture structured project enquiries into your CRM.',
                        'use_cases' => ['24/7 website lead capture', 'Service & product Q&A', 'Instant quote pre-qualification'],
                        'features' => ['Grounded in your CMS pages', 'Seamless human handoff', 'Direct CRM lead creation'],
                        'tech' => 'Laravel, Alpine.js, RAG Grounding',
                        'img' => 'uploads/cms/services/ai-automation-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Will the chatbot make up fake prices or promises?', 'a' => 'No. We ground the bot strictly in your approved CMS data and configure fallback rules to route complex queries to your team.'],
                ],
            ],

            'workflow-automation' => [
                'eyebrow' => 'WORKFLOW AUTOMATION',
                'hero_h1' => 'Workflow Automation That Eliminates Manual Bottlenecks.',
                'highlight' => 'Workflow Automation',
                'hero_img' => 'uploads/cms/services/ai-automation-hero.jpg',
                'intro_img' => 'uploads/cms/services/business-systems-hero.jpg',
                'short' => 'Connect forms, CRM, billing, WhatsApp/email alerts, and document pipelines with event-driven automation.',
                'seo_title' => 'Business Workflow Automation Services | Tech Googly',
                'seo_desc' => 'Automate repetitive approvals, notifications, document parsing, and cross-system syncing with Tech Googly.',
                'kw' => 'Workflow Automation',
                'tech' => ['Laravel', 'Python', 'Node.js', 'Redis', 'MySQL', 'Docker'],
                'types' => [
                    [
                        'eyebrow' => '01 • EVENT-DRIVEN PIPELINES',
                        'title' => 'Automated Lead, Billing & Notification Flows',
                        'desc' => 'Trigger instant tasks, invoice generation, renewal reminders, and CRM updates whenever key business events occur.',
                        'use_cases' => ['Automated renewal & payment reminders', 'Lead assignment & follow-up alerts', 'Scheduled report generation'],
                        'features' => ['Reliable queue retries', 'Webhook & API connectors', 'Audit logs for every run'],
                        'tech' => 'Laravel Queues, Cron Jobs, REST APIs',
                        'img' => 'uploads/cms/services/business-systems-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Can you automate workflows across our existing tools?', 'a' => 'Yes. As long as a tool provides an API, webhook, or database/export interface, we can automate data handoffs.'],
                ],
            ],

            // BUSINESS SYSTEMS (5)
            'crm-development' => [
                'eyebrow' => 'CRM DEVELOPMENT SERVICES',
                'hero_h1' => 'Custom CRM Development Built Around Your Sales Pipeline.',
                'highlight' => 'CRM Development',
                'hero_img' => 'uploads/cms/services/business-systems-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-dynamic.jpg',
                'short' => 'Track leads, follow-ups, quotations, and customer lifecycles in a custom CRM tailored to your team—with zero per-user licensing fees.',
                'seo_title' => 'Custom CRM Development Company | Sales & Lead Systems – Tech Googly',
                'seo_desc' => 'Tech Googly builds custom CRM software with pipeline stages, automated lead routing, follow-up reminders, and role-based dashboards.',
                'kw' => 'CRM Development',
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS', 'Vue.js', 'Redis', 'Docker'],
                'types' => [
                    [
                        'eyebrow' => '01 • SALES PIPELINE & LEAD CRM',
                        'title' => 'Lead Capture, Pipeline & Follow-Up Management',
                        'desc' => 'Capture enquiries automatically from your website, assign them to reps, and track every call, quote, and status change.',
                        'use_cases' => ['Real estate & B2B sales teams', 'Education admissions tracking', 'Service & agency pipelines'],
                        'features' => ['Custom pipeline stages', 'Follow-up & renewal reminders', 'Website form auto-sync'],
                        'tech' => 'Laravel, MySQL, Alpine.js, Tailwind CSS',
                        'img' => 'uploads/cms/services/business-systems-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Why build a custom CRM instead of paying per seat?', 'a' => 'A custom CRM matches your exact sales stages, avoids per-user monthly fees as your team grows, and integrates directly with your website and billing.'],
                ],
            ],

            'erp-development' => [
                'eyebrow' => 'ERP DEVELOPMENT SERVICES',
                'hero_h1' => 'Custom ERP Development Unifying Operations, Stock & Finance.',
                'highlight' => 'ERP Development',
                'hero_img' => 'uploads/cms/services/business-systems-hero.jpg',
                'intro_img' => 'uploads/cms/services/custom-software-hero.jpg',
                'short' => 'Connect procurement, inventory, production, HR, and accounting inside one custom Enterprise Resource Planning platform.',
                'seo_title' => 'Custom ERP Development Company | Enterprise Software – Tech Googly',
                'seo_desc' => 'Modular custom ERP software for manufacturing, wholesale, multi-branch retail, and service enterprises.',
                'kw' => 'ERP Development',
                'tech' => ['Laravel', 'PHP', 'MySQL', 'React', 'Redis', 'Docker', 'AWS'],
                'types' => [
                    [
                        'eyebrow' => '01 • MODULAR ENTERPRISE ERP',
                        'title' => 'Centralized Procurement, Inventory & Operations ERP',
                        'desc' => 'Eliminate departmental silos with real-time stock levels, purchase orders, vendor ledgers, and executive KPIs.',
                        'use_cases' => ['Manufacturing & BOM tracking', 'Multi-warehouse distribution', 'Multi-branch service operations'],
                        'features' => ['Multi-branch permissions', 'Purchase & GRN workflows', 'Executive financial summaries'],
                        'tech' => 'Laravel, MySQL, RBAC, PDF Reporting',
                        'img' => 'uploads/cms/services/business-systems-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Can ERP modules be rolled out in phases?', 'a' => 'Yes. We typically start with core inventory/orders or CRM and add accounting, HR, or vendor portals in planned phases.'],
                ],
            ],

            'business-management-software' => [
                'eyebrow' => 'BUSINESS MANAGEMENT SOFTWARE',
                'hero_h1' => 'Business Management Software for Total Operational Clarity.',
                'highlight' => 'Business Management Software',
                'hero_img' => 'uploads/cms/services/business-systems-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-webapp.jpg',
                'short' => 'Unify client onboarding, projects, tasks, invoicing, and subscription renewals in one clean, browser-based workspace.',
                'seo_title' => 'Business Management Software Development | Tech Googly',
                'seo_desc' => 'Custom all-in-one business management portals for projects, clients, billing, and renewal tracking.',
                'kw' => 'Business Management Software',
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS', 'Vue.js', 'Redis'],
                'types' => [
                    [
                        'eyebrow' => '01 • ALL-IN-ONE WORKSPACE',
                        'title' => 'Client, Project, Billing & Renewal Portals',
                        'desc' => 'Keep project milestones, invoices, support requests, and annual renewal reminders organized in one place.',
                        'use_cases' => ['IT & consulting agencies', 'Property & facility managers', 'B2B service providers'],
                        'features' => ['Project & task accountability', 'Automated renewal alerts', 'Client document sharing'],
                        'tech' => 'Laravel, MySQL, Tailwind CSS',
                        'img' => 'uploads/cms/services/business-systems-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Can staff and clients have separate login views?', 'a' => 'Yes. Role-based access separates internal team tools from clean client-facing portals.'],
                ],
            ],

            'finance-accounting-systems' => [
                'eyebrow' => 'FINANCE & ACCOUNTING SYSTEMS',
                'hero_h1' => 'Finance & Accounting Systems Built for Accuracy & Auditability.',
                'highlight' => 'Finance & Accounting Systems',
                'hero_img' => 'uploads/cms/services/business-systems-hero.jpg',
                'intro_img' => 'uploads/cms/services/custom-software-hero.jpg',
                'short' => 'Automate GST-ready invoicing, payment reconciliation, expense approvals, and financial ledger reporting.',
                'seo_title' => 'Finance & Accounting Software Development | GST Billing – Tech Googly',
                'seo_desc' => 'Custom GST invoicing, ledger tracking, expense management, and payment reconciliation software built by Tech Googly.',
                'kw' => 'Finance & Accounting Systems',
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Redis', 'Docker', 'Git'],
                'types' => [
                    [
                        'eyebrow' => '01 • BILLING & LEDGER ENGINE',
                        'title' => 'GST Invoicing, Payments & Expense Approvals',
                        'desc' => 'Generate compliant tax invoices, track partial payments, and reconcile bank/gateway settlements accurately.',
                        'use_cases' => ['Automated recurring billing', 'Multi-branch expense control', 'Loan & installment ledgers'],
                        'features' => ['GST-ready PDF invoices', 'Immutable transaction logs', 'Payment gateway reconciliation'],
                        'tech' => 'Laravel, MySQL, Payment APIs',
                        'img' => 'uploads/cms/services/business-systems-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Does the system support GST tax breakdowns and PDF invoices?', 'a' => 'Yes. We configure CGST/SGST/IGST calculations and clean downloadable PDF tax invoices.'],
                ],
            ],

            'inventory-pos-systems' => [
                'eyebrow' => 'INVENTORY & POS SYSTEMS',
                'hero_h1' => 'Inventory & POS Systems for Multi-Store Retail & Wholesale.',
                'highlight' => 'Inventory & POS Systems',
                'hero_img' => 'uploads/cms/services/web-dev/webdev-ecommerce.jpg',
                'intro_img' => 'uploads/cms/services/business-systems-hero.jpg',
                'short' => 'Sync warehouse stock, barcode POS billing, supplier purchase orders, and online store inventory in real time.',
                'seo_title' => 'Inventory & POS Software Development | Multi-Store Billing – Tech Googly',
                'seo_desc' => 'Custom Point of Sale (POS), barcode billing, low-stock alerts, and multi-warehouse inventory management software.',
                'kw' => 'Inventory & POS Systems',
                'tech' => ['Laravel', 'PHP', 'MySQL', 'JavaScript', 'Tailwind CSS', 'Redis'],
                'types' => [
                    [
                        'eyebrow' => '01 • RETAIL & WAREHOUSE SYNC',
                        'title' => 'Barcode POS Billing & Real-Time Stock Control',
                        'desc' => 'Speed up counter checkout with barcode scanning and thermal receipt printing while keeping warehouse stock accurate.',
                        'use_cases' => ['Retail chains & supermarkets', 'Wholesale distributors', 'Omnichannel online + offline stores'],
                        'features' => ['Barcode & thermal invoice print', 'Low-stock & expiry alerts', 'Inter-branch stock transfers'],
                        'tech' => 'Laravel, PWA POS, MySQL, Redis',
                        'img' => 'uploads/cms/services/web-dev/webdev-ecommerce.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Can the POS sync stock with an online e-commerce store?', 'a' => 'Yes. Both your retail counters and online storefront can share a single real-time inventory database.'],
                ],
            ],

            // DESIGN & GROWTH (5)
            'ui-ux-design' => [
                'eyebrow' => 'UI/UX DESIGN SERVICES',
                'hero_h1' => 'UI/UX Design Crafted for Clarity, Trust & Conversion.',
                'highlight' => 'UI/UX Design',
                'hero_img' => 'uploads/cms/services/design-growth-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-landing.jpg',
                'short' => 'Design intuitive web interfaces, SaaS dashboards, and mobile experiences validated around real user journeys.',
                'seo_title' => 'UI/UX Design Services | Web & Mobile Product Interfaces – Tech Googly',
                'seo_desc' => 'Human-centered UI/UX design, wireframing, design systems, and interactive Figma prototypes by Tech Googly.',
                'kw' => 'UI/UX Design',
                'tech' => ['React', 'Next.js', 'Tailwind CSS', 'HTML5', 'CSS3', 'JavaScript'],
                'types' => [
                    [
                        'eyebrow' => '01 • INTERFACE & DESIGN SYSTEMS',
                        'title' => 'Web, Mobile & SaaS UI Design Systems',
                        'desc' => 'Consistent typography, accessible contrast, and reusable component libraries that make products effortless to use.',
                        'use_cases' => ['Corporate website redesigns', 'Complex SaaS & ERP dashboards', 'Consumer mobile app interfaces'],
                        'features' => ['Interactive Figma prototypes', 'Reusable UI component tokens', 'Developer-ready Tailwind specs'],
                        'tech' => 'Figma, Tailwind CSS, Accessibility',
                        'img' => 'uploads/cms/services/design-growth-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Do we get interactive prototypes before development starts?', 'a' => 'Yes. We share clickable wireframes and high-fidelity UI screens so you can review flows before coding begins.'],
                ],
            ],

            'product-design' => [
                'eyebrow' => 'PRODUCT DESIGN SERVICES',
                'hero_h1' => 'Product Design Turning Complex Ideas into Intuitive Software.',
                'highlight' => 'Product Design',
                'hero_img' => 'uploads/cms/services/design-growth-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-webapp.jpg',
                'short' => 'From user discovery and information architecture to polished product UX, we help founders design software users adopt quickly.',
                'seo_title' => 'Digital Product Design Services | UX Strategy – Tech Googly',
                'seo_desc' => 'End-to-end digital product design, user flow mapping, UX audits, and clickable prototypes.',
                'kw' => 'Product Design',
                'tech' => ['React', 'Next.js', 'Tailwind CSS', 'Flutter', 'Laravel'],
                'types' => [
                    [
                        'eyebrow' => '01 • PRODUCT UX ARCHITECTURE',
                        'title' => 'User Flow Mapping, Wireframing & UX Audits',
                        'desc' => 'Identify friction in onboarding, checkout, or multi-step dashboards and redesign flows for clarity.',
                        'use_cases' => ['New SaaS MVP product scoping', 'Existing app UX usability audits', 'Multi-platform web + mobile parity'],
                        'features' => ['User journey mapping', 'Edge-case & empty-state UI', 'Engineering handoff specs'],
                        'tech' => 'Figma, UX Architecture, Design Tokens',
                        'img' => 'uploads/cms/services/design-growth-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Can you audit and improve our existing software UX?', 'a' => 'Yes. We review live user flows, identify drop-off points, and deliver prioritized UI/UX improvements.'],
                ],
            ],

            'digital-marketing' => [
                'eyebrow' => 'DIGITAL MARKETING SERVICES',
                'hero_h1' => 'Digital Marketing Built Around Measurable Lead Generation.',
                'highlight' => 'Digital Marketing',
                'hero_img' => 'uploads/cms/services/design-growth-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-landing.jpg',
                'short' => 'Pair targeted search and social campaigns with conversion-focused landing pages and clear analytics attribution.',
                'seo_title' => 'Digital Marketing Services | Performance & Lead Growth – Tech Googly',
                'seo_desc' => 'Data-driven digital marketing, conversion landing pages, and lead attribution for growing businesses.',
                'kw' => 'Digital Marketing',
                'tech' => ['Next.js', 'Laravel', 'Tailwind CSS', 'WordPress'],
                'types' => [
                    [
                        'eyebrow' => '01 • ACQUISITION & FUNNELS',
                        'title' => 'Performance Campaigns & Conversion Landing Pages',
                        'desc' => 'Align ad messaging with fast, focused landing pages and CRM lead tracking so every campaign is measurable.',
                        'use_cases' => ['B2B lead generation funnels', 'Local & regional service campaigns', 'Product launch promotions'],
                        'features' => ['Conversion tracking setup', 'Dedicated campaign landing pages', 'Clear lead reporting'],
                        'tech' => 'Analytics, Landing Pages, CRM Attribution',
                        'img' => 'uploads/cms/services/web-dev/webdev-landing.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Do you also build the landing pages for campaigns?', 'a' => 'Yes. We design, develop, and connect campaign landing pages directly to your enquiry and analytics tools.'],
                ],
            ],

            'technical-seo' => [
                'eyebrow' => 'TECHNICAL SEO SERVICES',
                'hero_h1' => 'Technical SEO Built Into Your Codebase & Site Architecture.',
                'highlight' => 'Technical SEO',
                'hero_img' => 'uploads/cms/services/design-growth-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-static.jpg',
                'short' => 'Improve crawlability, Core Web Vitals, structured JSON-LD schema, canonical URLs, and semantic HTML across your website.',
                'seo_title' => 'Technical SEO Services | Speed, Schema & Crawlability – Tech Googly',
                'seo_desc' => 'Technical SEO audits, Core Web Vitals optimization, XML sitemaps, canonical tags, and JSON-LD structured data.',
                'kw' => 'Technical SEO',
                'tech' => ['Laravel', 'Next.js', 'HTML5', 'CSS3', 'JavaScript', 'WordPress'],
                'types' => [
                    [
                        'eyebrow' => '01 • CRAWL, SPEED & SCHEMA',
                        'title' => 'Core Web Vitals, Canonical Architecture & JSON-LD',
                        'desc' => 'Eliminate duplicate-URL issues, broken redirects, and slow render-blocking scripts while structuring rich schema markup.',
                        'use_cases' => ['Post-migration SEO preservation', 'Multi-page corporate & e-commerce sites', 'Slow website speed remediation'],
                        'features' => ['XML sitemaps & robots.txt', 'Organization, Service & FAQ schema', 'Semantic H1-H3 & alt audits'],
                        'tech' => 'JSON-LD Schema, Core Web Vitals, Canonical Tags',
                        'img' => 'uploads/cms/services/design-growth-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Do you guarantee #1 search rankings?', 'a' => 'No ethical engineering team guarantees specific rankings. We fix technical crawlability, speed, structure, and schema foundations so search engines can index your content properly.'],
                ],
            ],

            'brand-growth-strategy' => [
                'eyebrow' => 'BRAND & GROWTH STRATEGY',
                'hero_h1' => 'Brand & Growth Strategy Aligning Technology with Market Trust.',
                'highlight' => 'Brand & Growth Strategy',
                'hero_img' => 'uploads/cms/services/design-growth-hero.jpg',
                'intro_img' => 'uploads/cms/services/web-dev/webdev-hero.jpg',
                'short' => 'Unify your digital brand positioning, website messaging, service architecture, and customer acquisition roadmap.',
                'seo_title' => 'Brand & Digital Growth Strategy | Tech Googly',
                'seo_desc' => 'Align brand identity, corporate web presence, and digital acquisition into a cohesive growth strategy.',
                'kw' => 'Brand & Growth Strategy',
                'tech' => ['Laravel', 'Next.js', 'Tailwind CSS', 'WordPress'],
                'types' => [
                    [
                        'eyebrow' => '01 • DIGITAL POSITIONING',
                        'title' => 'Messaging Architecture & Digital Transformation Roadmaps',
                        'desc' => 'Help growing businesses present clear value propositions, structured service catalogs, and trustworthy customer journeys.',
                        'use_cases' => ['Rebranding & corporate launches', 'Service catalog restructuring', 'Multi-channel digital roadmaps'],
                        'features' => ['Value proposition clarity', 'Conversion journey mapping', 'Phased technology roadmap'],
                        'tech' => 'Brand Strategy, Web UX, Analytics',
                        'img' => 'uploads/cms/services/design-growth-hero.jpg',
                    ],
                ],
                'faqs' => [
                    ['q' => 'Who is Brand & Growth Strategy best suited for?', 'a' => 'Growing businesses launching new digital products or refreshing an outdated corporate presence before scaling marketing.'],
                ],
            ],
        ];

        foreach ($services as $slug => $cfg) {
            $srv = Service::where('slug', $slug)->first();
            if (!$srv) {
                continue;
            }

            $srv->update([
                'eyebrow' => $cfg['eyebrow'],
                'heading_highlight' => $cfg['highlight'],
                'short_description' => $cfg['short'],
                'featured_image' => $cfg['hero_img'],
                'intro_image' => $cfg['intro_img'],
                'og_image' => $cfg['hero_img'],
                'image_alt' => "{$srv->title} services engineered by Tech Googly",
                'technologies' => $cfg['tech'],
                'service_types' => $cfg['types'],
                'faqs' => $cfg['faqs'],
                'seo_title' => $cfg['seo_title'],
                'seo_description' => $cfg['seo_desc'],
                'focus_keyword' => $cfg['kw'],
                'og_title' => $cfg['seo_title'],
                'og_description' => $cfg['seo_desc'],
            ]);
        }
    }
}
