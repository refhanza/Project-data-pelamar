<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin Dashboard</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
        <!-- Navigation -->
        <nav class="bg-white/10 backdrop-blur-md border-b border-white/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <h2 class="text-white text-xl font-bold">HR Management</h2>
                        </div>
                        <div class="hidden md:block ml-10">
                            <div class="flex items-baseline space-x-4">
                                <a href="{{ route('admin.dashboard') }}" class="text-white hover:text-gray-300 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-white/20' : '' }}">
                                    Dashboard
                                </a>
                                <a href="{{ route('admin.jobs.index') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                                    Kelola Lowongan
                                </a>
                                <a href="{{ route('admin.applications.index') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                                    Kelola Lamaran
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-300 text-sm">Admin HR ({{ auth()->user()->name }})</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Header Section -->
        <div class="bg-white/10 backdrop-blur-md border-b border-white/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-6">
                    <div>
                        <h1 class="text-3xl font-bold text-white">Admin Dashboard</h1>
                        <p class="text-gray-300 mt-1">Welcome back, {{ auth()->user()->name }}</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <p class="text-sm text-gray-300">{{ now()->format('l, d F Y') }}</p>
                            <p class="text-xs text-gray-400">{{ now()->format('H:i') }} WIB</p>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-shield text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Jobs Card -->
            <div class="group relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600/80 to-transparent rounded-2xl"></div>
                <div class="relative bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="w-12 h-12 bg-blue-500/30 rounded-xl flex items-center justify-center mb-3">
                                <i class="fas fa-briefcase text-blue-300 text-xl"></i>
                            </div>
                            <p class="text-blue-100 text-sm font-medium">Total Jobs</p>
                            <p class="text-white text-3xl font-bold counter" data-target="{{ $stats['total_jobs'] }}">0</p>
                        </div>
                        <div class="text-blue-200">
                            <p class="text-xs">Active: {{ $stats['active_jobs'] }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <div class="w-full bg-blue-300/30 rounded-full h-2">
                            <div class="bg-blue-300 h-2 rounded-full transition-all duration-1000" style="width: {{ $stats['total_jobs'] > 0 ? ($stats['active_jobs'] / $stats['total_jobs']) * 100 : 0 }}%"></div>
                        </div>
                        <span class="ml-2 text-xs text-blue-200">{{ $stats['total_jobs'] > 0 ? round(($stats['active_jobs'] / $stats['total_jobs']) * 100) : 0 }}%</span>
                    </div>
                </div>
            </div>

            <!-- Applications Card -->
            <div class="group relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-2xl"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-600/80 to-transparent rounded-2xl"></div>
                <div class="relative bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="w-12 h-12 bg-emerald-500/30 rounded-xl flex items-center justify-center mb-3">
                                <i class="fas fa-file-alt text-emerald-300 text-xl"></i>
                            </div>
                            <p class="text-emerald-100 text-sm font-medium">Applications</p>
                            <p class="text-white text-3xl font-bold counter" data-target="{{ $stats['total_applications'] }}">0</p>
                        </div>
                        <div class="text-emerald-200">
                            <p class="text-xs">Pending: {{ $stats['pending_applications'] }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <div class="w-full bg-emerald-300/30 rounded-full h-2">
                            <div class="bg-emerald-300 h-2 rounded-full transition-all duration-1000" style="width: {{ $stats['total_applications'] > 0 ? ($stats['pending_applications'] / $stats['total_applications']) * 100 : 0 }}%"></div>
                        </div>
                        <span class="ml-2 text-xs text-emerald-200">{{ $stats['total_applications'] > 0 ? round(($stats['pending_applications'] / $stats['total_applications']) * 100) : 0 }}%</span>
                    </div>
                </div>
            </div>

            <!-- Applicants Card -->
            <div class="group relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-purple-700 rounded-2xl"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-purple-600/80 to-transparent rounded-2xl"></div>
                <div class="relative bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="w-12 h-12 bg-purple-500/30 rounded-xl flex items-center justify-center mb-3">
                                <i class="fas fa-users text-purple-300 text-xl"></i>
                            </div>
                            <p class="text-purple-100 text-sm font-medium">Applicants</p>
                            <p class="text-white text-3xl font-bold counter" data-target="{{ $stats['total_applicants'] }}">0</p>
                        </div>
                        <div class="text-purple-200">
                            <p class="text-xs">Registered</p>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <div class="w-full bg-purple-300/30 rounded-full h-2">
                            <div class="bg-purple-300 h-2 rounded-full transition-all duration-1000" style="width: {{ $stats['profile_completion_avg'] }}%"></div>
                        </div>
                        <span class="ml-2 text-xs text-purple-200">{{ $stats['profile_completion_avg'] }}%</span>
                    </div>
                </div>
            </div>

            <!-- Average Score Card -->
            <div class="group relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-orange-600 to-orange-700 rounded-2xl"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-orange-600/80 to-transparent rounded-2xl"></div>
                <div class="relative bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="w-12 h-12 bg-orange-500/30 rounded-xl flex items-center justify-center mb-3">
                                <i class="fas fa-chart-line text-orange-300 text-xl"></i>
                            </div>
                            <p class="text-orange-100 text-sm font-medium">Avg Score</p>
                            <p class="text-white text-3xl font-bold counter" data-target="{{ $stats['avg_experience_score'] }}">0</p>
                        </div>
                        <div class="text-orange-200">
                            <p class="text-xs">Experience</p>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center">
                        <div class="w-full bg-orange-300/30 rounded-full h-2">
                            <div class="bg-orange-300 h-2 rounded-full transition-all duration-1000" style="width: {{ $stats['avg_experience_score'] }}%"></div>
                        </div>
                        <span class="ml-2 text-xs text-orange-200">{{ $stats['avg_experience_score'] }}/100</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Recent Applications -->
            <div class="lg:col-span-2">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 overflow-hidden">
                    <div class="p-6 border-b border-white/20">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-xl font-bold text-white">Recent Applications</h3>
                                <p class="text-gray-300 text-sm">Latest job applications submitted</p>
                            </div>
                            <a href="{{ route('admin.applications.index') }}" class="bg-gradient-to-r from-purple-500 to-pink-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-200">
                                View All
                            </a>
                        </div>
                    </div>
                    
                    @if($recentApplications->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-white/5">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Applicant</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Job</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Score</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Applied</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/10">
                                    @foreach($recentApplications as $application)
                                        <tr class="hover:bg-white/5 transition-colors duration-200">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center">
                                                        <span class="text-white text-sm font-semibold">{{ substr($application->user->name, 0, 1) }}</span>
                                                    </div>
                                                    <div class="ml-3">
                                                        <div class="text-sm font-medium text-white">{{ $application->user->name }}</div>
                                                        <div class="text-sm text-gray-400">{{ $application->user->email }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-white">{{ $application->job->title }}</div>
                                                <div class="text-sm text-gray-400">{{ $application->job->department }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($application->experience_score)
                                                    <div class="flex items-center">
                                                        <div class="w-16 bg-gray-600 rounded-full h-2 mr-2">
                                                            <div class="bg-gradient-to-r from-green-400 to-blue-500 h-2 rounded-full" style="width: {{ $application->experience_score }}%"></div>
                                                        </div>
                                                        <span class="text-sm text-white">{{ $application->experience_score }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-gray-400 text-sm">-</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    $statusConfig = [
                                                        'pending' => ['bg' => 'bg-yellow-500/20 text-yellow-300', 'icon' => 'fas fa-clock'],
                                                        'reviewing' => ['bg' => 'bg-blue-500/20 text-blue-300', 'icon' => 'fas fa-eye'],
                                                        'accepted' => ['bg' => 'bg-green-500/20 text-green-300', 'icon' => 'fas fa-check'],
                                                        'rejected' => ['bg' => 'bg-red-500/20 text-red-300', 'icon' => 'fas fa-times']
                                                    ];
                                                    $config = $statusConfig[$application->status] ?? ['bg' => 'bg-gray-500/20 text-gray-300', 'icon' => 'fas fa-question'];
                                                @endphp
                                                <span class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium {{ $config['bg'] }}">
                                                    <i class="{{ $config['icon'] }} mr-1"></i>
                                                    {{ ucfirst($application->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                                {{ $application->applied_at->diffForHumans() }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <a href="{{ route('admin.applications.show', $application) }}" class="text-purple-400 hover:text-purple-300 font-medium">
                                                    View Details
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-12 text-center">
                            <div class="w-16 h-16 bg-gray-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-inbox text-gray-400 text-xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-white mb-2">No Applications Yet</h3>
                            <p class="text-gray-400">No job applications have been submitted.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-6">
                <!-- Quick Stats -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 p-6">
                    <h3 class="text-lg font-bold text-white mb-4">Quick Stats</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-300 text-sm">Today's Applications</span>
                            <span class="text-white font-semibold">{{ $stats['today_applications'] }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-300 text-sm">This Week</span>
                            <span class="text-white font-semibold">{{ $stats['week_applications'] }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-300 text-sm">This Month</span>
                            <span class="text-white font-semibold">{{ $stats['month_applications'] }}</span>
                        </div>
                        <div class="border-t border-white/20 pt-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-300 text-sm">Acceptance Rate</span>
                                <span class="text-green-400 font-semibold">{{ $stats['acceptance_rate'] }}%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Jobs -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 p-6">
                    <h3 class="text-lg font-bold text-white mb-4">Most Applied Jobs</h3>
                    <div class="space-y-3">
                        @foreach($topJobs as $job)
                            <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                                <div class="flex-1">
                                    <h4 class="text-white text-sm font-medium">{{ $job->title }}</h4>
                                    <p class="text-gray-400 text-xs">{{ $job->department }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-white text-sm font-semibold">{{ $job->applications_count }}</span>
                                    <p class="text-gray-400 text-xs">applications</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 p-6">
                    <h3 class="text-lg font-bold text-white mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="{{ route('admin.jobs.create') }}" class="flex items-center p-3 bg-gradient-to-r from-blue-500/20 to-blue-600/20 rounded-lg border border-blue-500/30 hover:from-blue-500/30 hover:to-blue-600/30 transition-all duration-200 group">
                            <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-plus text-white text-sm"></i>
                            </div>
                            <span class="text-white text-sm font-medium">Create New Job</span>
                            <i class="fas fa-arrow-right text-gray-400 ml-auto group-hover:text-white transition-colors"></i>
                        </a>
                        
                        <a href="{{ route('admin.applications.index') }}" class="flex items-center p-3 bg-gradient-to-r from-green-500/20 to-green-600/20 rounded-lg border border-green-500/30 hover:from-green-500/30 hover:to-green-600/30 transition-all duration-200 group">
                            <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-eye text-white text-sm"></i>
                            </div>
                            <span class="text-white text-sm font-medium">Review Applications</span>
                            <i class="fas fa-arrow-right text-gray-400 ml-auto group-hover:text-white transition-colors"></i>
                        </a>
                        
                        <a href="{{ route('admin.jobs.index') }}" class="flex items-center p-3 bg-gradient-to-r from-purple-500/20 to-purple-600/20 rounded-lg border border-purple-500/30 hover:from-purple-500/30 hover:to-purple-600/30 transition-all duration-200 group">
                            <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-briefcase text-white text-sm"></i>
                            </div>
                            <span class="text-white text-sm font-medium">Manage Jobs</span>
                            <i class="fas fa-arrow-right text-gray-400 ml-auto group-hover:text-white transition-colors"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

<style>
    @keyframes counter {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    
    .counter {
        animation: counter 0.8s ease-out forwards;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Counter animation
    function animateCounter(element, target, duration = 2000) {
        const start = 0;
        const startTime = performance.now();
        
        function updateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            const easeOut = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(start + (target - start) * easeOut);
            
            element.textContent = current;
            
            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = target;
            }
        }
        
        requestAnimationFrame(updateCounter);
    }

    // Animate counters with delay
    setTimeout(() => {
        document.querySelectorAll('.counter').forEach((counter, index) => {
            const target = parseInt(counter.getAttribute('data-target'));
            setTimeout(() => {
                animateCounter(counter, target);
            }, index * 200);
        });
    }, 500);
});
</script>
</html>