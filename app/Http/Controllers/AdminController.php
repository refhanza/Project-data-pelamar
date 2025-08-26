<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use App\Models\User;
use App\Models\Applicant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function dashboard()
    {
        // Calculate statistics
        $stats = [
            // Basic counts
            'total_jobs' => Job::count(),
            'active_jobs' => Job::where('status', 'active')->count(),
            'total_applications' => Application::count(),
            'pending_applications' => Application::where('status', 'pending')->count(),
            'total_applicants' => User::where('role', 'applicant')->count(),
            
            // Average scores
            'avg_experience_score' => round(Application::whereNotNull('experience_score')->avg('experience_score') ?? 0),
            
            // Profile completion average
            'profile_completion_avg' => round(
                Applicant::whereHas('user')->get()->avg('profile_completion') ?? 0
            ),
            
            // Time-based statistics
            'today_applications' => Application::whereDate('applied_at', Carbon::today())->count(),
            'week_applications' => Application::where('applied_at', '>=', Carbon::now()->startOfWeek())->count(),
            'month_applications' => Application::where('applied_at', '>=', Carbon::now()->startOfMonth())->count(),
            
            // Acceptance rate
            'acceptance_rate' => $this->calculateAcceptanceRate(),
        ];

        // Get recent applications with related data
        $recentApplications = Application::with(['user', 'job'])
            ->latest('applied_at')
            ->limit(10)
            ->get();

        // Get top jobs by application count (Fixed SQL query)
        $topJobs = Job::select('jobs.*', DB::raw('COUNT(applications.id) as applications_count'))
            ->leftJoin('applications', 'jobs.id', '=', 'applications.job_id')
            ->groupBy('jobs.id', 'jobs.title', 'jobs.department', 'jobs.location', 'jobs.type', 'jobs.min_experience', 'jobs.description', 'jobs.requirements', 'jobs.status', 'jobs.created_at', 'jobs.updated_at')
            ->orderBy('applications_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentApplications', 'topJobs'));
    }

    /**
     * Calculate acceptance rate percentage
     */
    private function calculateAcceptanceRate()
    {
        $totalApplications = Application::count();
        $acceptedApplications = Application::where('status', 'accepted')->count();
        
        if ($totalApplications == 0) {
            return 0;
        }
        
        return round(($acceptedApplications / $totalApplications) * 100);
    }

    /**
     * Get analytics data for dashboard
     */
    public function analytics(Request $request)
    {
        $period = $request->get('period', '30'); // days
        $startDate = Carbon::now()->subDays($period);

        // Applications over time
        $applicationsChart = Application::where('applied_at', '>=', $startDate)
            ->select(DB::raw('DATE(applied_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->date => $item->count];
            });

        // Applications by status
        $statusChart = Application::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->status => $item->count];
            });

        // Applications by job
        $jobChart = Application::with('job')
            ->select('job_id', DB::raw('COUNT(*) as count'))
            ->groupBy('job_id')
            ->having('count', '>', 0)
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->job->title ?? 'Unknown' => $item->count];
            });

        // Experience score distribution
        $scoreDistribution = Application::whereNotNull('experience_score')
            ->select(
                DB::raw('
                    CASE 
                        WHEN experience_score >= 80 THEN "80-100"
                        WHEN experience_score >= 60 THEN "60-79"
                        WHEN experience_score >= 40 THEN "40-59"
                        WHEN experience_score >= 20 THEN "20-39"
                        ELSE "0-19"
                    END as score_range
                '),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('score_range')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->score_range => $item->count];
            });

        return response()->json([
            'applications_chart' => $applicationsChart,
            'status_chart' => $statusChart,
            'job_chart' => $jobChart,
            'score_distribution' => $scoreDistribution,
        ]);
    }

    /**
     * Export dashboard data
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        
        $data = [
            'summary' => [
                'total_jobs' => Job::count(),
                'active_jobs' => Job::where('status', 'active')->count(),
                'total_applications' => Application::count(),
                'pending_applications' => Application::where('status', 'pending')->count(),
                'accepted_applications' => Application::where('status', 'accepted')->count(),
                'rejected_applications' => Application::where('status', 'rejected')->count(),
                'total_applicants' => User::where('role', 'applicant')->count(),
                'avg_experience_score' => Application::whereNotNull('experience_score')->avg('experience_score'),
            ],
            'applications' => Application::with(['user', 'job'])->get()->map(function ($app) {
                return [
                    'id' => $app->id,
                    'applicant_name' => $app->user->name,
                    'applicant_email' => $app->user->email,
                    'job_title' => $app->job->title,
                    'job_department' => $app->job->department,
                    'status' => $app->status,
                    'experience_score' => $app->experience_score,
                    'applied_at' => $app->applied_at->format('Y-m-d H:i:s'),
                ];
            }),
        ];

        if ($format === 'json') {
            return response()->json($data);
        }

        // For CSV export
        $filename = 'dashboard_export_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Summary section
            fputcsv($file, ['DASHBOARD SUMMARY']);
            foreach ($data['summary'] as $key => $value) {
                fputcsv($file, [ucwords(str_replace('_', ' ', $key)), $value]);
            }
            
            fputcsv($file, []); // Empty row
            
            // Applications section
            fputcsv($file, ['APPLICATIONS']);
            fputcsv($file, ['ID', 'Applicant Name', 'Email', 'Job Title', 'Department', 'Status', 'Score', 'Applied At']);
            
            foreach ($data['applications'] as $app) {
                fputcsv($file, [
                    $app['id'],
                    $app['applicant_name'],
                    $app['applicant_email'],
                    $app['job_title'],
                    $app['job_department'],
                    $app['status'],
                    $app['experience_score'],
                    $app['applied_at'],
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get system health status
     */
    public function systemHealth()
    {
        $health = [
            'database' => $this->checkDatabaseHealth(),
            'storage' => $this->checkStorageHealth(),
            'cache' => $this->checkCacheHealth(),
            'overall' => 'healthy'
        ];

        // Determine overall health
        $unhealthyServices = collect($health)->filter(function($status) {
            return $status !== 'healthy';
        });

        if ($unhealthyServices->count() > 0) {
            $health['overall'] = 'degraded';
        }

        if ($unhealthyServices->count() >= 2) {
            $health['overall'] = 'unhealthy';
        }

        return response()->json($health);
    }

    /**
     * Check database connectivity and performance
     */
    private function checkDatabaseHealth()
    {
        try {
            $start = microtime(true);
            DB::connection()->getPdo();
            $end = microtime(true);
            
            $responseTime = ($end - $start) * 1000; // Convert to milliseconds
            
            if ($responseTime > 1000) {
                return 'slow';
            }
            
            return 'healthy';
        } catch (\Exception $e) {
            return 'unhealthy';
        }
    }

    /**
     * Check storage accessibility
     */
    private function checkStorageHealth()
    {
        try {
            $testFile = storage_path('app/health_check.txt');
            file_put_contents($testFile, 'health check');
            
            if (file_exists($testFile)) {
                unlink($testFile);
                return 'healthy';
            }
            
            return 'unhealthy';
        } catch (\Exception $e) {
            return 'unhealthy';
        }
    }

    /**
     * Check cache functionality
     */
    private function checkCacheHealth()
    {
        try {
            $key = 'health_check_' . time();
            $value = 'test_value';
            
            cache()->put($key, $value, 60);
            $retrieved = cache()->get($key);
            cache()->forget($key);
            
            return $retrieved === $value ? 'healthy' : 'unhealthy';
        } catch (\Exception $e) {
            return 'unhealthy';
        }
    }
}