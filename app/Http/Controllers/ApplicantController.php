<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use App\Models\Experience;
use App\Models\Applicant;
use App\Http\Requests\StoreApplicantRequest;
use App\Http\Requests\StoreExperienceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ApplicantController extends Controller
{
    /**
     * Show jobs listing for applicants
     */
    public function jobs(Request $request)
    {
        $query = Job::where('status', 'active');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // Filter by job type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by experience level
        if ($request->filled('experience')) {
            $experienceFilter = $request->experience;
            switch ($experienceFilter) {
                case 'entry':
                    $query->where('min_experience', '<=', 1);
                    break;
                case 'mid':
                    $query->whereBetween('min_experience', [2, 5]);
                    break;
                case 'senior':
                    $query->where('min_experience', '>=', 6);
                    break;
            }
        }

        // Load user's applications to show applied status
        $jobs = $query->with(['applications' => function($q) {
            $q->where('user_id', Auth::id());
        }])->latest()->paginate(12);

        // Get filter options
        $departments = Job::where('status', 'active')->distinct()->pluck('department')->filter();
        $locations = Job::where('status', 'active')->distinct()->pluck('location')->filter();

        return view('applicant.jobs', compact('jobs', 'departments', 'locations'));
    }

    /**
     * Apply for a job
     */
    public function apply(Request $request, Job $job)
    {
        try {
            DB::beginTransaction();

            $user = Auth::user();

            // Check if job is still active
            if ($job->status !== 'active') {
                return redirect()->back()
                    ->with('error', 'Maaf, lowongan ini sudah tidak aktif.');
            }

            // Check if already applied
            $existingApplication = Application::where('user_id', $user->id)
                                             ->where('job_id', $job->id)
                                             ->first();

            if ($existingApplication) {
                return redirect()->back()
                    ->with('error', 'Anda sudah melamar untuk posisi ini!');
            }

            // Check if user has applicant profile, create if not exists
            if (!$user->applicant) {
                $this->createDefaultApplicantProfile($user);
            }

            // Validate request
            $validatedData = $request->validate([
                'cover_letter' => 'required|string|min:50|max:2000'
            ], [
                'cover_letter.required' => 'Cover letter wajib diisi.',
                'cover_letter.min' => 'Cover letter minimal 50 karakter.',
                'cover_letter.max' => 'Cover letter maksimal 2000 karakter.'
            ]);

            // Create application
            $application = Application::create([
                'user_id' => $user->id,
                'job_id' => $job->id,
                'cover_letter' => $validatedData['cover_letter'],
                'status' => 'pending',
                'applied_at' => now()
            ]);

            DB::commit();

            return redirect()->back()
                ->with('success', 'Lamaran berhasil dikirim! Kami akan meninjau aplikasi Anda dan memberikan update segera.');

        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengirim lamaran. Silakan coba lagi.');
        }
    }

    /**
     * Show applicant's applications
     */
    public function applications(Request $request)
    {
        $query = Auth::user()->applications()->with(['job']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by job title
        if ($request->filled('search')) {
            $query->whereHas('job', function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%');
            });
        }

        // Sort options
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('applied_at', 'asc');
                break;
            case 'score_high':
                $query->orderBy('experience_score', 'desc');
                break;
            case 'score_low':
                $query->orderBy('experience_score', 'asc');
                break;
            default: // newest
                $query->orderBy('applied_at', 'desc');
                break;
        }

        $applications = $query->paginate(10);

        return view('applicant.applications', compact('applications'));
    }

    /**
     * Show applicant profile form
     */
    public function profile()
    {
        $user = Auth::user();
        
        // Ensure applicant profile exists
        if (!$user->applicant) {
            $this->createDefaultApplicantProfile($user);
        }

        $applicant = $user->applicant;
        $experiences = $user->experiences()->orderBy('start_date', 'desc')->get();

        return view('applicant.profile', compact('user', 'applicant', 'experiences'));
    }

    /**
     * View my profile in read-only format
     */
    public function viewMyProfile()
    {
        $user = Auth::user();
        
        // Ensure applicant profile exists
        if (!$user->applicant) {
            return redirect()->route('applicant.profile')
                ->with('info', 'Lengkapi profil Anda terlebih dahulu.');
        }

        $applicant = $user->applicant;
        $experiences = $user->experiences()->orderBy('start_date', 'desc')->get();
        
        // Calculate profile stats
        $stats = [
            'total_experience' => $experiences->sum('years'),
            'total_applications' => $user->applications()->count(),
            'profile_completion' => $applicant->profile_completion,
            'latest_experience' => $experiences->first(),
            'total_skills' => !empty($applicant->skills) ? count(explode(',', $applicant->skills)) : 0,
        ];

        return view('applicant.my-profile', compact('user', 'applicant', 'experiences', 'stats'));
    }

    /**
     * Update applicant profile with enhanced biodata
     */
    public function updateProfile(StoreApplicantRequest $request)
    {
        try {
            DB::beginTransaction();
            
            $user = Auth::user();
            
            // Ensure applicant profile exists
            if (!$user->applicant) {
                $this->createDefaultApplicantProfile($user);
            }

            $data = $request->validated();
            
            // Handle photo upload
            if ($request->hasFile('photo')) {
                // Delete old photo if exists
                if ($user->applicant->photo_path) {
                    Storage::disk('public')->delete($user->applicant->photo_path);
                }
                
                $photoPath = $request->file('photo')->store('applicants/photos', 'public');
                $data['photo_path'] = $photoPath;
            }

            // Handle CV upload
            if ($request->hasFile('cv')) {
                // Delete old CV if exists
                if ($user->applicant->cv_path) {
                    Storage::disk('public')->delete($user->applicant->cv_path);
                }
                
                $cvPath = $request->file('cv')->store('applicants/cvs', 'public');
                $data['cv_path'] = $cvPath;
            }

            // Remove file inputs from data if not present
            unset($data['photo'], $data['cv']);

            $user->applicant->update($data);

            DB::commit();

            // Redirect to view profile page instead of back
            return redirect()->route('applicant.my-profile')
                ->with('success', 'Profil berhasil diperbarui! Lihat profil lengkap Anda di bawah.');

        } catch (\Exception $e) {
            DB::rollback();
            
            \Log::error('Profile update error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'request_data' => $request->all(),
                'stack_trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui profil. Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Store new work experience
     */
    public function storeExperience(StoreExperienceRequest $request)
    {
        try {
            $data = $request->validated();
            $data['user_id'] = Auth::id();

            // Calculate years of experience
            $startDate = Carbon::parse($data['start_date']);
            $endDate = $data['end_date'] ? Carbon::parse($data['end_date']) : Carbon::now();
            
            // Calculate difference in years with decimal precision
            $diffInMonths = $startDate->diffInMonths($endDate);
            $data['years'] = round($diffInMonths / 12, 1);

            // Validate dates
            if ($data['end_date'] && $startDate->gte($endDate)) {
                return redirect()->back()
                    ->with('error', 'Tanggal selesai harus setelah tanggal mulai.');
            }

            Experience::create($data);

            return redirect()->back()
                ->with('success', 'Pengalaman kerja berhasil ditambahkan!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menambahkan pengalaman. Silakan coba lagi.');
        }
    }

    /**
     * Remove work experience
     */
    public function destroyExperience(Experience $experience)
    {
        try {
            // Make sure user owns this experience
            if ($experience->user_id !== Auth::id()) {
                abort(403, 'Unauthorized action.');
            }

            $experience->delete();

            return redirect()->back()
                ->with('success', 'Pengalaman kerja berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus pengalaman. Silakan coba lagi.');
        }
    }

    /**
     * Get job recommendations for user
     */
    public function recommendations()
    {
        $user = Auth::user();
        
        if (!$user->applicant || !$user->experiences->count()) {
            return redirect()->route('applicant.profile')
                ->with('info', 'Lengkapi profil dan pengalaman kerja Anda untuk mendapatkan rekomendasi pekerjaan yang sesuai.');
        }

        // Get user's total experience
        $totalExperience = $user->experiences->sum('years');
        
        // Get user's skills (simple keyword matching)
        $userSkills = collect(explode(',', strtolower($user->applicant->skills ?? '')))
            ->map(function($skill) {
                return trim($skill);
            })
            ->filter();

        // Find matching jobs
        $query = Job::where('status', 'active')
            ->where('min_experience', '<=', $totalExperience);

        // If user has skills, prioritize jobs that match
        if ($userSkills->count() > 0) {
            $query->where(function($q) use ($userSkills) {
                foreach ($userSkills as $skill) {
                    $q->orWhere('requirements', 'like', "%{$skill}%")
                      ->orWhere('description', 'like', "%{$skill}%");
                }
            });
        }

        $recommendedJobs = $query->with(['applications' => function($q) {
                $q->where('user_id', Auth::id());
            }])
            ->limit(6)
            ->get();

        return view('applicant.recommendations', compact('recommendedJobs', 'totalExperience'));
    }

    /**
     * Show application detail
     */
    public function showApplication(Application $application)
    {
        // Make sure user owns this application
        if ($application->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $application->load(['job', 'user.experiences']);

        return view('applicant.application-detail', compact('application'));
    }

    /**
     * Dashboard/summary for applicants
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Statistics
        $stats = [
            'total_applications' => $user->applications()->count(),
            'pending_applications' => $user->applications()->where('status', 'pending')->count(),
            'accepted_applications' => $user->applications()->where('status', 'accepted')->count(),
            'avg_score' => round($user->applications()->avg('experience_score') ?? 0),
            'total_experience' => $user->experiences()->sum('years') ?? 0,
        ];

        // Recent applications
        $recentApplications = $user->applications()
            ->with('job')
            ->latest()
            ->limit(5)
            ->get();

        // Profile completion
        $profileCompletion = $this->getProfileCompletion($user->applicant, $user->experiences);

        // Recommended jobs (if profile is complete enough)
        $recommendedJobs = collect();
        if ($profileCompletion >= 60) {
            $totalExperience = $user->experiences->sum('years');
            $recommendedJobs = Job::where('status', 'active')
                ->where('min_experience', '<=', $totalExperience)
                ->whereNotIn('id', $user->applications()->pluck('job_id'))
                ->limit(3)
                ->get();
        }

        return view('applicant.dashboard', compact('stats', 'recentApplications', 'profileCompletion', 'recommendedJobs'));
    }

    /**
     * Download CV file
     */
    public function downloadCv()
    {
        $user = Auth::user();
        
        if (!$user->applicant || !$user->applicant->cv_path) {
            abort(404, 'CV tidak ditemukan.');
        }

        $filePath = storage_path('app/public/' . $user->applicant->cv_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'File CV tidak ditemukan.');
        }

        $fileName = $user->name . '_CV.' . pathinfo($filePath, PATHINFO_EXTENSION);
        
        return response()->download($filePath, $fileName);
    }

    /**
     * Preview CV file
     */
    public function previewCv()
    {
        $user = Auth::user();
        
        if (!$user->applicant || !$user->applicant->cv_path) {
            abort(404, 'CV tidak ditemukan.');
        }

        $filePath = storage_path('app/public/' . $user->applicant->cv_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'File CV tidak ditemukan.');
        }

        return response()->file($filePath);
    }

    /**
     * Delete uploaded file (photo or CV)
     */
    public function deleteFile(Request $request)
    {
        try {
            $user = Auth::user();
            $fileType = $request->input('type'); // 'photo' or 'cv'
            
            if (!in_array($fileType, ['photo', 'cv'])) {
                return response()->json(['error' => 'Invalid file type'], 400);
            }

            $fieldName = $fileType . '_path';
            
            if ($user->applicant && $user->applicant->{$fieldName}) {
                // Delete file from storage
                Storage::disk('public')->delete($user->applicant->{$fieldName});
                
                // Update database
                $user->applicant->update([$fieldName => null]);
                
                return response()->json(['success' => true, 'message' => ucfirst($fileType) . ' berhasil dihapus']);
            }

            return response()->json(['error' => 'File tidak ditemukan'], 404);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan saat menghapus file'], 500);
        }
    }

    /**
     * Get biodata summary for applications/admin review
     */
    public function getBiodataSummary()
    {
        $user = Auth::user();
        $applicant = $user->applicant;
        
        if (!$applicant) {
            return response()->json(['error' => 'Profil tidak ditemukan'], 404);
        }

        $summary = [
            'basic_info' => [
                'name' => $user->name,
                'email' => $user->email,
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
    }

    // ========== PRIVATE HELPER METHODS ==========

    /**
     * Create default applicant profile
     */
    private function createDefaultApplicantProfile($user)
    {
        Applicant::create([
            'user_id' => $user->id,
            'phone' => '',
            'address' => '',
            'date_of_birth' => null,
            'gender' => null,
            'nationality' => '',
            'marital_status' => null,
            'religion' => '',
            'education' => '',
            'skills' => '',
            'summary' => '',
            'linkedin_url' => '',
            'portfolio_url' => '',
            'emergency_contact_name' => '',
            'emergency_contact_phone' => '',
            'emergency_contact_relation' => '',
        ]);
        
        // Refresh the user relationship
        $user->load('applicant');
    }

    /**
     * Get profile completion percentage
     */
    private function getProfileCompletion($applicant, $experiences)
    {
        if (!$applicant) {
            return 0;
        }

        $completion = 0;

        // Basic fields (50%) - 5 fields x 10% each
        $basicFields = ['phone', 'address', 'education', 'skills', 'summary'];
        foreach ($basicFields as $field) {
            if (!empty($applicant->{$field})) {
                $completion += 10;
            }
        }

        // Biodata fields (30%) - 3 fields x 10% each
        $biodataFields = ['gender', 'nationality', 'date_of_birth'];
        foreach ($biodataFields as $field) {
            if (!empty($applicant->{$field})) {
                $completion += 10;
            }
        }

        // Files (20%) - 2 files x 10% each
        if ($applicant->photo_path) $completion += 10;
        if ($applicant->cv_path) $completion += 10;

        return min($completion, 100);
    }
}