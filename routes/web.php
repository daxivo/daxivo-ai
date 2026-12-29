<?php

use App\Http\Controllers\App\ApiController;
use App\Http\Controllers\App\ApiVersionController;
use App\Http\Controllers\App\AuditLogController;
use App\Http\Controllers\App\DashboardController;
use App\Http\Controllers\App\EndpointController;
use App\Http\Controllers\App\IntegrationProjectController;
use App\Http\Controllers\App\IntegrationTaskController;
use App\Http\Controllers\App\IssueController;
use App\Http\Controllers\App\LeadController;
use App\Http\Controllers\App\ReleaseController;
use App\Http\Controllers\App\SettingsController;
use App\Http\Controllers\App\SpecFileController;
use App\Http\Controllers\App\TestCaseController;
use App\Http\Controllers\App\UsageReportController;
use App\Http\Controllers\App\UserController;
use App\Http\Controllers\App\WorkspaceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Middleware\EnsureActiveUser;
use Illuminate\Support\Facades\Route;

// Public website routes
Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/platform', [PublicSiteController::class, 'platform'])->name('platform');
Route::get('/security', [PublicSiteController::class, 'security'])->name('security');
Route::get('/products', [PublicSiteController::class, 'products'])->name('products.index');
Route::get('/products/{slug}', [PublicSiteController::class, 'product'])->name('products.show');
Route::get('/use-cases/{slug}', [PublicSiteController::class, 'useCase'])->name('use-cases.show');
Route::get('/plans', [PublicSiteController::class, 'plans'])->name('plans');
Route::post('/plans/checkout', [PublicSiteController::class, 'checkout'])->name('plans.checkout');
Route::get('/about', [PublicSiteController::class, 'about'])->name('about');
Route::get('/contact', [PublicSiteController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicSiteController::class, 'submitContact'])->name('contact.submit');
Route::get('/faqs', [PublicSiteController::class, 'faqs'])->name('faqs');
Route::get('/blog', [PublicSiteController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PublicSiteController::class, 'blogPost'])->name('blog.show');
Route::get('/documentation', [PublicSiteController::class, 'documentation'])->name('documentation');
Route::get('/technology-showcase', [PublicSiteController::class, 'technologyShowcase'])->name('technology-showcase');
Route::get('/nim-demo', [PublicSiteController::class, 'nimDemo'])->name('nim-demo');
Route::get('/legal/{page}', [PublicSiteController::class, 'legal'])->name('legal.show');
Route::get('/sitemap.xml', [PublicSiteController::class, 'sitemap'])->name('sitemap');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit')->middleware('guest');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google')->middleware('guest');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback')->middleware('guest');
Route::post('/auth/firebase/callback', [AuthController::class, 'handleFirebaseCallback'])->name('auth.firebase.callback')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::redirect('/dashboard', '/app/dashboard');

// Authenticated Web App & Admin Dashboard
Route::prefix('app')->name('app.')->middleware(['auth', EnsureActiveUser::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/workspace/switch', [DashboardController::class, 'switchWorkspace'])->name('workspace.switch');

    // APIs & Auth Configs
    Route::get('/apis', [ApiController::class, 'index'])->name('apis.index');
    Route::post('/apis', [ApiController::class, 'store'])->name('apis.store');
    Route::get('/apis/{api}', [ApiController::class, 'show'])->name('apis.show');
    Route::put('/apis/{api}', [ApiController::class, 'update'])->name('apis.update');
    Route::delete('/apis/{api}', [ApiController::class, 'destroy'])->name('apis.destroy');
    Route::post('/apis/{api}/auth-configs', [ApiController::class, 'storeAuthConfig'])->name('apis.auth-configs.store');
    Route::delete('/auth-configs/{authConfig}', [ApiController::class, 'destroyAuthConfig'])->name('auth-configs.destroy');

    // Endpoints
    Route::get('/endpoints', [EndpointController::class, 'index'])->name('endpoints.index');
    Route::post('/endpoints', [EndpointController::class, 'store'])->name('endpoints.store');
    Route::put('/endpoints/{endpoint}', [EndpointController::class, 'update'])->name('endpoints.update');
    Route::delete('/endpoints/{endpoint}', [EndpointController::class, 'destroy'])->name('endpoints.destroy');

    // Specifications
    Route::get('/specifications', [SpecFileController::class, 'index'])->name('specifications.index');
    Route::post('/specifications', [SpecFileController::class, 'store'])->name('specifications.store');
    Route::get('/specifications/{specFile}/download', [SpecFileController::class, 'download'])->name('specifications.download');
    Route::delete('/specifications/{specFile}', [SpecFileController::class, 'destroy'])->name('specifications.destroy');

    // Versions
    Route::get('/versions', [ApiVersionController::class, 'index'])->name('versions.index');
    Route::post('/versions', [ApiVersionController::class, 'store'])->name('versions.store');
    Route::put('/versions/{version}', [ApiVersionController::class, 'update'])->name('versions.update');
    Route::delete('/versions/{version}', [ApiVersionController::class, 'destroy'])->name('versions.destroy');

    // Integrations
    Route::get('/integrations', [IntegrationProjectController::class, 'index'])->name('integrations.index');
    Route::post('/integrations', [IntegrationProjectController::class, 'store'])->name('integrations.store');
    Route::put('/integrations/{integration}', [IntegrationProjectController::class, 'update'])->name('integrations.update');
    Route::delete('/integrations/{integration}', [IntegrationProjectController::class, 'destroy'])->name('integrations.destroy');

    // Tasks
    Route::get('/tasks', [IntegrationTaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [IntegrationTaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}', [IntegrationTaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [IntegrationTaskController::class, 'destroy'])->name('tasks.destroy');

    // Tests & Results
    Route::get('/tests', [TestCaseController::class, 'index'])->name('tests.index');
    Route::post('/tests', [TestCaseController::class, 'store'])->name('tests.store');
    Route::post('/tests/{testCase}/results', [TestCaseController::class, 'storeResult'])->name('tests.results.store');
    Route::delete('/tests/{testCase}', [TestCaseController::class, 'destroy'])->name('tests.destroy');

    // Issues
    Route::get('/issues', [IssueController::class, 'index'])->name('issues.index');
    Route::post('/issues', [IssueController::class, 'store'])->name('issues.store');
    Route::put('/issues/{issue}', [IssueController::class, 'update'])->name('issues.update');
    Route::delete('/issues/{issue}', [IssueController::class, 'destroy'])->name('issues.destroy');

    // Releases
    Route::get('/releases', [ReleaseController::class, 'index'])->name('releases.index');
    Route::post('/releases', [ReleaseController::class, 'store'])->name('releases.store');
    Route::post('/releases/{release}/approve', [ReleaseController::class, 'approve'])->name('releases.approve');
    Route::post('/releases/{release}/reject', [ReleaseController::class, 'reject'])->name('releases.reject');
    Route::delete('/releases/{release}', [ReleaseController::class, 'destroy'])->name('releases.destroy');

    // Usage & Reports
    Route::get('/usage', [UsageReportController::class, 'index'])->name('usage.index');
    Route::post('/usage', [UsageReportController::class, 'store'])->name('usage.store');
    Route::post('/usage/import', [UsageReportController::class, 'importCsv'])->name('usage.import');
    Route::get('/usage/export', [UsageReportController::class, 'exportCsv'])->name('usage.export');

    // Users & Roles (Admin)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
    Route::post('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');

    // Workspaces & Environments
    Route::get('/workspaces', [WorkspaceController::class, 'index'])->name('workspaces.index');
    Route::post('/workspaces', [WorkspaceController::class, 'store'])->name('workspaces.store');
    Route::post('/environments', [WorkspaceController::class, 'storeEnvironment'])->name('environments.store');
    Route::delete('/environments/{environment}', [WorkspaceController::class, 'destroyEnvironment'])->name('environments.destroy');

    // Audit Log (Admin)
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

    // Website Leads (Admin)
    Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
    Route::put('/leads/{lead}', [LeadController::class, 'updateStatus'])->name('leads.update');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/organization', [SettingsController::class, 'updateOrganization'])->name('settings.organization');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
});
