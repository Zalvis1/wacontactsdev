<?php

use App\Http\Controllers\AdsController;
use App\Http\Controllers\AdvertController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\GroupAdvertController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\admincontroller;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Http\Controllers\Admin\GroupPromotionController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\PaystackController;
use App\Http\Controllers\PromotionInteractionController;
use App\Http\Controllers\SavedPromotionController;
use App\Http\Controllers\FlutterwaveController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\Admin\AdminUserStatusController;

use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Illuminate\Http\Request;

Route::get('/generate-sitemap', function () {
    Sitemap::create()
        ->add(Url::create('/'))
        ->add(Url::create('/how-it-works'))
        ->add(Url::create('/explore'))
        ->add(Url::create('/register'))
        ->add(Url::create('/login'))
        ->writeToFile(public_path('sitemap.xml'));

    return '✅ Sitemap generated successfully!';
});


Route::get('/sitemap.xml', function () {
    return response()->file(public_path('sitemap.xml'))->header('Content-Type', 'application/xml');
});

Route::get('/offline', function () {
    return view('offline');
});
Route::get('/business-directory', function () {
    return view('directory');
});

Route::get('/', [HomeController::class, 'welcome'])->name('welcome');
Route::get('/load-more', [HomeController::class, 'loadMore']);
Route::post('/load-more-home', [HomeController::class, 'loadMoreHome'])->name('loadMoreHome');
Route::get('/home/load-more', [HomeController::class, 'loadMore'])->name('home.loadmore');

Route::post('/promotion/save', [SavedPromotionController::class, 'toggle'])
    ->middleware('auth')
    ->name('promotion.save');

Route::get('/promotion/saved', [SavedPromotionController::class, 'index'])
    ->middleware('auth')
    ->name('promotion.saved');


// Redirect user to Google
Route::get('auth/google', [LoginController::class, 'redirectToGoogle'])->name('google.redirect');

// Handle callback
Route::get('auth/google/callback', [LoginController::class, 'handleGoogleCallback']);
Route::get('/complete-profile', [ProfileController::class, 'showForm']);
Route::post('/complete-profile', [ProfileController::class, 'saveForm']);

Route::get('/explore', [ExploreController::class, 'index'])->name('explore');

// Route::get('/explore/{slug}', [ExploreController::class, 'showPromotion'])->name('showPromotion');
// // routes/web.php
Route::get('/promotion/{slug}', [PromotionController::class, 'show'])->name('showPromotion');
Route::get('/grouppromotion/{slug}', [PromotionController::class, 'show'])->name('showGroupPromotion');


Route::get('/how-it-works', function () {
    return view('how-it-works');
})->name('how-it-works');
Route::get('/pricing', function () {
    return view('pricing');
})->name('pricing');

Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('promotions', AdminPromotionController::class)
        ->only(['index', 'edit', 'update', 'create', 'store', 'destroy']);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('grouppromotions', GroupPromotionController::class)->only(['index', 'edit', 'update', 'create', 'store', 'destroy']);;
});



Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('promotions', AdminPromotionController::class);
    Route::resource('categories', CategoryController::class)->only(['store']);
});
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', AdminUserController::class)->only(['index', 'edit', 'update', 'destroy']);
    Route::patch('users/{user}/toggle-ban', [AdminUserController::class, 'toggleBan'])->name('users.toggle-ban');
    Route::patch('users/{user}/promote', [AdminUserController::class, 'promote'])->name('users.promote');
    Route::patch('users/{user}/demote', [AdminUserController::class, 'demote'])->name('users.demote');
});

Route::post('/promotions/cancel-resume', [PromotionController::class, 'cancelResume'])->name('promotions.cancel-resume');



Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::patch('/users/{user}/verify',    [AdminUserStatusController::class, 'verify'])->name('users.verify');
    Route::patch('/users/{user}/unverify',  [AdminUserStatusController::class, 'unverify'])->name('users.unverify');

    Route::patch('/users/{user}/feature',   [AdminUserStatusController::class, 'feature'])->name('users.feature');
    Route::patch('/users/{user}/unfeature', [AdminUserStatusController::class, 'unfeature'])->name('users.unfeature');
});

Route::post('/promotions/store', [PromotionController::class, 'store'])->middleware('auth')->name('promotions.store');
Route::post('/promotions/resume', [PromotionController::class, 'resume'])->middleware('auth')->name('promotions.resume');

Route::middleware(['auth'])->group(function () {

    Route::get('/admin', function () {
        if (auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        return view('admin.index');
    })->name('admin');


    Route::get('/forms', function () {
        if (auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        return view('admin.forms');
    })->name('forms');

    Route::get('/tables', function () {
        if (auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        return app(AdminController::class)->tables(request());
    })->name('tables');

    Route::get('/charts', function () {
        if (auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
        return view('admin.charts');
    })->name('charts');

    Route::post('/wallet/{user}/credit', [AdminController::class, 'credit'])->name('wallet.credit');
    Route::post('/wallet/{user}/debit', [AdminController::class, 'debit'])->name('wallet.debit');
});


Route::post('/pushsubscribe', [HomeController::class, 'storePushSubscription'])->name('pushsubscribe');

Route::post('/sendpush', [HomeController::class, 'sendPushNotification'])->name('sendpush');
Route::post('/admin/send-notification', [HomeController::class, 'sendNotificationToAllUsers'])->name('admin.sendNotification');


Route::middleware('auth')->group(function () {
    Route::post('/notifications/{id}/dismiss', function ($id) {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->delete();
        return response()->json(['success' => true]);
    })->name('notifications.dismiss');

    Route::post('/notifications/mark-as-read/{id}', function ($id) {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return response()->json(['status' => 'read']);
    })->name('notifications.read');

    Route::post('/notifications/mark-all-read', function () {
        Auth::user()->unreadNotifications->markAsRead();
        return response()->json(['status' => 'all_read']);
    })->name('notifications.markAllRead');
});

Route::middleware('auth')->group(function () {
    Route::post('/paystack/initialize', [PaystackController::class, 'initialize'])->name('paystack.initialize');
    Route::get('/paystack/callback', [PaystackController::class, 'callback'])->name('paystack.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('/flutterwave/initialize', [FlutterwaveController::class, 'initialize'])->name('flutterwave.initialize');
    Route::get('/flutterwave/callback', [FlutterwaveController::class, 'callback'])->name('flutterwave.callback');
});



// Route::post('/notifications/{id}/dismiss', function ($id) {
//     $notification = auth::user()->notifications()->findOrFail($id);
//     $notification->delete(); // permanently removes it
//     // $notification->markAsRead();
//     return response()->json(['success' => true]);
// });
// Route::post('/notifications/mark-as-read/{id}', function ($id) {
//     $notification = auth::user()->notifications()->findOrFail($id);
//     $notification->markAsRead();
//     return response()->json(['status' => 'read']);
// });

Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/privacy', 'pages.privacy')->name('privacy');


Route::get('/home', [HomeController::class, 'home'])->middleware(['auth', 'verified'])->name('home');
Route::get('/promotions/loadmore', [HomeController::class, 'loadMoreHome'])->name('promotions.loadmore');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware('auth')->group(function () {
    Route::get('/points', [HomeController::class, 'point'])->name('point');
    Route::get('/myprofile', [HomeController::class, 'profile'])->name('profile');
    Route::get('/ads', [HomeController::class, 'ads'])->name('ads');
});

Route::middleware('auth')->group(function () {
    Route::get('/ads/active', [AdsController::class, 'getactiveads']);
    Route::get('/ads/inactive', [AdsController::class, 'getinactiveads']);
});

require __DIR__ . '/auth.php';

Route::get('/captcha/refresh', function () {
    $type = request('type', 'math');
    return captcha_src($type);
})->name('captcha.refresh');

// Route for sending promotion data via email
Route::get('/promotion/{id}/email', [AdvertController::class, 'sendEmail'])->middleware('auth')->name('send.promotion.email');


Route::resource('/promotion', AdvertController::class)->middleware('auth');
Route::resource('/groupromotion', GroupAdvertController::class)->middleware('auth');

Route::post('/process-payment', [PaymentController::class, 'processPayment'])->name('process.payment')->name('processPayment');
Route::get('/download-app', function () {
    $user = auth::user();

    if ($user && $user->has_paid_for_app) {
        $apkPath = public_path('assets/apps/AutoSave Contact.zip');
        return response()->download($apkPath);
    }

    return abort(403, 'Unauthorized download attempt.');
})->name('download-app');

Route::middleware('auth')->group(function () {
    Route::post('/wallet/deposits', [PaymentController::class, 'store'])
        ->name('wallet.deposits');
    Route::post('/wallet/verify',   [PaymentController::class, 'verify'])
        ->name('wallet.verify');
});

Route::post('/webhooks/transactpay', [WebhookController::class, 'handle'])
    ->name('webhooks.transactpay');

Route::post('/pay', [PaymentController::class, 'redirectToGateway'])->name('pay');
Route::get('/payment/callback', [PaymentController::class, 'handleGatewayCallback'])->name('payment.callback');
Route::post('/paystack/webhook', [PaymentController::class, 'webhook']);

Route::middleware(['auth'])->group(function () {
    Route::post('/promotion/{promotion}/view', [PromotionInteractionController::class, 'view'])->name('promotion.view');
    Route::post('/promotion/{promotion}/like', [PromotionInteractionController::class, 'toggleLike'])->name('promotion.like');
    Route::post('/promotion/{promotion}/report', [PromotionInteractionController::class, 'report'])->name('promotion.report');
});



//  function index(Request $request)
// {
//     if ($request->has('paid')) {
//         $reference = $request->query('paid');
//         session()->flash('success', "Payment successful. Ref: {$reference}");
//     }

//     return view('home');
// }

// New route for adding contact and updating wallet
Route::post('/add-contact', [HomeController::class, 'addContact'])->name('add.contact');

Route::post('/join-group', [GroupAdvertController::class, 'joinGroup'])->name('join.group');
