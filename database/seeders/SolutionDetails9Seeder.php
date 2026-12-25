<?php

namespace Database\Seeders;

use App\Models\Solution;
use Illuminate\Database\Seeder;

class SolutionDetails9Seeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'ai-development-automation' => [
                'seo_title' => 'Enterprise AI Development & Automation Solutions | Tech Googly',
                'seo_description' => 'Custom LLM integration, predictive machine learning, and intelligent workflow automation engineered for businesses in West Bengal and across India.',
                'seo_keywords' => 'enterprise AI development, AI automation India, custom LLM integration, predictive analytics West Bengal',
                'short_description' => 'End-to-end enterprise AI integration combining custom LLMs, predictive models, and intelligent operational automation.',
                'description' => 'Tech Googly designs and deploys production-grade AI systems that embed directly into your existing web platforms, CRMs, and internal operations—turning unstructured data and manual bottlenecks into measurable speed and accuracy.',
                'features' => [
                    'Custom LLM & Prompt Pipeline Engineering with Token Guardrails',
                    'Predictive Analytics & Demand Forecasting Models',
                    'Automated Document Classification & Entity Extraction',
                    'Real-Time API Inference & Queue-Backed Processing',
                ],
                'benefits' => [
                    'Eliminate repetitive manual triage and data entry',
                    'Accelerate operational decision-making with live insights',
                    'Maintain strict data privacy and role-scoped access',
                    'Scale AI workloads predictably with cost monitoring',
                ],
                'use_cases' => [
                    'Automated enquiry classification and smart routing',
                    'Sales & inventory demand forecasting dashboards',
                    'Internal document summarization and drafting copilots',
                    'Quality & anomaly alerts across operational logs',
                ],
                'technologies' => ['Python', 'Laravel', 'Redis', 'MySQL', 'Docker', 'AWS'],
            ],
            'autonomous-ai-agents' => [
                'seo_title' => 'Autonomous AI Agents & Multi-Agent Orchestration | Tech Googly',
                'seo_description' => 'Deploy supervised autonomous AI agents with tool-calling APIs, multi-agent orchestration, and human-in-the-loop guardrails for enterprise workflows.',
                'seo_keywords' => 'autonomous AI agents, multi-agent orchestration India, tool-calling AI agents, enterprise agentops',
                'short_description' => 'Supervised task agents capable of triaging enquiries, querying databases, and executing multi-step business workflows with strict guardrails.',
                'description' => 'Unlike single-prompt chatbots, our autonomous AI agents plan multi-step tasks, invoke verified CRM/ERP APIs, cross-check outputs, and escalate edge cases to human supervisors with full audit logs.',
                'features' => [
                    'Multi-Agent Planner, Executor & Verifier Orchestration',
                    'Tool-Calling Connectors for CRM, ERP & Payment APIs',
                    'Deterministic State Machines & Retry Fallbacks',
                    'Human-in-the-Loop Approval Checkpoints & Audit Trails',
                ],
                'benefits' => [
                    'Automate complex multi-step operational workflows end to end',
                    'Prevent unauthorized actions with strict schema guardrails',
                    'Reduce turnaround time on research, sales, and support ops',
                    'Track every agent decision with full observability logs',
                ],
                'use_cases' => [
                    'Autonomous B2B lead research and CRM enrichment',
                    'Customer operations agents handling order & refund checks',
                    'Scheduled market & competitor intelligence briefings',
                    'Automated IT & internal helpdesk ticket resolution',
                ],
                'technologies' => ['Python', 'Laravel', 'Redis', 'MySQL', 'Docker', 'AWS'],
            ],
            'rag-knowledge-systems' => [
                'seo_title' => 'Enterprise RAG & Private Vector Knowledge Systems | Tech Googly',
                'seo_description' => 'Build private retrieval-augmented generation (RAG) systems over company PDFs, SOPs, and databases with hybrid search and verified source citations.',
                'seo_keywords' => 'enterprise RAG systems, private vector database search India, retrieval augmented generation, company wiki AI',
                'short_description' => 'Private enterprise knowledge search over internal PDFs, SOPs, and databases delivering accurate, citation-backed answers.',
                'description' => 'Unlock institutional knowledge trapped across thousands of PDFs, manuals, and spreadsheets. Our RAG architectures combine hybrid keyword + vector retrieval with department-level permissions and clickable citations.',
                'features' => [
                    'Automated PDF, DOCX & Wiki Ingestion & Chunking Pipelines',
                    'Hybrid BM25 + Vector Similarity Search Architecture',
                    'Department-Scoped Access Control (ACL) Filtering',
                    'Zero-Hallucination Grounding with Direct Source Citations',
                ],
                'benefits' => [
                    'Find verified answers across thousands of documents in seconds',
                    'Keep proprietary company data isolated and permission-controlled',
                    'Reduce onboarding time for new support and operations staff',
                    'Verify every AI response against its exact source page',
                ],
                'use_cases' => [
                    'Internal company SOP, HR policy, and engineering wiki assistant',
                    'Technical manual search for field engineers and support desks',
                    'Contract, compliance, and policy clause retrieval',
                    'Multi-modal search across invoices, PDFs, and structured tables',
                ],
                'technologies' => ['Python', 'Laravel', 'Redis', 'MySQL', 'Docker', 'AWS'],
            ],
            'ai-chatbots' => [
                'seo_title' => 'Custom AI Chatbots for Web, WhatsApp & Support | Tech Googly',
                'seo_description' => 'Deploy omnichannel AI chatbots for website, WhatsApp, and Instagram with CRM lead capture, order tracking, and seamless live human handoff.',
                'seo_keywords' => 'AI chatbots India, WhatsApp business AI chatbot, conversational lead generation bot, customer support chatbot',
                'short_description' => 'Domain-grounded conversational assistants for 24/7 customer support, lead qualification, e-commerce guidance, and live human handoff.',
                'description' => 'Engage visitors and customers instantaneously across your website, WhatsApp Business, and social channels. Our bots qualify leads into your CRM, look up live order status, and hand off seamlessly to human agents.',
                'features' => [
                    'Omnichannel Deployment across Web, WhatsApp & Instagram',
                    'Conversational Lead Qualification & Instant CRM Sync',
                    'Multilingual Text & Voice Support (English, Bengali, Hindi)',
                    'Confidence-Based Live Human Agent Takeover with Transcript',
                ],
                'benefits' => [
                    'Respond to customer enquiries 24/7 in under two seconds',
                    'Capture and qualify higher-intent leads than static forms',
                    'Lower repetitive L1 support volume for human teams',
                    'Maintain consistent brand tone grounded in your CMS catalog',
                ],
                'use_cases' => [
                    'E-commerce product discovery and live order-status assistants',
                    'Healthcare, education, and real estate appointment booking bots',
                    '24/7 WhatsApp Business customer care and FAQ automation',
                    'Interactive project-scope qualification for B2B service firms',
                ],
                'technologies' => ['Laravel', 'Python', 'React', 'Redis', 'MySQL'],
            ],
            'computer-vision-voice-ai' => [
                'seo_title' => 'Computer Vision, OCR & Voice AI Solutions | Tech Googly',
                'seo_description' => 'Automate document OCR extraction, visual quality inspection, and multilingual speech-to-text voice workflows with custom Computer Vision & Voice AI.',
                'seo_keywords' => 'computer vision solutions India, automated invoice OCR, voice AI speech to text, visual inspection AI',
                'short_description' => 'Automated document OCR, visual inspection intelligence, speech-to-text transcription, and voice-enabled operational workflows.',
                'description' => 'Turn images, scanned paperwork, and voice calls into structured, actionable database records. We engineer OCR pipelines, visual defect detection, and multilingual speech interfaces integrated directly with your backend.',
                'features' => [
                    'High-Accuracy Invoice, ID & Form OCR Data Extraction',
                    'Real-Time Object Detection & Visual Quality Inspection',
                    'Multilingual Speech-to-Text (STT) & Text-to-Speech (TTS)',
                    'Human-in-the-Loop Verification Queues for Low-Confidence Scans',
                ],
                'benefits' => [
                    'Eliminate manual keyboard entry from scanned PDFs and receipts',
                    'Standardize visual inspection and compliance verification',
                    'Enable hands-free voice reporting for field and warehouse teams',
                    'Push verified JSON payloads directly into ERP and accounting',
                ],
                'use_cases' => [
                    'Automated vendor invoice and KYC document digitization',
                    'Manufacturing defect detection and shelf/inventory audits',
                    'Call-center voice transcription and sentiment summaries',
                    'Voice-assisted mobile apps for logistics and healthcare',
                ],
                'technologies' => ['Python', 'Laravel', 'Docker', 'AWS', 'MySQL'],
            ],
            'business-automation' => [
                'seo_title' => 'Business Process Automation & Workflow Sync | Tech Googly',
                'seo_description' => 'Automate approvals, PDF invoicing, notifications, and cross-platform data syncing across CRM, ERP, and accounting tools.',
                'seo_keywords' => 'business automation solutions India, workflow automation West Bengal, automated invoicing approvals, API data sync',
                'short_description' => 'Eliminate repetitive manual processes across approvals, notifications, PDF invoicing, and cross-system data synchronization.',
                'description' => 'Connect your website, CRM, billing, and operations teams with deterministic, queue-backed automation pipelines—removing spreadsheet handoffs, missed follow-ups, and duplicate data entry.',
                'features' => [
                    'Rule-Based Multi-Level Approval & SLA Escalation Workflows',
                    'Cross-Platform Two-Way API & Webhook Synchronization',
                    'Automated PDF Invoice, Receipt & Report Generation',
                    'Scheduled Daily/Weekly Digests & Threshold Alerts',
                ],
                'benefits' => [
                    'Save hours of repetitive administrative work every week',
                    'Prevent human copy-paste errors across disconnected tools',
                    'Ensure every lead, order, and approval is tracked with audit logs',
                    'Scale operational volume without proportional headcount growth',
                ],
                'use_cases' => [
                    'Instant lead-to-CRM routing with WhatsApp & email follow-ups',
                    'Automated order-to-invoice-to-dispatch synchronization',
                    'Scheduled low-stock warnings and subscription renewal alerts',
                    'n8n, Make, and custom Laravel queue workflow pipelines',
                ],
                'technologies' => ['Laravel', 'Node.js', 'Redis', 'MySQL', 'Docker'],
            ],
            'erp-crm-systems' => [
                'seo_title' => 'Custom ERP & CRM Systems Development | Tech Googly',
                'seo_description' => 'Unify sales pipelines, customer 360 profiles, inventory, procurement, HRMS, and financial ledgers in one custom-built ERP & CRM platform.',
                'seo_keywords' => 'custom ERP CRM systems India, enterprise resource planning West Bengal, custom sales CRM inventory software',
                'short_description' => 'Unified sales pipelines, customer 360 management, multi-warehouse inventory, HRMS, and financial operations in one custom platform.',
                'description' => 'Replace fragmented spreadsheets and rigid per-seat SaaS subscriptions with a unified ERP & CRM platform engineered around your exact sales cycle, branch hierarchy, inventory rules, and GST billing.',
                'features' => [
                    'Custom Kanban Sales Pipelines & Customer 360 Interaction Logs',
                    'Multi-Warehouse Inventory, Procurement & GRN Tracking',
                    'HRMS Attendance, Leave & Automated Monthly Payroll Modules',
                    'Granular Role-Based Access Control (RBAC) & Audit Trails',
                ],
                'benefits' => [
                    'Zero per-user SaaS licensing lock-in as your team expands',
                    'Single source of truth across sales, stock, HR, and accounts',
                    'Real-time branch and executive profitability visibility',
                    'Seamless sync with Tally, payment gateways, and couriers',
                ],
                'use_cases' => [
                    'Multi-branch distribution, wholesale, and retail enterprises',
                    'Manufacturing BOM, work-order, and dispatch tracking',
                    'B2B service and sales organizations needing custom pipelines',
                    'Finance & operations teams automating GST invoicing & payouts',
                ],
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'React', 'Redis', 'Docker'],
            ],
            'cloud-architecture' => [
                'seo_title' => 'Enterprise Cloud Architecture, DevOps & Scaling | Tech Googly',
                'seo_description' => 'Design resilient AWS cloud infrastructure, Docker & Kubernetes deployments, CI/CD pipelines, and Redis caching for high-traffic web and AI apps.',
                'seo_keywords' => 'cloud architecture India, AWS DevOps Laravel scaling, Docker Kubernetes infrastructure, high availability cloud',
                'short_description' => 'Resilient cloud infrastructure, Docker/Kubernetes orchestration, CI/CD pipelines, Redis caching, and hardened security for mission-critical apps.',
                'description' => 'Keep your web platforms, SaaS products, and AI workloads fast, secure, and highly available. We architect load-balanced cloud environments with automated backups, zero-downtime deployments, and proactive observability.',
                'features' => [
                    'AWS & Multi-Region Cloud Infrastructure Provisioning',
                    'Docker Containerization & Kubernetes Auto-Scaling',
                    'Zero-Downtime CI/CD Pipelines & Automated Rollbacks',
                    'Nginx Hardening, SSL/TLS, WAF & Automated Encrypted Backups',
                ],
                'benefits' => [
                    'Handle traffic spikes smoothly without server slowdowns',
                    'Accelerate release velocity with automated testing and deploys',
                    'Protect customer data with network isolation and least-privilege IAM',
                    'Optimize cloud spend through right-sized compute and caching',
                ],
                'use_cases' => [
                    'Migrating legacy VPS/shared hosting apps to scalable AWS clusters',
                    'High-concurrency e-commerce and SaaS platform scaling',
                    'Containerized Python AI & Laravel microservice deployments',
                    '24/7 uptime monitoring, log aggregation, and disaster recovery',
                ],
                'technologies' => ['AWS', 'Docker', 'Kubernetes', 'Redis', 'MySQL', 'Laravel'],
            ],
        ];

        foreach ($data as $slug => $fields) {
            Solution::where('slug', $slug)->update($fields);
        }
    }
}
