<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Media;
use Illuminate\Support\Str;

class ServiceMediaSeeder extends Seeder
{
    public function run(): void
    {
        $serviceImages = [
            'web-development' => [
                'name' => 'Website Development & Platforms',
                'url' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80',
                'alt_text' => 'High-concurrency web platforms engineered by Tech Googly',
            ],
            'mobile-app-development' => [
                'name' => 'Mobile App Development',
                'url' => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=1200&q=80',
                'alt_text' => 'Cross-platform iOS and Android mobile applications by Tech Googly',
            ],
            'software-development' => [
                'name' => 'Custom Software Engineering',
                'url' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80',
                'alt_text' => 'Bespoke enterprise software engineering team by Tech Googly',
            ],
            'saas-development' => [
                'name' => 'SaaS & Cloud Solutions',
                'url' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80',
                'alt_text' => 'Multi-tenant commercial SaaS and cloud infrastructure by Tech Googly',
            ],
            'ai-development' => [
                'name' => 'AI Development & Automation',
                'url' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=1200&q=80',
                'alt_text' => 'Autonomous AI task agents and machine learning pipelines by Tech Googly',
            ],
            'ecommerce-development' => [
                'name' => 'E-commerce Platforms',
                'url' => 'https://images.unsplash.com/photo-1556742049-0a67daf40954?auto=format&fit=crop&w=1200&q=80',
                'alt_text' => 'Scalable digital commerce platforms by Tech Googly',
            ],
            'crm-erp-solutions' => [
                'name' => 'Enterprise CRM & ERP Systems',
                'url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
                'alt_text' => 'Enterprise CRM dashboard and ERP business software by Tech Googly',
            ],
            'cloud-solutions' => [
                'name' => 'Cloud Architecture & DevOps',
                'url' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1200&q=80',
                'alt_text' => 'High-availability cloud infrastructure and serverless DevOps by Tech Googly',
            ],
            'ui-ux-design' => [
                'name' => 'UI/UX & Product Design',
                'url' => 'https://images.unsplash.com/photo-1581291518857-4e27b48ff24e?auto=format&fit=crop&w=1200&q=80',
                'alt_text' => 'Human-centric UI/UX product design systems by Tech Googly',
            ],
            'digital-marketing' => [
                'name' => 'Digital Marketing & Growth',
                'url' => 'https://images.unsplash.com/photo-1533750349088-cd871a92f312?auto=format&fit=crop&w=1200&q=80',
                'alt_text' => 'Technical SEO and digital growth engineering by Tech Googly',
            ],
        ];

        foreach ($serviceImages as $slug => $data) {
            $media = Media::updateOrCreate(
                ['name' => $data['name']],
                [
                    'file_name' => Str::slug($data['name']) . '.jpg',
                    'mime_type' => 'image/jpeg',
                    'path' => $data['url'],
                    'disk' => 'public',
                    'size' => 102400,
                    'alt_text' => $data['alt_text'],
                    'user_id' => \App\Models\User::value('id'),
                ]
            );

            Service::where('slug', $slug)->update([
                'image_media_id' => $media->id,
                'featured_image' => $data['url'],
                'card_image' => $data['url'],
                'image_alt' => $data['alt_text'],
            ]);
        }
    }
}
