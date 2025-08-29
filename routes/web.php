<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Ensure the password reset link (from email) routes to the reset form
// This explicit route guarantees GET requests with the token show the form
Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
// Temporary password setup routes (when using temp-password flow)
Route::middleware(['auth','ensure.password.setup'])->group(function () {
    Route::get('password/setup', [App\Http\Controllers\Auth\TemporaryPasswordController::class, 'showSetupForm'])->name('password.setup');
    Route::post('password/setup', [App\Http\Controllers\Auth\TemporaryPasswordController::class, 'setup'])->name('password.setup.post');
});

// Allow accidental GET requests to /password/email to redirect to the password reset request form
Route::get('/password/email', function () {
    return redirect()->route('password.request');
});

// Explicit user login view route (keeps default Auth behavior)
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');

// Admin login routes
Route::get('/admin/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'login'])->name('admin.login.submit');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'check.role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    // admin register (Create Admin link on dashboard)
    Route::get('/register', [App\Http\Controllers\Admin\UserManagementController::class, 'create'])->name('register');
    Route::post('/register', [App\Http\Controllers\Admin\UserManagementController::class, 'store'])->name('register.store');
    // add other admin routes here
    Route::get('/users', [App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/stats', [App\Http\Controllers\Admin\UserManagementController::class, 'stats'])->name('users.stats');
    Route::get('/users/create', [App\Http\Controllers\Admin\UserManagementController::class, 'create'])->name('users.create');
    Route::post('/users', [App\Http\Controllers\Admin\UserManagementController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [App\Http\Controllers\Admin\UserManagementController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [App\Http\Controllers\Admin\UserManagementController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [App\Http\Controllers\Admin\UserManagementController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{id}/restore', [App\Http\Controllers\Admin\UserManagementController::class, 'restore'])->name('users.restore');
});

Route::middleware(['auth', 'check.role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');
    // add other user routes here
});

// User profile and settings
Route::middleware(['auth'])->group(function(){
    Route::get('/profile', [App\Http\Controllers\UserProfileController::class, 'show'])->name('profile.show');
    Route::get('/account', [App\Http\Controllers\UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/account', [App\Http\Controllers\UserProfileController::class, 'update'])->name('profile.update');

    // API endpoints for dashboard counts
    Route::get('/api/user/counts', [App\Http\Controllers\UserProfileController::class, 'counts'])->name('api.user.counts');
});

Route::middleware(['auth', 'check.role:admin,user'])->get('/shared-page', function () {
    return "Both Admin and User can see this";
})->name('shared.page');


// Local-only quick mail test route. Does not change .env; uses current MAIL_* settings.
Route::get('/mail-test', function () {
    if (!app()->environment('local')) {
        abort(404);
    }

    $to = request()->query('to', config('mail.from.address'));
    $subject = 'Laravel SMTP test';
    $body = "This is a test email sent at " . now()->toDateTimeString();

    \Mail::raw($body, function ($m) use ($to, $subject) {
        $m->to($to)->subject($subject);
    });

    return response()->json(['status' => 'sent', 'to' => $to]);
});


