<?php

use App\Http\Controllers\Admin\ProjectController;
use Illuminate\Support\Facades\Route;
use App\Models\Certification;
use App\Models\Project;
use App\Models\Experience;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\CertificationController;
use App\Http\Controllers\Admin\ContactMessageController;

// Public portfolio
Route::get('/', function () {
    $projects = Project::where('is_visible', true)
        ->orderBy('sort_order')
        ->get();

    $experiences = Experience::where('is_visible', true)
        ->orderBy('sort_order')
        ->orderByDesc('created_at')
        ->get();

    $certifications = Certification::where('is_visible', true)
        ->orderBy('sort_order')
        ->orderByDesc('issue_date')
        ->get();

    return view('pages.home', compact(
        'projects',
        'experiences',
        'certifications'
    ));
})->name('home');
// Contact form
Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

// Admin authentication — guests only
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
        ->name('admin.login');

    Route::post('/admin/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('admin.login.submit');
});

// Protected admin pages — authenticated users only
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::resource('projects', ProjectController::class);
    // Experience management
    Route::resource('experiences', ExperienceController::class);

    // Certification management
    Route::resource('certifications', CertificationController::class);

    // Contact messages
    Route::get('/messages', [ContactMessageController::class, 'index'])
        ->name('messages.index');

    Route::get('/messages/{message}', [ContactMessageController::class, 'show'])
        ->name('messages.show');

    Route::patch('/messages/{message}/toggle-read', [ContactMessageController::class, 'toggleRead'])
        ->name('messages.toggleRead');

    Route::delete('/messages/{message}', [ContactMessageController::class, 'destroy'])
        ->name('messages.destroy');

    // Logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('logout');
});
