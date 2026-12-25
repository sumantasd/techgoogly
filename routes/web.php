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
Route::permanentRedirect('/insights/insights-journal', '/insights')->name('insights.journal');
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

// Unified Portal Authentication & Invitation Setup
Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

Route::get('/portal/setup-password/{token}', [\App\Http\Controllers\Auth\PortalInvitationController::class, 'showSetupForm'])->name('portal.setup-password');
Route::post('/portal/setup-password', [\App\Http\Controllers\Auth\PortalInvitationController::class, 'completeSetup'])->middleware('throttle:5,1')->name('portal.setup-password.submit');

// Protected Customer Portal (Phase 2)
Route::prefix('client')->middleware(['auth', 'role:customer'])->name('client.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Client\ClientDashboardController::class, 'index'])->name('dashboard');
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
    Route::get('/receipts/{receipt}/pdf', [\App\Http\Controllers\Client\ClientFinanceController::class, 'receiptPdf'])->name('receipts.pdf');
    Route::get('/dues', [\App\Http\Controllers\Client\ClientFinanceController::class, 'dues'])->name('dues.index');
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
});

// Admin Panel Routes
Route::prefix('admin')->group(function () {
    // Auth & Password Reset Routes (Rate-Limited)
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::get('/forgot-password', [AdminAuthController::class, 'showForgotPasswordForm'])->name('admin.password.request');
    Route::post('/forgot-password', [AdminAuthController::class, 'sendResetLinkEmail'])->middleware('throttle:3,5')->name('admin.password.email');
    Route::get('/reset-password/{token}', [AdminAuthController::class, 'showResetPasswordForm'])->name('admin.password.reset');
    Route::post('/reset-password', [AdminAuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('admin.password.update');

    // Protected Admin & Permitted Staff Routes
    Route::middleware(['auth', 'role:admin,staff'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        
        // Leads & Enquiries Management (Requires Leads Permission)
        Route::middleware('permission:leads.view,leads.create,leads.update')->group(function () {
            Route::get('/leads', [AdminLeadsController::class, 'index'])->name('admin.leads.index');
            Route::post('/leads', [AdminLeadsController::class, 'store'])->name('admin.leads.store');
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

            Route::get('/receipts', [\App\Http\Controllers\Admin\AdminReceiptController::class, 'index'])->middleware('permission:payments.view')->name('receipts.index');
            Route::get('/receipts/{receipt}/pdf', [\App\Http\Controllers\Admin\AdminReceiptController::class, 'pdf'])->middleware('permission:payments.view')->name('receipts.pdf');
            Route::post('/receipts/{receipt}/send', [\App\Http\Controllers\Admin\AdminReceiptController::class, 'send'])->middleware('permission:payments.view')->name('receipts.send');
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
            // Portfolio & Work Page CMS Routes
            Route::post('portfolio/work-page', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'updateWorkPage'])->name('portfolio.update-work-page');
            Route::post('portfolio/reorder', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'reorder'])->name('portfolio.reorder');
            Route::post('portfolio/{project}/duplicate', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'duplicate'])->name('portfolio.duplicate');
            Route::post('portfolio/{project}/toggle-featured', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'toggleFeatured'])->name('portfolio.toggle-featured');
            Route::post('portfolio/{project}/toggle-status', [\App\Http\Controllers\Admin\CMS\CmsPortfolioController::class, 'toggleStatus'])->name('portfolio.toggle-status');
            Route::resource('portfolio', \App\Http\Controllers\Admin\CMS\CmsPortfolioController::class);
            Route::resource('case-studies', \App\Http\Controllers\Admin\CMS\CmsCaseStudyController::class);
            Route::resource('success-stories', \App\Http\Controllers\Admin\CMS\CmsSuccessStoryController::class)->except(['show']);
            Route::patch('success-stories/{successStory}/toggle-status', [\App\Http\Controllers\Admin\CMS\CmsSuccessStoryController::class, 'toggleStatus'])->name('success-stories.toggle-status');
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
