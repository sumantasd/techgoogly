<?php

namespace Tests\Feature;

use Database\Seeders\HomepageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LegalPagesAndFooterTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_six_legal_pages_render_and_footer_links_exist(): void
    {
        Http::preventStrayRequests();
        $this->seed(HomepageSeeder::class);

        $legalRoutes = [
            'legal.privacy' => 'Privacy Policy',
            'legal.terms' => 'Terms &amp; Conditions',
            'legal.refund' => 'Return &amp; Refund Policy',
            'legal.cancellation' => 'Cancellation Policy',
            'legal.disclaimer' => 'Disclaimer',
            'legal.cookies' => 'Cookie Policy',
        ];

        $home = $this->get(route('home'))->assertOk();
        $home->assertSee('Legal &amp; Policies', false)
            ->assertSee('Tech Googly. All Rights Reserved.')
            ->assertSee('Digital Technology &bull; AI &bull; Business Solutions', false);
        foreach ($legalRoutes as $routeName => $label) {
            $home->assertSee(route($routeName), false);
            $home->assertSee($label, false);
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee($label, false)
                ->assertSee('2 No. Park Street Road, Near Surendra Cinema Hall, Ranaghat - 741201, West Bengal, India')
                ->assertSee('Grievance Officer, Tech Googly')
                ->assertSee('info@techgoogly.com')
                ->assertSee('+91 6295710238');
        }

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('Digital Personal Data Protection Act, 2023')
            ->assertSee('Digital Personal Data Protection Rules, 2025')
            ->assertSee('does not collect, process, or store full debit/credit card numbers, CVV codes, net-banking passwords, or UPI PINs');

        $this->get(route('legal.refund'))
            ->assertOk()
            ->assertSee('Consumer Protection Act, 2019');

        $this->get(route('legal.cookies'))
            ->assertOk()
            ->assertSee('does not operate third-party analytics trackers');

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee(route('legal.privacy'), false)
            ->assertSee(route('legal.cookies'), false);
    }

    public function test_business_address_alignment_in_contact_invoice_and_quotation_pdfs(): void
    {
        Http::preventStrayRequests();
        $fullAddress = '2 No. Park Street Road, Near Surendra Cinema Hall, Ranaghat - 741201, West Bengal, India';
        \App\Models\SiteSetting::set('office_address', $fullAddress);

        $branding = app(\App\Services\Finance\FinancialCalculationService::class)->getPdfBrandingData();
        $this->assertSame($fullAddress, $branding['address']);

        $this->get(route('contact.index'))
            ->assertOk()
            ->assertSee('Ranaghat');
    }
}
