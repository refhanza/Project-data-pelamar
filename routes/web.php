<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AdminController; // NEW: Added AdminController
use App\Models\Applicant;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// Home redirect based on role
Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profile routes (default Laravel Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // UPDATED: Use AdminController for dashboard with comprehensive stats
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // NEW: Additional admin dashboard features
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    Route::get('/export', [AdminController::class, 'export'])->name('export');
    Route::get('/system-health', [AdminController::class, 'systemHealth'])->name('system.health');
    
    // Job management
    Route::resource('jobs', JobController::class);
    
    // Application management (admin view)
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.updateStatus');
    
    // Admin can view applicant CVs and biodata
    Route::get('/applicant/{applicant}/cv/preview', function(Applicant $applicant) {
        if (!$applicant->cv_path) {
            abort(404, 'CV tidak ditemukan.');
        }

        $filePath = storage_path('app/public/' . $applicant->cv_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'File CV tidak ditemukan.');
        }

        return response()->file($filePath);
    })->name('applicant.cv.preview');
    
    Route::get('/applicant/{applicant}/biodata', function(Applicant $applicant) {
        $applicant->load('user');
        
        $summary = [
            'basic_info' => [
                'name' => $applicant->user->name,
                'email' => $applicant->user->email,
                'phone' => $applicant->phone,
                'address' => $applicant->address,
            ],
            'personal_info' => [
                'date_of_birth' => $applicant->date_of_birth?->format('d M Y'),
                'age' => $applicant->age,
                'gender' => $applicant->gender_label,
                'nationality' => $applicant->nationality,
                'marital_status' => $applicant->marital_status_label,
                'religion' => $applicant->religion,
            ],
            'professional_info' => [
                'education' => $applicant->education,
                'skills' => $applicant->skills,
                'summary' => $applicant->summary,
                'linkedin_url' => $applicant->linkedin_url,
                'portfolio_url' => $applicant->portfolio_url,
            ],
            'emergency_contact' => $applicant->emergency_contact,
            'files' => [
                'has_photo' => !empty($applicant->photo_path),
                'has_cv' => !empty($applicant->cv_path),
                'photo_url' => $applicant->photo_url,
                'cv_filename' => $applicant->cv_filename,
            ],
            'completion' => $applicant->profile_completion
        ];

        return response()->json($summary);
    })->name('applicant.biodata');
});

// Applicant routes
Route::middleware(['auth', 'role:applicant'])->prefix('applicant')->name('applicant.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [ApplicantController::class, 'dashboard'])->name('dashboard');
    
    // Profile management
    Route::get('/profile', [ApplicantController::class, 'profile'])->name('profile');
    Route::get('/my-profile', [ApplicantController::class, 'viewMyProfile'])->name('my-profile');
    Route::post('/profile', [ApplicantController::class, 'updateProfile'])->name('profile.update');
    
    // Experience management
    Route::post('/experience', [ApplicantController::class, 'storeExperience'])->name('experience.store');
    Route::delete('/experience/{experience}', [ApplicantController::class, 'destroyExperience'])->name('experience.destroy');
    
    // Job browsing and application
    Route::get('/jobs', [ApplicantController::class, 'jobs'])->name('jobs');
    Route::post('/jobs/{job}/apply', [ApplicantController::class, 'apply'])->name('jobs.apply');
    Route::get('/recommendations', [ApplicantController::class, 'recommendations'])->name('recommendations');
    
    // Application management
    Route::get('/applications', [ApplicantController::class, 'applications'])->name('applications');
    Route::get('/applications/{application}', [ApplicantController::class, 'showApplication'])->name('applications.show');
    
    // CV management
    Route::get('/cv/download', [ApplicantController::class, 'downloadCv'])->name('cv.download');
    Route::get('/cv/preview', [ApplicantController::class, 'previewCv'])->name('cv.preview');
    
    // File management
    Route::delete('/file/delete', [ApplicantController::class, 'deleteFile'])->name('file.delete');
    
    // Biodata API
    Route::get('/biodata/summary', [ApplicantController::class, 'getBiodataSummary'])->name('biodata.summary');
});

require __DIR__.'/auth.php';