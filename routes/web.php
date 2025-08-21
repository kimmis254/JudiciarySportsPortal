<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes for the welcome page and authentication
Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Routes for all authenticated users
// All routes in this group require the 'auth' middleware
Route::middleware(['auth'])->group(function () {
    // User dashboard and profile routes
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');


    // Historical archive for all users (view/download only)
    Route::get('/archive', function () {
        return view('archive.index');
    })->name('archive.index');

    Route::get('/event-hub', function () {
        return view('event-hub.index');
    })->name('event.hub');
    Route::get('/registration/options', function () {
        return view('registration.options');
    })->name('registration.options');
    // New registration form routes
    Route::get('/registration/individual', function () {
        return view('registration.individual');
    })->name('registration.individual');

    Route::get('/registration/team', function () {
        return view('registration.team');
    })->name('registration.team');

    Route::get('/registration/non-participant', function () {
        return view('registration.non-participant');
    })->name('registration.non-participant');
    // Dispute Registration Form route
    Route::get('/disputes', function () {
        return view('forms.dispute');
    })->name('forms.disputes');
    // Accommodation Form route
    Route::get('/accommodation-form', function () {
        return view('forms.accommodation');
    })->name('forms.accommodation');
    Route::get('/feedback-form', function () {
        return view('forms.feedback');
    })->name('forms.feedback');

});

// Routes for admin users only
// All routes in this group require both 'auth' and 'is_admin' middleware
Route::middleware(['auth', IsAdmin::class])->group(function () {
    // Admin dashboard and reporting module
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    // Admin management view for the historical archive (add/remove)
    Route::get('/admin/archive/manage', function () {
        return view('admin.archive.manage');
    })->name('admin.archive.manage');

    Route::get('/admin/event-hub', function () {
        return view('admin.event-hub.manage');
    })->name('admin.event.hub');
    Route::get('/admin/notifications/manage', function () {
        return view('admin.notifications.manage');
    })->name('admin.notifications.manage');
    Route::get('/registration/options', function () {
        return view('registration.options');
    })->name('registration.options');
    // New registration form routes
    Route::get('/registration/individual', function () {
        return view('registration.individual');
    })->name('registration.individual');

    Route::get('/registration/team', function () {
        return view('registration.team');
    })->name('registration.team');

    Route::get('/registration/non-participant', function () {
        return view('registration.non-participant');
    })->name('registration.non-participant');
    // Dispute Registration Form route
    Route::get('/disputes', function () {
        return view('forms.dispute');
    })->name('forms.disputes');
    // Accommodation Form route
    Route::get('/accommodation-form', function () {
        return view('forms.accommodation');
    })->name('forms.accommodation');

    Route::get('/feedback-form', function () {
        return view('forms.feedback');
    })->name('forms.feedback');
});
