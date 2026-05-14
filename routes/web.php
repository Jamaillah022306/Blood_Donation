<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BloodController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $total     =\App\Models\BloodDonation::sum('bags');
    $available =\App\Models\BloodDonation::where('status', 'available')->sum('bags');
    $used      =\App\Models\BloodDonation::where('status', 'used')->sum('bags');
    $expired   =\App\Models\BloodDonation::where('status', 'expired')->sum('bags');
    $donations =\App\Models\BloodDonation::latest()->get();
    return view('dashboard', compact('total', 'available', 'used', 'expired', 'donations'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::resource('blood', BloodController::class);
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');
    Route::get('/report/pdf', [ReportController::class, 'exportPdf'])->name('report.pdf');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
