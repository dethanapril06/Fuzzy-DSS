<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LinguisticScaleController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\AlternativeController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\CalculationController;

Route::get('/', function () {
    return view('welcome');
});

// =================== = AUTH ROUTES ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/profile', [AuthController::class, 'me'])->middleware('auth')->name('profile');
Route::put('/profile/update', [AuthController::class, 'updateProfile'])->middleware('auth')->name('profile.update');
Route::put('/profile/change-password', [AuthController::class, 'changePassword'])->middleware('auth')->name('profile.change-password');
Route::post('/register', [AuthController::class, 'register'])->middleware(['auth', 'admin'])->name('register');

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth', 'active', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', function () {
        $alternativeCount = \App\Models\Alternative::count();
        $criteriaCount = \App\Models\Criteria::count();
        $assessmentCount = \App\Models\Assessment::count();
        $resultCount = \App\Models\Result::count();
        $recentResults = \App\Models\Result::with('details')->latest('created_at')->take(5)->get();
        
        return view('admin.dashboard', compact('alternativeCount', 'criteriaCount', 'assessmentCount', 'resultCount', 'recentResults'));
    })->name('dashboard');

    Route::resource('linguistic-scales', LinguisticScaleController::class);
    Route::get('linguistic-scales-export-excel', [LinguisticScaleController::class, 'exportExcel'])->name('linguistic-scales.export-excel');
    Route::get('linguistic-scales-export-pdf', [LinguisticScaleController::class, 'exportPdf'])->name('linguistic-scales.export-pdf');
    
    Route::resource('criteria', CriteriaController::class);
    Route::get('criteria-export-excel', [CriteriaController::class, 'exportExcel'])->name('criteria.export-excel');
    Route::get('criteria-export-pdf', [CriteriaController::class, 'exportPdf'])->name('criteria.export-pdf');
    
    Route::resource('alternatives', AlternativeController::class);
    Route::get('alternatives-export-excel', [AlternativeController::class, 'exportExcel'])->name('alternatives.export-excel');
    Route::get('alternatives-export-pdf', [AlternativeController::class, 'exportPdf'])->name('alternatives.export-pdf');
    Route::get('assessments', [AssessmentController::class, 'index'])->name('assessments.index');
    Route::post('assessments/update-matrix', [AssessmentController::class, 'updateMatrix'])->name('assessments.updateMatrix');

    Route::get('/calculations', [CalculationController::class, 'index'])->name('calculations.index');
    Route::post('/calculations/calculate', [CalculationController::class, 'calculate'])->name('calculations.calculate');
    Route::get('/calculations/results', [CalculationController::class, 'results'])->name('calculations.results');
    Route::get('/calculations/{id}', [CalculationController::class, 'show'])->name('calculations.show');
    Route::delete('/calculations/{id}', [CalculationController::class, 'destroy'])->name('calculations.destroy');
    Route::get('/calculations/{id}/export', [CalculationController::class, 'export'])->name('calculations.export');
    Route::get('/calculations/{id}/export-excel', [CalculationController::class, 'exportExcel'])->name('calculations.export-excel');
    Route::get('/calculations/{id}/export-pdf', [CalculationController::class, 'exportPdf'])->name('calculations.export-pdf');
});

// ==================== KEPALA DESA ROUTES ====================
Route::middleware(['auth', 'active', 'kepala_desa'])->prefix('kepala-desa')->name('kepala_desa.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\KepalaDesa\DashboardController::class, 'index'])->name('dashboard');
    
    // Criteria (Read-Only)
    Route::get('/criteria', [\App\Http\Controllers\KepalaDesa\CriteriaController::class, 'index'])->name('criteria.index');
    Route::get('/criteria/{id}', [\App\Http\Controllers\KepalaDesa\CriteriaController::class, 'show'])->name('criteria.show');
    Route::get('/criteria-export-excel', [CriteriaController::class, 'exportExcel'])->name('criteria.export-excel');
    Route::get('/criteria-export-pdf', [CriteriaController::class, 'exportPdf'])->name('criteria.export-pdf');
    
    // Alternatives (Read-Only)
    Route::get('/alternatives', [\App\Http\Controllers\KepalaDesa\AlternativeController::class, 'index'])->name('alternatives.index');
    Route::get('/alternatives/{id}', [\App\Http\Controllers\KepalaDesa\AlternativeController::class, 'show'])->name('alternatives.show');
    Route::get('/alternatives-export-excel', [AlternativeController::class, 'exportExcel'])->name('alternatives.export-excel');
    Route::get('/alternatives-export-pdf', [AlternativeController::class, 'exportPdf'])->name('alternatives.export-pdf');
    
    // Linguistic Scales (Read-Only)
    Route::get('/linguistic-scales', [\App\Http\Controllers\KepalaDesa\LinguisticScaleController::class, 'index'])->name('linguistic-scales.index');
    Route::get('/linguistic-scales/{id}', [\App\Http\Controllers\KepalaDesa\LinguisticScaleController::class, 'show'])->name('linguistic-scales.show');
    Route::get('/linguistic-scales-export-excel', [LinguisticScaleController::class, 'exportExcel'])->name('linguistic-scales.export-excel');
    Route::get('/linguistic-scales-export-pdf', [LinguisticScaleController::class, 'exportPdf'])->name('linguistic-scales.export-pdf');
    
    // Assessments (Read-Only)
    Route::get('/assessments', [\App\Http\Controllers\KepalaDesa\AssessmentController::class, 'index'])->name('assessments.index');
    
    // Calculations (Read-Only with Export)
    Route::get('/calculations', [\App\Http\Controllers\KepalaDesa\CalculationController::class, 'index'])->name('calculations.index');
    Route::get('/calculations/{id}', [\App\Http\Controllers\KepalaDesa\CalculationController::class, 'show'])->name('calculations.show');
    
    // Reuse admin export functionality for calculations
    Route::get('/calculations/{id}/export-excel', [CalculationController::class, 'exportExcel'])->name('calculations.export-excel');
    Route::get('/calculations/{id}/export-pdf', [CalculationController::class, 'exportPdf'])->name('calculations.export-pdf');
});

// ==================== CALCULATION ROUTES ====================
Route::middleware(['auth', 'active'])->group(function () {
    
});

