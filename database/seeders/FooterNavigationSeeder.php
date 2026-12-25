<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NavigationItem;
use App\Models\Service;
use App\Models\AiSolution;
use App\Models\Solution;
use App\Models\Industry;

class FooterNavigationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Check if top-level footer columns exist. If not, construct them.
        $existingColumns = NavigationItem::where('menu_location', 'footer')
            ->whereNull('parent_id')
            ->get();

        if ($existingColumns->isEmpty()) {
            // Delete flat legacy footer items if present to clean up migration
            NavigationItem::where('menu_location', 'like', 'footer_%')->delete();

            // Create Column 1: Company
            $colCompany = NavigationItem::create([
                'menu_location' => 'footer',
                'label' => 'Company',
                'sort_order' => 1,
                'status' => 'published',
            ]);

            $companyItems = [
                ['label' => 'About Us', 'route_name' => 'company.index', 'url' => '/company', 'sort_order' => 1],
                ['label' => 'Our Approach', 'url' => '/company#approach', 'sort_order' => 2],
                ['label' => 'Team', 'url' => '/company#team', 'sort_order' => 3],
                ['label' => 'Careers', 'url' => '/company#careers', 'sort_order' => 4],
                ['label' => 'Partners', 'url' => '/contact', 'sort_order' => 5],
                ['label' => 'Contact', 'route_name' => 'contact.index', 'url' => '/contact', 'sort_order' => 6],
            ];
            foreach ($companyItems as $item) {
                NavigationItem::create(array_merge($item, [
                    'menu_location' => 'footer',
                    'parent_id' => $colCompany->id,
                    'link_type' => isset($item['route_name']) ? 'internal_route' : 'external_url',
                    'status' => 'published',
                ]));
            }

            // Create Column 2: Services
            $colServices = NavigationItem::create([
                'menu_location' => 'footer',
                'label' => 'Services',
                'sort_order' => 2,
                'status' => 'published',
            ]);

            $serviceSlugs = [
                1 => ['label' => 'Web Development', 'slug' => 'web-development'],
                2 => ['label' => 'Mobile App Dev', 'slug' => 'mobile-app-development'],
                3 => ['label' => 'Software Engineering', 'slug' => 'software-development'],
                4 => ['label' => 'SaaS Platforms', 'slug' => 'saas-development'],
                5 => ['label' => 'UI/UX Design', 'slug' => 'ui-ux-design'],
                6 => ['label' => 'Digital Marketing', 'slug' => 'digital-marketing'],
                7 => ['label' => 'Cloud & DevOps', 'slug' => 'cloud-solutions'],
                8 => ['label' => 'Enterprise Security', 'slug' => 'crm-erp-solutions'],
            ];

            foreach ($serviceSlugs as $order => $data) {
                $service = Service::where('slug', $data['slug'])->first();
                NavigationItem::create([
                    'menu_location' => 'footer',
                    'parent_id' => $colServices->id,
                    'label' => $data['label'],
                    'link_type' => 'service',
                    'linkable_type' => $service ? Service::class : null,
                    'linkable_id' => $service ? $service->id : null,
                    'url' => $service ? route('services.show', $service->slug) : '/services/' . $data['slug'],
                    'sort_order' => $order,
                    'status' => 'published',
                ]);
            }

            // Create Column 3: AI & Solutions
            $colAi = NavigationItem::create([
                'menu_location' => 'footer',
                'label' => 'AI & Solutions',
                'sort_order' => 3,
                'status' => 'published',
            ]);

            $aiItems = [
                1 => ['label' => 'AI Development', 'route_name' => 'ai.index', 'url' => '/ai', 'link_type' => 'internal_route'],
                2 => ['label' => 'Autonomous AI Agents', 'slug' => 'ai-agents', 'type' => 'ai_solution', 'model' => AiSolution::class],
                3 => ['label' => 'RAG & Vector Systems', 'slug' => 'rag-knowledge-systems', 'type' => 'ai_solution', 'model' => AiSolution::class],
                4 => ['label' => 'AI Chatbots', 'slug' => 'ai-chatbots', 'type' => 'ai_solution', 'model' => AiSolution::class],
                5 => ['label' => 'Computer Vision', 'slug' => 'computer-vision', 'type' => 'ai_solution', 'model' => AiSolution::class],
                6 => ['label' => 'Voice AI', 'slug' => 'voice-ai', 'type' => 'ai_solution', 'model' => AiSolution::class],
                7 => ['label' => 'Business Automation', 'slug' => 'business-automation', 'type' => 'solution', 'model' => Solution::class],
                8 => ['label' => 'ERP & CRM Systems', 'slug' => 'erp-solutions', 'type' => 'solution', 'model' => Solution::class],
            ];

            foreach ($aiItems as $order => $data) {
                if (isset($data['model'])) {
                    $entity = ($data['model'])::where('slug', $data['slug'])->first();
                    $routeName = $data['type'] === 'ai_solution' ? 'ai.show' : 'solutions.show';
                    NavigationItem::create([
                        'menu_location' => 'footer',
                        'parent_id' => $colAi->id,
                        'label' => $data['label'],
                        'link_type' => $data['type'],
                        'linkable_type' => $entity ? $data['model'] : null,
                        'linkable_id' => $entity ? $entity->id : null,
                        'url' => $entity ? route($routeName, $entity->slug) : '/' . ($data['type'] === 'ai_solution' ? 'ai' : 'solutions') . '/' . $data['slug'],
                        'sort_order' => $order,
                        'status' => 'published',
                    ]);
                } else {
                    NavigationItem::create([
                        'menu_location' => 'footer',
                        'parent_id' => $colAi->id,
                        'label' => $data['label'],
                        'route_name' => $data['route_name'] ?? null,
                        'url' => $data['url'],
                        'link_type' => $data['link_type'],
                        'sort_order' => $order,
                        'status' => 'published',
                    ]);
                }
            }

            // Create Column 4: Industries
            $colIndustries = NavigationItem::create([
                'menu_location' => 'footer',
                'label' => 'Industries',
                'sort_order' => 4,
                'status' => 'published',
            ]);

            $industryItems = [
                1 => ['label' => 'Finance & FinTech', 'slug' => 'finance-fintech'],
                2 => ['label' => 'E-commerce', 'slug' => 'ecommerce-retail'],
                3 => ['label' => 'Healthcare', 'slug' => 'healthcare'],
                4 => ['label' => 'Real Estate', 'slug' => 'real-estate'],
                5 => ['label' => 'Education', 'slug' => 'education'],
                6 => ['label' => 'Travel', 'slug' => 'travel-hospitality'],
                7 => ['label' => 'Manufacturing', 'slug' => 'manufacturing'],
                8 => ['label' => 'Logistics', 'slug' => 'logistics'],
            ];

            foreach ($industryItems as $order => $data) {
                $industry = Industry::where('slug', $data['slug'])->first();
                NavigationItem::create([
                    'menu_location' => 'footer',
                    'parent_id' => $colIndustries->id,
                    'label' => $data['label'],
                    'link_type' => 'industry',
                    'linkable_type' => $industry ? Industry::class : null,
                    'linkable_id' => $industry ? $industry->id : null,
                    'url' => $industry ? route('industries.show', $industry->slug) : '/industries/' . $data['slug'],
                    'sort_order' => $order,
                    'status' => 'published',
                ]);
            }

            // Create Column 5: Explore
            $colExplore = NavigationItem::create([
                'menu_location' => 'footer',
                'label' => 'Explore',
                'sort_order' => 5,
                'status' => 'published',
            ]);

            $exploreItems = [
                1 => ['label' => 'Work / Case Studies', 'route_name' => 'work.index', 'url' => '/work', 'link_type' => 'portfolio'],
                2 => ['label' => 'Insights & Journal', 'route_name' => 'insights.index', 'url' => '/insights', 'link_type' => 'blog'],
                3 => ['label' => 'Pricing Models', 'route_name' => 'pricing.index', 'url' => '/pricing', 'link_type' => 'pricing'],
                4 => ['label' => 'Technology Stack', 'url' => '/#stack', 'link_type' => 'internal_route'],
                5 => ['label' => 'FAQ', 'url' => '/#faq', 'link_type' => 'faq'],
                6 => ['label' => "Let's Talk", 'route_name' => 'contact.index', 'url' => '/contact', 'link_type' => 'internal_route'],
            ];

            foreach ($exploreItems as $order => $data) {
                NavigationItem::create([
                    'menu_location' => 'footer',
                    'parent_id' => $colExplore->id,
                    'label' => $data['label'],
                    'route_name' => $data['route_name'] ?? null,
                    'url' => $data['url'],
                    'link_type' => $data['link_type'],
                    'sort_order' => $order,
                    'status' => 'published',
                ]);
            }
        }
    }
}
