<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Http\Requests\StoreJobRequest;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Display a listing of jobs with enhanced filtering and search
     */
    public function index(Request $request)
    {
        $query = Job::with('applications');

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

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Department filter
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        // Location filter
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Experience level filter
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

        // Sorting
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        
        switch ($sortBy) {
            case 'applications':
                $query->withCount('applications')->orderBy('applications_count', $sortOrder);
                break;
            case 'title':
                $query->orderBy('title', $sortOrder);
                break;
            case 'department':
                $query->orderBy('department', $sortOrder);
                break;
            case 'status':
                $query->orderBy('status', $sortOrder);
                break;
            default:
                $query->orderBy('created_at', $sortOrder);
                break;
        }

        $jobs = $query->paginate(10)->withQueryString();
        
        return view('admin.jobs.index', compact('jobs'));
    }

    /**
     * Show the form for creating a new job
     */
    public function create()
    {
        return view('admin.jobs.create');
    }

    /**
     * Store a newly created job
     */
    public function store(StoreJobRequest $request)
    {
        $job = Job::create($request->validated());

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Lowongan pekerjaan berhasil dibuat!');
    }

    /**
     * Display the specified job with detailed analytics
     */
    public function show(Job $job)
    {
        $job->load(['applications.user.applicant', 'applications.user.experiences']);
        
        // Calculate job analytics
        $analytics = [
            'total_applications' => $job->applications->count(),
            'pending_applications' => $job->applications->where('status', 'pending')->count(),
            'accepted_applications' => $job->applications->where('status', 'accepted')->count(),
            'rejected_applications' => $job->applications->where('status', 'rejected')->count(),
            'avg_experience_score' => round($job->applications->whereNotNull('experience_score')->avg('experience_score') ?? 0),
            'applications_today' => $job->applications->where('applied_at', '>=', now()->startOfDay())->count(),
            'applications_this_week' => $job->applications->where('applied_at', '>=', now()->startOfWeek())->count(),
            'applications_this_month' => $job->applications->where('applied_at', '>=', now()->startOfMonth())->count(),
        ];
        
        return view('admin.jobs.show', compact('job', 'analytics'));
    }

    /**
     * Show the form for editing the specified job
     */
    public function edit(Job $job)
    {
        return view('admin.jobs.edit', compact('job'));
    }

    /**
     * Update the specified job
     */
    public function update(StoreJobRequest $request, Job $job)
    {
        $job->update($request->validated());

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Lowongan pekerjaan berhasil diperbarui!');
    }

    /**
     * Remove the specified job
     */
    public function destroy(Job $job)
    {
        // Check if job has applications
        if ($job->applications()->count() > 0) {
            return redirect()->route('admin.jobs.index')
                ->with('error', 'Tidak dapat menghapus lowongan yang sudah memiliki lamaran!');
        }

        $job->delete();

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Lowongan pekerjaan berhasil dihapus!');
    }

    /**
     * Bulk actions for jobs
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'jobs' => 'required|array',
            'jobs.*' => 'exists:jobs,id',
            'action' => 'required|in:activate,deactivate,close,delete'
        ]);

        $jobs = Job::whereIn('id', $request->jobs);
        $count = $jobs->count();

        switch ($request->action) {
            case 'activate':
                $jobs->update(['status' => 'active']);
                $message = "{$count} lowongan berhasil diaktifkan.";
                break;
                
            case 'deactivate':
                $jobs->update(['status' => 'inactive']);
                $message = "{$count} lowongan berhasil dinonaktifkan.";
                break;
                
            case 'close':
                $jobs->update(['status' => 'closed']);
                $message = "{$count} lowongan berhasil ditutup.";
                break;
                
            case 'delete':
                // Only delete jobs without applications
                $jobsWithoutApplications = $jobs->whereDoesntHave('applications');
                $deletedCount = $jobsWithoutApplications->count();
                $jobsWithoutApplications->delete();
                
                if ($deletedCount < $count) {
                    $message = "{$deletedCount} lowongan berhasil dihapus. " . ($count - $deletedCount) . " lowongan tidak dapat dihapus karena sudah memiliki lamaran.";
                } else {
                    $message = "{$deletedCount} lowongan berhasil dihapus.";
                }
                break;
        }

        return redirect()->route('admin.jobs.index')
            ->with('success', $message);
    }

    /**
     * Export jobs data
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        
        $jobs = Job::with('applications')->get();
        
        $data = $jobs->map(function ($job) {
            return [
                'id' => $job->id,
                'title' => $job->title,
                'department' => $job->department,
                'location' => $job->location,
                'type' => $job->type,
                'min_experience' => $job->min_experience,
                'status' => $job->status,
                'applications_count' => $job->applications->count(),
                'pending_applications' => $job->applications->where('status', 'pending')->count(),
                'accepted_applications' => $job->applications->where('status', 'accepted')->count(),
                'rejected_applications' => $job->applications->where('status', 'rejected')->count(),
                'created_at' => $job->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $job->updated_at->format('Y-m-d H:i:s'),
            ];
        });

        if ($format === 'json') {
            return response()->json($data);
        }

        // CSV export
        $filename = 'jobs_export_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, [
                'ID', 'Title', 'Department', 'Location', 'Type', 'Min Experience', 
                'Status', 'Total Applications', 'Pending', 'Accepted', 'Rejected', 
                'Created At', 'Updated At'
            ]);
            
            // Data rows
            foreach ($data as $row) {
                fputcsv($file, [
                    $row['id'],
                    $row['title'],
                    $row['department'],
                    $row['location'],
                    $row['type'],
                    $row['min_experience'],
                    $row['status'],
                    $row['applications_count'],
                    $row['pending_applications'],
                    $row['accepted_applications'],
                    $row['rejected_applications'],
                    $row['created_at'],
                    $row['updated_at'],
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get job analytics for charts
     */
    public function analytics(Request $request)
    {
        $period = $request->get('period', '30'); // days
        $startDate = now()->subDays($period);

        // Jobs created over time
        $jobsChart = Job::where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->date => $item->count];
            });

        // Jobs by status
        $statusChart = Job::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->status => $item->count];
            });

        // Jobs by department
        $departmentChart = Job::selectRaw('department, COUNT(*) as count')
            ->groupBy('department')
            ->orderBy('count', 'desc')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->department => $item->count];
            });

        // Applications per job
        $applicationsChart = Job::withCount('applications')
            ->having('applications_count', '>', 0)
            ->orderBy('applications_count', 'desc')
            ->limit(10)
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->title => $item->applications_count];
            });

        return response()->json([
            'jobs_chart' => $jobsChart,
            'status_chart' => $statusChart,
            'department_chart' => $departmentChart,
            'applications_chart' => $applicationsChart,
        ]);
    }

    /**
     * Clone a job posting
     */
    public function clone(Job $job)
    {
        $newJob = $job->replicate();
        $newJob->title = $newJob->title . ' (Copy)';
        $newJob->status = 'inactive'; // Set as inactive by default
        $newJob->save();

        return redirect()->route('admin.jobs.edit', $newJob)
            ->with('success', 'Lowongan berhasil diduplikasi! Silakan edit sesuai kebutuhan.');
    }
}