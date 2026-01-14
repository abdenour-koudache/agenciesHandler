<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\PublicAgencyController;

/*
|--------------------------------------------------------------------------
| PAGE VISITEUR (Home Page)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('visites');   // <-- nouvelle page visiteur
})->name('home');

/*
|--------------------------------------------------------------------------
| PAGE WELCOME APRES LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/welcome', function () {
    return view('welcome-user'); // <-- page welcome personnalisée
})->middleware(['auth', 'verified'])->name('welcome');

/*
|--------------------------------------------------------------------------
| DASHBOARD BREEZE (optionnel)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Agency Routes
Route::get('/agencies/create', [AgencyController::class, 'create'])->name('agencies.create');
Route::post('/agencies', [AgencyController::class, 'store'])->name('agencies.store');
Route::get('/agencies', [AgencyController::class, 'index'])->name('agencies.index');
Route::get('/agencies/{id}/edit', [AgencyController::class, 'edit'])->name('agencies.edit');
Route::put('/agencies/{id}', [AgencyController::class, 'update'])->name('agencies.update');
Route::get('/agencies/{id}/employees', [AgencyController::class, 'employees'])->name('agencies.employees');
Route::delete('/agencies/{id}', [AgencyController::class, 'destroy'])->name('agencies.destroy');
// Public Agency Route (QR Code Access)
Route::get('/agency/{token}', [PublicAgencyController::class, 'show'])->name('public.agency');
Route::get('/agencies/{id}/qrcode', [AgencyController::class, 'generateQrCode'])->name('agencies.qrcode');
Route::get('/agencies/{id}/qrcode/download', [AgencyController::class, 'downloadQrCode'])->name('agencies.qrcode.download');

// Employee Routes
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('/employees/{id}', [EmployeeController::class, 'update'])->name('employees.update');
Route::get('/employees/{id}/feedback', [EmployeeController::class, 'showFeedbackForm'])->name('employees.feedback');
Route::post('/employees/{id}/feedback', [EmployeeController::class, 'storeFeedback'])->name('employees.feedback.store');
Route::get('/employees/{id}/feedbacks', [EmployeeController::class, 'feedbacks'])->name('employees.feedbacks'); // Add this line

// Recommendation Routes
Route::get('/recommendations', [RecommendationController::class, 'index'])->name('recommendations.index');
Route::get('/recommendations/create', [RecommendationController::class, 'create'])->name('recommendations.create');
Route::post('/recommendations', [RecommendationController::class, 'store'])->name('recommendations.store');
Route::get('/recommendations/{id}', [RecommendationController::class, 'show'])->name('recommendations.show');

// AJAX Route for getting employees by agency (must be before other agency routes)
Route::get('/api/agencies/{agencyId}/employees', [RecommendationController::class, 'getEmployees'])->name('api.agencies.employees');

require __DIR__.'/auth.php';
