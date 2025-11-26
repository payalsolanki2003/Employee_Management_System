<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Middleware\IsAdmin;

Route::get('/', function () {
    return view('auth.welcome');
});

Route::get('admin', function () {
    return redirect()->route('admin.login');
});

// Admin auth
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// ---------------------------
// Admin Protected Routes
// ---------------------------
Route::middleware([IsAdmin::class])->group(function () {

    // Admin employee list
    Route::get('/admin/employees', [UserController::class, 'employeeList'])->name('admin.employees');

    // Future admin-protected routes...
});

// Employee form
Route::get('emp', function () {
    return view('auth.emp');
});

// Register routes
Route::get('/register', [UserController::class, 'create'])->name('register.form');
Route::post('/register', [UserController::class, 'store'])->name('register.store');

// Profile
Route::get('/profile/{id}', [UserController::class, 'showProfile'])->name('user.profile');
Route::post('/profile/{id}/update', [UserController::class, 'updateProfile'])->name('user.update');
Route::post('/profile/{id}/update-picture', [UserController::class, 'updatePicture'])->name('user.updatePicture');

// Qualifications
Route::post('/profile/{id}/qualification', [UserController::class, 'addQualification'])->name('user.addQualification');
Route::delete('/profile/{id}/qualification/{qid}', [UserController::class, 'deleteQualification'])->name('user.deleteQualification');

// Experience
Route::post('/profile/{id}/experience', [UserController::class, 'addExperience'])->name('user.addExperience');
Route::delete('/profile/{id}/experience/{eid}', [UserController::class, 'deleteExperience'])->name('user.deleteExperience');

// Debug
Route::get('/debug/user/{id}', function ($id) {
    $user = \App\Models\User::findOrFail($id);
    $qualifications = \App\Models\Qualification::where('user_id', $id)->get();
    $experiences = \App\Models\Experience::where('user_id', $id)->get();
    $current = \App\Models\CurrentAddress::where('user_id', $id)->first();
    $permanent = \App\Models\PermanentAddress::where('user_id', $id)->first();

    return response()->json([
        'user' => $user,
        'qualifications' => $qualifications,
        'experiences' => $experiences,
        'current' => $current,
        'permanent' => $permanent,
    ]);
});
