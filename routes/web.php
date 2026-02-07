<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\WebsiteController;
use Illuminate\Support\Facades\Route;

// Subdomain routes for websites (MUST be before other routes to catch subdomains)
// Subdomain routes for websites (MUST be before other routes to catch subdomains)
$domain = env('APP_DOMAIN');
if (!$domain) {
    $appUrl = config('app.url');
    $domain = parse_url($appUrl, PHP_URL_HOST);
    if (!$domain) {
        // Handle cases where APP_URL doesn't have a scheme or is just a domain
        $domain = parse_url($appUrl, PHP_URL_PATH) ?? $appUrl;
    }
}

Route::domain('{subdomain}.' . $domain)->group(function () {
    Route::post('/maintenance/password', [\App\Http\Controllers\Website\PublicWebsiteController::class, 'submitPassword'])->name('website.maintenance.password');
    
    // Registration form routes
    Route::post('/registration/step1', [\App\Http\Controllers\Website\RegistrationFormController::class, 'submitStep1'])->name('registration.step1');
    Route::post('/registration/step2', [\App\Http\Controllers\Website\RegistrationFormController::class, 'submitStep2'])->name('registration.step2');
    
    Route::get('/', [\App\Http\Controllers\Website\PublicWebsiteController::class, 'home'])->name('website.home');
    Route::get('/{pageSlug}', [\App\Http\Controllers\Website\PublicWebsiteController::class, 'showPage'])->name('website.page');
});

// Public routes (main domain only)
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Themes
    Route::resource('themes', ThemeController::class);
    Route::patch('/themes/{theme}/toggle-active', [ThemeController::class, 'toggleActive'])->name('themes.toggle-active');
    Route::post('/themes/{theme}/sync-pages', [ThemeController::class, 'syncPages'])->name('themes.sync-pages');
    
    // Theme Pages
    Route::get('/themes/{theme}/pages', [\App\Http\Controllers\Admin\ThemePageController::class, 'index'])->name('themes.pages.index');
    Route::get('/themes/{theme}/pages/create', [\App\Http\Controllers\Admin\ThemePageController::class, 'create'])->name('themes.pages.create');
    Route::post('/themes/{theme}/pages', [\App\Http\Controllers\Admin\ThemePageController::class, 'store'])->name('themes.pages.store');
    Route::get('/themes/{theme}/pages/{page}/edit', [\App\Http\Controllers\Admin\ThemePageController::class, 'edit'])->name('themes.pages.edit');
    Route::put('/themes/{theme}/pages/{page}', [\App\Http\Controllers\Admin\ThemePageController::class, 'update'])->name('themes.pages.update');
    Route::delete('/themes/{theme}/pages/{page}', [\App\Http\Controllers\Admin\ThemePageController::class, 'destroy'])->name('themes.pages.destroy');
    Route::post('/themes/{theme}/pages/reorder', [\App\Http\Controllers\Admin\ThemePageController::class, 'updateOrder'])->name('themes.pages.reorder');
    
    // Users
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::patch('/users/{user}/toggle-active', [\App\Http\Controllers\Admin\UserController::class, 'toggleActive'])->name('users.toggle-active');
    
    // Websites
    Route::resource('websites', WebsiteController::class);
    Route::patch('/websites/{website}/toggle-active', [WebsiteController::class, 'toggleActive'])->name('websites.toggle-active');
    Route::post('/websites/{website}/extend-expiry', [WebsiteController::class, 'extendExpiry'])->name('websites.extend-expiry');
    Route::get('/websites/{website}/access', [\App\Http\Controllers\Admin\WebsiteAccessController::class, 'edit'])->name('websites.access');
    Route::put('/websites/{website}/access', [\App\Http\Controllers\Admin\WebsiteAccessController::class, 'update'])->name('websites.access.update');
    Route::post('/websites/{website}/reactivate', [\App\Http\Controllers\Admin\WebsiteAccessController::class, 'reactivate'])->name('websites.reactivate');
    
    // Website Branding (Logo, Favicon) - Admin
    Route::get('/websites/{website}/branding', [\App\Http\Controllers\Website\BrandingController::class, 'edit'])->name('websites.branding.edit');
    Route::put('/websites/{website}/branding', [\App\Http\Controllers\Website\BrandingController::class, 'update'])->name('websites.branding.update');
    
    // Theme Settings (Header/Footer) - Admin
    Route::get('/websites/{website}/theme-settings', [\App\Http\Controllers\Website\ThemeSettingsController::class, 'edit'])->name('websites.theme-settings.edit');
    Route::put('/websites/{website}/theme-settings', [\App\Http\Controllers\Website\ThemeSettingsController::class, 'update'])->name('websites.theme-settings.update');
    
    // Website Content Management (Admin can manage any website)
    Route::prefix('websites/{website}')->name('websites.')->group(function () {
        // Pages
        Route::get('/pages', [\App\Http\Controllers\Website\PageContentController::class, 'index'])->name('pages.index');
        Route::get('/pages/{page}/edit', [\App\Http\Controllers\Website\PageContentController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [\App\Http\Controllers\Website\PageContentController::class, 'update'])->name('pages.update');
        Route::post('/pages/{page}/reorder-blocks', [\App\Http\Controllers\Website\PageContentController::class, 'reorderBlocks'])->name('pages.reorder-blocks');
        
        // Navigation
        Route::get('/navigation', [\App\Http\Controllers\Website\NavigationController::class, 'index'])->name('navigation.index');
        Route::post('/navigation/update-order', [\App\Http\Controllers\Website\NavigationController::class, 'updateOrder'])->name('navigation.update-order');
        Route::post('/navigation/set-homepage', [\App\Http\Controllers\Website\NavigationController::class, 'setHomepage'])->name('navigation.set-homepage');
        
        // Forms
        Route::resource('forms', \App\Http\Controllers\Website\FormController::class);
        Route::get('/forms/{form}/submissions/export', [\App\Http\Controllers\Website\FormSubmissionController::class, 'export'])->name('forms.submissions.export');
        Route::get('/forms/{form}/submissions/{submission}', [\App\Http\Controllers\Website\FormSubmissionController::class, 'show'])->name('forms.submissions.show');
        Route::delete('/forms/{form}/submissions/{submission}', [\App\Http\Controllers\Website\FormSubmissionController::class, 'destroy'])->name('forms.submissions.destroy');
        
        // SEO
        Route::get('/pages/{page}/seo', [\App\Http\Controllers\Website\SeoController::class, 'edit'])->name('seo.edit');
        Route::put('/pages/{page}/seo', [\App\Http\Controllers\Website\SeoController::class, 'update'])->name('seo.update');
        
        // Analytics
        Route::get('/analytics', [\App\Http\Controllers\Website\AnalyticsController::class, 'index'])->name('analytics.index');
    });
    
    // Activity Logs
    Route::get('/activity-logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/activity-logs/{activityLog}', [\App\Http\Controllers\Admin\ActivityLogController::class, 'show'])->name('activity-logs.show');
    
    // Backups
    Route::get('/backups', [\App\Http\Controllers\Admin\BackupController::class, 'index'])->name('backups.index');
    Route::post('/backups/database', [\App\Http\Controllers\Admin\BackupController::class, 'createDatabaseBackup'])->name('backups.create-database');
    Route::post('/backups/media', [\App\Http\Controllers\Admin\BackupController::class, 'createMediaBackup'])->name('backups.create-media');
    Route::post('/backups/websites/{website}/export', [\App\Http\Controllers\Admin\BackupController::class, 'exportWebsite'])->name('backups.export-website');
    Route::get('/backups/{backup}/download', [\App\Http\Controllers\Admin\BackupController::class, 'download'])->name('backups.download');
    Route::post('/backups/{backup}/restore', [\App\Http\Controllers\Admin\BackupController::class, 'restore'])->name('backups.restore');
    Route::delete('/backups/{backup}', [\App\Http\Controllers\Admin\BackupController::class, 'destroy'])->name('backups.destroy');
});

// User routes (non-admin users)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        // Redirect admins to admin dashboard
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return view('dashboard');
    })->name('user.dashboard');
    
    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [\App\Http\Controllers\NotificationController::class, 'index'])->name('index');
        Route::post('/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('read-all');
        Route::delete('/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('destroy');
        Route::get('/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('unread-count');
        Route::get('/recent', [\App\Http\Controllers\NotificationController::class, 'recent'])->name('recent');
    });
    
    // Website Branding (Logo, Favicon)
    Route::get('/websites/{website}/branding', [\App\Http\Controllers\Website\BrandingController::class, 'edit'])->name('websites.branding.edit');
    Route::put('/websites/{website}/branding', [\App\Http\Controllers\Website\BrandingController::class, 'update'])->name('websites.branding.update');
    
    // Theme Settings (Header/Footer)
    Route::get('/websites/{website}/theme-settings', [\App\Http\Controllers\Website\ThemeSettingsController::class, 'edit'])->name('websites.theme-settings.edit');
    Route::put('/websites/{website}/theme-settings', [\App\Http\Controllers\Website\ThemeSettingsController::class, 'update'])->name('websites.theme-settings.update');
    
    // Website Page Content Management
    Route::prefix('websites/{website}')->name('website.')->group(function () {
        Route::get('/pages', [\App\Http\Controllers\Website\PageContentController::class, 'index'])->name('pages.index');
        Route::get('/pages/{page}/edit', [\App\Http\Controllers\Website\PageContentController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [\App\Http\Controllers\Website\PageContentController::class, 'update'])->name('pages.update');
        Route::post('/pages/{page}/reorder-blocks', [\App\Http\Controllers\Website\PageContentController::class, 'reorderBlocks'])->name('pages.reorder-blocks');
        
        // Navigation Management
        Route::get('/navigation', [\App\Http\Controllers\Website\NavigationController::class, 'index'])->name('navigation.index');
        Route::post('/navigation/update-order', [\App\Http\Controllers\Website\NavigationController::class, 'updateOrder'])->name('navigation.update-order');
        Route::post('/navigation/set-homepage', [\App\Http\Controllers\Website\NavigationController::class, 'setHomepage'])->name('navigation.set-homepage');
        
        // Form Management
        Route::resource('forms', \App\Http\Controllers\Website\FormController::class);
        Route::get('/forms/{form}/submissions/export', [\App\Http\Controllers\Website\FormSubmissionController::class, 'export'])->name('forms.submissions.export');
        Route::get('/forms/{form}/submissions/{submission}', [\App\Http\Controllers\Website\FormSubmissionController::class, 'show'])->name('forms.submissions.show');
        Route::delete('/forms/{form}/submissions/{submission}', [\App\Http\Controllers\Website\FormSubmissionController::class, 'destroy'])->name('forms.submissions.destroy');
        
        // SEO Management
        Route::get('/pages/{page}/seo', [\App\Http\Controllers\Website\SeoController::class, 'edit'])->name('seo.edit');
        Route::put('/pages/{page}/seo', [\App\Http\Controllers\Website\SeoController::class, 'update'])->name('seo.update');
        
        // Analytics
        Route::get('/analytics', [\App\Http\Controllers\Website\AnalyticsController::class, 'index'])->name('analytics.index');
    });
});

// Public SEO routes (no auth required) - with rate limiting
Route::get('/websites/{website}/sitemap.xml', [\App\Http\Controllers\Website\SeoController::class, 'sitemap'])
    ->middleware('throttle:60,1') // 60 requests per minute
    ->name('seo.sitemap');
Route::get('/websites/{website}/robots.txt', [\App\Http\Controllers\Website\SeoController::class, 'robots'])
    ->middleware('throttle:60,1')
    ->name('seo.robots');

// Public form submission route (no auth required) - with rate limiting
Route::post('/websites/{website}/forms/{form}/submit', [\App\Http\Controllers\Website\FormSubmissionController::class, 'store'])
    ->middleware('throttle:10,1') // 10 requests per minute
    ->name('forms.submit');
