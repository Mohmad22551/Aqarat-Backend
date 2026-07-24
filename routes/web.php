<?php

use App\Models\Property;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyImageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PropertyController; // تأكد من استدعاء الكنترولر هنا

Route::get('/', function () {
     $latestProperties = Property::with('images')->latest()->take(6)->get();
   return view('welcome', compact('latestProperties'));
});
Route::get('/reports/sales', [PropertyController::class, 'salesReport'])->name('reports.sales');
Route::get('/reports/rentals', [PropertyController::class, 'rentalsReport'])->name('reports.rentals');
Route::get('/properties/report', [PropertyController::class, 'generateReport'])->name('properties.report');
Route::get('/search', [PropertyController::class, 'search'])->name('properties.search');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index'); // السماح للكل برؤية القائمة


Route::middleware(['auth'])->group(function () {
    
    Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
// غيرنا الرابط إلى /add-new-property ليصبح فريداً ومستحيلاً أن يتعارض مع {property}
Route::get('/add-new-property', [PropertyController::class, 'create'])->name('properties.create');
   
    Route::resource('properties', PropertyController::class)->except(['index', 'show']);

 
    Route::delete('/properties/{property}/images/{image}', [PropertyImageController::class, 'destroy'])->name('properties.images.destroy');
    Route::post('/properties/images/{image}/set-main', [PropertyImageController::class, 'setMain'])->name('properties.images.setMain');
    
   Route::get('/dashboard', function () {
    $properties = Property::latest()->take(5)->get();
    $totalProperties = Property::count();
    
    return view('dashboard', compact('properties', 'totalProperties'));
})->name('dashboard');

    Route::view('/two-factor', 'profile.two-factor')->name('two-factor.page');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register');

require __DIR__.'/dashboard.php';
// require __DIR__.'/auth.php';