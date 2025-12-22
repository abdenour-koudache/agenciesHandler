<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\EmployeeController;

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
Route::get('/agencies', [AgencyController::class, 'index'])->name('agencies.index');
Route::get('/agencies/{id}/edit', [AgencyController::class, 'edit'])->name('agencies.edit');
Route::put('/agencies/{id}', [AgencyController::class, 'update'])->name('agencies.update');
Route::get('/agencies/{id}/employees', [AgencyController::class, 'employees'])->name('agencies.employees'); // Add this line


// Employee Routes
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('/employees/{id}', [EmployeeController::class, 'update'])->name('employees.update');

require __DIR__.'/auth.php';
