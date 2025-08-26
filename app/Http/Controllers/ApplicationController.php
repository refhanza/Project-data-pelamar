<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    /**
     * Display a listing of applications for admin
     */
    public function index(Request $request)
    {
        $query = Application::with(['user.applicant', 'job', 'user.experiences']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by job
        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
        }

        // Search by applicant name
        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // Sorting
        $sort = $request->get('sort', 'score_desc');
        switch ($sort) {
            case 'score_asc':
                $query->orderBy('experience_score', 'asc');
                break;
            case 'date_desc':
                $query->orderBy('applied_at', 'desc');
                break;
            case 'date_asc':
                $query->orderBy('applied_at', 'asc');
                break;
            default: // score_desc
                $query->orderBy('experience_score', 'desc');
                break;
        }

        $applications = $query->paginate(15);

        // Get jobs for filter dropdown
        $jobs = \App\Models\Job::select('id', 'title')->get();

        return view('admin.applications.index', compact('applications', 'jobs'));
    }

    /**
     * Display the specified application
     */
    public function show(Application $application)
    {
        $application->load([
            'user.applicant', 
            'user.experiences' => function($query) {
                $query->orderBy('start_date', 'desc');
            },
            'job'
        ]);

        return view('admin.applications.show', compact('application'));
    }

    /**
     * Update application status
     */
    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewing,accepted,rejected',
            'notes' => 'nullable|string|max:1000'
        ]);

        $application->update([
            'status' => $request->status,
            'admin_notes' => $request->notes
        ]);

        $statusMessages = [
            'pending' => 'Lamaran dikembalikan ke status pending',
            'reviewing' => 'Lamaran sedang dalam tahap review',
            'accepted' => 'Lamaran telah diterima!',
            'rejected' => 'Lamaran telah ditolak'
        ];

        return redirect()->back()
            ->with('success', $statusMessages[$request->status]);
    }
}