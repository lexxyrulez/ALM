<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Student\DashboardController;

// ========================================
// 1. Welcome Page
// ========================================
Route::get('/', function () {
    return view('welcome');
});

// ========================================
// 2. Authentication Routes
// ========================================
Auth::routes();

// ========================================
// 3. Admin Registration (Direct /admin)
// ========================================
Route::get('/admin', function () {
    return view('auth.admin-register');
})->name('admin.register.form');

Route::post('/admin', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'name'                  => 'required|string|max:255',
        'email'                  => 'required|email|unique:users,email',
        'password'               => 'required|min:6|confirmed',
        'password_confirmation' => 'required',
    ]);

    \App\Models\User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => bcrypt($request->password),
        'role'     => 'admin',
    ]);

    return redirect('/login')->with('success', 'Admin account created! Please login.');
})->name('admin.register');

// ========================================
// 4. After Login → Redirect Based on Role
// ========================================
Route::get('/home', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('student.dashboard');
})->name('home');

// ========================================
// 5. STUDENT ROUTES (with fixed sidebar layout)
// ========================================
Route::middleware('auth')->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard',  [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/videos',     [DashboardController::class, 'videos'])->name('videos');
    Route::get('/materials',  [DashboardController::class, 'materials'])->name('materials');
});

// ========================================
// 6. ADMIN PANEL (protected by admin middleware)
// ========================================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');
        Route::resource('videos', VideoController::class);
        Route::resource('materials', MaterialController::class);
    });