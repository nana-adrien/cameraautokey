<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\GarageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Support\AdminPanel;
use App\Support\Garage;
use App\Support\MailboxConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Domaines
|--------------------------------------------------------------------------
| GARAGE_DOMAIN vide : tout est servi sur le même site.
| GARAGE_DOMAIN rempli : chaque entreprise a son domaine, route() choisit le bon.
| ADMIN_DOMAIN rempli : l'administration quitte /admin pour son sous-domaine.
*/
$garageDomain = Garage::domain();
$adminDomain = AdminPanel::domain();
$shopDomain = $garageDomain === null && $adminDomain === null ? null : Garage::shopHost();

/*
|--------------------------------------------------------------------------
| Commun aux deux entreprises
|--------------------------------------------------------------------------
*/
Route::get('/lang/{locale}', LocaleController::class)->name('locale.switch');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::post('/_track', AnalyticsController::class)->middleware('throttle:120,1,analytics-track')->name('analytics.track');
Route::post('/newsletter', [PageController::class, 'subscribe'])->middleware('throttle:5,1,newsletter')->name('newsletter');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendMessage'])->middleware('throttle:5,1,contact-send')->name('contact.send');
Route::controller(PageController::class)->middleware('feature:info_pages')->group(function () {
    Route::get('/qui-sommes-nous', 'about')->name('about');
    Route::get('/professionnels', 'professionals')->name('professionals');
    Route::get('/devenir-intervenant', 'becomeTechnician')->name('become-technician');
});

// Purge des données d'audience, déclenchée par le cron Vercel (Authorization: Bearer <CRON_SECRET>).
Route::get('/cron/analytics-prune', function (Request $request) {
    $secret = (string) config('services.cron.secret');

    abort_if($secret === '' || ! hash_equals($secret, (string) $request->bearerToken()), 403);

    Artisan::call('analytics:prune');

    return response()->noContent();
})->middleware('throttle:6,1,cron-analytics-prune')->name('cron.analytics-prune');

/*
| Espace recrutement (CAMER AUTO KEY et 3K AUTO SERVICES)
*/
Route::prefix('recrutement')->name('careers.')->middleware('feature:recruitment')->controller(CareerController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{jobOffer}', 'show')->name('show');
    Route::post('/{jobOffer}/postuler', 'apply')->middleware('throttle:5,1,apply')->name('apply');
});

/*
|--------------------------------------------------------------------------
| CAMER AUTO KEY (boutique de clés)
|--------------------------------------------------------------------------
*/
Route::domain($shopDomain)->group(function () {
    Route::get('/', HomeController::class)->name('home');

    Route::post('/demande', [OrderController::class, 'store'])->middleware('throttle:10,1,orders-store')->name('orders.store');
    Route::get('/demande/{order:reference}/confirmation', [OrderController::class, 'confirmation'])->middleware('signed')->name('orders.confirmation');
    Route::get('/demande/{order:reference}/pdf', [OrderController::class, 'pdf'])->middleware(['signed', 'feature:pdf'])->name('orders.pdf');
    Route::get('/suivre-ma-demande', [OrderController::class, 'trackForm'])->middleware('feature:tracking')->name('orders.track');
    Route::post('/suivre-ma-demande', [OrderController::class, 'track'])->middleware(['throttle:10,1,orders-track-search', 'feature:tracking'])->name('orders.track.search');

    Route::get('/services', [CatalogController::class, 'services'])->name('services.index');
    Route::get('/service/reproduction-cle-{brand}', [CatalogController::class, 'brand'])->middleware('feature:brands')->name('brands.show');
    Route::get('/service/{service}', [CatalogController::class, 'service'])->name('services.show');
    Route::get('/marques', [CatalogController::class, 'brands'])->middleware('feature:brands')->name('brands.index');

    Route::controller(PageController::class)->group(function () {
        Route::get('/faq', 'faq')->middleware('feature:info_pages')->name('faq');
        Route::get('/mentions-legales', 'legal')->name('legal');
        Route::get('/conditions-intervention', 'terms')->name('terms');
    });
});

/*
|--------------------------------------------------------------------------
| 3K AUTO SERVICES (garage)
|--------------------------------------------------------------------------
*/
Route::domain($garageDomain ?? $shopDomain)->prefix($garageDomain === null ? 'garage-3k-auto-services' : '')->controller(GarageController::class)->group(function () {
    Route::get('/', 'home')->name('garage');
    Route::get('/prestations/{slug}', 'service')->where('slug', '[a-z0-9-]+')->middleware('feature:garage_services')->name('garage.service');
    Route::get('/realisations', 'gallery')->name('garage.gallery');
    Route::get('/faq', 'faq')->middleware('feature:info_pages')->name('garage.faq');
    Route::get('/rendez-vous', [AppointmentController::class, 'create'])->name('garage.appointment');
    Route::post('/rendez-vous', [AppointmentController::class, 'store'])->middleware('throttle:5,1,garage-appointment-store')->name('garage.appointment.store');
});

if ($garageDomain !== null) {
    // Anciennes adresses du garage : déjà partagées ou connues de Google.
    Route::get('/garage-3k-auto-services/{path?}', fn (string $path = '') => redirect()->away(rtrim(route('garage').'/'.$path, '/'), 301))
        ->where('path', '.*');
}

/*
|--------------------------------------------------------------------------
| Dashboard administrateur
|--------------------------------------------------------------------------
*/
if ($adminDomain !== null) {
    Route::domain($shopDomain)->get('/admin/{path?}', function (Request $request, string $path = '') {
        $query = $request->getQueryString();

        return redirect()->away(rtrim(route('admin.dashboard').'/'.$path, '/').($query === null ? '' : '?'.$query));
    })->where('path', '.*');
}

Route::domain($adminDomain ?? $shopDomain)->prefix($adminDomain === null ? 'admin' : '')->name('admin.')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->name('login.attempt');

    // Liens reçus par e-mail
    Route::middleware(['signed', 'throttle:20,1,account-links'])->group(function () {
        Route::get('/invitation/{user}', [Admin\AccountController::class, 'showInvitation'])->name('invitation.show');
        Route::post('/invitation/{user}', [Admin\AccountController::class, 'acceptInvitation'])->name('invitation.accept');
        Route::get('/email/{user}', [Admin\AccountController::class, 'confirmEmail'])->name('email.confirm');
    });
    Route::get('/forgot-password', [Admin\AccountController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [Admin\AccountController::class, 'sendResetLink'])->middleware('throttle:5,1,password-email')->name('password.email');
    Route::get('/reset-password/{token}', [Admin\AccountController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [Admin\AccountController::class, 'resetPassword'])->middleware('throttle:10,1,password-update')->name('password.update');

    // auth.session : changer de mot de passe déconnecte les autres appareils.
    Route::middleware(['admin', 'auth.session'])->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::get('/analytics', Admin\AnalyticsController::class)->middleware('feature:analytics')->name('analytics');

        Route::resource('orders', Admin\OrderController::class)->only(['index', 'show', 'update', 'destroy'])->middleware('feature:orders_admin');
        Route::get('/orders/{order}/pdf', [Admin\OrderController::class, 'pdf'])->middleware('feature:pdf')->name('orders.pdf');
        Route::resource('appointments', Admin\AppointmentController::class)->only(['index', 'show', 'update', 'destroy'])->middleware('feature:appointments_admin');
        Route::resource('messages', Admin\MessageController::class)->only(['index', 'show', 'destroy'])->middleware('feature:messages_admin');
        Route::get('/messages/{message}/pdf', [Admin\MessageController::class, 'pdf'])->middleware('feature:pdf')->name('messages.pdf');

        Route::resource('services', Admin\ServiceController::class)->except('show')->middleware('feature:catalog_admin');
        Route::resource('brands', Admin\BrandController::class)->except('show')->middleware('feature:catalog_admin');
        Route::resource('technicians', Admin\TechnicianController::class)->except('show')->middleware('feature:technicians');
        Route::resource('testimonials', Admin\TestimonialController::class)->except('show')->middleware('feature:testimonials');
        Route::resource('faqs', Admin\FaqController::class)->except('show')->middleware('feature:faqs');

        Route::middleware('feature:recruitment')->group(function () {
            Route::resource('job-offers', Admin\JobOfferController::class)->except('show');
            Route::resource('applications', Admin\JobApplicationController::class)->only(['index', 'show', 'update', 'destroy']);
            Route::get('/applications/{application}/cv', [Admin\JobApplicationController::class, 'cv'])->name('applications.cv');
        });

        Route::get('/account', [Admin\AccountController::class, 'edit'])->name('account.edit');
        Route::put('/account', [Admin\AccountController::class, 'update'])->name('account.update');

        Route::middleware(['feature:settings_admin', 'can:manage-configuration'])->group(function () {
            Route::get('/settings/telegram', [Admin\TelegramSettingController::class, 'edit'])->name('settings.telegram.edit');
            Route::get('/settings/{section?}', [Admin\SettingController::class, 'edit'])->whereIn('section', array_keys(Admin\SettingController::SECTIONS))->name('settings.edit');
            Route::put('/settings/{section}', [Admin\SettingController::class, 'update'])->whereIn('section', array_keys(Admin\SettingController::SECTIONS))->name('settings.update');
            Route::put('/settings/telegram', [Admin\TelegramSettingController::class, 'update'])->name('settings.telegram.update');
            Route::post('/settings/telegram/test', [Admin\TelegramSettingController::class, 'test'])->middleware('throttle:10,1,settings-telegram-test')->name('settings.telegram.test');
            Route::post('/settings/telegram/detect', [Admin\TelegramSettingController::class, 'detect'])->middleware('throttle:10,1,settings-telegram-detect')->name('settings.telegram.detect');

            Route::get('/settings/mailboxes', [Admin\MailboxSettingController::class, 'edit'])->name('settings.mailboxes.edit');
            Route::put('/settings/mailboxes/{mailbox}', [Admin\MailboxSettingController::class, 'update'])->whereIn('mailbox', array_keys(MailboxConfig::ADDRESS_KEYS))->name('settings.mailboxes.update');
            Route::post('/settings/mailboxes/sync', [Admin\MailboxSettingController::class, 'sync'])->middleware('throttle:10,1,settings-mailboxes-sync')->name('settings.mailboxes.sync');

            Route::resource('users', Admin\UserController::class)->except('show');
            Route::post('/users/{user}/resend', [Admin\UserController::class, 'resend'])->middleware('throttle:10,1,users-resend')->name('users.resend');
        });
    });
});

// Adresse inconnue : passer par une route garde la langue du visiteur sur la page 404.
Route::fallback(fn () => abort(404));
