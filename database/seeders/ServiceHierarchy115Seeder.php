<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceHierarchy115Seeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'mobile-app-development' => [
                'eyebrow' => 'MOBILE APP DEVELOPMENT',
                'hero_img' => 'uploads/cms/services/mobile-apps-hero.jpg',
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Tech Googly builds reliable Android, iOS, native, hybrid, PWA, and enterprise mobility applications engineered for speed, usability, and backend integration.',
                'seo_title' => 'Mobile App Development Company | Android, iOS & Enterprise Apps – Tech Googly',
                'seo_desc' => 'Custom Android, iOS, Native, Hybrid, PWA, AR/VR, and Enterprise Mobility app development services by Tech Googly.',
                'tech' => ['Flutter', 'React Native', 'Laravel', 'Node.js', 'MySQL', 'AWS', 'Docker', 'Git'],
                'sub_imgs' => [
                    'uploads/cms/services/sub/mobile-app-development/mob-enterprise-mobility.jpg',
                    'uploads/cms/services/sub/mobile-app-development/mob-android-dev.jpg',
                    'uploads/cms/services/sub/mobile-app-development/mob-ios-dev.jpg',
                    'uploads/cms/services/sub/mobile-app-development/mob-native-dev.jpg',
                    'uploads/cms/services/sub/mobile-app-development/mob-hybrid-dev.jpg',
                    'uploads/cms/services/sub/mobile-app-development/mob-pwa-dev.jpg',
                    'uploads/cms/services/sub/mobile-app-development/mob-ar-vr-dev.jpg',
                ],
                'subs' => [
                    ['Enterprise Mobility', 'Equip field staff, managers, and branch teams with secure mobile apps synced directly to your ERP and CRM.', 'Disconnected field teams relying on phone calls and paper forms.', ['Offline-first data sync', 'Role-based SSO & encryption', 'GPS check-ins & approvals'], ['Field sales & service teams', 'Logistics & warehouse staff'], 'Flutter, Laravel Sanctum, MySQL'],
                    ['Android App Development', 'High-performance Android apps engineered for wide device compatibility, Material UI ergonomics, and Google Play readiness.', 'Fragmented Android screen sizes and slow legacy builds.', ['Material 3 responsive UI', 'Background sync & push alerts', 'Play Store release pipelines'], ['Consumer & B2C apps', 'Retail & delivery apps'], 'Kotlin / Flutter, REST APIs'],
                    ['iOS App Development', 'Polished iPhone and iPad applications built around Apple Human Interface Guidelines, smooth animations, and App Store compliance.', 'Inconsistent mobile UX lowering iOS customer retention.', ['Swift / Flutter iOS builds', 'FaceID & keychain security', 'App Store Connect readiness'], ['Premium consumer apps', 'Executive & healthcare portals'], 'Swift / Flutter, APNs'],
                    ['Native App Development', 'Dedicated platform-specific engineering when your application demands deep hardware, camera, Bluetooth, or low-level OS access.', 'Hardware-intensive workflows limited by web wrappers.', ['Direct hardware & sensor APIs', 'Maximum frame-rate rendering', 'Platform-native accessibility'], ['POS & scanner hardware apps', 'Media & real-time apps'], 'Kotlin, Swift, Native SDKs'],
                    ['Hybrid App Development', 'Cost-effective cross-platform Flutter and React Native apps delivering iOS and Android releases from one shared codebase.', 'Maintaining two separate mobile teams doubles time and budget.', ['Single codebase iOS & Android', 'Reusable UI component library', 'Fast OTA & store updates'], ['Startups & growing SMBs', 'E-commerce & booking apps'], 'Flutter, React Native, Dart'],
                    ['Progressive Web App (PWA) Development', 'App-like browser experiences with home-screen installability, offline caching, and zero app-store friction.', 'Users reluctant to download heavy apps for quick interactions.', ['Service-worker offline cache', 'Instant URL sharing', 'Cross-device browser parity'], ['Catalogues & ordering portals', 'Event & service micro-apps'], 'PWA, JavaScript, Tailwind CSS'],
                    ['AR/VR Application Development', 'Interactive augmented and virtual reality experiences for product visualization, real estate walkthroughs, and training.', 'Static 2D photos failing to convey spatial products.', ['3D product & room previews', 'Interactive training simulations', 'Mobile ARKit / ARCore support'], ['Real estate & interior retail', 'Industrial training'], 'ARCore, ARKit, WebXR'],
                ],
            ],

            'custom-software-engineering' => [
                'eyebrow' => 'CUSTOM SOFTWARE DEVELOPMENT',
                'hero_img' => 'uploads/cms/services/custom-software-hero.jpg',
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Bespoke enterprise software engineering, legacy system modernization, desktop & cloud-native applications, and long-term support.',
                'seo_title' => 'Custom Software Development Company | Enterprise Engineering – Tech Googly',
                'seo_desc' => 'Bespoke enterprise software engineering, legacy modernization, cloud-native apps, architecture consulting, and maintenance services.',
                'tech' => ['Laravel', 'PHP', 'React', 'Next.js', 'MySQL', 'Redis', 'Docker', 'AWS'],
                'sub_imgs' => [
                    'uploads/cms/services/sub/custom-software-engineering/cse-enterprise.jpg',
                    'uploads/cms/services/sub/custom-software-engineering/cse-legacy-modernization.jpg',
                    'uploads/cms/services/sub/custom-software-engineering/cse-desktop-apps.jpg',
                    'uploads/cms/services/sub/custom-software-engineering/cse-cloud-native.jpg',
                    'uploads/cms/services/sub/custom-software-engineering/cse-architecture.jpg',
                    'uploads/cms/services/sub/custom-software-engineering/cse-maintenance.jpg',
                ],
                'subs' => [
                    ['Enterprise Software Engineering', 'Mission-critical software systems architected around your exact business rules, approvals, and multi-department reporting.', 'Off-the-shelf tools forcing teams into manual spreadsheet workarounds.', ['Domain-driven architecture', 'Role-based access & audit logs', 'High-volume data exports'], ['Multi-branch enterprises', 'Operations & compliance teams'], 'Laravel, PostgreSQL, MySQL'],
                    ['Legacy System Modernization', 'Upgrade aging desktop software, unmaintained PHP apps, or spreadsheet workflows into fast, secure web platforms.', 'Slow legacy tools blocking remote access and modern integrations.', ['Zero-loss data migration', 'Modern responsive web UI', 'API-first extensibility'], ['Established manufacturers', 'Financial & educational institutes'], 'Laravel, MySQL, Docker'],
                    ['Desktop Application Development', 'Reliable cross-platform desktop software for offline billing, laboratory instruments, and local-first office operations.', 'Environments with unreliable internet requiring local execution.', ['Offline SQLite/local storage', 'Hardware & printer integration', 'Optional cloud sync'], ['Clinics, labs & retail counters', 'Warehouse terminals'], 'Electron, PWA, Laravel'],
                    ['Cloud-Native Application Development', 'Containerized, horizontally scalable cloud applications engineered with Redis queues, object storage, and CI/CD.', 'Traffic spikes crashing single-server deployments.', ['Stateless app containers', 'Queue-backed job processing', 'Automated cloud backups'], ['High-traffic web platforms', 'Distributed SaaS backends'], 'AWS, Docker, Redis, Laravel'],
                    ['Software Architecture & Consulting', 'Technical discovery, database schema design, security audits, and phased build roadmaps before committing engineering budget.', 'Unclear technical scope causing costly mid-project rewrites.', ['System & ERD blueprints', 'Build-vs-buy evaluation', 'Security & scale review'], ['Founders & CTOs', 'Growing IT teams'], 'Architecture Blueprints, UML'],
                    ['Maintenance & Support Services', 'Proactive dependency updates, security patching, bug resolution, and feature iterations after production launch.', 'Unmaintained software accumulating security and uptime risks.', ['Scheduled security patches', 'Uptime & error monitoring', 'SLA-backed enhancements'], ['Live business platforms', 'Post-launch product teams'], 'Git, CI/CD, Monitoring'],
                ],
            ],

            'saas-platform-development' => [
                'eyebrow' => 'SAAS PLATFORM DEVELOPMENT',
                'hero_img' => 'uploads/cms/services/heroes/saas-platform-hero.jpg',
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'End-to-end SaaS engineering covering multi-tenant architecture, MVP launches, subscription billing, dashboard UX, and cloud scaling.',
                'seo_title' => 'SaaS Platform Development Company | Multi-Tenant SaaS – Tech Googly',
                'seo_desc' => 'Build commercial multi-tenant SaaS products, MVPs, subscription billing, and scalable cloud dashboards with Tech Googly.',
                'tech' => ['Laravel', 'React', 'Next.js', 'Vue.js', 'MySQL', 'Redis', 'Docker', 'AWS'],
                'sub_imgs' => [
                    'uploads/cms/services/sub/saas-platform-development/saas-multi-tenant.jpg',
                    'uploads/cms/services/sub/saas-platform-development/saas-mvp.jpg',
                    'uploads/cms/services/sub/saas-platform-development/saas-billing.jpg',
                    'uploads/cms/services/sub/saas-platform-development/saas-dashboard-ux.jpg',
                    'uploads/cms/services/sub/saas-platform-development/saas-cloud-devops.jpg',
                    'uploads/cms/services/sub/saas-platform-development/saas-migration.jpg',
                ],
                'subs' => [
                    ['Multi-Tenant SaaS Architecture', 'Strict tenant data isolation, custom workspace subdomains, and per-tenant role permissions from day one.', 'Data leakage risks and tangled tenant queries in shared databases.', ['Scoped tenant middleware', 'Workspace onboarding flows', 'Per-tenant settings & branding'], ['B2B SaaS products', 'Agency white-label tools'], 'Laravel, MySQL, Redis'],
                    ['SaaS MVP Development', 'Focused, production-ready Minimum Viable Products built rapidly to validate market demand with early paying customers.', 'Over-engineering non-essential features before product-market fit.', ['Core workflow prioritization', 'Clean modular codebase', 'Fast feedback iteration'], ['Startup founders', 'Internal spin-off ventures'], 'Laravel, Tailwind CSS, Alpine.js'],
                    ['Subscription & Billing Integration', 'Automated trial lifecycles, tiered plans, seat/usage metering, GST invoices, and payment webhook reconciliation.', 'Manual invoice chasing and broken plan-upgrade edge cases.', ['Razorpay & Stripe webhooks', 'Automated PDF tax invoices', 'Plan feature-gating'], ['Recurring SaaS businesses', 'Membership platforms'], 'Laravel, Payment Gateways'],
                    ['SaaS UI/UX & Dashboard Design', 'Clutter-free analytical dashboards, onboarding checklists, and responsive data tables designed for daily power users.', 'High user churn caused by confusing software interfaces.', ['Design system components', 'Interactive charts & filters', 'Keyboard-friendly tables'], ['Analytics & CRM SaaS', 'B2B operational suites'], 'React, Vue, Tailwind CSS'],
                    ['Cloud Scaling & DevOps', 'Load-balanced web nodes, Redis queue workers, automated database backups, and zero-downtime deployment pipelines.', 'Slow response times and downtime during customer growth.', ['Dockerized deployments', 'Queue & cache tuning', 'Automated SSL & backups'], ['Growing SaaS platforms', 'Enterprise cloud workloads'], 'AWS, Docker, Redis, Git'],
                    ['SaaS Product Migration & Upgrades', 'Modernize single-tenant apps into multi-tenant SaaS or upgrade legacy frameworks without interrupting active subscribers.', 'Outdated frameworks blocking new features and security patches.', ['Phased zero-downtime migration', 'Framework & PHP upgrades', 'Automated regression checks'], ['Established software vendors', 'Legacy SaaS products'], 'Laravel, MySQL, CI/CD'],
                ],
            ],

            'api-backend-development' => [
                'eyebrow' => 'API & BACKEND DEVELOPMENT',
                'hero_img' => 'uploads/cms/services/heroes/api-backend-hero.jpg',
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Architect secure RESTful & GraphQL APIs, microservices, payment integrations, optimized databases, and OAuth/JWT security.',
                'seo_title' => 'API & Backend Development Company | REST, GraphQL & Cloud – Tech Googly',
                'seo_desc' => 'RESTful & GraphQL APIs, microservices, payment gateway integrations, database optimization, and OAuth/JWT security.',
                'tech' => ['Laravel', 'PHP', 'Node.js', 'MySQL', 'Redis', 'Docker', 'AWS', 'Git'],
                'sub_imgs' => [
                    'uploads/cms/services/sub/api-backend-development/api-rest-graphql.jpg',
                    'uploads/cms/services/sub/api-backend-development/api-microservices.jpg',
                    'uploads/cms/services/sub/api-backend-development/api-third-party.jpg',
                    'uploads/cms/services/sub/api-backend-development/api-database.jpg',
                    'uploads/cms/services/sub/api-backend-development/api-cloud-infra.jpg',
                    'uploads/cms/services/sub/api-backend-development/api-security.jpg',
                ],
                'subs' => [
                    ['RESTful & GraphQL API Development', 'Versioned, documented endpoints powering mobile apps, SPA frontends, and partner integrations cleanly.', 'Inconsistent payloads and undocumented endpoints slowing frontend teams.', ['OpenAPI / Postman docs', 'Strict request validation', 'Versioned endpoint routing'], ['Mobile & React apps', 'Partner developer ecosystems'], 'Laravel, Node.js, JSON/GraphQL'],
                    ['Microservices Architecture', 'Decompose heavy billing, search, or AI workloads into independent services communicating via reliable queues.', 'Monolithic bottlenecks where one heavy job slows the whole app.', ['Queue-driven async workers', 'Service boundary isolation', 'Health checks & retries'], ['High-volume platforms', 'AI & media pipelines'], 'Docker, Redis, Node.js, Laravel'],
                    ['Third-Party API & Payment Gateway Integration', 'Connect Razorpay, Stripe, shipping couriers, WhatsApp, SMS, and accounting APIs with idempotent webhook handling.', 'Failed payments or lost orders from fragile third-party syncs.', ['Signature-verified webhooks', 'Idempotency & retry logic', 'Sandbox & live testing'], ['E-commerce & SaaS apps', 'Logistics & fintech portals'], 'REST Webhooks, Payment SDKs'],
                    ['Database Design & Optimization', 'Normalized relational schemas, composite indexing, query profiling, and read-caching for fast reporting at scale.', 'Slow page loads caused by N+1 queries and unindexed tables.', ['Normalized MySQL/Postgres', 'Index & slow-query tuning', 'Redis query caching'], ['Data-heavy dashboards', 'Ledger & inventory systems'], 'MySQL, PostgreSQL, Redis'],
                    ['Cloud Server & Infrastructure Management', 'Hardened Nginx/PHP-FPM/Node environments with SSL, firewall rules, automated off-site backups, and log monitoring.', 'Unreliable shared hosting causing downtime and security exposure.', ['AWS / VPS hardening', 'Automated encrypted backups', 'Zero-downtime deploys'], ['Production web & API apps', 'Enterprise portals'], 'AWS, Docker, Nginx, Linux'],
                    ['API Security & Authentication (OAuth/JWT)', 'Protect sensitive endpoints with OAuth2, JWT/Sanctum tokens, rate limiting, CORS policies, and role scopes.', 'Unauthorized API scraping or weak token handling.', ['Scoped bearer tokens', 'Rate limiting & throttling', 'Input sanitization & audit logs'], ['Fintech & healthcare APIs', 'Multi-app ecosystems'], 'OAuth2, JWT, Laravel Sanctum'],
                ],
            ],

            'ai-development' => [
                'eyebrow' => 'AI DEVELOPMENT SERVICES',
                'hero_img' => 'uploads/cms/services/ai-automation-hero.jpg',
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Custom machine learning models, predictive analytics, computer vision, NLP, generative AI integration, and fine-tuning.',
                'seo_title' => 'AI Development Company | ML, NLP, Vision & Generative AI – Tech Googly',
                'seo_desc' => 'Custom machine learning, predictive analytics, computer vision, NLP, generative AI integration, and model deployment.',
                'tech' => ['Python', 'Laravel', 'Node.js', 'React', 'Redis', 'MySQL', 'Docker', 'AWS'],
                'sub_imgs' => [
                    'uploads/cms/services/sub/ai-development/ai-custom-ml.jpg',
                    'uploads/cms/services/sub/ai-development/ai-predictive.jpg',
                    'uploads/cms/services/sub/ai-development/ai-computer-vision.jpg',
                    'uploads/cms/services/sub/ai-development/ai-nlp.jpg',
                    'uploads/cms/services/sub/ai-development/ai-generative.jpg',
                    'uploads/cms/services/sub/ai-development/ai-finetuning.jpg',
                ],
                'subs' => [
                    ['Custom Machine Learning Models', 'Train and deploy domain-specific classification, scoring, and recommendation models tailored to your historical business data.', 'Generic off-the-shelf models failing on domain-specific patterns.', ['Feature engineering pipelines', 'Cross-validated model training', 'REST API inference'], ['Risk scoring & triage', 'Recommendation engines'], 'Python, Scikit-Learn, FastAPI'],
                    ['Predictive Analytics & Forecasting', 'Turn historical sales, inventory, and operational metrics into forward-looking demand and cashflow forecasts.', 'Reactive inventory stockouts and manual spreadsheet forecasting.', ['Time-series demand forecasting', 'Anomaly & churn alerts', 'Interactive BI charts'], ['Retail & manufacturing', 'Finance & SaaS teams'], 'Python, MySQL, Analytics UI'],
                    ['Computer Vision Solutions', 'Automated OCR document extraction, quality inspection, and visual verification integrated into web and mobile workflows.', 'Manual data entry from scanned IDs, invoices, and photos.', ['Structured OCR extraction', 'Image classification & tagging', 'Human verification queue'], ['Healthcare & fintech KYC', 'Logistics & warehousing'], 'Python, Vision Models, OCR'],
                    ['Natural Language Processing (NLP)', 'Extract entities, sentiment, intent, and structured summaries from customer emails, tickets, and regional text.', 'High volumes of unstructured customer messages slowing support.', ['Intent & entity extraction', 'Multilingual text classification', 'Automated ticket tagging'], ['Support desks & CRMs', 'Feedback analysis'], 'Python, NLP, Laravel Queues'],
                    ['Generative AI Integration', 'Embed LLM drafting, summarization, and smart search securely inside your existing CRM, CMS, and internal portals.', 'Staff wasting time drafting repetitive emails, summaries, and briefs.', ['Grounded prompt templates', 'Cost & token guardrails', 'Audit logging'], ['Content & sales teams', 'Internal portals'], 'OpenAI / Gemini APIs, Laravel'],
                    ['AI Model Fine-Tuning & Deployment', 'Adapt open or hosted models to your domain terminology and deploy them behind scalable, monitored API endpoints.', 'Unpredictable model outputs and high API latency in production.', ['Curated evaluation datasets', 'Containerized model serving', 'Latency & accuracy monitoring'], ['Specialized enterprise AI', 'High-volume inference'], 'Python, Docker, AWS'],
                ],
            ],

            'autonomous-ai-agents' => [
                'eyebrow' => 'AUTONOMOUS AI AGENTS',
                'hero_img' => 'uploads/cms/services/heroes/autonomous-agents-hero.jpg',
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Multi-agent orchestration, research & data agents, AI sales & customer ops agents, tool-calling APIs, and strict guardrails.',
                'seo_title' => 'Autonomous AI Agents Development | Multi-Agent Systems – Tech Googly',
                'seo_desc' => 'Build multi-agent orchestration, research agents, customer ops agents, and tool-calling AI with guardrails.',
                'tech' => ['Python', 'Laravel', 'Redis', 'MySQL', 'Docker', 'AWS', 'Git'],
                'sub_imgs' => [
                    'uploads/cms/services/sub/autonomous-ai-agents/agent-multi-orchestration.jpg',
                    'uploads/cms/services/sub/autonomous-ai-agents/agent-research.jpg',
                    'uploads/cms/services/sub/autonomous-ai-agents/agent-sales.jpg',
                    'uploads/cms/services/sub/autonomous-ai-agents/agent-customer-ops.jpg',
                    'uploads/cms/services/sub/autonomous-ai-agents/agent-tool-calling.jpg',
                    'uploads/cms/services/sub/autonomous-ai-agents/agent-guardrails.jpg',
                ],
                'subs' => [
                    ['Multi-Agent Orchestration Systems', 'Coordinate specialized planner, researcher, and verifier agents to complete complex multi-step business workflows reliably.', 'Single prompts failing on multi-step operational tasks.', ['Role-scoped agent handoffs', 'Deterministic state machines', 'Retry & fallback routing'], ['Complex ops automation', 'Research & reporting'], 'Python, Laravel Queues, Redis'],
                    ['Autonomous Research & Data Agents', 'Gather, verify, and synthesize structured briefs from approved internal databases and web sources.', 'Analysts spending hours compiling routine market or vendor briefs.', ['Structured citation output', 'Scheduled briefing runs', 'CSV/PDF report exports'], ['Strategy & procurement teams', 'Market intelligence'], 'Python, Search APIs, LLMs'],
                    ['AI Sales & Outreach Agents', 'Qualify inbound leads, enrich company context, and draft personalized follow-ups inside your CRM.', 'Slow lead response times causing missed sales opportunities.', ['Instant lead qualification', 'CRM history awareness', 'Human-approved outreach'], ['B2B sales & agencies', 'Real estate & services'], 'Laravel CRM, Python, LLMs'],
                    ['Customer Operations Agents', 'Handle order status lookups, appointment rescheduling, and routine policy queries with instant escalation when needed.', 'Support teams overwhelmed by repetitive status tickets.', ['Live order/ticket API lookups', '24/7 resolution triage', 'Seamless human handoff'], ['E-commerce & SaaS support', 'Service businesses'], 'Python, REST APIs, Webhooks'],
                    ['Tool-Calling & API-Connected Agents', 'Give agents strictly typed, permission-checked tools to query databases, send alerts, and update tickets safely.', 'Unstructured AI text that cannot trigger real software actions.', ['Strict JSON schema tools', 'Idempotent API execution', 'Scope-limited credentials'], ['ERP & CRM automation', 'Internal IT helpdesks'], 'Function Calling, Laravel APIs'],
                    ['Agent Monitoring & Guardrails', 'Track every tool call, token cost, latency metric, and human-approval checkpoint in a centralized audit dashboard.', 'Lack of visibility and safety controls in autonomous AI.', ['Real-time execution logs', 'Budget & loop limits', 'Approval & rollback gates'], ['Regulated enterprises', 'Production AI teams'], 'Audit Logs, Redis, Python'],
                ],
            ],

            'rag-knowledge-systems' => [
                'eyebrow' => 'RAG & KNOWLEDGE SYSTEMS',
                'hero_img' => 'uploads/cms/services/heroes/rag-knowledge-hero.jpg',
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Enterprise knowledge indexing, vector databases, semantic retrieval, internal AI wikis, multi-modal RAG, and real-time sync.',
                'seo_title' => 'RAG & Enterprise Knowledge Systems | Vector Search – Tech Googly',
                'seo_desc' => 'Enterprise knowledge base indexing, vector database architecture, semantic search, and citation-backed AI assistants.',
                'tech' => ['Python', 'Laravel', 'MySQL', 'Redis', 'Docker', 'AWS'],
                'sub_imgs' => [
                    'uploads/cms/services/sub/rag-knowledge-systems/rag-kb-indexing.jpg',
                    'uploads/cms/services/sub/rag-knowledge-systems/rag-vector-db.jpg',
                    'uploads/cms/services/sub/rag-knowledge-systems/rag-semantic-search.jpg',
                    'uploads/cms/services/sub/rag-knowledge-systems/rag-company-wiki.jpg',
                    'uploads/cms/services/sub/rag-knowledge-systems/rag-multimodal.jpg',
                    'uploads/cms/services/sub/rag-knowledge-systems/rag-citations.jpg',
                ],
                'subs' => [
                    ['Enterprise Knowledge Base Indexing', 'Ingest, clean, and chunk thousands of company PDFs, SOPs, and handbooks into a structured, searchable index.', 'Critical knowledge trapped in scattered folders and static files.', ['Automated PDF/DOCX parsing', 'Context-preserving chunking', 'Metadata tagging'], ['HR, legal & ops teams', 'Multi-branch enterprises'], 'Python, Document Parsers'],
                    ['Vector Database Architecture', 'Design high-recall vector storage with permission filtering so queries return fast, relevant passages at scale.', 'Keyword search missing synonyms and conceptual questions.', ['Dense + sparse embeddings', 'Departmental ACL filters', 'Fast similarity indexing'], ['Large document archives', 'Support knowledge bases'], 'Vector DB, Python, Redis'],
                    ['Semantic Search & Document Retrieval', 'Replace brittle keyword matching with natural-language search across policies, manuals, and historical records.', 'Employees unable to find answers without knowing exact filenames.', ['Hybrid BM25 + vector search', 'Relevance reranking', 'Instant snippet previews'], ['Customer support teams', 'Research & engineering'], 'Hybrid Retrieval, Python'],
                    ['Internal Company Wiki AI Assistants', 'Give staff a private Q&A assistant trained on your internal wiki, onboarding guides, and standard procedures.', 'Senior staff repeatedly interrupted with routine process questions.', ['Role-scoped Q&A interface', 'Direct wiki link citations', 'Feedback rating loop'], ['Growing remote & hybrid teams', 'IT & HR helpdesks'], 'Laravel, Python, RAG'],
                    ['Multi-Modal RAG (PDF, Docs, Audio, Data)', 'Search seamlessly across scanned PDFs, tables, transcripts, and structured SQL records in one unified assistant.', 'Important facts locked inside tables, scans, or meeting audio.', ['OCR + table extraction', 'Transcript indexing', 'SQL + document routing'], ['Healthcare, legal & finance', 'Consulting firms'], 'OCR, Speech-to-Text, Python'],
                    ['Real-Time Data Sync & Citation Systems', 'Automatically re-index updated files and display clickable source page citations with every AI answer.', 'Stale AI answers based on outdated policy versions.', ['Webhook & cron re-indexing', 'Inline source citations', 'Version-aware retrieval'], ['Compliance-driven teams', 'Dynamic product catalogs'], 'Laravel Queues, Webhooks'],
                ],
            ],

            'ai-chatbots' => [
                'eyebrow' => 'AI CHATBOTS',
                'hero_img' => 'uploads/cms/services/heroes/ai-chatbots-hero.jpg',
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Omnichannel support chatbots, lead generation bots, e-commerce assistants, multilingual bots, and human handoff.',
                'seo_title' => 'AI Chatbot Development Company | Web & WhatsApp Bots – Tech Googly',
                'seo_desc' => 'Omnichannel AI chatbots for web, WhatsApp, Instagram, e-commerce, lead generation, and live human handoff.',
                'tech' => ['Laravel', 'Python', 'React', 'Tailwind CSS', 'Redis', 'MySQL'],
                'sub_imgs' => [
                    'uploads/cms/services/sub/ai-chatbots/bot-omnichannel.jpg',
                    'uploads/cms/services/sub/ai-chatbots/bot-lead-gen.jpg',
                    'uploads/cms/services/sub/ai-chatbots/bot-ecommerce.webp',
                    'uploads/cms/services/sub/ai-chatbots/bot-multilingual.webp',
                    'uploads/cms/services/sub/ai-chatbots/bot-live-handoff.jpg',
                    'uploads/cms/services/sub/ai-chatbots/bot-brand-persona.jpg',
                ],
                'subs' => [
                    ['Omnichannel Support Chatbots (Web, WhatsApp, Instagram)', 'Answer customer questions consistently across your website, WhatsApp Business, and Instagram DMs from one knowledge source.', 'Missed messages across fragmented social and web channels.', ['Unified conversation inbox', 'Official API webhooks', '24/7 instant replies'], ['D2C brands & clinics', 'Service businesses'], 'WhatsApp API, Laravel, Python'],
                    ['Conversational Lead Generation Bots', 'Engage visitors naturally, qualify project scope or budget, and create structured CRM leads automatically.', 'Static contact forms abandoned by busy mobile visitors.', ['Guided qualification flows', 'Instant CRM lead sync', 'Calendar/callback booking'], ['B2B agencies & real estate', 'Education & consulting'], 'Laravel CRM, Alpine.js, LLMs'],
                    ['E-Commerce Shopping & Order Assistants', 'Help shoppers discover products, check sizes/specs, and track live order status right inside chat.', 'Cart abandonment caused by unanswered product questions.', ['Live catalogue & stock lookup', 'Order status tracking', 'Guided product recommendations'], ['Online retail stores', 'Multi-vendor marketplaces'], 'Laravel E-Commerce, RAG'],
                    ['Multilingual Voice & Text Bots', 'Serve regional and international audiences in English, Bengali, Hindi, and other languages seamlessly.', 'Language barriers limiting customer support reach.', ['Automatic language detection', 'Natural regional phrasing', 'Voice-to-text support'], ['Regional & national brands', 'Healthcare & travel'], 'Multilingual LLMs, Speech APIs'],
                    ['Human-in-the-Loop Live Handoff', 'Escalate complex or sensitive conversations smoothly to a human agent with the full chat summary attached.', 'Customers trapped in frustrating bot loops with no human option.', ['Confidence-based escalation', 'Live agent takeover', 'Full context transcript'], ['Customer support teams', 'High-touch sales'], 'WebSockets, Laravel, Redis'],
                    ['Custom Persona & Brand-Trained Bots', 'Align bot tone, boundaries, and approved answers strictly with your brand voice and verified CMS catalog.', 'Generic chatbots sounding robotic or giving off-brand answers.', ['Tone & guardrail tuning', 'CMS-grounded responses', 'Zero hallucinated pricing'], ['Enterprise brands', 'Regulated industries'], 'Prompt Guardrails, CMS Sync'],
                ],
            ],

            'workflow-automation' => [
                'eyebrow' => 'WORKFLOW AUTOMATION',
                'hero_img' => 'uploads/cms/services/heroes/workflow-automation-hero.jpg',
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Business process automation, n8n/Make/Zapier workflows, invoice processing, CRM funnel automation, and cross-app sync.',
                'seo_title' => 'Business Workflow Automation Services | BPA & n8n – Tech Googly',
                'seo_desc' => 'Business process automation, n8n/Make/Zapier pipelines, document processing, CRM automation, and automated reporting.',
                'tech' => ['Laravel', 'Python', 'Node.js', 'Redis', 'MySQL', 'Docker'],
                'sub_imgs' => [
                    'uploads/cms/services/sub/workflow-automation/wf-bpa.jpg',
                    'uploads/cms/services/sub/workflow-automation/wf-nocode.webp',
                    'uploads/cms/services/sub/workflow-automation/wf-doc-invoice.jpg',
                    'uploads/cms/services/sub/workflow-automation/wf-crm-funnel.jpg',
                    'uploads/cms/services/sub/workflow-automation/wf-data-sync.jpg',
                    'uploads/cms/services/sub/workflow-automation/wf-reporting-alerts.jpg',
                ],
                'subs' => [
                    ['Business Process Automation (BPA)', 'Replace manual email approvals and spreadsheet handoffs with structured, auditable digital workflows.', 'Operational delays caused by manual multi-step approvals.', ['Rule-based approval routing', 'SLA escalation alerts', 'Complete execution history'], ['Operations & finance teams', 'Multi-branch businesses'], 'Laravel Queues, MySQL'],
                    ['No-Code / Low-Code Automation (n8n, Make, Zapier)', 'Connect SaaS tools rapidly using self-hosted n8n or cloud Make/Zapier workflows backed by custom webhooks.', 'Teams paying for repetitive manual copy-pasting across SaaS apps.', ['Self-hosted n8n pipelines', 'Custom webhook nodes', 'Error alert notifications'], ['Marketing & ops teams', 'Growing SMBs'], 'n8n, Make, Zapier, Webhooks'],
                    ['Automated Document & Invoice Processing', 'Extract line items, totals, and vendor details from incoming PDFs and push verified records into accounting.', 'Hours spent keying supplier invoices and receipts manually.', ['OCR + AI field extraction', 'Validation & duplicate checks', 'Accounting export'], ['Finance & procurement', 'Logistics & clinics'], 'Python OCR, Laravel'],
                    ['CRM & Marketing Funnel Automation', 'Trigger personalized follow-ups, WhatsApp confirmations, and task assignments the moment a lead submits a form.', 'Cold leads lost due to delayed manual follow-ups.', ['Instant lead routing', 'Drip email/WhatsApp triggers', 'Stage-change automations'], ['Sales & marketing teams', 'Education & real estate'], 'Laravel CRM, Webhooks'],
                    ['Cross-Platform Data Synchronization', 'Keep inventory, customer records, and order statuses synchronized accurately across website, ERP, and billing.', 'Data mismatches between storefront and back-office systems.', ['Two-way scheduled & live sync', 'Conflict resolution rules', 'Retry queues'], ['Omnichannel retail', 'Multi-system enterprises'], 'REST APIs, Redis Queues'],
                    ['Automated Reporting & Alerts', 'Deliver daily sales digests, low-stock warnings, and renewal reminders automatically via email or messaging.', 'Managers waiting until month-end to spot operational issues.', ['Scheduled daily/weekly digests', 'Threshold breach alerts', 'PDF & CSV attachments'], ['Executives & branch heads', 'Finance & ops'], 'Laravel Scheduler, Notifications'],
                ],
            ],

            'crm-development' => [
                'eyebrow' => 'CRM DEVELOPMENT SERVICES',
                'hero_img' => 'uploads/cms/services/business-systems-hero.jpg',
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Custom sales pipeline management, customer interaction tracking, lead scoring, omnichannel sync, ticketing, and sales analytics.',
                'seo_title' => 'Custom CRM Development Company | Sales & Support CRM – Tech Googly',
                'seo_desc' => 'Custom CRM software with sales pipelines, lead scoring, WhatsApp/email sync, ticketing, and analytics.',
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS', 'Vue.js', 'Redis', 'Docker'],
                'sub_imgs' => [
                    'uploads/cms/services/sub/crm-development/crm-pipeline.jpg',
                    'uploads/cms/services/sub/crm-development/crm-customer-360.jpg',
                    'uploads/cms/services/sub/crm-development/crm-lead-scoring.jpg',
                    'uploads/cms/services/sub/crm-development/crm-omnichannel.jpg',
                    'uploads/cms/services/sub/crm-development/crm-ticketing.jpg',
                    'uploads/cms/services/sub/crm-development/crm-analytics.jpg',
                ],
                'subs' => [
                    ['Custom Sales Pipeline Management', 'Visualize deals across your exact qualification stages with drag-and-drop Kanban boards and target tracking.', 'Generic CRMs forcing rigid stages that don’t match your sales cycle.', ['Custom deal stages & tags', 'Kanban & list views', 'Rep assignment rules'], ['B2B sales & real estate', 'Agencies & consultancies'], 'Laravel, Alpine.js, MySQL'],
                    ['Customer Data & Interaction Tracking', 'Maintain a complete timeline of calls, emails, quotes, and renewal dates on every client profile.', 'Lost client context when sales reps change or go on leave.', ['360-degree contact timeline', 'Attached quotes & files', 'Duplicate lead detection'], ['Account management teams', 'Service organizations'], 'Laravel, MySQL'],
                    ['Automated Follow-Up & Lead Scoring', 'Prioritize high-intent enquiries automatically and schedule follow-up reminders so no prospect slips through.', 'Reps spending equal time on low-intent and ready-to-buy leads.', ['Rule & AI-assisted scoring', 'Automated reminder tasks', 'Overdue follow-up alerts'], ['High-volume lead teams', 'Admissions & finance'], 'Laravel Queues, Scheduler'],
                    ['Omnichannel Communication Integration (WhatsApp/Email/Call)', 'Log and trigger WhatsApp messages, emails, and call notes directly inside the customer record.', 'Sales conversations scattered across personal phones and inboxes.', ['Centralized message logs', 'Template quick-replies', 'Click-to-call/WhatsApp'], ['Inside sales & support', 'Retail & hospitality'], 'WhatsApp API, SMTP/IMAP'],
                    ['Customer Support & Ticketing Modules', 'Convert post-sale issues into tracked support tickets with SLA timers, priority levels, and internal notes.', 'Support requests buried in sales email threads.', ['Ticket queues & SLA timers', 'Customer portal status', 'Internal escalation notes'], ['SaaS & IT service firms', 'B2B vendors'], 'Laravel, RBAC, Notifications'],
                    ['Real-Time Sales Analytics & Forecasting', 'Monitor conversion rates, source ROI, rep performance, and monthly revenue forecasts in live dashboards.', 'Manual spreadsheet reporting every Friday afternoon.', ['Source-to-close attribution', 'Rep & branch leaderboards', 'Exportable executive reports'], ['Sales directors & founders', 'Multi-branch teams'], 'MySQL Aggregations, Charts'],
                ],
            ],

            'erp-development' => [
                'eyebrow' => 'ERP DEVELOPMENT SERVICES',
                'hero_img' => 'uploads/cms/services/heroes/erp-development-hero.jpg',
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Custom ERP systems uniting supply chain, HRMS & payroll, production operations, centralized RBAC, and accounting sync.',
                'seo_title' => 'Custom ERP Development Company | Enterprise Resource Planning – Tech Googly',
                'seo_desc' => 'Custom ERP software for supply chain, HRMS payroll, production management, role-based access, and accounting sync.',
                'tech' => ['Laravel', 'PHP', 'MySQL', 'React', 'Redis', 'Docker', 'AWS'],
                'sub_imgs' => [
                    'uploads/cms/services/sub/erp-development/erp-custom-core.jpg',
                    'uploads/cms/services/sub/erp-development/erp-supply-chain.jpg',
                    'uploads/cms/services/sub/erp-development/erp-hrms.jpg',
                    'uploads/cms/services/sub/erp-development/erp-production.jpg',
                    'uploads/cms/services/sub/erp-development/erp-rbac-data.jpg',
                    'uploads/cms/services/sub/erp-development/erp-sync.jpg',
                ],
                'subs' => [
                    ['Custom Enterprise Resource Planning', 'Unify finance, stock, orders, and staff inside one modular ERP tailored to your company structure.', 'Expensive legacy ERPs requiring heavy workarounds.', ['Modular department rollout', 'Centralized master data', 'Zero per-seat lock-in'], ['Mid-to-large enterprises', 'Multi-branch groups'], 'Laravel, MySQL, Redis'],
                    ['Supply Chain & Procurement Management', 'Manage vendor quotes, purchase orders, Goods Receipt Notes (GRN), and supplier payment schedules.', 'Over-ordering and untracked vendor deliveries.', ['PO-to-GRN verification', 'Vendor performance logs', 'Automated reorder triggers'], ['Manufacturing & wholesale', 'Retail chains'], 'Laravel, MySQL'],
                    ['Human Resource & Payroll (HRMS) Modules', 'Track employee profiles, attendance, leave approvals, shift rosters, and monthly salary slips.', 'Manual attendance reconciliation and payroll errors.', ['Leave & attendance workflows', 'Automated payslip PDFs', 'Employee self-service'], ['Growing offices & factories', 'Multi-site teams'], 'Laravel, PDF Engine'],
                    ['Production & Operations Management', 'Plan Bills of Materials (BOM), work orders, batch tracking, and quality inspection checklists.', 'Blind spots between raw material stock and finished goods.', ['BOM & batch scheduling', 'QC checkpoint logs', 'Wastage & yield tracking'], ['Manufacturers & workshops', 'Food & textile units'], 'Laravel, Barcode/QR'],
                    ['Centralized Data & Role-Based Access', 'Enforce strict department-level permissions and immutable audit trails across every branch.', 'Sensitive financial or HR data exposed to unauthorized staff.', ['Granular RBAC permissions', 'Branch-level data scoping', 'Full action audit logs'], ['Multi-location businesses', 'Regulated operations'], 'RBAC, Laravel Policies'],
                    ['Third-Party Accounting & Logistics Sync', 'Sync ERP invoices, ledgers, and dispatches cleanly with Tally/accounting tools and courier APIs.', 'Double data entry between operations and accounting.', ['Scheduled & API exports', 'Courier tracking sync', 'Reconciliation logs'], ['Distribution & e-commerce', 'Finance teams'], 'REST APIs, CSV/XML'],
                ],
            ],

            'business-management-software' => [
                'eyebrow' => 'BUSINESS MANAGEMENT SOFTWARE',
                'hero_img' => null,
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Project & task systems, attendance tracking, vendor/client portals, document management (DMS), and multi-branch dashboards.',
                'seo_title' => 'Business Management Software Development | Portals & DMS – Tech Googly',
                'seo_desc' => 'Custom project management, attendance tracking, vendor/client portals, DMS, and multi-branch operational dashboards.',
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS', 'Vue.js', 'Redis'],
                'sub_imgs' => [],
                'subs' => [
                    ['Project & Task Management Systems', 'Assign milestones, track deadlines, log work hours, and monitor team capacity in one workspace.', 'Missed deliverables across scattered chat threads.', ['Milestone & task boards', 'Deadline & blocker alerts', 'Time & utilization logs'], ['Agencies & IT teams', 'Construction & services'], 'Laravel, Vue/Alpine, MySQL'],
                    ['Employee Productivity & Attendance Tracking', 'Capture check-ins, leave balances, shift schedules, and daily task updates cleanly.', 'Manual registers and unclear remote team attendance.', ['Web & mobile check-ins', 'Leave approval flows', 'Monthly attendance exports'], ['Hybrid & office teams', 'Field organizations'], 'Laravel, Flutter, MySQL'],
                    ['Vendor & Client Portal Development', 'Give clients and suppliers secure self-service portals for deliverables, tickets, and invoices.', 'Constant email back-and-forth for routine status updates.', ['Branded portal login', 'Invoice & file downloads', 'Ticket & approval threads'], ['B2B service providers', 'Wholesale suppliers'], 'Laravel, Tailwind CSS'],
                    ['Document Management Systems (DMS)', 'Store, version, tag, and permission-control contracts, KYC files, and SOPs centrally.', 'Lost file versions and insecure email attachments.', ['Folder & tag indexing', 'Version history & audit', 'Role-scoped downloads'], ['Legal, healthcare & finance', 'Corporate offices'], 'Laravel, Cloud Storage'],
                    ['Custom Operational Dashboards', 'Surface live KPIs, pending approvals, and branch metrics tailored to each manager’s role.', 'Static weekly spreadsheets hiding real-time bottlenecks.', ['Role-specific widgets', 'Drill-down filters', 'Scheduled email summaries'], ['Founders & ops heads', 'Department managers'], 'Laravel, Charting UI'],
                    ['Multi-Branch Operations Control', 'Oversee stock, staff, enquiries, and revenue across multiple cities or outlets from one HQ view.', 'Headquarters lacking real-time visibility into branch performance.', ['Branch-scoped permissions', 'Consolidated HQ reporting', 'Inter-branch transfers'], ['Franchises & clinics', 'Retail & institute chains'], 'Laravel, MySQL, Redis'],
                ],
            ],

            'finance-accounting-systems' => [
                'eyebrow' => 'FINANCE & ACCOUNTING SYSTEMS',
                'hero_img' => null,
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Automated invoicing, GST & tax compliance, expense tracking, payroll automation, audit trails, and payment reconciliation.',
                'seo_title' => 'Finance & Accounting Software Development | GST & Billing – Tech Googly',
                'seo_desc' => 'Automated invoicing, GST compliance, expense tracking, payroll automation, audit trails, and payment reconciliation engines.',
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Redis', 'Docker', 'Git'],
                'sub_imgs' => [],
                'subs' => [
                    ['Automated Invoicing & Billing Software', 'Generate recurring, milestone, or usage-based invoices automatically with online payment links.', 'Manual invoice creation delaying collections and cashflow.', ['Recurring billing schedules', 'Branded PDF invoices', 'Online payment links'], ['SaaS & service firms', 'Subscription businesses'], 'Laravel, PDF, Payment APIs'],
                    ['GST & Tax Compliance Management', 'Automate CGST, SGST, IGST, HSN/SAC codes, and structured tax summaries for smooth filing.', 'Manual tax calculation mistakes during monthly returns.', ['Automated GST tax rules', 'HSN/SAC item mapping', 'Exportable tax registers'], ['Indian SMBs & enterprises', 'E-commerce & wholesale'], 'Laravel, MySQL'],
                    ['Expense & Budget Tracking Systems', 'Track departmental budgets, employee reimbursements, and receipt approvals before spend exceeds limits.', 'Unapproved expenses discovered only after month-end.', ['Receipt upload & OCR', 'Multi-tier budget approvals', 'Category spend reports'], ['Multi-branch offices', 'Project-based firms'], 'Laravel, Cloud Storage'],
                    ['Payroll & Payout Automation', 'Calculate salaries, deductions, incentives, and vendor payouts accurately with downloadable slips.', 'Error-prone manual spreadsheet payroll runs.', ['Attendance-linked calculations', 'Payslip PDF generation', 'Payout batch exports'], ['Growing companies', 'Marketplace platforms'], 'Laravel, MySQL'],
                    ['Financial Reporting & Audit Trails', 'Generate P&L summaries, receivables aging, and immutable user-level audit logs for every ledger entry.', 'Lack of accountability when financial records are edited.', ['Immutable audit trails', 'Receivables & payables aging', 'Role-locked close periods'], ['Finance & audit teams', 'Lending & fintech'], 'Laravel, ACID Transactions'],
                    ['Payment Reconciliation Engines', 'Match gateway settlements, bank statements, and partial payments against open invoices automatically.', 'Hours spent matching UTR/transaction IDs manually.', ['Webhook & CSV matching', 'Partial & split-payment logs', 'Discrepancy flagging'], ['High-volume commerce', 'Fintech & NBFCs'], 'Laravel Queues, MySQL'],
                ],
            ],

            'inventory-pos-systems' => [
                'eyebrow' => 'INVENTORY & POS SYSTEMS',
                'hero_img' => null,
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Cloud POS software, multi-warehouse stock tracking, barcode/QR scanning, low-stock alerts, purchase orders, and retail billing.',
                'seo_title' => 'Inventory & POS Software Development | Cloud Billing – Tech Googly',
                'seo_desc' => 'Cloud POS software, multi-warehouse inventory tracking, barcode/QR scanning, low-stock alerts, and retail/restaurant billing.',
                'tech' => ['Laravel', 'PHP', 'MySQL', 'JavaScript', 'Tailwind CSS', 'Redis'],
                'sub_imgs' => [],
                'subs' => [
                    ['Cloud-Based Point of Sale (POS) Software', 'Fast browser and tablet POS counters with instant GST billing, discounts, and shift cash-drawer summaries.', 'Slow legacy desktop billing software locking data to one PC.', ['Fast keyboard & touch POS', 'Thermal & A4 invoice print', 'Shift & counter reconciliation'], ['Retail stores & boutiques', 'Pharmacies & electronics'], 'Laravel, PWA, JavaScript'],
                    ['Multi-Warehouse Stock & Inventory Tracking', 'Monitor real-time stock quantities, batch numbers, and inter-branch transfers across all godowns and stores.', 'Stockouts at busy stores while other branches sit on excess inventory.', ['Live multi-location stock', 'Stock transfer challans', 'Batch & expiry tracking'], ['Wholesale & retail chains', 'Distributors'], 'Laravel, MySQL, Redis'],
                    ['Barcode & QR Code Scanning Integration', 'Print custom barcode/QR labels and scan items rapidly during inward GRN, stock audits, and checkout.', 'Slow manual item lookup and billing mistakes.', ['USB/Bluetooth scanner support', 'Custom label generation', 'Mobile camera QR audits'], ['Supermarkets & apparel', 'Hardware & spares'], 'Barcode/QR Libraries, PWA'],
                    ['Automated Low-Stock Alerts & Reordering', 'Set minimum par levels per SKU and receive instant reorder alerts before fast-moving items run out.', 'Lost sales from unnoticed empty shelves.', ['SKU-level reorder thresholds', 'Daily low-stock digests', 'Draft PO generation'], ['Retail & F&B operators', 'E-commerce sellers'], 'Laravel Scheduler, Alerts'],
                    ['Supplier & Purchase Order Management', 'Issue supplier POs, record partial deliveries, track credit notes, and manage vendor payables cleanly.', 'Untracked supplier dues and mismatched inward quantities.', ['PO-to-GRN matching', 'Supplier ledger history', 'Cost price tracking'], ['Wholesale & retail buyers', 'Manufacturing stores'], 'Laravel, MySQL'],
                    ['Retail & Restaurant Billing Solutions', 'Support retail quick-bill counters as well as table/KOT ordering workflows tailored to hospitality.', 'Generic billing tools missing table or modifier workflows.', ['KOT & table management', 'Split bills & GST receipts', 'Menu & combo pricing'], ['Restaurants & cafes', 'Quick-service retail'], 'Laravel, PWA POS'],
                ],
            ],

            'ui-ux-design' => [
                'eyebrow' => 'UI/UX DESIGN SERVICES',
                'hero_img' => 'uploads/cms/services/design-growth-hero.jpg',
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'User research, wireframing & prototypes, web & mobile UI design, design systems, usability audits, and accessible design.',
                'seo_title' => 'UI/UX Design Company | Web, Mobile & Design Systems – Tech Googly',
                'seo_desc' => 'User research, wireframing, interactive Figma prototypes, web & mobile UI design, design systems, and UX audits.',
                'tech' => ['React', 'Next.js', 'Tailwind CSS', 'HTML5', 'CSS3', 'JavaScript'],
                'sub_imgs' => [],
                'subs' => [
                    ['User Research & Persona Mapping', 'Understand user goals, pain points, and decision triggers before sketching screens.', 'Designing interfaces based on guesswork instead of real user behaviour.', ['Stakeholder & user interviews', 'Persona & task flows', 'Friction point mapping'], ['New digital products', 'Platform redesigns'], 'UX Discovery, Journey Maps'],
                    ['Wireframing & Interactive Prototyping', 'Validate layout structure and clickable user journeys early—before writing frontend code.', 'Expensive engineering rework from unclear page layouts.', ['Low & high-fidelity wireframes', 'Clickable Figma prototypes', 'Rapid stakeholder review'], ['Websites & SaaS MVPs', 'Mobile apps'], 'Figma, Interactive Prototypes'],
                    ['Web & Mobile App Interface Design', 'Craft crisp, modern visual interfaces tailored for desktop browsers, tablets, and iOS/Android screens.', 'Inconsistent visual styling hurting brand credibility.', ['Responsive artboards', 'Consistent visual hierarchy', 'Brand-aligned UI'], ['Corporate websites', 'Consumer & B2B apps'], 'Figma, Tailwind Specs'],
                    ['Design Systems & Component Libraries', 'Establish reusable buttons, forms, typography scales, and color tokens for fast, consistent product scaling.', 'Every new page looking slightly different from the last.', ['Tokenized colors & type', 'Reusable Figma components', 'Tailwind CSS parity'], ['Multi-product teams', 'Enterprise SaaS'], 'Design Tokens, Tailwind CSS'],
                    ['Usability Testing & UX Audits', 'Identify confusing navigation, form drop-offs, and cluttered dashboards in your live website or app.', 'Low conversion rates despite steady website traffic.', ['Heuristic UX evaluation', 'Checkout & form friction audit', 'Prioritized fix roadmap'], ['E-commerce & SaaS', 'Lead-gen websites'], 'UX Audits, Analytics'],
                    ['Responsive & Accessible Design', 'Ensure readable contrast, keyboard focus states, and mobile ergonomics across every breakpoint.', 'Small text and broken layouts excluding mobile users.', ['WCAG contrast checks', 'Touch-target sizing', 'Keyboard navigation states'], ['Public & enterprise sites', 'Healthcare & edtech'], 'WCAG Guidelines, CSS3'],
                ],
            ],

            'product-design' => [
                'eyebrow' => 'PRODUCT DESIGN SERVICES',
                'hero_img' => null,
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'End-to-end digital product strategy, MVP prototyping, user journey optimization, SaaS dashboard UX, and developer handoff.',
                'seo_title' => 'Digital Product Design Agency | MVP & SaaS UX – Tech Googly',
                'seo_desc' => 'End-to-end product strategy, MVP rapid prototyping, SaaS dashboard UX, developer handoff, and product modernization.',
                'tech' => ['React', 'Next.js', 'Tailwind CSS', 'Flutter', 'Laravel'],
                'sub_imgs' => [],
                'subs' => [
                    ['End-to-End Digital Product Strategy', 'Align product scope, core user value, and monetization flows before full-scale engineering.', 'Building bloated features users never adopt.', ['Scope & MVP prioritization', 'Information architecture', 'Feature roadmap'], ['Startup founders', 'New digital initiatives'], 'Product Strategy, IA'],
                    ['MVP Design & Rapid Prototyping', 'Go from idea to testable, investor-ready interactive prototype in focused design sprints.', 'Slow time-to-validation delaying market feedback.', ['Core-loop wireframes', 'Clickable demo flows', 'Fast iteration cycles'], ['Early-stage startups', 'Internal innovation teams'], 'Figma, Rapid Prototyping'],
                    ['User Journey & Flow Optimization', 'Streamline sign-up, onboarding, and multi-step checkout so users reach value with minimal friction.', 'Users abandoning onboarding halfway through.', ['Funnel step reduction', 'Clear empty & error states', 'Contextual guidance'], ['SaaS & marketplaces', 'FinTech & EdTech'], 'User Flows, UX'],
                    ['SaaS & Complex Dashboard UX', 'Organize dense tables, filters, charts, and role settings into calm, scannable enterprise interfaces.', 'Overwhelming admin screens requiring heavy user training.', ['Progressive disclosure', 'Smart table & filter UX', 'Clear data visualization'], ['B2B SaaS & ERPs', 'Analytics platforms'], 'Dashboard UX, Tailwind'],
                    ['Design-to-Development Handoff', 'Deliver clean, annotated Figma specs, responsive rules, and asset exports so engineers build accurately.', 'Misalignment between design mockups and shipped code.', ['Edge-case documentation', 'Responsive breakpoint specs', 'SVG & asset packages'], ['Engineering teams', 'Hybrid product squads'], 'Figma Dev Mode, Specs'],
                    ['Product Redesign & Modernization', 'Refresh dated software products with modern typography, intuitive navigation, and mobile responsiveness.', 'Legacy software losing deals to cleaner modern competitors.', ['UX audit + visual refresh', 'Incremental rollout plan', 'Zero workflow disruption'], ['Established SaaS products', 'Enterprise portals'], 'Modernization UX'],
                ],
            ],

            'digital-marketing' => [
                'eyebrow' => 'DIGITAL MARKETING SERVICES',
                'hero_img' => null,
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Performance marketing (Google & Meta Ads), social & content marketing, CRO, email & WhatsApp campaigns, and ROI analytics.',
                'seo_title' => 'Digital Marketing Agency | Performance Ads & CRO – Tech Googly',
                'seo_desc' => 'Google & Meta performance ads, social media marketing, CRO, email & WhatsApp campaigns, SEM/PPC, and ROI analytics.',
                'tech' => ['Next.js', 'Laravel', 'Tailwind CSS', 'WordPress'],
                'sub_imgs' => [],
                'subs' => [
                    ['Performance Marketing (Google & Meta Ads)', 'Structured search and social ad campaigns targeting high-intent buyers with clear cost-per-lead tracking.', 'Wasted ad spend from broad targeting and weak landing pages.', ['Audience & keyword segmentation', 'Ad creative testing', 'Conversion pixel tracking'], ['Local & national businesses', 'E-commerce & education'], 'Google Ads, Meta Ads'],
                    ['Social Media Management & Content Marketing', 'Consistent brand storytelling across LinkedIn, Instagram, Facebook, and YouTube tailored to your audience.', 'Inconsistent social presence failing to build brand recall.', ['Editorial content calendars', 'Brand-aligned creatives', 'Platform-specific formats'], ['Corporate & D2C brands', 'B2B companies'], 'Social Content, Reels/Posts'],
                    ['Conversion Rate Optimization (CRO)', 'Improve landing page headlines, trust signals, and form UX so more existing visitors become enquiries.', 'Paying for traffic that bounces without enquiring.', ['Landing page A/B improvements', 'Form friction reduction', 'CTA hierarchy tuning'], ['Lead-gen & SaaS sites', 'Online stores'], 'CRO, Analytics, UX'],
                    ['Email & WhatsApp Marketing Campaigns', 'Nurture leads, announce offers, and re-engage past customers with compliant, segmented messaging.', 'One-time visitors forgotten after leaving your website.', ['Segmented broadcast lists', 'Automated welcome flows', 'Engagement tracking'], ['Retail, clinics & institutes', 'B2B nurturing'], 'Email & WhatsApp APIs'],
                    ['Search Engine Marketing (SEM / PPC)', 'Capture active search demand immediately with tightly structured search campaigns and negative-keyword hygiene.', 'High CPCs from unoptimized broad-match ad groups.', ['Exact & phrase keyword groups', 'Ad extension setup', 'Dedicated landing pages'], ['High-intent local services', 'B2B software'], 'Google Search Ads'],
                    ['Marketing Analytics & ROI Tracking', 'Connect GA4, Tag Manager, and CRM lead sources so you see which campaigns actually drive qualified enquiries.', 'Guessing which marketing channel produces real leads.', ['GA4 & GTM event setup', 'UTM & CRM attribution', 'Monthly performance reports'], ['Marketing & founder teams', 'Multi-channel brands'], 'GA4, GTM, CRM Attribution'],
                ],
            ],

            'technical-seo' => [
                'eyebrow' => 'TECHNICAL SEO SERVICES',
                'hero_img' => null,
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Core Web Vitals optimization, crawlability audits, JSON-LD schema markup, mobile-first indexing, log analysis, and enterprise SEO.',
                'seo_title' => 'Technical SEO Services | Speed, Schema & Crawl Audits – Tech Googly',
                'seo_desc' => 'Core Web Vitals optimization, site architecture & crawl audits, schema markup, mobile-first indexing, and enterprise SEO.',
                'tech' => ['Laravel', 'Next.js', 'HTML5', 'CSS3', 'JavaScript', 'WordPress'],
                'sub_imgs' => [],
                'subs' => [
                    ['Core Web Vitals & Page Speed Optimization', 'Improve LCP, INP, and CLS by optimizing images, deferring non-critical scripts, and tuning server caching.', 'Slow websites hurting user experience and search crawl efficiency.', ['WebP/AVIF & lazy loading', 'CSS/JS bundle minification', 'Cache & CDN headers'], ['Content & e-commerce sites', 'Corporate portals'], 'Core Web Vitals, Vite, CDN'],
                    ['Site Architecture & Crawlability Audits', 'Fix broken links, redirect chains, orphan pages, and XML sitemaps so search bots index important URLs cleanly.', 'Crawl budget wasted on duplicate parameters and 404s.', ['XML sitemap & robots.txt', 'Canonical URL hygiene', 'Internal link structure'], ['Large multi-page sites', 'Post-redesign sites'], 'Crawl Audits, Sitemaps'],
                    ['Schema Markup & Structured Data', 'Implement valid JSON-LD for Organization, Service, Article, BreadcrumbList, and Product entities.', 'Missing rich context in search engine understanding.', ['Valid JSON-LD @graph', 'Zero duplicate layout schema', 'Rich result eligibility'], ['Corporate, blog & store sites', 'Local businesses'], 'JSON-LD, Schema.org'],
                    ['Mobile-First Indexing Optimization', 'Verify mobile DOM parity, viewport configuration, tap targets, and responsive imagery for mobile crawlers.', 'Desktop-only content hidden or broken on mobile crawlers.', ['Mobile DOM & content parity', 'Responsive image srcset', 'Clean mobile navigation'], ['All public websites', 'Regional & national brands'], 'Mobile-First SEO, HTML5'],
                    ['Log File Analysis & Error Resolution', 'Inspect server status codes, 4xx/5xx spikes, and bot crawl patterns to eliminate hidden indexing blockers.', 'Unnoticed server errors and redirect loops dropping pages.', ['404 & 500 error cleanup', '301 redirect mapping', 'Bot crawl frequency review'], ['High-traffic portals', 'Migrated websites'], 'Server Logs, 301 Redirects'],
                    ['International & Enterprise SEO Setup', 'Structure clean regional URLs, hreflang tags, and scalable CMS SEO templates for multi-region websites.', 'Duplicate content conflicts across regional or multi-category pages.', ['Hreflang & canonical rules', 'CMS SEO field templates', 'Clean slug governance'], ['Multi-region businesses', 'Large service catalogs'], 'Enterprise CMS, Hreflang'],
                ],
            ],

            'brand-growth-strategy' => [
                'eyebrow' => 'BRAND & GROWTH STRATEGY',
                'hero_img' => null,
                'intro_img' => '/images/techgoogly-office-team.webp',
                'short' => 'Brand positioning & messaging, GTM strategy, digital transformation consulting, competitor intelligence, and retention funnels.',
                'seo_title' => 'Brand & Digital Growth Strategy Consulting – Tech Googly',
                'seo_desc' => 'Brand positioning, go-to-market strategy, digital transformation consulting, competitor intelligence, and growth funnels.',
                'tech' => ['Laravel', 'Next.js', 'Tailwind CSS', 'WordPress'],
                'sub_imgs' => [],
                'subs' => [
                    ['Brand Positioning & Messaging', 'Clarify what you offer, who you serve, and why customers should choose you across website and sales collateral.', 'Vague messaging that fails to differentiate from competitors.', ['Value proposition framework', 'Service & offer hierarchy', 'Consistent brand tone'], ['Growing SMBs & startups', 'Rebranding companies'], 'Messaging Architecture'],
                    ['Go-To-Market (GTM) Strategy', 'Plan launch sequencing, digital channels, landing experiences, and CRM follow-ups for new products or markets.', 'Launching new software without a clear acquisition plan.', ['Target segment definition', 'Launch channel roadmap', 'Enquiry funnel readiness'], ['New SaaS & D2C launches', 'Regional expansion'], 'GTM Playbooks, Analytics'],
                    ['Digital Transformation Consulting', 'Map manual business processes and identify high-ROI software, website, and AI automation upgrades.', 'Disconnected tools slowing company growth and reporting.', ['Current-state workflow audit', 'Phased tech roadmap', 'Build-vs-integrate plan'], ['Traditional businesses', 'Scaling enterprises'], 'Systems & AI Consulting'],
                    ['Competitor & Market Intelligence', 'Benchmark competitor digital presence, service packaging, UX, and search positioning to spot clear gaps.', 'Making product and marketing decisions without market context.', ['Digital UX & SEO benchmark', 'Offer gap analysis', 'Positioning opportunities'], ['Competitive categories', 'New market entrants'], 'Market & Digital Audits'],
                    ['Customer Acquisition & Retention Funnels', 'Design connected touchpoints from first search click to enquiry, onboarding, and repeat engagement.', 'Leaky funnels losing leads after initial interest.', ['Multi-step funnel mapping', 'CRM & email/WhatsApp hooks', 'Retention touchpoints'], ['Service & subscription brands', 'E-commerce'], 'Funnel UX, CRM Sync'],
                    ['Data-Driven Growth Experimentation', 'Test landing copy, CTA placements, and campaign channels systematically using verified analytics data.', 'Relying on opinions instead of real user behaviour.', ['Hypothesis-led UI tests', 'Conversion metric tracking', 'Iterative optimization'], ['Growth-stage businesses', 'Digital products'], 'GA4, CRO Experiments'],
                ],
            ],
        ];

        foreach ($catalog as $slug => $cfg) {
            $srv = Service::where('slug', $slug)->first();
            if (!$srv) {
                continue;
            }

            $serviceTypes = [];
            $allFeatures = [];
            foreach ($cfg['subs'] as $idx => $sub) {
                [$stTitle, $stDesc, $stProblem, $stFeatures, $stUseCases, $stTech] = $sub;
                $num = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                $serviceTypes[] = [
                    'eyebrow' => "{$num} • SUB-SERVICE",
                    'title' => $stTitle,
                    'desc' => $stDesc . ' ' . $stProblem,
                    'features' => $stFeatures,
                    'use_cases' => $stUseCases,
                    'tech' => $stTech,
                    'img' => $cfg['sub_imgs'][$idx] ?? null,
                ];
                foreach ($stFeatures as $f) {
                    $allFeatures[] = $f;
                }
            }

            $srv->update([
                'eyebrow' => $cfg['eyebrow'],
                'heading_highlight' => $cfg['highlight'] ?? $srv->title,
                'short_description' => $cfg['short'],
                'featured_image' => $cfg['hero_img'],
                'intro_image' => $cfg['intro_img'],
                'og_image' => $cfg['hero_img'],
                'image_alt' => "{$srv->title} — {$cfg['short']}",
                'technologies' => $cfg['tech'],
                'features' => array_values(array_slice(array_unique($allFeatures), 0, 8)),
                'service_types' => $serviceTypes,
                'faqs' => $cfg['faqs'] ?? [
                    ['q' => "What does Tech Googly include in {$srv->title}?", 'a' => $cfg['short']],
                    ['q' => 'Can we customize which sub-services are included?', 'a' => 'Yes. We scope your project around the exact sub-services, integrations, and milestones your business needs.'],
                    ['q' => 'Do we own the delivered source code and assets?', 'a' => 'Yes. Upon milestone completion and settlement, full custom code and assets belong to your organization.'],
                    ['q' => 'How do we start a project?', 'a' => 'Click Discuss Your Project or Request Custom Quote to share your goals, and our engineering team will respond within 24 hours.'],
                ],
                'seo_title' => $cfg['seo_title'],
                'seo_description' => $cfg['seo_desc'],
                'focus_keyword' => $cfg['highlight'] ?? $srv->title,
                'og_title' => $cfg['seo_title'],
                'og_description' => $cfg['seo_desc'],
            ]);
        }
    }
}
