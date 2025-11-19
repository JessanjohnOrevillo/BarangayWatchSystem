<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ForgotPasswordSimpleController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\IncidentCommentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\OfficialsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ---------- Public welcome page ----------
Route::get('/', fn() => view('welcome'));

// ---------- Public Emergency Pages ----------
Route::get('/hospital', fn() => view('emergency.hospital'))->name('hospital.info');
Route::get('/police', fn() => view('emergency.police'))->name('police.info');

// ---------- Authentication ----------
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// ---------- Simple Forgot Password ----------
Route::get('/forgot-password', [ForgotPasswordSimpleController::class, 'create'])->name('password.simple.request');
Route::post('/forgot-password', [ForgotPasswordSimpleController::class, 'store'])->name('password.simple.store');

// ---------- Role Redirect ----------
Route::get('/redirect-by-role', function () {
    $user = auth()->user();
    if (!$user) return redirect()->route('login');

    return in_array($user->role, ['admin', 'staff'])
        ? redirect()->route('dashboard')
        : redirect()->route('user.dashboard');
})->middleware('auth')->name('redirect.by.role');

// ---------- Protected Routes ----------
Route::middleware(['auth'])->group(function () {

    // ---------- User Dashboard ----------
    Route::get('/user-dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');

    // ---------- Officials ----------
    Route::get('/officials', [OfficialsController::class, 'index'])->name('officials.index');
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/officials/edit', [OfficialsController::class, 'edit'])->name('officials.edit');
        Route::post('/officials/update', [OfficialsController::class, 'update'])->name('officials.update');
    });

    // ---------- Incidents ----------
    Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents.index'); // List of incidents
    Route::get('/incidents/create', [IncidentController::class, 'create'])->name('incidents.create'); // Report form
    Route::post('/incidents', [IncidentController::class, 'store'])->name('incidents.store'); // Store new report
    Route::get('/incidents/{incident}', [IncidentController::class, 'show'])->name('incidents.show'); // View report details
    Route::get('/incidents/{incident}/edit', [IncidentController::class, 'edit'])->name('incidents.edit');
    Route::put('/incidents/{incident}', [IncidentController::class, 'update'])->name('incidents.update');
    Route::delete('/incidents/{incident}', [IncidentController::class, 'destroy'])->name('incidents.destroy');

    // ---------- Comments ----------
    Route::post('incidents/{incident}/comments', [IncidentCommentController::class, 'store'])->name('incidents.comments.store');
    Route::delete('incidents/{incident}/comments/{comment}', [IncidentCommentController::class, 'destroy'])->name('incidents.comments.destroy');

    // ---------- Announcements ----------
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');

    // 👇 Add numeric constraint so "create" won't match the show route
    Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])
        ->whereNumber('announcement')
        ->name('announcements.show');

    // ---------- Resident Profile ----------
    Route::get('/residents/create-details', [ResidentController::class, 'createDetails'])->name('residents.createDetails');
    Route::post('/residents/store-details', [ResidentController::class, 'storeDetails'])->name('residents.storeDetails');

    // ---------- Admin/Staff Section ----------
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('residents', ResidentController::class)->except(['create', 'store']);
        Route::post('/residents/{resident}/promote', [ResidentController::class, 'promote'])->name('residents.promote');

        Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');

        // 👇 Also constrain these dynamic routes
        Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])
            ->whereNumber('announcement')
            ->name('announcements.edit');

        Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])
            ->whereNumber('announcement')
            ->name('announcements.update');

        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])
            ->whereNumber('announcement')
            ->name('announcements.destroy');
    });
});
