<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLeadsController;
use App\Http\Controllers\Admin\AdminProfileController;

// Public Website Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');

// Legal & Policy Pages
Route::get('/privacy-policy', [PublicController::class, 'legal'])->defaults('type', 'privacy')->name('legal.privacy');
Route::get('/terms-and-conditions', [PublicController::class, 'legal'])->defaults('type', 'terms')->name('legal.terms');
Route::get('/return-and-refund-policy', [PublicController::class, 'legal'])->defaults('type', 'refund')->name('legal.refund');
Route::get('/cancellation-policy', [PublicController::class, 'legal'])->defaults('type', 'cancellation')->name('legal.cancellation');
Route::get('/disclaimer', [PublicController::class, 'legal'])->defaults('type', 'disclaimer')->name('legal.disclaimer');
Route::get('/cookie-policy', [PublicController::class, 'legal'])->defaults('type', 'cookies')->name('legal.cookies');

// Work & Case Studies (4 Pages + Project Detail)
Route::get('/work', [PublicController::class, 'work'])->name('work.index');
Route::get('/work/case-studies', [PublicController::class, 'workCaseStudies'])->name('work.case-studies');
Route::get('/work/portfolio', [PublicController::class, 'workPortfolio'])->name('work.portfolio');
Route::get('/work/featured-projects', [PublicController::class, 'workFeaturedProjects'])->name('work.featured-projects');
Route::get('/work/success-stories', [PublicController::class, 'workSuccessStories'])->name('work.success-stories');
Route::get('/work/success-stories/{slug}', [PublicController::class, 'workSuccessStoryShow'])->name('work.success-stories.show');
Route::get('/work/{slug}', [PublicController::class, 'workShow'])->name('work.show');

// Services (21 Pages: All Services + 20 Service Detail Pages)
Route::get('/services', [PublicController::class, 'services'])->name('services.index');
Route::get('/services/{slug}', [PublicController::class, 'servicesShow'])->name('services.show');

// AI Engineering Hub & Solutions (9 Pages)
Route::get('/ai', [PublicController::class, 'ai'])->name('ai.index');
Route::get('/ai/{slug}', [PublicController::class, 'aiShow'])->name('ai.show');
Route::get('/solutions', [PublicController::class, 'solutions'])->name('solutions.index');
Route::get('/solutions/ai-engineering-hub', [PublicController::class, 'ai'])->name('solutions.ai-hub');
Route::get('/solutions/{slug}', [PublicController::class, 'solutionsShow'])->name('solutions.show');

// Industries (12 Approved Categories)
Route::get('/industries', [PublicController::class, 'industries'])->name('industries.index');
Route::get('/industries/{slug}', [PublicController::class, 'industriesShow'])->name('industries.show');

// Company (7 Pages in exact order: About Us -> Our Approach -> Team -> Careers -> Partners -> Our Clients -> Contact)
Route::get('/company', [PublicController::class, 'company'])->name('company.index');
Route::get('/company/about-us', [PublicController::class, 'companyAbout'])->name('company.about');
Route::get('/company/our-approach', [PublicController::class, 'companyApproach'])->name('company.approach');
Route::get('/company/team', [PublicController::class, 'companyTeam'])->name('company.team');
Route::get('/company/careers', [PublicController::class, 'companyCareers'])->name('company.careers');
Route::post('/company/careers/apply', [PublicController::class, 'submitCareerApplication'])->name('company.careers.apply');
Route::get('/company/partners', [PublicController::class, 'companyPartners'])->name('company.partners');
Route::post('/company/partners/enquire', [PublicController::class, 'submitPartnerEnquiry'])->name('company.partners.enquire');
Route::get('/company/our-clients', [PublicController::class, 'companyClients'])->name('company.clients');
Route::get('/company/contact', [PublicController::class, 'contact'])->name('company.contact');

// Insights & Blog (Hub, Category Archives, FAQs & Article Detail)
Route::get('/insights', [PublicController::class, 'insights'])->name('insights.index');
Route::get('/insights/journal', [PublicController::class, 'insightsJournal'])->name('insights.journal');
Route::permanentRedirect('/insights/insights-journal', '/insights/journal')->name('insights.journal.legacy');
Route::get('/insights/technology-articles', [PublicController::class, 'insightsTechnology'])->name('insights.technology');
Route::get('/insights/engineering-blog', [PublicController::class, 'insightsEngineering'])->name('insights.engineering');
Route::get('/insights/category/{slug}', [PublicController::class, 'insightsCategory'])->name('insights.category');
Route::get('/insights/faqs', [PublicController::class, 'insightsFaqs'])->name('insights.faqs');
Route::get('/insights/{slug}', [PublicController::class, 'insightsShow'])->name('insights.show');

// Pricing (3 Main Pages + 20 Service-Specific Pricing URLs)
Route::get('/pricing', [PublicController::class, 'pricing'])->name('pricing.index');
Route::permanentRedirect('/pricing/pricing-models', '/pricing')->name('pricing.models');
Route::get('/pricing/services/{serviceSlug}', [PublicController::class, 'pricingService'])->name('pricing.service');
Route::get('/pricing/engagement-models', [PublicController::class, 'pricingEngagement'])->name('pricing.engagement');
Route::get('/pricing/request-custom-quote', [PublicController::class, 'pricingQuote'])->name('pricing.quote');

// Contact & Form Submissions (CRM Lead Integration)
Route::get('/contact', [PublicController::class, 'contact'])->name('contact.index');
Route::post('/contact', [PublicController::class, 'submitEnquiry'])->name('contact.submit');

// Secret Admin Login Route (configured via ADMIN_LOGIN_PATH in .env)
$adminLoginPath = config('admin.login_path');
if (is_string($adminLoginPath) && preg_match(config('admin.login_path_pattern', '/^adm-[a-f0-9]{32}$/'), $adminLoginPath)) {
    Route::get('/' . $adminLoginPath, [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/' . $adminLoginPath, [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.attempt');
}

// Unified Portal Authentication & Invitation Setup
Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

Route::get('/portal/setup-password/{token}', [\App\Http\Controllers\Auth\PortalInvitationController::class, 'showSetupForm'])->name('portal.setup-password');
Route::post('/portal/setup-password', [\App\Http\Controllers\Auth\PortalInvitationController::class, 'completeSetup'])->middleware('throttle:5,1')->name('portal.setup-password.submit');

// Protected Customer Portal (Phase 2)
Route::prefix('client')->middleware(['auth', 'role:customer'])->name('client.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Client\ClientDashboardController::class, 'index'])->name('dashboard');
    Route::get('/projects', [\App\Http\Controllers\Client\ClientProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [\App\Http\Controllers\Client\ClientProjectController::class, 'show'])->name('projects.show');
    Route::get('/quotations', [\App\Http\Controllers\Client\ClientFinanceController::class, 'quotations'])->name('quotations.index');
    Route::get('/quotations/{quotation}', [\App\Http\Controllers\Client\ClientFinanceController::class, 'showQuotation'])->name('quotations.show');
    Route::get('/quotations/{quotation}/pdf', [\App\Http\Controllers\Client\ClientFinanceController::class, 'quotationPdf'])->name('quotations.pdf');
    Route::post('/quotations/{quotation}/respond', [\App\Http\Controllers\Client\ClientFinanceController::class, 'respondQuotation'])->name('quotations.respond');
    Route::get('/invoices', [\App\Http\Controllers\Client\ClientFinanceController::class, 'invoices'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [\App\Http\Controllers\Client\ClientFinanceController::class, 'showInvoice'])->name('invoices.show');
    Route::get('/invoices/{invoice}/pdf', [\App\Http\Controllers\Client\ClientFinanceController::class, 'invoicePdf'])->name('invoices.pdf');
    Route::get('/payments', [\App\Http\Controllers\Client\ClientFinanceController::class, 'payments'])->name('payments.index');
    Route::get('/receipts', [\App\Http\Controllers\Client\ClientFinanceController::class, 'receipts'])->name('receipts.index');
    Route::get('/receipts/{receipt}', [\App\Http\Controllers\Client\ClientFinanceController::class, 'showReceipt'])->name('receipts.show');
    Route::get('/receipts/{receipt}/pdf', [\App\Http\Controllers\Client\ClientFinanceController::class, 'receiptPdf'])->name('receipts.pdf');
    Route::get('/dues', [\App\Http\Controllers\Client\ClientFinanceController::class, 'dues'])->name('dues.index');
    Route::get('/milestones', [\App\Http\Controllers\Client\ClientPaymentGatewayController::class, 'milestones'])->name('milestones.index');
    Route::get('/renewals', [\App\Http\Controllers\Client\ClientPaymentGatewayController::class, 'renewals'])->name('renewals.index');
    Route::get('/renewals/{renewal}', [\App\Http\Controllers\Client\ClientPaymentGatewayController::class, 'showRenewal'])->name('renewals.show');
    Route::get('/kyc', [\App\Http\Controllers\Client\ClientKycController::class, 'index'])->name('kyc.index');
    Route::post('/kyc', [\App\Http\Controllers\Client\ClientKycController::class, 'save'])->name('kyc.save');
    Route::get('/kyc/documents/{document}/download', [\App\Http\Controllers\Client\ClientKycController::class, 'downloadDocument'])->name('kyc.documents.download');
    Route::get('/tickets', [\App\Http\Controllers\Client\ClientSupportTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [\App\Http\Controllers\Client\ClientSupportTicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [\App\Http\Controllers\Client\ClientSupportTicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [\App\Http\Controllers\Client\ClientSupportTicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [\App\Http\Controllers\Client\ClientSupportTicketController::class, 'reply'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/reopen', [\App\Http\Controllers\Client\ClientSupportTicketController::class, 'reopen'])->name('tickets.reopen');
    Route::get('/tickets/attachments/{attachment}/download', [\App\Http\Controllers\Client\ClientSupportTicketController::class, 'downloadAttachment'])->name('tickets.attachments.download');
    Route::get('/services/{type}/{id}', [\App\Http\Controllers\Client\ClientPaymentGatewayController::class, 'showService'])->name('services.show');
    Route::get('/pay/invoice/{invoice}', [\App\Http\Controllers\Client\ClientPaymentGatewayController::class, 'previewInvoice'])->name('pay.invoice.preview');
    Route::post('/pay/invoice/{invoice}', [\App\Http\Controllers\Client\ClientPaymentGatewayController::class, 'initiateInvoice'])->name('pay.invoice.initiate');
    Route::post('/pay/milestone/{milestone}', [\App\Http\Controllers\Client\ClientPaymentGatewayController::class, 'initiateMilestone'])->name('pay.milestone.initiate');
    Route::post('/pay/renewal/{renewal}', [\App\Http\Controllers\Client\ClientPaymentGatewayController::class, 'initiateRenewal'])->name('pay.renewal.initiate');
    Route::get('/payments/checkout/{transaction}', [\App\Http\Controllers\Client\ClientPaymentGatewayController::class, 'checkout'])->name('payments.checkout');
    Route::match(['get', 'post'], '/payments/callback/{transaction}', [\App\Http\Controllers\Client\ClientPaymentGatewayController::class, 'callback'])->name('payments.callback');
    Route::post('/payments/cancel/{transaction}', [\App\Http\Controllers\Client\ClientPaymentGatewayController::class, 'cancel'])->name('payments.cancel');
    Route::get('/profile', [\App\Http\Controllers\Client\ClientProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [\App\Http\Controllers\Client\ClientProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [\App\Http\Controllers\Client\ClientProfileController::class, 'updatePassword'])->name('profile.password');
});

// Protected Partner Portal (Phase 2)
Route::prefix('partner')->middleware(['auth', 'role:partner'])->name('partner.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Partner\PartnerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/customers', [\App\Http\Controllers\Partner\PartnerCustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [\App\Http\Controllers\Partner\PartnerCustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [\App\Http\Controllers\Partner\PartnerCustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}', [\App\Http\Controllers\Partner\PartnerCustomerController::class, 'show'])->name('customers.show');

    // Customer Financial History (Read-Only)
    Route::get('/invoices/{invoice}', [\App\Http\Controllers\Partner\PartnerFinanceController::class, 'showInvoice'])->name('invoices.show');
    Route::get('/invoices/{invoice}/pdf', [\App\Http\Controllers\Partner\PartnerFinanceController::class, 'invoicePdf'])->name('invoices.pdf');
    Route::post('/invoices/{invoice}/pay', [\App\Http\Controllers\Partner\PartnerServiceController::class, 'payInvoice'])->name('invoices.pay');
    Route::get('/receipts/{receipt}', [\App\Http\Controllers\Partner\PartnerFinanceController::class, 'showReceipt'])->name('receipts.show');
    Route::get('/receipts/{receipt}/pdf', [\App\Http\Controllers\Partner\PartnerFinanceController::class, 'receiptPdf'])->name('receipts.pdf');
    Route::get('/projects', [\App\Http\Controllers\Partner\PartnerProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [\App\Http\Controllers\Partner\PartnerProjectController::class, 'show'])->name('projects.show');
    Route::get('/milestones', [\App\Http\Controllers\Partner\PartnerProjectController::class, 'milestones'])->name('milestones.index');
    Route::get('/project-progress', [\App\Http\Controllers\Partner\PartnerProjectController::class, 'progress'])->name('projects.progress');

    // Services & Partner-Initiated Renewals
    Route::get('/services', [\App\Http\Controllers\Partner\PartnerServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{customerId}/{type}/{id}', [\App\Http\Controllers\Partner\PartnerServiceController::class, 'show'])->name('services.show');
    Route::post('/services/{customerId}/{type}/{id}/renew', [\App\Http\Controllers\Partner\PartnerServiceController::class, 'initiateServiceRenewal'])->name('services.renew');
    Route::get('/renewals', [\App\Http\Controllers\Partner\PartnerServiceController::class, 'renewals'])->name('services.renewals');
    Route::post('/renewals/{renewal}/pay', [\App\Http\Controllers\Partner\PartnerServiceController::class, 'initiateRenewal'])->name('renewals.pay');
    Route::get('/payments/checkout/{transaction}', [\App\Http\Controllers\Partner\PartnerServiceController::class, 'checkout'])->name('payments.checkout');
    Route::match(['get', 'post'], '/payments/callback/{transaction}', [\App\Http\Controllers\Partner\PartnerServiceController::class, 'callback'])->name('payments.callback');
    Route::post('/payments/cancel/{transaction}', [\App\Http\Controllers\Partner\PartnerServiceController::class, 'cancel'])->name('payments.cancel');
    Route::post('/payments/reconcile/{transaction}', [\App\Http\Controllers\Partner\PartnerServiceController::class, 'reconcile'])->name('payments.reconcile');

    // Finance & Commission
    Route::get('/commissions', [\App\Http\Controllers\Partner\PartnerCommissionController::class, 'index'])->name('commissions.index');
    Route::get('/payouts', [\App\Http\Controllers\Partner\PartnerCommissionController::class, 'payouts'])->name('commissions.payouts');
    Route::get('/outstanding-balance', [\App\Http\Controllers\Partner\PartnerCommissionController::class, 'outstanding'])->name('commissions.outstanding');

    // Support & Notifications
    Route::get('/tickets', [\App\Http\Controllers\Partner\PartnerSupportController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [\App\Http\Controllers\Partner\PartnerSupportController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [\App\Http\Controllers\Partner\PartnerSupportController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [\App\Http\Controllers\Partner\PartnerSupportController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [\App\Http\Controllers\Partner\PartnerSupportController::class, 'reply'])->name('tickets.reply');
    Route::get('/tickets/attachments/{attachment}/download', [\App\Http\Controllers\Partner\PartnerSupportController::class, 'downloadAttachment'])->name('tickets.attachments.download');
    Route::get('/notifications', [\App\Http\Controllers\Partner\PartnerSupportController::class, 'notifications'])->name('notifications.index');

    // Partner KYC
    Route::get('/kyc', [\App\Http\Controllers\Partner\PartnerKycController::class, 'index'])->name('kyc.index');
    Route::get('/kyc/submit', [\App\Http\Controllers\Partner\PartnerKycController::class, 'submit'])->name('kyc.submit');
    Route::post('/kyc', [\App\Http\Controllers\Partner\PartnerKycController::class, 'save'])->name('kyc.save');
    Route::get('/kyc/history', [\App\Http\Controllers\Partner\PartnerKycController::class, 'history'])->name('kyc.history');
    Route::get('/kyc/documents/{document}/download', [\App\Http\Controllers\Partner\PartnerKycController::class, 'downloadDocument'])->name('kyc.documents.download');

    Route::get('/profile', [\App\Http\Controllers\Partner\PartnerProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [\App\Http\Controllers\Partner\PartnerProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [\App\Http\Controllers\Partner\PartnerProfileController::class, 'updatePassword'])->name('profile.password');
});

// Public Payment Gateway & Email Webhooks (Signature-Verified, CSRF-Exempt)
Route::post('/webhooks/payments/{gateway}', [\App\Http\Controllers\Webhook\PaymentWebhookController::class, 'handle'])->name('webhooks.payments');

Route::post('/webhooks/zoho-cpaas', [\App\Http\Controllers\Webhooks\ZohoCpaasWebhookController::class, 'handle'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class, \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('webhooks.zoho_cpaas');

// Admin Panel Routes
Route::prefix('admin')->group(function () {
    // Logout & Password Reset Routes (Rate-Limited)
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::get('/forgot-password', [AdminAuthController::class, 'showForgotPasswordForm'])->name('admin.password.request');
    Route::post('/forgot-password', [AdminAuthController::class, 'sendResetLinkEmail'])->middleware('throttle:3,5')->name('admin.password.email');
    Route::get('/reset-password/{token}', [AdminAuthController::class, 'showResetPasswordForm'])->name('admin.password.reset');
    Route::post('/reset-password', [AdminAuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('admin.password.update');

    // Protected Admin & Permitted Staff Routes
    Route::middleware(['auth', 'role:admin,staff'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard.alias');
        
        // Leads & Enquiries Management (Requires Leads Permission)
        Route::middleware('permission:leads.view,leads.create,leads.update')->group(function () {
            Route::get('/leads', [AdminLeadsController::class, 'index'])->name('admin.leads.index');
            Route::post('/leads', [AdminLeadsController::class, 'store'])->name('admin.leads.store');
            Route::put('/leads/{lead}', [AdminLeadsController::class, 'update'])->name('admin.leads.update');
            Route::post('/leads/{lead}/status', [AdminLeadsController::class, 'updateStatus'])->name('admin.leads.status');
        });

        // Customer Management (Phase 2 — Permission Controlled)
        Route::prefix('customers')->name('admin.customers.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'index'])->middleware('permission:customers.view')->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'create'])->middleware('permission:customers.create')->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'store'])->middleware('permission:customers.create')->name('store');
            Route::get('/{customer}', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'show'])->middleware('permission:customers.view')->name('show');
            Route::get('/{customer}/edit', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'edit'])->middleware('permission:customers.update')->name('edit');
            Route::put('/{customer}', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'update'])->middleware('permission:customers.update')->name('update');
            Route::post('/{customer}/toggle-status', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'toggleStatus'])->middleware('permission:customers.update')->name('toggle-status');
            Route::post('/{customer}/approve', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'approve'])->middleware('permission:customers.update')->name('approve');
            Route::post('/{customer}/invite', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'invite'])->middleware('permission:customers.manage_login')->name('invite');
            Route::post('/{customer}/assign-partner', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'assignPartner'])->middleware('permission:customers.assign_partner')->name('assign-partner');
            Route::post('/{customer}/revoke-partner/{assignmentId}', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'revokePartner'])->middleware('permission:customers.assign_partner')->name('revoke-partner');
        });

        // Channel Partner Management (Phase 2 & 3 — Permission Controlled)
        Route::prefix('partners')->name('admin.partners.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminPartnerController::class, 'index'])->middleware('permission:partners.view')->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\AdminPartnerController::class, 'create'])->middleware('permission:partners.create')->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AdminPartnerController::class, 'store'])->middleware('permission:partners.create')->name('store');
            Route::get('/{partner}', [\App\Http\Controllers\Admin\AdminPartnerController::class, 'show'])->middleware('permission:partners.view')->name('show');
            Route::get('/{partner}/edit', [\App\Http\Controllers\Admin\AdminPartnerController::class, 'edit'])->middleware('permission:partners.update')->name('edit');
            Route::put('/{partner}', [\App\Http\Controllers\Admin\AdminPartnerController::class, 'update'])->middleware('permission:partners.update')->name('update');
            Route::post('/{partner}/verify', [\App\Http\Controllers\Admin\AdminPartnerController::class, 'verify'])->middleware('permission:partners.update')->name('verify');
            Route::post('/{partner}/reject', [\App\Http\Controllers\Admin\AdminPartnerController::class, 'reject'])->middleware('permission:partners.update')->name('reject');
            Route::post('/{partner}/toggle-status', [\App\Http\Controllers\Admin\AdminPartnerController::class, 'toggleStatus'])->middleware('permission:partners.update')->name('toggle-status');
            Route::post('/{partner}/invite', [\App\Http\Controllers\Admin\AdminPartnerController::class, 'invite'])->middleware('permission:partners.update')->name('invite');
        });

        // Staff Management (Phase 3 — Permission Controlled)
        Route::prefix('staff')->name('admin.staff.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminStaffController::class, 'index'])->middleware('permission:staff.view')->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\AdminStaffController::class, 'create'])->middleware('permission:staff.create')->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AdminStaffController::class, 'store'])->middleware('permission:staff.create')->name('store');
            Route::get('/{staff}', [\App\Http\Controllers\Admin\AdminStaffController::class, 'show'])->middleware('permission:staff.view')->name('show');
            Route::get('/{staff}/edit', [\App\Http\Controllers\Admin\AdminStaffController::class, 'edit'])->middleware('permission:staff.update')->name('edit');
            Route::put('/{staff}', [\App\Http\Controllers\Admin\AdminStaffController::class, 'update'])->middleware('permission:staff.update')->name('update');
            Route::post('/{staff}/toggle-status', [\App\Http\Controllers\Admin\AdminStaffController::class, 'toggleStatus'])->middleware('permission:staff.update')->name('toggle-status');
        });

        // Phase C — Service Renewal Management & Recurring Billing Automation
        Route::prefix('renewals')->name('admin.renewals.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminRenewalController::class, 'index'])->middleware('permission:renewals.view')->name('index');
            Route::post('/sync', [\App\Http\Controllers\Admin\AdminRenewalController::class, 'sync'])->middleware('permission:renewals.create')->name('sync');
            Route::get('/settings', [\App\Http\Controllers\Admin\AdminRenewalController::class, 'settings'])->middleware('permission:renewals.manage')->name('settings');
            Route::post('/settings', [\App\Http\Controllers\Admin\AdminRenewalController::class, 'updateSettings'])->middleware('permission:renewals.manage')->name('settings.update');
            Route::get('/{renewal}', [\App\Http\Controllers\Admin\AdminRenewalController::class, 'show'])->middleware('permission:renewals.view')->name('show');
            Route::post('/{renewal}/generate-invoice', [\App\Http\Controllers\Admin\AdminRenewalController::class, 'generateInvoice'])->middleware('permission:renewals.update')->name('generate-invoice');
            Route::post('/{renewal}/mark-renewed', [\App\Http\Controllers\Admin\AdminRenewalController::class, 'markRenewed'])->middleware('permission:renewals.update')->name('mark-renewed');
            Route::post('/{renewal}/waive', [\App\Http\Controllers\Admin\AdminRenewalController::class, 'waive'])->middleware('permission:renewals.update')->name('waive');
            Route::post('/{renewal}/cancel', [\App\Http\Controllers\Admin\AdminRenewalController::class, 'cancel'])->middleware('permission:renewals.update')->name('cancel');
        });

        // Phase B — Business Operations & Service Lifecycle Management
        Route::prefix('domains')->name('admin.domains.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminDomainController::class, 'index'])->middleware('permission:domains.view')->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\AdminDomainController::class, 'create'])->middleware('permission:domains.create')->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AdminDomainController::class, 'store'])->middleware('permission:domains.create')->name('store');
            Route::get('/{domain}', [\App\Http\Controllers\Admin\AdminDomainController::class, 'show'])->middleware('permission:domains.view')->name('show');
            Route::get('/{domain}/edit', [\App\Http\Controllers\Admin\AdminDomainController::class, 'edit'])->middleware('permission:domains.update')->name('edit');
            Route::put('/{domain}', [\App\Http\Controllers\Admin\AdminDomainController::class, 'update'])->middleware('permission:domains.update')->name('update');
            Route::delete('/{domain}', [\App\Http\Controllers\Admin\AdminDomainController::class, 'destroy'])->middleware('permission:domains.delete')->name('destroy');
        });

        Route::prefix('hosting')->name('admin.hosting.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminHostingController::class, 'index'])->middleware('permission:hosting.view')->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\AdminHostingController::class, 'create'])->middleware('permission:hosting.create')->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AdminHostingController::class, 'store'])->middleware('permission:hosting.create')->name('store');
            Route::get('/{hosting}', [\App\Http\Controllers\Admin\AdminHostingController::class, 'show'])->middleware('permission:hosting.view')->name('show');
            Route::get('/{hosting}/edit', [\App\Http\Controllers\Admin\AdminHostingController::class, 'edit'])->middleware('permission:hosting.update')->name('edit');
            Route::put('/{hosting}', [\App\Http\Controllers\Admin\AdminHostingController::class, 'update'])->middleware('permission:hosting.update')->name('update');
            Route::delete('/{hosting}', [\App\Http\Controllers\Admin\AdminHostingController::class, 'destroy'])->middleware('permission:hosting.delete')->name('destroy');
        });

        Route::prefix('integrations')->name('admin.integrations.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminIntegrationController::class, 'index'])->middleware('permission:integrations.view')->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\AdminIntegrationController::class, 'create'])->middleware('permission:integrations.create')->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AdminIntegrationController::class, 'store'])->middleware('permission:integrations.create')->name('store');
            Route::get('/{integration}', [\App\Http\Controllers\Admin\AdminIntegrationController::class, 'show'])->middleware('permission:integrations.view')->name('show');
            Route::get('/{integration}/edit', [\App\Http\Controllers\Admin\AdminIntegrationController::class, 'edit'])->middleware('permission:integrations.update')->name('edit');
            Route::put('/{integration}', [\App\Http\Controllers\Admin\AdminIntegrationController::class, 'update'])->middleware('permission:integrations.update')->name('update');
            Route::delete('/{integration}', [\App\Http\Controllers\Admin\AdminIntegrationController::class, 'destroy'])->middleware('permission:integrations.delete')->name('destroy');
        });

        Route::prefix('amc')->name('admin.amc.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminMaintenanceContractController::class, 'index'])->middleware('permission:amc.view')->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\AdminMaintenanceContractController::class, 'create'])->middleware('permission:amc.create')->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AdminMaintenanceContractController::class, 'store'])->middleware('permission:amc.create')->name('store');
            Route::get('/{amc}', [\App\Http\Controllers\Admin\AdminMaintenanceContractController::class, 'show'])->middleware('permission:amc.view')->name('show');
            Route::get('/{amc}/edit', [\App\Http\Controllers\Admin\AdminMaintenanceContractController::class, 'edit'])->middleware('permission:amc.update')->name('edit');
            Route::put('/{amc}', [\App\Http\Controllers\Admin\AdminMaintenanceContractController::class, 'update'])->middleware('permission:amc.update')->name('update');
            Route::delete('/{amc}', [\App\Http\Controllers\Admin\AdminMaintenanceContractController::class, 'destroy'])->middleware('permission:amc.delete')->name('destroy');
        });

        Route::prefix('contracts')->name('admin.contracts.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminContractController::class, 'index'])->middleware('permission:contracts.view')->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\AdminContractController::class, 'create'])->middleware('permission:contracts.create')->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AdminContractController::class, 'store'])->middleware('permission:contracts.create')->name('store');
            Route::get('/{contract}', [\App\Http\Controllers\Admin\AdminContractController::class, 'show'])->middleware('permission:contracts.view')->name('show');
            Route::get('/{contract}/edit', [\App\Http\Controllers\Admin\AdminContractController::class, 'edit'])->middleware('permission:contracts.update')->name('edit');
            Route::put('/{contract}', [\App\Http\Controllers\Admin\AdminContractController::class, 'update'])->middleware('permission:contracts.update')->name('update');
            Route::delete('/{contract}', [\App\Http\Controllers\Admin\AdminContractController::class, 'destroy'])->middleware('permission:contracts.delete')->name('destroy');
            Route::get('/{contract}/download', [\App\Http\Controllers\Admin\AdminContractController::class, 'download'])->middleware('permission:contracts.view')->name('download');
        });

        // Customer KYC Management
        Route::prefix('kyc')->name('admin.kyc.')->group(function () {
            Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminKycController::class, 'dashboard'])->middleware('permission:kyc.view')->name('dashboard');
            Route::get('/', [\App\Http\Controllers\Admin\AdminKycController::class, 'index'])->middleware('permission:kyc.view')->name('index');
            Route::get('/{kyc}', [\App\Http\Controllers\Admin\AdminKycController::class, 'show'])->middleware('permission:kyc.view')->name('show');
            Route::post('/{kyc}/review', [\App\Http\Controllers\Admin\AdminKycController::class, 'review'])->middleware('permission:kyc.review')->name('review');
            Route::get('/documents/{document}/download', [\App\Http\Controllers\Admin\AdminKycController::class, 'downloadDocument'])->middleware('permission:kyc.view')->name('documents.download');
        });

        // Support Ticket Management
        Route::prefix('tickets')->name('admin.tickets.')->group(function () {
            Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'dashboard'])->middleware('permission:tickets.view')->name('dashboard');
            Route::get('/', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'index'])->middleware('permission:tickets.view')->name('index');
            Route::get('/{ticket}', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'show'])->middleware('permission:tickets.view')->name('show');
            Route::post('/{ticket}/assign', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'assign'])->middleware('permission:tickets.assign')->name('assign');
            Route::post('/{ticket}/status', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'updateStatus'])->middleware('permission:tickets.reply')->name('status');
            Route::post('/{ticket}/reply', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'reply'])->middleware('permission:tickets.reply')->name('reply');
            Route::get('/attachments/{attachment}/download', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'downloadAttachment'])->middleware('permission:tickets.view')->name('attachments.download');
        });

        // Project & Task Management (Phase 4 — Policy & Permission Controlled)
        Route::prefix('projects')->name('admin.projects.')->group(function () {
            Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminProjectController::class, 'dashboard'])->middleware('permission:projects.view')->name('dashboard');
            Route::get('/kanban', [\App\Http\Controllers\Admin\AdminProjectTaskController::class, 'kanban'])->middleware('permission:projects.view')->name('kanban');
            Route::get('/', [\App\Http\Controllers\Admin\AdminProjectController::class, 'index'])->middleware('permission:projects.view')->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\AdminProjectController::class, 'create'])->middleware('permission:projects.create')->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AdminProjectController::class, 'store'])->middleware('permission:projects.create')->name('store');
            Route::get('/{project}', [\App\Http\Controllers\Admin\AdminProjectController::class, 'show'])->middleware('permission:projects.view')->name('show');
            Route::get('/{project}/edit', [\App\Http\Controllers\Admin\AdminProjectController::class, 'edit'])->middleware('permission:projects.update')->name('edit');
            Route::put('/{project}', [\App\Http\Controllers\Admin\AdminProjectController::class, 'update'])->middleware('permission:projects.update')->name('update');
            Route::post('/{project}/assign-team', [\App\Http\Controllers\Admin\AdminProjectController::class, 'assignTeam'])->middleware('permission:projects.update')->name('assign-team');

            // Tasks & Subtasks
            Route::post('/{project}/tasks', [\App\Http\Controllers\Admin\AdminProjectTaskController::class, 'store'])->middleware('permission:projects.update')->name('tasks.store');
            Route::put('/tasks/{task}', [\App\Http\Controllers\Admin\AdminProjectTaskController::class, 'update'])->name('tasks.update');
            Route::post('/tasks/{task}/status', [\App\Http\Controllers\Admin\AdminProjectTaskController::class, 'updateStatus'])->name('tasks.status');
            Route::post('/tasks/{task}/comments', [\App\Http\Controllers\Admin\AdminProjectTaskController::class, 'addComment'])->name('tasks.comments');

            // Milestones
            Route::post('/{project}/milestones', [\App\Http\Controllers\Admin\AdminProjectMilestoneController::class, 'store'])->middleware('permission:projects.update')->name('milestones.store');
            Route::put('/milestones/{milestone}', [\App\Http\Controllers\Admin\AdminProjectMilestoneController::class, 'update'])->middleware('permission:projects.update')->name('milestones.update');
            Route::delete('/milestones/{milestone}', [\App\Http\Controllers\Admin\AdminProjectMilestoneController::class, 'destroy'])->middleware('permission:projects.update')->name('milestones.destroy');
        });

        // Phase 5 — Quotation, Invoice, Payment & Receipt Management
        Route::prefix('quotations')->name('admin.quotations.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'index'])->middleware('permission:quotations.view')->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'create'])->middleware('permission:quotations.create')->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'store'])->middleware('permission:quotations.create')->name('store');
            Route::get('/{quotation}', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'show'])->middleware('permission:quotations.view')->name('show');
            Route::get('/{quotation}/edit', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'edit'])->middleware('permission:quotations.update')->name('edit');
            Route::put('/{quotation}', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'update'])->middleware('permission:quotations.update')->name('update');
            Route::delete('/{quotation}', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'destroy'])->middleware('permission:quotations.update')->name('destroy');
            Route::get('/{quotation}/pdf', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'pdf'])->middleware('permission:quotations.view')->name('pdf');
            Route::post('/{quotation}/send', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'send'])->middleware('permission:quotations.update')->name('send');
            Route::post('/{quotation}/approve', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'approve'])->middleware('permission:quotations.update')->name('approve');
            Route::get('/{quotation}/convert-project', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'convertToProjectForm'])->middleware('permission:projects.create')->name('convert-project.form');
            Route::post('/{quotation}/convert-project', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'convertToProjectStore'])->middleware('permission:projects.create')->name('convert-project.store');
            Route::post('/{quotation}/convert', [\App\Http\Controllers\Admin\AdminQuotationController::class, 'convert'])->middleware('permission:invoices.create')->name('convert');
        });

        Route::prefix('finance')->name('admin.')->group(function () {
            Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminInvoiceController::class, 'dashboard'])->middleware('permission:invoices.view')->name('finance.dashboard');
            Route::get('/dues', [\App\Http\Controllers\Admin\AdminInvoiceController::class, 'dues'])->middleware('permission:invoices.view')->name('finance.dues');

            Route::get('/invoices', [\App\Http\Controllers\Admin\AdminInvoiceController::class, 'index'])->middleware('permission:invoices.view')->name('invoices.index');
            Route::get('/invoices/{invoice}', [\App\Http\Controllers\Admin\AdminInvoiceController::class, 'show'])->middleware('permission:invoices.view')->name('invoices.show');
            Route::get('/invoices/{invoice}/pdf', [\App\Http\Controllers\Admin\AdminInvoiceController::class, 'pdf'])->middleware('permission:invoices.view')->name('invoices.pdf');
            Route::post('/invoices/{invoice}/send', [\App\Http\Controllers\Admin\AdminInvoiceController::class, 'send'])->middleware('permission:invoices.update')->name('invoices.send');
            Route::post('/invoices/{invoice}/payments', [\App\Http\Controllers\Admin\AdminPaymentController::class, 'store'])->middleware('permission:payments.verify')->name('invoices.payments.store');

            Route::get('/payments', [\App\Http\Controllers\Admin\AdminPaymentController::class, 'index'])->middleware('permission:payments.view')->name('payments.index');
            Route::post('/payments/{payment}/verify', [\App\Http\Controllers\Admin\AdminPaymentController::class, 'verify'])->middleware('permission:payments.verify')->name('payments.verify');
            Route::post('/payments/{payment}/reject', [\App\Http\Controllers\Admin\AdminPaymentController::class, 'reject'])->middleware('permission:payments.verify')->name('payments.reject');
            Route::get('/payments/{payment}/proof', [\App\Http\Controllers\Admin\AdminPaymentController::class, 'proof'])->middleware('permission:payments.view')->name('payments.proof');

            Route::get('/receipts', [\App\Http\Controllers\Admin\AdminReceiptController::class, 'index'])->middleware('permission:payments.view')->name('receipts.index');
            Route::get('/receipts/{receipt}/pdf', [\App\Http\Controllers\Admin\AdminReceiptController::class, 'pdf'])->middleware('permission:payments.view')->name('receipts.pdf');
            Route::post('/receipts/{receipt}/send', [\App\Http\Controllers\Admin\AdminReceiptController::class, 'send'])->middleware('permission:payments.view')->name('receipts.send');

            // Phase D: Central Payment Gateway, Transactions, Refunds, Fees & Milestones
            Route::get('/payment-gateway', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'dashboard'])->middleware('permission:payments.view')->name('payment-gateway.dashboard');
            Route::get('/payment-gateway/transactions', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'transactions'])->middleware('permission:payments.view')->name('payment-gateway.transactions');
            Route::post('/payment-gateway/transactions/{transaction}/reconcile', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'reconcileTransaction'])->middleware('permission:payments.verify')->name('payment-gateway.transactions.reconcile');
            Route::get('/payment-gateway/settings', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'gatewaySettings'])->middleware('permission:payments.view')->name('payment-gateway.settings');
            Route::post('/payment-gateway/settings', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'updateGatewaySettings'])->middleware('permission:payments.verify')->name('payment-gateway.settings.update');
            Route::post('/payment-gateway/settings/{config}/test', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'testGateway'])->middleware('permission:payments.verify')->name('payment-gateway.settings.test');
            Route::get('/payment-gateway/fees', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'feeSettings'])->middleware('permission:payments.view')->name('payment-gateway.fees');
            Route::post('/payment-gateway/fees', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'updateFeeSettings'])->middleware('permission:payments.verify')->name('payment-gateway.fees.update');
            Route::get('/payment-gateway/refunds', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'refunds'])->middleware('permission:payments.view')->name('payment-gateway.refunds');
            Route::post('/payment-gateway/refunds/{payment}', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'storeRefund'])->middleware('permission:payments.verify')->name('payment-gateway.refunds.store');
            Route::get('/payment-gateway/milestones', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'milestones'])->middleware('permission:payments.view')->name('payment-gateway.milestones');
            Route::post('/payment-gateway/milestones/{project}', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'syncProjectMilestones'])->middleware('permission:projects.update')->name('payment-gateway.milestones.sync');
            Route::post('/payment-gateway/milestones/invoice/{milestone}', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'createMilestoneInvoice'])->middleware('permission:payments.verify')->name('payment-gateway.milestones.invoice');
            Route::delete('/payment-gateway/milestones/{milestone}', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'destroyMilestone'])->middleware('permission:projects.update')->name('payment-gateway.milestones.destroy');
            Route::get('/billing-settings', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'billingSettings'])->middleware('permission:payments.view')->name('billing-settings.edit');
            Route::post('/billing-settings', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'updateBillingSettings'])->middleware('permission:payments.verify')->name('billing-settings.update');

            // Phase E: Expense & Vendor Management
            Route::prefix('expenses')->name('expenses.')->group(function () {
                Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'dashboard'])->middleware('permission:expenses.view')->name('dashboard');
                Route::get('/', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'index'])->middleware('permission:expenses.view')->name('index');
                Route::get('/create', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'create'])->middleware('permission:expenses.create')->name('create');
                Route::post('/', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'store'])->middleware('permission:expenses.create')->name('store');
                Route::get('/categories', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'categories'])->middleware('permission:expenses.view')->name('categories');
                Route::post('/categories', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'storeCategory'])->middleware('permission:expenses.create')->name('categories.store');
                Route::get('/reports', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'reports'])->middleware('permission:expenses.reports')->name('reports');
                Route::get('/payments/{payment}/receipt', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'downloadPaymentReceipt'])->middleware('permission:expenses.view')->name('payments.receipt');
                Route::post('/payments/{payment}/reverse', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'reversePayment'])->middleware('permission:expenses.mark_paid')->name('payments.reverse');
                Route::get('/{expense}', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'show'])->middleware('permission:expenses.view')->name('show');
                Route::get('/{expense}/edit', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'edit'])->middleware('permission:expenses.edit')->name('edit');
                Route::put('/{expense}', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'update'])->middleware('permission:expenses.edit')->name('update');
                Route::post('/{expense}/archive', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'archive'])->middleware('permission:expenses.delete')->name('archive');
                Route::post('/{expense}/submit', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'submit'])->middleware('permission:expenses.submit')->name('submit');
                Route::post('/{expense}/approve', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'approve'])->middleware('permission:expenses.approve')->name('approve');
                Route::post('/{expense}/reject', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'reject'])->middleware('permission:expenses.reject')->name('reject');
                Route::post('/{expense}/payments', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'recordPayment'])->middleware('permission:expenses.mark_paid')->name('payments.store');
                Route::get('/{expense}/attachment', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'downloadAttachment'])->middleware('permission:expenses.view')->name('attachment');
            });

            Route::prefix('vendors')->name('vendors.')->group(function () {
                Route::get('/', [\App\Http\Controllers\Admin\AdminVendorController::class, 'index'])->middleware('permission:vendors.view')->name('index');
                Route::get('/create', [\App\Http\Controllers\Admin\AdminVendorController::class, 'create'])->middleware('permission:vendors.create')->name('create');
                Route::post('/', [\App\Http\Controllers\Admin\AdminVendorController::class, 'store'])->middleware('permission:vendors.create')->name('store');
                Route::get('/{vendor}', [\App\Http\Controllers\Admin\AdminVendorController::class, 'show'])->middleware('permission:vendors.view')->name('show');
                Route::get('/{vendor}/edit', [\App\Http\Controllers\Admin\AdminVendorController::class, 'edit'])->middleware('permission:vendors.edit')->name('edit');
                Route::put('/{vendor}', [\App\Http\Controllers\Admin\AdminVendorController::class, 'update'])->middleware('permission:vendors.edit')->name('update');
                Route::post('/{vendor}/archive', [\App\Http\Controllers\Admin\AdminVendorController::class, 'archive'])->middleware('permission:vendors.archive')->name('archive');
            });

            Route::prefix('vendor-bills')->name('vendor-bills.')->group(function () {
                Route::get('/', [\App\Http\Controllers\Admin\AdminVendorBillController::class, 'index'])->middleware('permission:vendors.view')->name('index');
                Route::get('/create', [\App\Http\Controllers\Admin\AdminVendorBillController::class, 'create'])->middleware('permission:vendor_bills.manage')->name('create');
                Route::post('/', [\App\Http\Controllers\Admin\AdminVendorBillController::class, 'store'])->middleware('permission:vendor_bills.manage')->name('store');
                Route::get('/{vendorBill}', [\App\Http\Controllers\Admin\AdminVendorBillController::class, 'show'])->middleware('permission:vendors.view')->name('show');
                Route::post('/{vendorBill}/payments', [\App\Http\Controllers\Admin\AdminVendorBillController::class, 'recordPayment'])->middleware('permission:vendor_bills.manage')->name('payments.store');
                Route::get('/{vendorBill}/attachment', [\App\Http\Controllers\Admin\AdminVendorBillController::class, 'downloadAttachment'])->middleware('permission:vendors.view')->name('attachment');
            });

            Route::prefix('recurring-expenses')->name('recurring-expenses.')->group(function () {
                Route::get('/', [\App\Http\Controllers\Admin\AdminRecurringExpenseController::class, 'index'])->middleware('permission:expenses.view')->name('index');
                Route::get('/create', [\App\Http\Controllers\Admin\AdminRecurringExpenseController::class, 'create'])->middleware('permission:recurring_expenses.manage')->name('create');
                Route::post('/', [\App\Http\Controllers\Admin\AdminRecurringExpenseController::class, 'store'])->middleware('permission:recurring_expenses.manage')->name('store');
                Route::post('/generate-due', [\App\Http\Controllers\Admin\AdminRecurringExpenseController::class, 'generateDue'])->middleware('permission:recurring_expenses.manage')->name('generate-due');
                Route::get('/{recurringExpense}', [\App\Http\Controllers\Admin\AdminRecurringExpenseController::class, 'show'])->middleware('permission:expenses.view')->name('show');
                Route::get('/{recurringExpense}/edit', [\App\Http\Controllers\Admin\AdminRecurringExpenseController::class, 'edit'])->middleware('permission:recurring_expenses.manage')->name('edit');
                Route::put('/{recurringExpense}', [\App\Http\Controllers\Admin\AdminRecurringExpenseController::class, 'update'])->middleware('permission:recurring_expenses.manage')->name('update');
            });

            // Admin Partner Commissions & Payouts
            Route::prefix('commissions')->name('commissions.')->group(function () {
                Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminPartnerCommissionController::class, 'dashboard'])->middleware('permission:commissions.view')->name('dashboard');
                Route::get('/', [\App\Http\Controllers\Admin\AdminPartnerCommissionController::class, 'index'])->middleware('permission:commissions.view')->name('index');
                Route::get('/create', [\App\Http\Controllers\Admin\AdminPartnerCommissionController::class, 'create'])->middleware('permission:commissions.configure')->name('create');
                Route::post('/', [\App\Http\Controllers\Admin\AdminPartnerCommissionController::class, 'store'])->middleware('permission:commissions.configure')->name('store');
                Route::get('/payouts', [\App\Http\Controllers\Admin\AdminPartnerCommissionController::class, 'payouts'])->middleware('permission:commissions.view')->name('payouts');
                Route::post('/payouts', [\App\Http\Controllers\Admin\AdminPartnerCommissionController::class, 'storePayout'])->middleware('permission:commissions.payout')->name('payouts.store');
                Route::get('/payouts/{payout}', [\App\Http\Controllers\Admin\AdminPartnerCommissionController::class, 'showPayout'])->middleware('permission:commissions.view')->name('payouts.show');
                Route::get('/reports', [\App\Http\Controllers\Admin\AdminPartnerCommissionController::class, 'reports'])->middleware('permission:commissions.view')->name('reports');
                Route::get('/{commission}', [\App\Http\Controllers\Admin\AdminPartnerCommissionController::class, 'show'])->middleware('permission:commissions.view')->name('show');
                Route::post('/{commission}/approve', [\App\Http\Controllers\Admin\AdminPartnerCommissionController::class, 'approve'])->middleware('permission:commissions.approve')->name('approve');
                Route::post('/{commission}/payable', [\App\Http\Controllers\Admin\AdminPartnerCommissionController::class, 'markPayable'])->middleware('permission:commissions.approve')->name('payable');
                Route::post('/{commission}/reject', [\App\Http\Controllers\Admin\AdminPartnerCommissionController::class, 'reject'])->middleware('permission:commissions.approve')->name('reject');
            });
        });

        // Private Business Notes & Documents (Phase 3 & 4 — Policy & Permission Controlled)
        Route::post('/business-notes', [\App\Http\Controllers\Admin\AdminBusinessNoteController::class, 'store'])->name('admin.business-notes.store');
        Route::delete('/business-notes/{note}', [\App\Http\Controllers\Admin\AdminBusinessNoteController::class, 'destroy'])->name('admin.business-notes.destroy');
        Route::post('/business-documents', [\App\Http\Controllers\Admin\AdminBusinessDocumentController::class, 'store'])->name('admin.business-documents.store');
        Route::get('/business-documents/{document}/download', [\App\Http\Controllers\Admin\AdminBusinessDocumentController::class, 'download'])->name('admin.business-documents.download');
        Route::delete('/business-documents/{document}', [\App\Http\Controllers\Admin\AdminBusinessDocumentController::class, 'destroy'])->name('admin.business-documents.destroy');

        // Profile & Account Security
        Route::get('/profile', [AdminProfileController::class, 'index'])->name('admin.profile');
        Route::post('/profile', [AdminProfileController::class, 'updateProfile'])->name('admin.profile.update');
        Route::post('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('admin.password.update.account');

        // Admin-Only RBAC, User & Security Audit Management
        Route::prefix('access')->middleware('role:admin')->name('admin.access.')->group(function () {
            Route::get('/users', [\App\Http\Controllers\Admin\AdminAccessController::class, 'usersIndex'])->name('users.index');
            Route::post('/users', [\App\Http\Controllers\Admin\AdminAccessController::class, 'storeUser'])->name('users.store');
            Route::put('/users/{user}/roles', [\App\Http\Controllers\Admin\AdminAccessController::class, 'updateUserRoles'])->name('users.roles');
            Route::post('/users/{user}/toggle-status', [\App\Http\Controllers\Admin\AdminAccessController::class, 'toggleUserStatus'])->name('users.toggle-status');
            Route::post('/users/{user}/invite', [\App\Http\Controllers\Admin\AdminAccessController::class, 'sendUserInvite'])->name('users.invite');

            Route::get('/roles', [\App\Http\Controllers\Admin\AdminAccessController::class, 'rolesIndex'])->name('roles.index');
            Route::put('/roles/{role}/permissions', [\App\Http\Controllers\Admin\AdminAccessController::class, 'updateRolePermissions'])->name('roles.permissions');

            Route::get('/activity-logs', [\App\Http\Controllers\Admin\AdminAccessController::class, 'activityLogs'])->name('activity-logs');
        });

        // Admin-Only Communication & Zoho CPaaS Email Management
        Route::prefix('communications')->middleware('role:admin')->name('admin.communications.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminCommunicationController::class, 'index'])->name('index');
            Route::post('/test', [\App\Http\Controllers\Admin\AdminCommunicationController::class, 'sendTest'])->name('test');
            Route::post('/process-queue', [\App\Http\Controllers\Admin\AdminCommunicationController::class, 'processQueue'])->name('process-queue');
            Route::post('/logs/{log}/retry', [\App\Http\Controllers\Admin\AdminCommunicationController::class, 'retryLog'])->name('retry');
            Route::put('/rules/{rule}', [\App\Http\Controllers\Admin\AdminCommunicationController::class, 'updateRule'])->name('rules.update');
            Route::get('/templates/{template}/edit', [\App\Http\Controllers\Admin\AdminCommunicationController::class, 'editTemplate'])->name('templates.edit');
            Route::put('/templates/{template}', [\App\Http\Controllers\Admin\AdminCommunicationController::class, 'updateTemplate'])->name('templates.update');
        });

        // Website CMS Routes (Requires CMS Permission)
        Route::prefix('cms')->middleware('permission:cms.view,cms.manage')->name('admin.cms.')->group(function () {
            Route::resource('pages', \App\Http\Controllers\Admin\CMS\CmsPageController::class);
            Route::resource('service-categories', \App\Http\Controllers\Admin\CMS\CmsServiceCategoryController::class);
            
            // Services Page CMS & Manager Helper Routes
            Route::post('services/services-page', [\App\Http\Controllers\Admin\CMS\CmsServiceController::class, 'updateServicesPage'])->name('services.update-services-page');
            Route::post('services/reorder', [\App\Http\Controllers\Admin\CMS\CmsServiceController::class, 'reorder'])->name('services.reorder');
            Route::post('services/{service}/duplicate', [\App\Http\Controllers\Admin\CMS\CmsServiceController::class, 'duplicate'])->name('services.duplicate');
            Route::post('services/{service}/toggle-featured', [\App\Http\Controllers\Admin\CMS\CmsServiceController::class, 'toggleFeatured'])->name('services.toggle-featured');
            Route::post('services/{service}/toggle-status', [\App\Http\Controllers\Admin\CMS\CmsServiceController::class, 'toggleStatus'])->name('services.toggle-status');
            Route::resource('services', \App\Http\Controllers\Admin\CMS\CmsServiceController::class);
            Route::resource('ai', \App\Http\Controllers\Admin\CMS\CmsAiSolutionController::class);
            Route::resource('solutions', \App\Http\Controllers\Admin\CMS\CmsSolutionController::class);
            Route::resource('industries', \App\Http\Controllers\Admin\CMS\CmsIndustryController::class);
            // Work Management CMS Routes
            Route::get('work/dashboard', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'workDashboard'])->name('work.dashboard');
            Route::get('work/featured', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'featured'])->name('work.featured');
            Route::get('work/taxonomy', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'taxonomy'])->name('work.taxonomy');
            Route::post('portfolio/work-page', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'updateWorkPage'])->name('portfolio.update-work-page');
            Route::post('portfolio/bulk-status', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'bulkStatus'])->name('portfolio.bulk-status');
            Route::post('portfolio/reorder', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'reorder'])->name('portfolio.reorder');
            Route::get('portfolio/{portfolio}/preview', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'preview'])->name('portfolio.preview');
            Route::post('portfolio/{project}/duplicate', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'duplicate'])->name('portfolio.duplicate');
            Route::post('portfolio/{project}/toggle-featured', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'toggleFeatured'])->name('portfolio.toggle-featured');
            Route::post('portfolio/{project}/toggle-status', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'toggleStatus'])->name('portfolio.toggle-status');
            Route::resource('portfolio', \App\Http\Controllers\Admin\CMS\CmsPortfolioController::class);
            Route::resource('case-studies', \App\Http\Controllers\Admin\CMS\CmsCaseStudyController::class);
            Route::resource('success-stories', \App\Http\Controllers\Admin\CMS\CmsSuccessStoryController::class)->except(['show']);
            Route::patch('success-stories/{successStory}/toggle-status', [\App\Http\Controllers\Admin\CMS\CmsSuccessStoryController::class, 'toggleStatus'])->name('success-stories.toggle-status');

            // Insights & Journal CMS Routes
            Route::get('journal/dashboard', [\App\Http\Controllers\Admin\CMS\CmsBlogPostController::class, 'dashboard'])->name('journal.dashboard');
            Route::get('blog-posts/scheduled', [\App\Http\Controllers\Admin\CMS\CmsBlogPostController::class, 'scheduled'])->name('blog-posts.scheduled');
            Route::post('blog-posts/bulk-status', [\App\Http\Controllers\Admin\CMS\CmsBlogPostController::class, 'bulkStatus'])->name('blog-posts.bulk-status');
            Route::get('blog-posts/{blog_post}/preview', [\App\Http\Controllers\Admin\CMS\CmsBlogPostController::class, 'preview'])->name('blog-posts.preview');
            Route::get('blog-authors', [\App\Http\Controllers\Admin\CMS\CmsBlogPostController::class, 'authors'])->name('blog-authors.index');
            Route::resource('blog-tags', \App\Http\Controllers\Admin\CMS\CmsBlogTagController::class)->except(['show']);
            Route::resource('blog-categories', \App\Http\Controllers\Admin\CMS\CmsBlogCategoryController::class);
            Route::resource('blog-posts', \App\Http\Controllers\Admin\CMS\CmsBlogPostController::class);
            Route::resource('testimonials', \App\Http\Controllers\Admin\CMS\CmsTestimonialController::class);
            Route::resource('client-logos', \App\Http\Controllers\Admin\CMS\CmsClientLogoController::class)->except(['show']);
            Route::patch('client-logos/{clientLogo}/toggle', [\App\Http\Controllers\Admin\CMS\CmsClientLogoController::class, 'toggle'])->name('client-logos.toggle');
            Route::resource('team-members', \App\Http\Controllers\Admin\CMS\CmsTeamMemberController::class)->except(['show']);
            Route::patch('team-members/{teamMember}/toggle', [\App\Http\Controllers\Admin\CMS\CmsTeamMemberController::class, 'toggle'])->name('team-members.toggle');
            Route::get('careers/applications', [\App\Http\Controllers\Admin\CMS\CmsCareerController::class, 'applications'])->name('careers.applications');
            Route::get('careers/applications/{application}/resume', [\App\Http\Controllers\Admin\CMS\CmsCareerController::class, 'downloadResume'])->name('careers.resume');
            Route::resource('careers', \App\Http\Controllers\Admin\CMS\CmsCareerController::class)->except(['show']);
            Route::patch('careers/{career}/toggle', [\App\Http\Controllers\Admin\CMS\CmsCareerController::class, 'toggle'])->name('careers.toggle');
            Route::resource('partners', \App\Http\Controllers\Admin\CMS\CmsPartnerController::class)->except(['show']);
            Route::patch('partners/{partner}/toggle', [\App\Http\Controllers\Admin\CMS\CmsPartnerController::class, 'toggle'])->name('partners.toggle');
            Route::resource('faq-categories', \App\Http\Controllers\Admin\CMS\CmsFaqCategoryController::class);
            Route::resource('faqs', \App\Http\Controllers\Admin\CMS\CmsFaqController::class);
            Route::post('pricing/reorder', [\App\Http\Controllers\Admin\CMS\CmsPricingController::class, 'reorder'])->name('pricing.reorder');
            Route::post('pricing/{pricing}/duplicate', [\App\Http\Controllers\Admin\CMS\CmsPricingController::class, 'duplicate'])->name('pricing.duplicate');
            Route::patch('pricing/{pricing}/toggle', [\App\Http\Controllers\Admin\CMS\CmsPricingController::class, 'toggle'])->name('pricing.toggle');
            Route::resource('pricing', \App\Http\Controllers\Admin\CMS\CmsPricingController::class);
            Route::resource('navigation', \App\Http\Controllers\Admin\CMS\CmsNavigationController::class);

            // Header & Footer CMS Management
            Route::get('header-footer', [\App\Http\Controllers\Admin\CMS\CmsHeaderFooterController::class, 'index'])->name('header-footer.index');
            Route::post('header-footer/settings', [\App\Http\Controllers\Admin\CMS\CmsHeaderFooterController::class, 'updateSettings'])->name('header-footer.update-settings');
            Route::post('header-footer/nav-items', [\App\Http\Controllers\Admin\CMS\CmsHeaderFooterController::class, 'storeNavItem'])->name('header-footer.store-nav-item');
            Route::put('header-footer/nav-items/{item}', [\App\Http\Controllers\Admin\CMS\CmsHeaderFooterController::class, 'updateNavItem'])->name('header-footer.update-nav-item');
            Route::delete('header-footer/nav-items/{item}', [\App\Http\Controllers\Admin\CMS\CmsHeaderFooterController::class, 'destroyNavItem'])->name('header-footer.destroy-nav-item');

            // Footer Column & Menu Item Management Routes
            Route::post('header-footer/footer-column', [\App\Http\Controllers\Admin\CMS\CmsHeaderFooterController::class, 'storeFooterColumn'])->name('header-footer.store-column');
            Route::put('header-footer/footer-column/{column}', [\App\Http\Controllers\Admin\CMS\CmsHeaderFooterController::class, 'updateFooterColumn'])->name('header-footer.update-column');
            Route::delete('header-footer/footer-column/{column}', [\App\Http\Controllers\Admin\CMS\CmsHeaderFooterController::class, 'destroyFooterColumn'])->name('header-footer.destroy-column');

            Route::post('header-footer/footer-item', [\App\Http\Controllers\Admin\CMS\CmsHeaderFooterController::class, 'storeFooterItem'])->name('header-footer.store-item');
            Route::put('header-footer/footer-item/{item}', [\App\Http\Controllers\Admin\CMS\CmsHeaderFooterController::class, 'updateFooterItem'])->name('header-footer.update-item');
            Route::delete('header-footer/footer-item/{item}', [\App\Http\Controllers\Admin\CMS\CmsHeaderFooterController::class, 'destroyFooterItem'])->name('header-footer.destroy-item');
            Route::post('header-footer/reorder', [\App\Http\Controllers\Admin\CMS\CmsHeaderFooterController::class, 'reorderFooter'])->name('header-footer.reorder');

            // Homepage CMS Management
            Route::get('homepage', [\App\Http\Controllers\Admin\CMS\CmsHomepageController::class, 'index'])->name('homepage.index');
            Route::put('homepage/{section}', [\App\Http\Controllers\Admin\CMS\CmsHomepageController::class, 'updateSection'])->name('homepage.update');
            Route::post('homepage/toggle/{section}', [\App\Http\Controllers\Admin\CMS\CmsHomepageController::class, 'toggleSection'])->name('homepage.toggle');
            Route::post('homepage/reorder', [\App\Http\Controllers\Admin\CMS\CmsHomepageController::class, 'reorderSections'])->name('homepage.reorder');

            // Media & Settings
            Route::get('media', [\App\Http\Controllers\Admin\CMS\CmsMediaController::class, 'index'])->name('media.index');
            Route::get('media/api', [\App\Http\Controllers\Admin\CMS\CmsMediaController::class, 'apiList'])->name('media.api');
            Route::post('media', [\App\Http\Controllers\Admin\CMS\CmsMediaController::class, 'store'])->name('media.store');
            Route::put('media/{media}', [\App\Http\Controllers\Admin\CMS\CmsMediaController::class, 'update'])->name('media.update');
            Route::delete('media/{media}', [\App\Http\Controllers\Admin\CMS\CmsMediaController::class, 'destroy'])->name('media.destroy');

            Route::get('settings', [\App\Http\Controllers\Admin\CMS\CmsSiteSettingController::class, 'index'])->name('settings.index');
            Route::post('settings', [\App\Http\Controllers\Admin\CMS\CmsSiteSettingController::class, 'update'])->name('settings.update');
        });
    });
});
