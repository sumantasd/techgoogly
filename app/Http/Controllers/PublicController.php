<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\AiSolution;
use App\Models\ClientLogo;
use App\Models\Solution;
use App\Models\Industry;
use App\Models\PortfolioProject;
use App\Models\CaseStudy;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\Testimonial;
use App\Models\SuccessStory;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Lead;
use App\Models\PricingPlan;
use App\Models\SiteSetting;
use App\Models\Page;
use App\Models\HomepageSection;
use App\Services\SeoService;

class PublicController extends Controller
{
    /**
     * Display Homepage
     */
    public function home()
    {
        $homepageSections = HomepageSection::where('is_active', true)->orderBy('sort_order', 'asc')->get()->keyBy('section_key');
        
        $sectionOrder = [
            'hero',
            'capability_strip',
            'editorial_banner',
            'services',
            'capabilities_matrix',
            'ai_core',
            'ai_use_cases',
            'featured_work',
            'tech_stack',
            'sector_switcher',
            'process',
            'why_us',
            'blueprint',
            'insights',
            'faq',
            'cta'
        ];

        $services = Service::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $aiSolutions = AiSolution::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $solutions = Solution::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $industries = Industry::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $projects = PortfolioProject::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $insights = BlogPost::where('status', 'published')->orderBy('published_at', 'desc')->take(3)->get();
        $faqs = Faq::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $clientLogos = ClientLogo::active()->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->take(16)->get();

        $seo = SeoService::generate(null, [
            'title' => 'Custom Software Development & AI Engineering Company | Tech Googly',
            'description' => 'Tech Googly builds custom software, scalable web & mobile apps, SaaS platforms, and intelligent AI agents designed for ambitious enterprises globally.',
        ]);

        return view('pages.home', compact(
            'homepageSections',
            'sectionOrder',
            'services',
            'aiSolutions',
            'solutions',
            'industries',
            'projects',
            'insights',
            'faqs',
            'clientLogos',
            'seo'
        ));
    }

    /**
     * Display Work / Case Studies Portfolio
     */
    public function work()
    {
        $workSection = HomepageSection::firstOrCreate(
            ['section_key' => 'work_page'],
            [
                'title' => 'Work / Portfolio Page Settings',
                'sort_order' => 1,
                'is_active' => true,
                'content' => [
                    'eyebrow' => 'PORTFOLIO / OUR WORK',
                    'heading' => 'Selected Engineering Case Studies.',
                    'heading_highlight' => 'Case Studies.',
                    'description' => 'Explore custom digital products, intelligent AI systems, enterprise software, and scalable platforms engineered by Tech Googly.',
                    'primary_cta_text' => 'Start Your Project',
                    'primary_cta_url' => route('contact.index'),
                    'secondary_cta_text' => 'Explore Services',
                    'secondary_cta_url' => route('services.index'),
                    'positioning_pills' => ['WEB PLATFORMS', 'MOBILE APPS', 'AI AGENTS', 'ENTERPRISE CRM / ERP', 'CLOUD INFRASTRUCTURE'],
                    'cards' => [
                        ['title' => 'Custom Digital Products', 'subtitle' => 'Laravel & React'],
                        ['title' => 'AI & Intelligent Systems', 'subtitle' => 'Autonomous Task Agents'],
                        ['title' => 'Business Software', 'subtitle' => 'Custom CRM & ERP'],
                        ['title' => 'Cloud Infrastructure', 'subtitle' => 'Scalable DevOps'],
                    ],
                    'seo_title' => 'Selected Engineering Case Studies & Portfolio | Tech Googly',
                    'seo_description' => 'Explore enterprise software, AI systems, SaaS platforms, and custom digital products engineered by Tech Googly.',
                ]
            ]
        );

        $projects = PortfolioProject::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $featuredProjects = $projects->where('is_featured', true)->values();
        if ($featuredProjects->isEmpty()) {
            $featuredProjects = $projects->take(4);
        }
        $caseStudies = CaseStudy::where('status', 'published')->orderBy('id', 'desc')->get();
        $clientLogos = ClientLogo::active()->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->take(16)->get();

        $seo = SeoService::generate(null, [
            'title' => $workSection->getField('seo_title', 'Our Work — Digital Products, Software & AI Systems | Tech Googly'),
            'description' => $workSection->getField('seo_description', 'Explore how Tech Googly transforms business challenges into powerful digital products, intelligent software solutions and scalable technology platforms.'),
        ]);

        return view('pages.work.index', compact('workSection', 'projects', 'featuredProjects', 'caseStudies', 'clientLogos', 'seo'));
    }

    /**
     * Display Case Study Detail
     */
    public function workShow($slug)
    {
        $portfolioProject = PortfolioProject::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Related projects logic: manual selection OR same category fallback OR latest published
        $relatedProjects = collect();
        if (!empty($portfolioProject->related_project_ids) && is_array($portfolioProject->related_project_ids)) {
            $relatedProjects = PortfolioProject::where('status', 'published')
                ->whereIn('id', $portfolioProject->related_project_ids)
                ->where('id', '!=', $portfolioProject->id)
                ->get();
        }

        if ($relatedProjects->count() < 3) {
            $categoryFallback = PortfolioProject::where('status', 'published')
                ->where('category', $portfolioProject->category)
                ->where('id', '!=', $portfolioProject->id)
                ->whereNotIn('id', $relatedProjects->pluck('id')->toArray())
                ->take(3 - $relatedProjects->count())
                ->get();

            $relatedProjects = $relatedProjects->merge($categoryFallback);
        }

        if ($relatedProjects->count() < 3) {
            $latestFallback = PortfolioProject::where('status', 'published')
                ->where('id', '!=', $portfolioProject->id)
                ->whereNotIn('id', $relatedProjects->pluck('id')->toArray())
                ->take(3 - $relatedProjects->count())
                ->get();

            $relatedProjects = $relatedProjects->merge($latestFallback);
        }

        $seo = SeoService::generate($portfolioProject, [
            'title' => ($portfolioProject->seo_title ?: $portfolioProject->title) . ' | Tech Googly Case Study',
            'description' => $portfolioProject->seo_description ?: ($portfolioProject->short_description ?: $portfolioProject->title . ' case study engineered by Tech Googly.'),
        ]);

        return view('pages.work.show', compact('portfolioProject', 'relatedProjects', 'seo'));
    }

    public function services()
    {
        $servicesPageSection = HomepageSection::firstOrCreate(
            ['section_key' => 'services_page'],
            [
                'title' => 'Services Page Settings & Static Content',
                'sort_order' => 2,
                'is_active' => true,
                'content' => [
                    'hero_eyebrow' => 'ENGINEERING CAPABILITIES',
                    'hero_heading' => 'Software Engineering & Intelligent System Capabilities.',
                    'hero_heading_highlight' => 'Capabilities.',
                    'hero_description' => 'Architecting high-concurrency web platforms, mobile products, cloud infrastructure, SaaS systems, and autonomous AI task pipelines for global enterprise leaders.',
                    'hero_primary_cta_text' => 'Start Your Engineering Project →',
                    'hero_primary_cta_url' => route('contact.index'),
                    'hero_secondary_cta_text' => 'Explore Tech Ecosystem',
                    'hero_secondary_cta_url' => '#tech-ecosystem',
                    'excellence_eyebrow' => '01 • ENGINEERING EXCELLENCE',
                    'excellence_heading' => 'From first idea to production-grade digital systems.',
                    'excellence_heading_highlight' => 'production-grade digital systems.',
                    'excellence_description' => 'We combine modern frameworks, clean software architecture, and rigorous quality engineering to deliver software that scales effortlessly.',
                    'spectrum_eyebrow' => '02 • COMPLETE SPECTRUM',
                    'spectrum_heading' => 'Complete Engineering Capability Spectrum.',
                    'spectrum_heading_highlight' => 'Capability Spectrum.',
                    'spectrum_description' => 'Comprehensive software development capabilities tailored to meet complex business goals and technical benchmarks.',
                    'tech_eyebrow' => '03 • ENTERPRISE ECOSYSTEM',
                    'tech_heading' => 'Proven Enterprise Engineering Ecosystem.',
                    'tech_heading_highlight' => 'Engineering Ecosystem.',
                    'tech_description' => 'We leverage battle-tested technologies and modern cloud services to build resilient, maintainable software.',
                    'tech_list' => [
                        ['name' => 'Laravel 12 / PHP 8.4', 'category' => 'Backend & API', 'subtitle' => 'High-concurrency web apps, REST & GraphQL APIs'],
                        ['name' => 'React & Next.js', 'category' => 'Frontend Architecture', 'subtitle' => 'SSR, responsive UI design systems'],
                        ['name' => 'Vue.js & Nuxt', 'category' => 'Frontend Architecture', 'subtitle' => 'Reactive web applications & dashboards'],
                        ['name' => 'Flutter & React Native', 'category' => 'Mobile Platforms', 'subtitle' => 'Cross-platform iOS and Android apps'],
                        ['name' => 'MySQL & PostgreSQL', 'category' => 'Data Infrastructure', 'subtitle' => 'ACID ledgers & relational data schemas'],
                        ['name' => 'AWS & Cloudflare', 'category' => 'Cloud & DevOps', 'subtitle' => 'Serverless, CI/CD, CDN & edge security'],
                    ],
                    'cta_eyebrow' => 'START YOUR PROJECT',
                    'cta_heading' => 'Have a technology challenge? Let\'s design the right system for it.',
                    'cta_heading_highlight' => 'the right system for it.',
                    'cta_description' => 'Speak directly with Tech Googly technology architects to evaluate your software architecture or AI requirements.',
                    'cta_button_text' => 'Start Your Engineering Project →',
                    'cta_button_url' => route('contact.index'),
                    'seo_title' => 'Engineering Services & Capabilities | Tech Googly',
                    'seo_description' => 'Custom software engineering, AI agent implementation, SaaS platforms, and enterprise cloud architecture built by Tech Googly.',
                ]
            ]
        );

        $categories = ServiceCategory::where('status', 'published')->with(['services' => function($q) {
            $q->where('status', 'published')->with('imageMedia')->orderBy('sort_order', 'asc');
        }])->orderBy('sort_order', 'asc')->get();

        $services = Service::where('status', 'published')->with('imageMedia')->orderBy('sort_order', 'asc')->get();
        $projects = PortfolioProject::where('status', 'published')->orderBy('sort_order', 'asc')->take(3)->get();
        $faqs = Faq::where('status', 'published')->orderBy('sort_order', 'asc')->take(6)->get();

        $seo = SeoService::generate(null, [
            'title' => $servicesPageSection->getField('seo_title', 'Engineering Services & Capabilities | Tech Googly'),
            'description' => $servicesPageSection->getField('seo_description', 'Custom software engineering, AI agent implementation, SaaS platforms, and enterprise cloud solutions.'),
        ]);

        return view('pages.services.index', compact('servicesPageSection', 'categories', 'services', 'projects', 'faqs', 'seo'));
    }

    public function servicesShow($slug)
    {
        $aliases = [
            'web-development' => 'website-development',
            'software-development' => 'custom-software-engineering',
            'saas-development' => 'saas-platform-development',
            'cloud-solutions' => 'api-backend-development',
            'crm-erp-solutions' => 'crm-development',
        ];
        $resolvedSlug = $aliases[$slug] ?? $slug;

        $service = Service::where('slug', $resolvedSlug)->with('imageMedia')->first();

        if (!$service) {
            $service = Service::where('status', 'published')->with('imageMedia')->firstOrFail();
        }

        $relatedProjects = collect();
        if (!empty($service->related_portfolio_ids) && is_array($service->related_portfolio_ids)) {
            $relatedProjects = PortfolioProject::where('status', 'published')
                ->whereIn('id', $service->related_portfolio_ids)
                ->get();
        }

        if ($relatedProjects->count() < 3) {
            $fallback = PortfolioProject::where('status', 'published')
                ->whereNotIn('id', $relatedProjects->pluck('id')->toArray())
                ->take(3 - $relatedProjects->count())
                ->get();
            $relatedProjects = $relatedProjects->merge($fallback);
        }

        $relatedServices = collect();
        if (!empty($service->related_service_ids) && is_array($service->related_service_ids)) {
            $relatedServices = Service::where('status', 'published')
                ->whereIn('id', $service->related_service_ids)
                ->where('id', '!=', $service->id)
                ->get();
        }

        if ($relatedServices->count() < 3) {
            $fallbackServices = Service::where('status', 'published')
                ->where('id', '!=', $service->id)
                ->whereNotIn('id', $relatedServices->pluck('id')->toArray())
                ->take(3 - $relatedServices->count())
                ->get();
            $relatedServices = $relatedServices->merge($fallbackServices);
        }

        $seo = SeoService::generate($service, [
            'title' => ($service->seo_title ?: $service->title) . ($service->seo_title ? '' : ' | Tech Googly Engineering'),
            'description' => $service->seo_description ?: ($service->short_description ?: $service->title . ' services by Tech Googly'),
        ]);

        if ($service->slug === 'website-development') {
            $industries = Industry::where('status', 'published')->orderBy('sort_order', 'asc')->get();
            $websiteProjects = PortfolioProject::where('status', 'published')
                ->where(function ($q) {
                    $q->where('show_on_portfolio', true)
                      ->orWhere('show_on_featured', true)
                      ->orWhere('show_on_case_studies', true);
                })
                ->orderBy('sort_order', 'asc')
                ->take(3)
                ->get();
            $testimonials = Testimonial::where('status', 'published')->orderBy('sort_order', 'asc')->take(3)->get();

            return view('pages.services.website-development', compact('service', 'relatedProjects', 'relatedServices', 'industries', 'websiteProjects', 'testimonials', 'seo'));
        }

        $industries = Industry::where('status', 'published')->orderBy('sort_order', 'asc')->take(8)->get();
        $testimonials = Testimonial::where('status', 'published')->orderBy('sort_order', 'asc')->take(3)->get();

        return view('pages.services.show', compact('service', 'relatedProjects', 'relatedServices', 'industries', 'testimonials', 'seo'));
    }

    public function ai()
    {
        $aiSolutions = AiSolution::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $projects = PortfolioProject::where('status', 'published')->orderBy('sort_order', 'asc')->limit(3)->get();
        $industries = Industry::where('status', 'published')->orderBy('sort_order', 'asc')->limit(6)->get();
        $relatedServices = Service::where('status', 'published')
            ->whereIn('slug', ['ai-development', 'autonomous-ai-agents', 'rag-knowledge-systems', 'ai-chatbots'])
            ->get();
        $faqs = Faq::where('status', 'published')->orderBy('sort_order', 'asc')->limit(4)->get();

        $solution = (object) [
            'title' => 'AI Engineering Hub',
            'slug' => 'ai-engineering-hub',
            'short_description' => 'Unified AI engineering platform combining custom LLMs, autonomous agents, RAG pipelines, and enterprise governance.',
            'description' => 'Tech Googly’s AI Engineering Hub brings together model orchestration, private vector RAG, tool-calling agents, and production observability so your organization can deploy reliable AI across departments.',
            'features' => [
                'Multi-Model LLM Routing & Cost/Latency Telemetry',
                'Enterprise Vector RAG with Role-Scoped Document Access',
                'Supervised Autonomous Agents & API Tool-Calling',
                'Prompt Evaluation, Guardrails & Audit Logging',
            ],
            'benefits' => [
                'Accelerate AI deployment across sales, support, and operations',
                'Maintain strict enterprise data privacy and compliance',
                'Monitor model accuracy, token spend, and latency centrally',
                'Integrate seamlessly with Laravel, React, CRM, and ERP systems',
            ],
            'use_cases' => [
                'Centralized company AI workspace for internal teams',
                'Multi-department RAG knowledge assistants & workflow agents',
                'Automated document intelligence and customer support triage',
                'Enterprise AI governance, evaluation, and API gateway',
            ],
            'technologies' => ['Python', 'Laravel', 'React', 'Redis', 'Docker', 'AWS'],
        ];

        $seo = SeoService::generate(null, [
            'title' => 'Enterprise AI Engineering Hub | Agents, RAG & AgentOps – Tech Googly',
            'description' => 'Unified enterprise AI engineering hub for custom LLMs, autonomous AI agents, private vector RAG, and production AgentOps in India.',
        ]);

        return view('pages.ai.index', compact(
            'aiSolutions',
            'solution',
            'projects',
            'industries',
            'relatedServices',
            'faqs',
            'seo'
        ));
    }

    public function aiShow($slug)
    {
        $aiSolution = AiSolution::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $seo = SeoService::generate($aiSolution, [
            'title' => $aiSolution->title . ' — AI Solutions',
            'description' => $aiSolution->short_description,
        ]);

        return view('pages.ai.show', compact('aiSolution', 'seo'));
    }

    public function solutions()
    {
        $approvedSlugs = [
            'ai-development-automation',
            'autonomous-ai-agents',
            'rag-knowledge-systems',
            'ai-chatbots',
            'computer-vision-voice-ai',
            'business-automation',
            'erp-crm-systems',
            'cloud-architecture',
        ];

        $dbSolutions = Solution::where('status', 'published')
            ->whereIn('slug', $approvedSlugs)
            ->get()
            ->keyBy('slug');

        $solutions = collect($approvedSlugs)
            ->map(fn ($slug) => $dbSolutions->get($slug))
            ->filter()
            ->push((object) [
                'title' => 'AI Engineering Hub',
                'slug' => 'ai-engineering-hub',
                'short_description' => 'Unified AI engineering platform combining custom models, autonomous agents, RAG pipelines, and enterprise governance.',
                'description' => 'End-to-end AI engineering hub for designing, deploying, and monitoring production AI systems with strict security and observability.',
                'features' => ['Multi-Model AI Orchestration', 'Enterprise RAG & AgentOps', 'Production Guardrails'],
                'benefits' => ['Faster AI Delivery', 'Centralized Governance', 'Production Reliability'],
                'is_featured' => true,
            ])
            ->values();

        $featuredSlugs = [
            'ai-development-automation',
            'autonomous-ai-agents',
            'rag-knowledge-systems',
            'erp-crm-systems',
        ];
        $featuredSolutions = $solutions->whereIn('slug', $featuredSlugs)->values();

        $industries = Industry::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $projects = PortfolioProject::where('status', 'published')->orderBy('sort_order', 'asc')->limit(3)->get();
        $faqs = Faq::where('status', 'published')->orderBy('sort_order', 'asc')->limit(6)->get();

        $seo = SeoService::generate(null, [
            'title' => 'Enterprise Technology & AI Solutions | Tech Googly',
            'description' => 'Explore Tech Googly’s nine core enterprise solutions: AI Development, Autonomous AI Agents, RAG Systems, AI Chatbots, Computer Vision, Business Automation, ERP & CRM, Cloud Architecture, and AI Engineering Hub.',
        ]);

        return view('pages.solutions.index', compact(
            'solutions',
            'featuredSolutions',
            'industries',
            'projects',
            'faqs',
            'seo'
        ));
    }

    public function solutionsShow($slug)
    {
        $solution = Solution::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $projects = PortfolioProject::where('status', 'published')->orderBy('sort_order', 'asc')->limit(3)->get();
        $industries = Industry::where('status', 'published')->orderBy('sort_order', 'asc')->limit(6)->get();

        $serviceMap = [
            'ai-development-automation' => ['ai-development', 'workflow-automation', 'custom-software-engineering', 'api-backend-development'],
            'autonomous-ai-agents'      => ['autonomous-ai-agents', 'ai-development', 'workflow-automation', 'api-backend-development'],
            'rag-knowledge-systems'     => ['rag-knowledge-systems', 'ai-development', 'ai-chatbots', 'custom-software-engineering'],
            'ai-chatbots'               => ['ai-chatbots', 'rag-knowledge-systems', 'crm-development', 'website-development'],
            'computer-vision-voice-ai'  => ['ai-development', 'mobile-app-development', 'workflow-automation', 'custom-software-engineering'],
            'business-automation'       => ['workflow-automation', 'crm-development', 'erp-development', 'api-backend-development'],
            'erp-crm-systems'           => ['erp-development', 'crm-development', 'business-management-software', 'finance-accounting-systems'],
            'cloud-architecture'        => ['saas-platform-development', 'api-backend-development', 'custom-software-engineering', 'technical-seo'],
        ];
        $relSlugs = $serviceMap[$slug] ?? ['custom-software-engineering', 'ai-development', 'crm-development', 'saas-platform-development'];
        $relatedServices = Service::where('status', 'published')->whereIn('slug', $relSlugs)->get();
        $faqs = Faq::where('status', 'published')->orderBy('sort_order', 'asc')->limit(4)->get();

        $seo = SeoService::generate($solution, [
            'title' => $solution->seo_title ?: ($solution->title . ' | Tech Googly'),
            'description' => $solution->seo_description ?: $solution->short_description,
        ]);

        return view('pages.solutions.show', compact(
            'solution',
            'projects',
            'industries',
            'relatedServices',
            'faqs',
            'seo'
        ));
    }

    public function industries()
    {
        $industries = Industry::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $projects = PortfolioProject::where('status', 'published')->orderBy('sort_order', 'asc')->limit(3)->get();
        $faqs = Faq::where('status', 'published')->orderBy('sort_order', 'asc')->limit(5)->get();

        $seo = SeoService::generate(null, [
            'title' => 'Industries We Serve | Industry-Specific Software & AI Solutions – Tech Googly',
            'description' => 'Explore industry-specific custom software, web platforms, ERP/CRM systems, and AI automation solutions built by Tech Googly across 12 major industries.',
        ]);

        return view('pages.industries.index', compact('industries', 'projects', 'faqs', 'seo'));
    }

    public function industriesShow($slug)
    {
        $aliases = [
            'healthcare' => 'healthcare-lifesciences',
            'education' => 'education-edtech',
            'real-estate' => 'real-estate-construction',
            'travel-hospitality' => 'hospitality-tourism',
            'manufacturing' => 'manufacturing-supply-chain',
            'logistics' => 'logistics-transportation',
        ];
        $resolvedSlug = $aliases[$slug] ?? $slug;

        $industry = Industry::where('slug', $resolvedSlug)->where('status', 'published')->firstOrFail();
        $otherIndustries = Industry::where('status', 'published')->where('id', '!=', $industry->id)->orderBy('sort_order')->take(4)->get();
        $projects = PortfolioProject::where('status', 'published')->orderBy('sort_order', 'asc')->limit(3)->get();
        $seo = SeoService::generate($industry, [
            'title' => ($industry->seo_title ?: $industry->title . ' Sector Solutions') . ' — Tech Googly',
            'description' => $industry->seo_description ?: $industry->short_description,
        ]);

        return view('pages.industries.show', compact('industry', 'otherIndustries', 'projects', 'seo'));
    }

    public function workCaseStudies()
    {
        $projects = PortfolioProject::where('status', 'published')
            ->where('show_on_case_studies', true)
            ->orderBy('sort_order', 'asc')
            ->get();
        $seo = SeoService::generate(null, [
            'title' => 'Case Studies — Enterprise Software & AI Delivery | Tech Googly',
            'description' => 'In-depth engineering case studies detailing business challenges, technical architectures, and verified project delivery.',
        ]);

        return view('pages.work.case-studies', compact('projects', 'seo'));
    }

    public function workPortfolio()
    {
        $workSection = HomepageSection::where('section_key', 'work_page')->first();
        $projects = PortfolioProject::where('status', 'published')
            ->where('show_on_portfolio', true)
            ->orderBy('sort_order', 'asc')
            ->get();
        $categories = $projects->pluck('category')->filter()->unique()->values();
        $seo = SeoService::generate(null, [
            'title' => 'Portfolio — Digital Products We’ve Brought to Life | Tech Googly',
            'description' => 'Explore Tech Googly’s portfolio of custom websites, mobile apps, e-commerce platforms, SaaS systems, and AI automation.',
        ]);

        return view('pages.work.portfolio', compact('workSection', 'projects', 'categories', 'seo'));
    }

    public function workFeaturedProjects()
    {
        $workSection = HomepageSection::where('section_key', 'work_page')->first();
        $projects = PortfolioProject::where('status', 'published')
            ->where('show_on_featured', true)
            ->orderBy('sort_order', 'asc')
            ->get();
        $seo = SeoService::generate(null, [
            'title' => 'Featured Projects — Flagship Engineering | Tech Googly',
            'description' => 'Selected flagship web, mobile, SaaS, and AI engineering projects delivered by Tech Googly.',
        ]);

        return view('pages.work.featured-projects', compact('workSection', 'projects', 'seo'));
    }

    public function workSuccessStories()
    {
        $workSection = HomepageSection::where('section_key', 'work_page')->first();
        $stories = SuccessStory::published()
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();
        $seo = SeoService::generate(null, [
            'title' => 'Client Success Stories | Tech Googly',
            'description' => 'Documented business transformations and verified customer success stories delivered by Tech Googly.',
        ]);

        return view('pages.work.success-stories', compact('workSection', 'stories', 'seo'));
    }

    public function workSuccessStoryShow($slug)
    {
        $story = SuccessStory::published()->where('slug', $slug)->firstOrFail();
        $relatedStories = SuccessStory::published()
            ->where('id', '!=', $story->id)
            ->orderBy('sort_order', 'asc')
            ->take(3)
            ->get();
        $seo = SeoService::generate(null, [
            'title' => ($story->seo_title ?: $story->title) . ' — Success Story | Tech Googly',
            'description' => $story->seo_description ?: ($story->short_intro ?? $story->title),
        ]);

        return view('pages.work.success-story-show', compact('story', 'relatedStories', 'seo'));
    }

    public function insights(\Illuminate\Http\Request $request)
    {
        $categories = BlogCategory::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $search = trim((string) $request->query('q', ''));

        $baseQuery = BlogPost::published()->with('category')->orderBy('published_at', 'desc');
        if ($search !== '') {
            $searchPosts = (clone $baseQuery)->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            })->paginate(9)->withQueryString();
        } else {
            $searchPosts = null;
        }

        $featuredPost = (clone $baseQuery)->where('is_featured', true)->first() ?? (clone $baseQuery)->first();
        $techPosts = (clone $baseQuery)->whereHas('category', fn ($q) => $q->where('slug', 'technology-ai-insights'))->take(4)->get();
        $engPosts = (clone $baseQuery)->whereHas('category', fn ($q) => $q->where('slug', 'engineering-development'))->take(4)->get();
        $bizPosts = (clone $baseQuery)->whereHas('category', fn ($q) => $q->where('slug', 'business-digital-growth'))->take(4)->get();
        $previewFaqs = Faq::where('status', 'published')->with('category')->orderBy('sort_order', 'asc')->take(5)->get();

        $seo = SeoService::generate(null, [
            'title' => 'Insights & Journal — Technology, AI & Engineering | Tech Googly',
            'description' => 'Explore practical technology insights, engineering knowledge and business perspectives to make smarter digital decisions.',
        ]);

        return view('pages.insights.index', compact(
            'categories',
            'search',
            'searchPosts',
            'featuredPost',
            'techPosts',
            'engPosts',
            'bizPosts',
            'previewFaqs',
            'seo'
        ));
    }

    public function insightsJournal(\Illuminate\Http\Request $request)
    {
        $categories = BlogCategory::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $tags = \App\Models\BlogTag::where('status', 'active')->orderBy('name')->get();
        $search = trim((string) $request->query('q', ''));
        $activeCategory = trim((string) $request->query('category', ''));
        $activeTag = trim((string) $request->query('tag', ''));

        $query = BlogPost::published()->with(['category', 'blogTags'])->orderByDesc('published_at');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
        if ($activeCategory !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $activeCategory));
        }
        if ($activeTag !== '') {
            $query->where(function ($q) use ($activeTag) {
                $q->whereHas('blogTags', fn ($tq) => $tq->where('slug', $activeTag))
                  ->orWhereJsonContains('tags', $activeTag);
            });
        }

        $featuredPost = BlogPost::published()->with('category')->where('is_featured', true)->orderByDesc('published_at')->first()
            ?? BlogPost::published()->with('category')->orderByDesc('published_at')->first();

        $posts = $query->paginate(9)->withQueryString();

        $seo = SeoService::generate(null, [
            'title' => 'Insights & Journal Articles — Tech Googly',
            'description' => 'Browse all published engineering guides, AI insights, software architecture articles, and digital growth perspectives from Tech Googly.',
        ]);

        return view('pages.insights.journal', compact(
            'categories',
            'tags',
            'search',
            'activeCategory',
            'activeTag',
            'featuredPost',
            'posts',
            'seo'
        ));
    }

    public function insightsTechnology(\Illuminate\Http\Request $request)
    {
        return $this->renderInsightsArchive(
            $request,
            'technology-ai-insights',
            'pages.insights.technology-articles',
            'Technology & AI Insights — AI, Cloud & Emerging Tech | Tech Googly',
            'Explore AI, machine learning, RAG knowledge systems, cloud platforms and digital innovation from Tech Googly.'
        );
    }

    public function insightsEngineering(\Illuminate\Http\Request $request)
    {
        return $this->renderInsightsArchive(
            $request,
            'engineering-development',
            'pages.insights.engineering-blog',
            'Engineering & Development — Laravel & System Architecture | Tech Googly',
            'Technical knowledge, development practices, API security and software engineering guides from Tech Googly builders.'
        );
    }

    public function insightsCategory(\Illuminate\Http\Request $request, string $slug)
    {
        $category = BlogCategory::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return $this->renderInsightsArchive(
            $request,
            $category->slug,
            'pages.insights.category',
            $category->seo_title ?: ($category->name . ' — Tech Googly Insights'),
            $category->seo_description ?: ($category->description ?: 'Explore insights and articles from Tech Googly.')
        );
    }

    private function renderInsightsArchive(\Illuminate\Http\Request $request, string $categorySlug, string $view, string $defaultTitle, string $defaultDesc)
    {
        $categories = BlogCategory::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $activeCategory = $categories->firstWhere('slug', $categorySlug);
        $search = trim((string) $request->query('q', ''));

        $query = BlogPost::published()
            ->with('category')
            ->whereHas('category', fn ($q) => $q->where('slug', $categorySlug))
            ->orderBy('published_at', 'desc');

        $featuredPost = (clone $query)->where('is_featured', true)->first() ?? (clone $query)->first();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $query->paginate(9)->withQueryString();
        $seo = SeoService::generate($activeCategory, [
            'title' => $defaultTitle,
            'description' => $defaultDesc,
        ]);

        return view($view, compact('categories', 'activeCategory', 'search', 'featuredPost', 'posts', 'seo'));
    }

    public function insightsFaqs()
    {
        $categories = FaqCategory::with(['faqs' => fn ($q) => $q->where('status', 'published')->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get()
            ->filter(fn ($cat) => $cat->faqs->isNotEmpty())
            ->values();
        $faqs = Faq::where('status', 'published')->with('category')->orderBy('sort_order', 'asc')->get();
        $seo = SeoService::generate(null, [
            'title' => 'Frequently Asked Questions (FAQs) | Tech Googly',
            'description' => 'Clear answers about our software engineering process, IP ownership, timelines, and AI solutions.',
        ]);

        return view('pages.insights.faqs', compact('categories', 'faqs', 'seo'));
    }

    public function insightsShow($slug)
    {
        $post = BlogPost::published()->where('slug', $slug)->with('category')->firstOrFail();
        $relatedPosts = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$post->category_id ?? 0])
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
        $seo = SeoService::generate($post, [
            'title' => $post->seo_title ?: ($post->title . ' — Tech Googly Insights'),
            'description' => $post->seo_description ?: $post->excerpt,
        ]);

        return view('pages.insights.show', compact('post', 'relatedPosts', 'seo'));
    }

    public function company()
    {
        $industries = Industry::where('status', 'published')->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        $projects = PortfolioProject::where('status', 'published')->orderBy('sort_order', 'asc')->limit(3)->get();
        $teamMembers = \App\Models\TeamMember::active()->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();

        $seo = SeoService::generate(null, [
            'title' => 'Tech Googly — Software Engineering, AI & Digital Solutions Company',
            'description' => 'Tech Googly is a technology and software development company helping businesses transform ideas into scalable digital products, custom software, and intelligent AI solutions.',
        ]);

        return view('pages.company.index', compact('industries', 'projects', 'teamMembers', 'seo'));
    }

    public function companyAbout()
    {
        $clientLogos = ClientLogo::active()->orderBy('sort_order', 'asc')->take(16)->get();
        $industries = Industry::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $projects = PortfolioProject::where('status', 'published')->orderBy('sort_order', 'asc')->limit(3)->get();
        $teamMembers = \App\Models\TeamMember::active()->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        $seo = SeoService::generate(null, [
            'title' => 'About Tech Googly — Software & AI Development Company in West Bengal',
            'description' => 'About Tech Googly, a technology company in West Bengal delivering custom software development, web and mobile app development, AI development, and digital transformation solutions.',
        ]);

        return view('pages.company.about-us', compact('clientLogos', 'industries', 'projects', 'teamMembers', 'seo'));
    }

    public function companyApproach()
    {
        $seo = SeoService::generate(null, [
            'title' => 'Our Engineering Approach & Delivery Process — Tech Googly',
            'description' => 'Discover how Tech Googly delivers software projects from requirement discovery and UI/UX design to engineering, QA testing, deployment, and continuous support.',
        ]);

        return view('pages.company.our-approach', compact('seo'));
    }

    public function companyTeam()
    {
        $teamMembers = \App\Models\TeamMember::active()->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        $seo = SeoService::generate(null, [
            'title' => 'Our Leadership & Engineering Team — Tech Googly',
            'description' => 'Meet the leadership and technology team behind Tech Googly building scalable digital products, enterprise systems, and AI solutions.',
        ]);

        return view('pages.company.team', compact('teamMembers', 'seo'));
    }

    public function companyCareers()
    {
        $jobs = \App\Models\JobListing::active()->orderBy('sort_order', 'asc')->orderBy('id', 'desc')->get();
        $seo = SeoService::generate(null, [
            'title' => 'Careers at Tech Googly — Software, Design & AI Opportunities',
            'description' => 'Explore career opportunities, work culture, and open roles in software engineering, UI/UX design, digital marketing, and AI at Tech Googly.',
        ]);

        return view('pages.company.careers', compact('jobs', 'seo'));
    }

    public function submitCareerApplication(Request $request)
    {
        if ($request->filled('website_url')) {
            return back()->with('career_success', 'Thank you for your application.');
        }

        $validated = $request->validate([
            'job_listing_id' => 'nullable|exists:job_listings,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'linkedin_url' => 'nullable|url|max:500',
            'portfolio_url' => 'nullable|url|max:500',
            'cover_note' => 'nullable|string|max:3000',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $resumePath = $request->file('resume')->store('resumes', 'local');

        \App\Models\JobApplication::create([
            'job_listing_id' => $validated['job_listing_id'] ?? null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'portfolio_url' => $validated['portfolio_url'] ?? null,
            'cover_note' => $validated['cover_note'] ?? null,
            'resume_path' => $resumePath,
            'status' => 'new',
        ]);

        return back()->with('career_success', 'Thank you for applying! Our team will review your profile and resume.');
    }

    public function companyPartners()
    {
        $partners = \App\Models\Partner::active()->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        $seo = SeoService::generate(null, [
            'title' => 'Partners & Collaboration Ecosystem — Tech Googly',
            'description' => 'Partner with Tech Googly across custom software engineering, AI automation, digital agencies, and enterprise technology delivery.',
        ]);

        return view('pages.company.partners', compact('partners', 'seo'));
    }

    public function submitPartnerEnquiry(Request $request)
    {
        if ($request->filled('website_url')) {
            return back()->with('partner_success', 'Thank you for your partnership enquiry.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'partnership_type' => 'nullable|string|max:120',
            'message' => 'required|string|max:3000',
        ]);

        $fullMessage = $validated['message'];
        if (!empty($validated['partnership_type'])) {
            $fullMessage .= "\n\nPartnership Type: " . $validated['partnership_type'];
        }

        Lead::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['company'],
            'phone' => $validated['phone'] ?? null,
            'service_interest' => 'Partnership: ' . ($validated['partnership_type'] ?? 'General'),
            'message' => $fullMessage,
            'source' => 'partner_enquiry',
            'status' => 'new',
        ]);

        return back()->with('partner_success', 'Thank you! Your partnership enquiry has been received by our leadership team.');
    }

    public function companyClients()
    {
        $clientLogos = ClientLogo::active()->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        $industries = Industry::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $projects = PortfolioProject::where('status', 'published')->orderBy('sort_order', 'asc')->limit(6)->get();
        $testimonials = Testimonial::where('status', 'published')->orderBy('sort_order', 'asc')->get();
        $seo = SeoService::generate(null, [
            'title' => 'Our Clients & Featured Work — Tech Googly',
            'description' => 'Explore the businesses and growing brands powered by Tech Googly across web, mobile, ERP/CRM, and AI software engineering.',
        ]);

        return view('pages.company.our-clients', compact('clientLogos', 'industries', 'projects', 'testimonials', 'seo'));
    }

    public function pricing()
    {
        $universalNumerical = PricingPlan::published()
            ->where('service_group', 'universal')
            ->whereIn('tier_level', ['low', 'medium', 'high'])
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $universalCustom = PricingPlan::published()
            ->where('service_group', 'universal')
            ->where('tier_level', 'custom')
            ->first();
        $generalPlans = PricingPlan::published()
            ->where('service_group', 'general')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $serviceMap = PricingPlan::allServiceMap();
        $servicesBySlug = Service::with('imageMedia')
            ->whereIn('slug', array_keys($serviceMap))
            ->get()
            ->keyBy('slug');
        $seo = SeoService::generate(null, [
            'title' => 'Pricing Models — The Right Investment for Your Digital Growth | Tech Googly',
            'description' => 'Flexible technology investment options in USD & INR across all 20 Tech Googly services and dedicated engineering pods.',
        ]);

        return view('pages.pricing.index', compact('universalNumerical', 'universalCustom', 'generalPlans', 'serviceMap', 'servicesBySlug', 'seo'));
    }

    public function pricingService(string $serviceSlug)
    {
        $serviceMap = PricingPlan::allServiceMap();
        if (!isset($serviceMap[$serviceSlug])) {
            abort(404);
        }

        $meta = $serviceMap[$serviceSlug];
        $service = Service::where('slug', $serviceSlug)->first();
        $publishedPlans = PricingPlan::published()
            ->where('service_slug', $serviceSlug)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $tierPlans = [
            'low' => $publishedPlans->firstWhere('tier_level', 'low'),
            'medium' => $publishedPlans->firstWhere('tier_level', 'medium'),
            'high' => $publishedPlans->firstWhere('tier_level', 'high'),
        ];

        $hasAnyFeatured = $publishedPlans->contains(fn ($p) => (bool) $p->is_featured);
        $faqs = Faq::where('status', 'published')->orderBy('sort_order', 'asc')->limit(4)->get();
        $seo = SeoService::generate(null, [
            'title' => $meta['label'] . ' Pricing (USD & INR) | Tech Googly',
            'description' => 'Compare Starter, Professional, and Enterprise ' . $meta['label'] . ' packages in USD and INR, or request a tailored custom quote.',
        ]);

        return view('pages.pricing.service', compact('serviceSlug', 'meta', 'service', 'tierPlans', 'hasAnyFeatured', 'faqs', 'seo'));
    }

    public function pricingEngagement()
    {
        $faqs = Faq::where('status', 'published')->orderBy('sort_order', 'asc')->limit(5)->get();
        $seo = SeoService::generate(null, [
            'title' => 'Engagement Models — Fixed-Price, Dedicated Team & Retainer | Tech Googly',
            'description' => 'Explore flexible ways to work with Tech Googly: Fixed-Price Projects, Dedicated Development Teams, Discovery Sprints, Milestone Delivery, and Ongoing Support.',
        ]);

        return view('pages.pricing.engagement-models', compact('faqs', 'seo'));
    }

    public function pricingQuote(Request $request)
    {
        $services = Service::where('status', 'published')->orderBy('sort_order')->get(['id', 'title', 'slug']);
        $prefill = [
            'service' => $request->query('service'),
            'service_slug' => $request->query('service_slug'),
            'tier' => $request->query('tier'),
            'usd' => $request->query('usd'),
            'inr' => $request->query('inr'),
            'source_page' => $request->query('source_page'),
        ];
        $seo = SeoService::generate(null, [
            'title' => 'Request a Custom Quote | Tech Googly',
            'description' => 'Share your software, mobile app, or AI automation requirements to receive a tailored project proposal.',
        ]);

        return view('pages.pricing.request-custom-quote', compact('services', 'prefill', 'seo'));
    }

    public function contact()
    {
        $rawOffices = SiteSetting::get('office_locations');
        $offices = collect(is_string($rawOffices) ? json_decode($rawOffices, true) : (is_array($rawOffices) ? $rawOffices : []))
            ->filter(fn ($o) => !empty($o['is_published']) && !empty($o['address']))
            ->values();

        $services = Service::where('status', 'published')->orderBy('sort_order', 'asc')->get(['title', 'slug']);
        $faqs = Faq::where('status', 'published')->orderBy('sort_order', 'asc')->limit(4)->get();

        $seo = SeoService::generate(null, [
            'title' => 'Contact Us — Office & Project Enquiry | Tech Googly',
            'description' => 'Connect with Tech Googly at our primary office in Ranaghat, West Bengal, India. We deliver software, AI, and digital solutions for clients across India and worldwide.',
        ]);

        return view('pages.contact.index', compact('offices', 'services', 'faqs', 'seo'));
    }

    public function submitEnquiry(Request $request)
    {
        // Honeypot spam protection
        if ($request->filled('website_url')) {
            return redirect()->back()->with('enquiry_success', 'Thank you! Your enquiry has been received.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:120',
            'country_code' => 'nullable|string|max:12',
            'phone' => 'nullable|string|max:50',
            'service_interest' => 'nullable|string|max:255',
            'estimated_budget' => 'nullable|string|max:100',
            'preferred_currency' => 'nullable|in:USD,INR',
            'engagement_model' => 'nullable|string|max:120',
            'selected_tier' => 'nullable|string|max:120',
            'selected_usd' => 'nullable|string|max:100',
            'selected_inr' => 'nullable|string|max:100',
            'source_page' => 'nullable|string|max:255',
            'service_slug' => 'nullable|string|max:120',
            'attachment' => 'nullable|file|max:5120',
            'message' => 'required|string|max:5000',
            'source' => 'nullable|string|max:100',
        ]);

        $fullPhone = trim(($validated['country_code'] ?? '') . ' ' . ($validated['phone'] ?? ''));
        $messageBody = $validated['message'];
        if (!empty($validated['selected_tier'])) {
            $messageBody .= "\n\nSelected Package Tier: " . $validated['selected_tier']
                . ' (' . ($validated['selected_usd'] ?? '-') . ' / ' . ($validated['selected_inr'] ?? '-') . ')';
        }
        if (!empty($validated['source_page'])) {
            $messageBody .= "\nSource Page: " . $validated['source_page'];
        }
        if (!empty($validated['country'])) {
            $messageBody .= "\nCountry: " . $validated['country'];
        }
        if (!empty($validated['preferred_currency'])) {
            $messageBody .= "\nPreferred Currency: " . $validated['preferred_currency'];
        }
        if (!empty($validated['estimated_budget'])) {
            $messageBody .= "\nEstimated Budget (" . ($validated['preferred_currency'] ?? 'Selected Currency') . "): " . $validated['estimated_budget'];
        }
        if (!empty($validated['engagement_model'])) {
            $messageBody .= "\nPreferred Engagement Model: " . $validated['engagement_model'];
        }
        if ($request->hasFile('attachment')) {
            $attachPath = $request->file('attachment')->store('uploads/enquiries', 'public');
            $messageBody .= "\nAttachment: " . asset('storage/' . $attachPath);
        }

        $lead = Lead::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['company'] ?? null,
            'phone' => $fullPhone !== '' ? $fullPhone : null,
            'service_interest' => $validated['service_interest'] ?? 'General Enquiry',
            'message' => $messageBody,
            'source' => $validated['source'] ?? 'website',
            'status' => 'new',
        ]);

        if (config('zoho_cpaas.enabled')) {
            app(\App\Services\Email\TransactionalEmailService::class)->queueEventEmail(
                'admin_new_enquiry',
                config('zoho_cpaas.admin_alert_email', 'info@techgoogly.com'),
                'Tech Googly Admin',
                [
                    'name' => $lead->name,
                    'email' => $lead->email,
                    'service_interest' => $lead->service_interest,
                ],
                'admin-new-enquiry:' . $lead->id,
                $lead
            );
        }

        return redirect()->back()->with('enquiry_success', 'Thank you! Your enquiry has been received by our engineering team. We will respond within 24 hours.');
    }

    public function sitemap()
    {
        $urls = [
            url('/'),
            route('work.case-studies'),
            route('work.portfolio'),
            route('work.featured-projects'),
            route('work.success-stories'),
            route('services.index'),
            route('ai.index'),
            route('solutions.index'),
            route('industries.index'),
            route('company.about'),
            route('company.approach'),
            route('company.team'),
            route('company.careers'),
            route('company.partners'),
            route('company.clients'),
            route('company.contact'),
            route('insights.index'),
            route('insights.journal'),
            route('insights.technology'),
            route('insights.engineering'),
            route('insights.category', 'business-digital-growth'),
            route('insights.faqs'),
            route('pricing.index'),
            route('pricing.engagement'),
            route('pricing.quote'),
            route('legal.privacy'),
            route('legal.terms'),
            route('legal.refund'),
            route('legal.cancellation'),
            route('legal.disclaimer'),
            route('legal.cookies'),
        ];

        foreach (Service::where('status', 'published')->pluck('slug') as $slug) {
            $urls[] = route('services.show', $slug);
        }
        foreach (Solution::where('status', 'published')->pluck('slug') as $slug) {
            $urls[] = route('solutions.show', $slug);
        }
        foreach (Industry::where('status', 'published')->pluck('slug') as $slug) {
            $urls[] = route('industries.show', $slug);
        }
        foreach (PortfolioProject::where('status', 'published')->pluck('slug') as $slug) {
            $urls[] = route('work.show', $slug);
        }
        foreach (BlogPost::published()->pluck('slug') as $slug) {
            $urls[] = route('insights.show', $slug);
        }

        foreach (array_keys(PricingPlan::allServiceMap()) as $pSlug) {
            $urls[] = route('pricing.service', $pSlug);
        }

        $xml = view('pages.sitemap', ['urls' => array_unique($urls)])->render();
        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    public function legal(string $type)
    {
        $policies = config('legal_policies.policies', []);
        abort_unless(isset($policies[$type]), 404);

        $meta = $policies[$type];
        $business = config('legal_policies.business', []);
        $lastUpdated = config('legal_policies.last_updated', '28 December 2026');
        $contactEmail = SiteSetting::get('contact_email', config('brand.contact.email', 'info@techgoogly.com'));
        $contactPhone = SiteSetting::get('contact_phone', config('brand.contact.phone', '+91 6295710238'));
        $officeAddress = $business['address'] ?? '2 No. Park Street Road, Near Surendra Cinema Hall, Ranaghat - 741201, West Bengal, India';

        return view('pages.legal.show', compact(
            'type',
            'meta',
            'business',
            'lastUpdated',
            'contactEmail',
            'contactPhone',
            'officeAddress',
            'policies'
        ));
    }
}
