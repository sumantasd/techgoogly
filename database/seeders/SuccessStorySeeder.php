<?php

namespace Database\Seeders;

use App\Models\SuccessStory;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class SuccessStorySeeder extends Seeder
{
    public function run(): void
    {
        $stories = [
            [
                'slug' => 'apex-wealth-global-analytics-transformation',
                'title' => 'Real-Time Investment Analytics & Portfolio Reporting Platform',
                'client_name' => 'Apex Wealth Global',
                'industry' => 'Finance & FinTech',
                'cover_image' => 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=1200&q=80',
                'short_intro' => 'Replacing fragmented manual spreadsheets with a unified, role-secured wealth analytics and client reporting platform.',
                'business_background' => 'Apex Wealth Global needed a modern digital platform to consolidate portfolio data and provide institutional clients with clear reporting.',
                'initial_challenges' => 'Portfolio data was scattered across disconnected reporting tools, delaying client updates and creating manual reconciliation work.',
                'technology_strategy' => 'We designed a modular Laravel and MySQL backend with cached analytics views and strict role-based access control.',
                'solution_delivered' => 'Delivered an integrated wealth analytics portal featuring live portfolio summaries, automated report generation, and multi-tier permissions.',
                'implementation_highlights' => ['Role-based client and advisor dashboards', 'Automated PDF & structured portfolio reporting', 'Hardened authentication and audit logging'],
                'verified_results' => ['Consolidated portfolio reporting into one centralized web platform', 'Eliminated manual spreadsheet reconciliation steps'],
                'testimonial_quote' => Testimonial::where('company', 'Apex Wealth Global')->value('testimonial'),
                'testimonial_author' => 'Marcus Vance',
                'testimonial_designation' => Testimonial::where('company', 'Apex Wealth Global')->value('designation'),
                'sort_order' => 1,
                'status' => 'published',
            ],
            [
                'slug' => 'omniretail-international-commerce-platform',
                'title' => 'Scalable Multi-Vendor E-Commerce & Order Operations Suite',
                'client_name' => 'OmniRetail International',
                'industry' => 'E-Commerce & Retail',
                'cover_image' => 'https://images.unsplash.com/photo-1556742049-0a67daf40954?auto=format&fit=crop&w=1200&q=80',
                'short_intro' => 'Modernizing multi-vendor storefront management, inventory sync, and checkout reliability for growing retail operations.',
                'business_background' => 'OmniRetail International required a scalable online commerce architecture capable of coordinating multiple product lines and vendor workflows.',
                'initial_challenges' => 'Legacy storefront limitations slowed mobile checkout and made multi-vendor catalog updates difficult.',
                'technology_strategy' => 'Engineered a responsive web commerce system with Redis-backed caching, clean vendor controls, and streamlined checkout.',
                'solution_delivered' => 'Built a unified e-commerce platform with vendor catalog management, real-time stock updates, and mobile-optimized checkout.',
                'implementation_highlights' => ['Responsive mobile-first storefront UI', 'Centralized vendor & inventory management', 'Automated order status notifications'],
                'verified_results' => ['Unified vendor catalog and order workflows in a single system', 'Improved mobile shopping accessibility across devices'],
                'testimonial_quote' => Testimonial::where('company', 'OmniRetail International')->value('testimonial'),
                'testimonial_author' => 'Elena Rostova',
                'testimonial_designation' => Testimonial::where('company', 'OmniRetail International')->value('designation'),
                'sort_order' => 2,
                'status' => 'published',
            ],
            [
                'slug' => 'healthdata-systems-ai-document-intelligence',
                'title' => 'AI Document Intelligence & Structured Knowledge Workflow',
                'client_name' => 'HealthData Systems',
                'industry' => 'Healthcare & Lifesciences',
                'cover_image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'short_intro' => 'Automating document extraction, classification, and searchable knowledge retrieval for operational teams.',
                'business_background' => 'HealthData Systems manages high volumes of structured and unstructured operational documents requiring accurate indexing.',
                'initial_challenges' => 'Manual document review and data entry created bottlenecks and slowed down internal information retrieval.',
                'technology_strategy' => 'Combined OCR/document parsing pipelines with permission-aware RAG search and human-in-the-loop verification.',
                'solution_delivered' => 'Deployed an AI document intelligence workspace that extracts key fields, indexes content securely, and accelerates team search.',
                'implementation_highlights' => ['Automated PDF & document field extraction', 'Permission-aware semantic search', 'Human review queue with audit trail'],
                'verified_results' => ['Streamlined document intake and searchable indexing', 'Reduced repetitive manual data entry across teams'],
                'testimonial_quote' => Testimonial::where('company', 'HealthData Systems')->value('testimonial'),
                'testimonial_author' => 'Dr. Aris Thorne',
                'testimonial_designation' => Testimonial::where('company', 'HealthData Systems')->value('designation'),
                'sort_order' => 3,
                'status' => 'published',
            ],
        ];

        foreach ($stories as $s) {
            SuccessStory::updateOrCreate(['slug' => $s['slug']], $s);
        }
    }
}
