<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CmsArticleController;
use App\Http\Controllers\CmsLawyerController;
use App\Http\Controllers\CmsPriceController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HrController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PrivateFileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\PublicSearchController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\PublicConsultationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BookingAuthController;
use App\Http\Controllers\BusinessRegistrationController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\TaskController;
use App\Support\ModuleLandingPage;
use Illuminate\Support\Facades\Route;

// Public website: Arabic at /, English mirror at /en (same slugs).
// SetLocale middleware reads the prefix; Arabic URLs are unchanged.
$registerPublicRoutes = function () {
    // Public website is the default homepage. The dashboard remains available after login.
    Route::get('/', [PublicSiteController::class, 'home'])->name('public.home');
    Route::post('/request-consultation', [PublicConsultationController::class, 'store'])->middleware('throttle:5,1')->name('public.consultation.store');
    Route::post('/site-form', [PublicConsultationController::class, 'siteForm'])->middleware('throttle:20,1')->name('public.site.form');
    Route::post('/establishing-companies/lead', [PublicConsultationController::class, 'simulatorLead'])->middleware('throttle:10,1')->name('public.simulator.lead');
    Route::get('/business-registration', [BusinessRegistrationController::class, 'index'])->name('public.business-registration');
    Route::post('/business-registration', [BusinessRegistrationController::class, 'store'])->middleware('throttle:20,1')->name('public.business-registration.store');
    Route::get('/payment', [PaymentController::class, 'index'])->name('public.payment');
    Route::post('/payment/notice-seen', [PaymentController::class, 'noticeSeen'])->name('public.payment.notice');
    Route::post('/payment/guest', [PaymentController::class, 'guest'])->middleware('throttle:20,1')->name('public.payment.guest');
    Route::post('/payment/login', [PaymentController::class, 'login'])->middleware('throttle:10,1')->name('public.payment.login');
    Route::post('/payment/social/{provider}', [BookingAuthController::class, 'social'])->middleware('throttle:10,1')->name('public.payment.social');
    Route::post('/payment/step/specialty', [PaymentController::class, 'specialty'])->name('public.payment.step.specialty');
    Route::post('/payment/step/lawyer', [PaymentController::class, 'lawyer'])->name('public.payment.step.lawyer');
    Route::post('/payment/step/information', [PaymentController::class, 'information'])->middleware('throttle:20,1')->name('public.payment.step.information');
    Route::get('/payment/checkout', [PaymentController::class, 'checkout'])->name('public.payment.checkout');
    Route::get('/payment/confirmation', [PaymentController::class, 'confirmation'])->name('public.payment.confirmation');
    Route::get('/payment/confirmation/download', [PaymentController::class, 'downloadConfirmation'])->name('public.payment.confirmation.download');
    Route::post('/payment/confirm', [PaymentController::class, 'confirm'])->middleware('throttle:20,1')->name('public.payment.confirm');
    Route::get('/signup', [BookingAuthController::class, 'showSignup'])->name('signup');
    Route::post('/signup', [BookingAuthController::class, 'signup'])->middleware('throttle:10,1')->name('signup.store');
    Route::get('/password-reset', [BookingAuthController::class, 'showPasswordReset'])->name('password.reset');
    Route::post('/password-reset/code', [BookingAuthController::class, 'sendResetCode'])->middleware('throttle:5,1')->name('password.reset.code');
    Route::post('/password-reset/reset', [BookingAuthController::class, 'resetPassword'])->middleware('throttle:10,1')->name('password.reset.update');
    Route::get('/site-search', [PublicSearchController::class, 'indexPage'])->name('public.search');
    Route::get('/news-insights', [PublicSiteController::class, 'articles'])->name('public.articles');
    Route::get('/post/{slug}', [PublicSiteController::class, 'article'])->where('slug', '[a-z0-9-]+')->name('public.article');
    Route::get('/sitemap.xml', function () {
        $pages = ['', 'about-us', 'legal-services', 'practices', 'sectors', 'our-professionals', 'offices', 'join-us',
            'internship', 'careers', 'protocol', 'privacy-policy', 'establishing-companies', 'legal-advice',
            'ask-a-lawyer', 'power-of-attorney', 'cookies', 'corporate', 'subscriptions', 'news-insights', 'business-registration'];
        $posts = ['establishing-a-company', 'corporate-lawyer-egypt', 'international-arbitration-lawyer',
            'incorporation-of-a-sole-proprietorship', 'bank-lawyer', 'financial-lawyer', 'legal-consultant',
            'trademark-registration', 'b-ready-2026', 'establishing-a-company-in-saudi-arabia',
            'establishing-a-company-in-the-united-emirates', 'establishment-of-a-limited-liability-company',
            'incorporation-of-a-joint-stock-company', 'intellectual-property-protection', 'lawyer-in-egypt',
            'foreign-marriage-lawyer'];
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($pages as $slug) {
            $xml .= "  <url><loc>" . url('/' . $slug) . "</loc><changefreq>daily</changefreq><priority>1</priority></url>\n";
        }
        foreach ($posts as $slug) {
            $xml .= "  <url><loc>" . url('/post/' . $slug) . "</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>\n";
        }
        foreach ($pages as $slug) {
            $xml .= "  <url><loc>" . url('/en/' . $slug) . "</loc><changefreq>daily</changefreq><priority>0.9</priority></url>\n";
        }
        foreach (['arbitration-lawyer-in-egypt','b-ready-2026','commercial-lawyer','corporate-lawyer','international-lawyer-in-egypt','lawyers-in-egypt','mergers-and-acquisition','tcmg-settlement-misr-travel-sld'] as $slug) {
            $xml .= "  <url><loc>" . url('/en/post/' . $slug) . "</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>\n";
        }
        $xml .= '</urlset>';
        return response($xml, 200)->header('Content-Type', 'application/xml');
    })->name('sitemap');

    Route::get('/{slug}', [PublicSiteController::class, 'page'])->where('slug', 'about-us|legal-services|practices|sectors|our-professionals|offices|join-us|internship|careers|protocol|privacy-policy|establishing-companies|legal-advice|ask-a-lawyer|power-of-attorney|cookies|corporate|subscriptions')->name('public.page');

    // مسارات تسجيل الدخول والخروج
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
};
$registerPublicRoutes();
Route::prefix('en')->name('en.')->group($registerPublicRoutes);

// Social login (Google/Facebook via Socialite); locale is carried in session.
Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->whereIn('provider', ['google', 'facebook'])->middleware('throttle:10,1')->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->whereIn('provider', ['google', 'facebook'])->middleware('throttle:20,1')->name('social.callback');

// مسارات النظام المحمية باختيار الدور
Route::middleware(['auth', 'role.selected', 'user.settings'])->group(function () {
    Route::get('/search', [GlobalSearchController::class, 'index'])->name('search.index');
    Route::get('/profile/avatar', [ProfileController::class, 'avatar'])->name('profile.avatar');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->middleware('module.permission:system')->name('profile.avatar.update');
    Route::post('/profile/avatar/delete', [ProfileController::class, 'deleteAvatar'])->middleware('module.permission:system')->name('profile.avatar.delete');
    Route::post('/branch', function (\Illuminate\Http\Request $request) {
        abort_unless($request->user()->role === 'admin', 403, 'تغيير الفرع متاح لمدير النظام فقط.');
        $data = $request->validate(['country' => ['required', \Illuminate\Validation\Rule::in(['مصر', 'السعودية', 'الإمارات', 'الكل'])]]);
        $request->session()->put('active_country', $data['country']);
        return redirect()->back();
    })->name('branch.switch');

    Route::get('/notifications/{type}/{id}', function (string $type, int $id) {
        $url = \App\Support\SiteRequests::markSeen($type, $id);
        abort_unless($url, 404);
        return redirect($url);
    })->name('notifications.open');
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('module.permission:dashboard')->name('dashboard');

    Route::prefix('contacts')->name('contacts.')->middleware('module.permission:contact')->group(function () {
        Route::get('/', [ContactController::class, 'index'])->name('index');
        Route::post('/', [ContactController::class, 'storeContact'])->name('store');
        Route::post('/promotions', [ContactController::class, 'storePromotion'])->name('promotions.store');
        Route::post('/subscribers/{subscriber}/status', [ContactController::class, 'updateSubscriberStatus'])->name('subscribers.status');
        Route::put('/promotions/{record}', [ContactController::class, 'updatePromotion'])->name('promotions.update');
        Route::delete('/promotions/{record}', [ContactController::class, 'destroyPromotion'])->name('promotions.destroy');
        Route::post('/meetings', [ContactController::class, 'storeMeeting'])->name('meetings.store');
        Route::put('/meetings/{record}', [ContactController::class, 'updateMeeting'])->name('meetings.update');
        Route::delete('/meetings/{record}', [ContactController::class, 'destroyMeeting'])->name('meetings.destroy');
        Route::put('/{record}', [ContactController::class, 'updateContact'])->name('update');
        Route::delete('/{record}', [ContactController::class, 'destroyContact'])->name('destroy');
    });

    Route::prefix('clients')->name('clients.')->middleware('module.permission:clients')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('index');
        Route::get('/{user}/history', [ClientController::class, 'history'])->whereNumber('user')->name('history');
        Route::post('/', [ClientController::class, 'store'])->name('store');
        Route::put('/{record}', [ClientController::class, 'update'])->name('update');
        Route::delete('/{record}', [ClientController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('cases')->name('cases.')->middleware('module.permission:cases')->group(function () {
        Route::get('/', [CaseController::class, 'index'])->name('index');
        Route::post('/', [CaseController::class, 'store'])->name('store');
        Route::post('/{record}/session', [CaseController::class, 'updateNextSession'])->name('session');
        Route::put('/{record}', [CaseController::class, 'update'])->name('update');
        Route::delete('/{record}', [CaseController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('courts')->name('courts.')->middleware('module.permission:courts')->group(function () {
        Route::get('/', [CourtController::class, 'index'])->name('index');
        Route::post('/', [CourtController::class, 'store'])->name('store');
        Route::put('/{record}', [CourtController::class, 'update'])->name('update');
        Route::delete('/{record}', [CourtController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('tasks')->name('tasks.')->middleware('module.permission:tasks')->group(function () {
        Route::get('/', [TaskController::class, 'index'])->name('index');
        Route::post('/', [TaskController::class, 'store'])->name('store');
        Route::put('/{record}', [TaskController::class, 'update'])->name('update');
        Route::delete('/{record}', [TaskController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('hr')->name('hr.')->middleware('module.permission:hr')->group(function () {
        Route::get('/', [HrController::class, 'index'])->name('index');
        Route::post('/', [HrController::class, 'store'])->name('store');
        Route::post('/applications/{application}/status', [HrController::class, 'updateApplicationStatus'])->name('applications.status');
        Route::get('/applications/{application}/cv', [PrivateFileController::class, 'cv'])->name('applications.cv');
        Route::put('/{record}', [HrController::class, 'update'])->name('update');
        Route::delete('/{record}', [HrController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('attendance')->name('attendance.')->middleware('module.permission:hr')->group(function () {
        Route::post('/', [HrController::class, 'storeAttendance'])->name('store');
        Route::put('/{record}', [HrController::class, 'updateAttendance'])->name('update');
        Route::delete('/{record}', [HrController::class, 'destroyAttendance'])->name('destroy');
    });

    Route::prefix('leaves')->name('leaves.')->group(function () {
        Route::get('/', [LeaveController::class, 'index'])->middleware('module.permission:leaves_management')->name('index');
        Route::post('/', [LeaveController::class, 'store'])->middleware('module.permission:leaves_management')->name('store');
        Route::put('/{record}', [LeaveController::class, 'update'])->middleware('module.permission:leaves_management')->name('update');
        Route::delete('/{record}', [LeaveController::class, 'destroy'])->middleware('module.permission:leaves_management')->name('destroy');
        Route::post('/{record}/decision', [LeaveController::class, 'decide'])->middleware('module.permission:leaves_management')->name('decision');
        Route::get('/my-requests', [LeaveController::class, 'myRequests'])->middleware('module.permission:leaves_request')->name('mine');
        Route::post('/request', [LeaveController::class, 'requestLeave'])->middleware('module.permission:leaves_request')->name('request');
    });

    Route::prefix('permissions')->name('permissions.')->middleware('module.permission:permissions')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('index');
        Route::post('/', [PermissionController::class, 'store'])->name('store');
        Route::put('/{user}', [PermissionController::class, 'update'])->name('update');
        Route::delete('/{user}', [PermissionController::class, 'destroy'])->name('destroy');
        Route::post('/roles/defaults', [PermissionController::class, 'updateRoleDefaults'])->name('roles.defaults');
    });

    Route::prefix('consultations')->name('consultations.')->middleware('module.permission:consultations')->group(function () {
        Route::get('/', [ConsultationController::class, 'index'])->name('index');
        Route::post('/', [ConsultationController::class, 'store'])->name('store');
        Route::put('/{record}', [ConsultationController::class, 'update'])->name('update');
        Route::delete('/{record}', [ConsultationController::class, 'destroy'])->name('destroy');
        Route::post('/bookings/{booking}/status', [ConsultationController::class, 'updateBookingStatus'])->name('bookings.status');
        Route::get('/bookings/{booking}/receipt', [PrivateFileController::class, 'receipt'])->name('bookings.receipt');
        Route::post('/business-registrations/{registration}/status', [ConsultationController::class, 'updateBusinessStatus'])->name('business.status');
        Route::post('/requests/{id}/status', [ConsultationController::class, 'updateRequestStatus'])->name('requests.status');
        Route::post('/convert/{type}/{id}/{target}', [ConsultationController::class, 'convert'])->name('convert');
    });


    Route::prefix('cms/lawyers')->name('cms.lawyers.')->middleware('module.permission:content')->group(function () {
        Route::get('/', [CmsLawyerController::class, 'index'])->name('index');
        Route::post('/', [CmsLawyerController::class, 'store'])->name('store');
        Route::put('/{lawyer}', [CmsLawyerController::class, 'update'])->name('update');
        Route::delete('/{lawyer}', [CmsLawyerController::class, 'destroy'])->name('destroy');
        Route::post('/{lawyer}/move/{direction}', [CmsLawyerController::class, 'move'])->whereIn('direction', ['up', 'down'])->name('move');
    });

    Route::prefix('cms/articles')->name('cms.articles.')->middleware('module.permission:content')->group(function () {
        Route::get('/', [CmsArticleController::class, 'index'])->name('index');
        Route::post('/', [CmsArticleController::class, 'store'])->name('store');
        Route::put('/{article}', [CmsArticleController::class, 'update'])->name('update');
        Route::delete('/{article}', [CmsArticleController::class, 'destroy'])->name('destroy');
        Route::post('/{article}/move/{direction}', [CmsArticleController::class, 'move'])->whereIn('direction', ['up', 'down'])->name('move');
    });

    Route::prefix('cms/prices')->name('cms.prices.')->middleware('module.permission:content')->group(function () {
        Route::get('/', [CmsPriceController::class, 'index'])->name('index');
        Route::post('/', [CmsPriceController::class, 'update'])->name('update');
    });

    Route::prefix('system')->name('system.')->middleware('module.permission:system')->group(function () {
        Route::get('/', [SystemController::class, 'index'])->name('index');
        Route::post('/', [SystemController::class, 'update'])->name('update');
    });
});