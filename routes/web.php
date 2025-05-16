<?php

use App\Http\Controllers\AdsController;
use App\Http\Controllers\AdvertController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GroupAdvertController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\admincontroller;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
// use App\Models\User;
// use App\Notifications\CustomNotification;
// use Illuminate\Support\Facades\Notification;

// $user = User::find(60);

// if ($user) {
//     $user->notify(new CustomNotification(
//         'New Offer',
//         'You’ve received a 50% discount on your next order!'
//     ));
//     echo "Notification sent to User ID 60.";
// } else {
//     echo "User with ID 60 not found.";
// }


Route::get('/', function () {
    return view('index');
});

Route::get('/offline', function () {
    return view('offline');
    });
    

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


Route::post('/push-subscribe', [HomeController::class, 'storePushSubscription'])->name('pushsubscribe');

Route::post('/sendpush', [HomeController::class, 'sendPushNotification'])->name('sendpush');

Route::post('/notifications/{id}/dismiss', function ($id) {
    $notification = auth::user()->notifications()->findOrFail($id);
    $notification->delete(); // permanently removes it
    // $notification->markAsRead();
    return response()->json(['success' => true]);
});
Route::post('/notifications/mark-as-read/{id}', function ($id) {
    $notification = auth::user()->notifications()->findOrFail($id);
    $notification->markAsRead();
    return response()->json(['status' => 'read']);
});

Route::get('/terms', [HomeController::class, 'terms'])->middleware(['auth', 'verified'])->name('terms');

Route::get('/privacy', [HomeController::class, 'privacy'])->middleware(['auth', 'verified'])->name('privacy');

Route::get('/home', [HomeController::class, 'home'])->middleware(['auth', 'verified'])->name('home');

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

// Route for downloading promotion data
Route::get('/promotion/{id}/download', [AdvertController::class, 'download'])->middleware('auth')->name('promotion.download');

// Route for sending promotion data via email
Route::get('/promotion/{id}/email', [AdvertController::class, 'sendEmail'])->middleware('auth')->name('send.promotion.email');


Route::resource('/promotion', AdvertController::class)->middleware('auth');
Route::resource('/groupromotion', GroupAdvertController::class)->middleware('auth');
Route::post('/process-payment', [PaymentController::class, 'processPayment'])->name('process.payment')->name('processPayment');
Route::get('/download-app', function () {
    $user = auth::user();
    
Route::post('transactpay-webhook', [PaymentController::class, 'transactpayWebhook'])->name('transactpay.webhook');

    if ($user && $user->has_paid_for_app) {
        $apkPath = public_path('assets/apps/AutoSave Contact.zip');
        return response()->download($apkPath);
    }

    return abort(403, 'Unauthorized download attempt.');
})->name('download-app');

Route::get('callback', [PaymentController::class, 'callback'])->name('callback')->middleware('auth');
Route::get('transactpay-callback', [PaymentController::class, 'transactpayCallback'])->name('transactpay.callback')->middleware('auth');
Route::post('/save-payment', [PaymentController::class, 'savePayment'])->name('save.payment')->middleware('auth');

// New route for adding contact and updating wallet
Route::post('/add-contact', [HomeController::class, 'addContact'])->name('add.contact');

Route::post('/join-group', [GroupAdvertController::class, 'joinGroup'])->name('join.group');