<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Kelola Lowongan</title>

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
                                <a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                                    Dashboard
                                </a>
                                <a href="{{ route('admin.jobs.index') }}" class="text-white hover:text-gray-300 px-3 py-2 rounded-md text-sm font-medium bg-white/20">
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

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-white">Kelola Lowongan</h1>
                        <p class="text-gray-300 mt-1">Manage and monitor job postings</p>
                    </div>
                    <a href="{{ route('admin.jobs.create') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-blue-600 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-plus mr-2"></i>
                        Create New Job
                    </a>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-500/30 rounded-xl flex items-center justify-center">
                                <i class="fas fa-briefcase text-blue-300 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-blue-100 text-sm font-medium">Total Jobs</p>
                                <p class="text-white text-2xl font-bold">{{ $jobs->total() }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-green-500/30 rounded-xl flex items-center justify-center">
                                <i class="fas fa-check-circle text-green-300 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-green-100 text-sm font-medium">Active Jobs</p>
                                <p class="text-white text-2xl font-bold">{{ $jobs->where('status', 'active')->count() }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-purple-500/30 rounded-xl flex items-center justify-center">
                                <i class="fas fa-users text-purple-300 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-purple-100 text-sm font-medium">Total Applications</p>
                                <p class="text-white text-2xl font-bold">{{ $jobs->sum(function($job) { return $job->applications->count(); }) }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-orange-500/30 rounded-xl flex items-center justify-center">
                                <i class="fas fa-chart-line text-orange-300 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-orange-100 text-sm font-medium">Avg Applications</p>
                                <p class="text-white text-2xl font-bold">{{ $jobs->count() > 0 ? round($jobs->sum(function($job) { return $job->applications->count(); }) / $jobs->count()) : 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alert Messages -->
            @if (session('success'))
                <div class="mb-6 bg-green-500/20 border border-green-500/30 text-green-300 px-6 py-4 rounded-xl backdrop-blur-md">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-500/20 border border-red-500/30 text-red-300 px-6 py-4 rounded-xl backdrop-blur-md">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3"></i>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- Filter and Search -->
            <div class="mb-6 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 p-6">
                <form method="GET" action="{{ route('admin.jobs.index') }}" class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-64">
                        <input type="text" name="search" placeholder="Search jobs..." value="{{ request('search') }}" 
                               class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-2 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <select name="status" class="bg-white/10 border border-white/20 rounded-lg px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                    <select name="department" class="bg-white/10 border border-white/20 rounded-lg px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Departments</option>
                        <option value="Technology" {{ request('department') == 'Technology' ? 'selected' : '' }}>Technology</option>
                        <option value="Infrastructure" {{ request('department') == 'Infrastructure' ? 'selected' : '' }}>Infrastructure</option>
                        <option value="Marketing" {{ request('department') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                        <option value="Sales" {{ request('department') == 'Sales' ? 'selected' : '' }}>Sales</option>
                    </select>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition-colors">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                    <a href="{{ route('admin.jobs.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors">
                        <i class="fas fa-undo mr-2"></i>Reset
                    </a>
                </form>
            </div>

            <!-- Jobs Table -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 overflow-hidden">
                @if($jobs->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-white/5 border-b border-white/20">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Job Details</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Department</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Location & Type</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Requirements</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Applications</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                @foreach($jobs as $job)
                                    <tr class="hover:bg-white/5 transition-colors duration-200">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-4">
                                                    <i class="fas fa-briefcase text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="text-white font-medium">{{ $job->title }}</div>
                                                    <div class="text-gray-400 text-sm">Posted {{ $job->created_at->diffForHumans() }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-500/20 text-blue-300 border border-blue-500/30">
                                                {{ $job->department }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-white text-sm">
                                                <div class="flex items-center mb-1">
                                                    <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                                                    {{ $job->location }}
                                                </div>
                                                <div class="flex items-center">
                                                    <i class="fas fa-clock text-gray-400 mr-2"></i>
                                                    {{ ucfirst($job->type) }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-white text-sm">
                                                <div class="flex items-center">
                                                    <i class="fas fa-graduation-cap text-gray-400 mr-2"></i>
                                                    {{ $job->min_experience }} {{ $job->min_experience == 1 ? 'year' : 'years' }} exp
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-purple-500/30 rounded-lg flex items-center justify-center mr-3">
                                                    <i class="fas fa-users text-purple-300 text-sm"></i>
                                                </div>
                                                <div>
                                                    <div class="text-white font-medium">{{ $job->applications->count() }}</div>
                                                    <div class="text-gray-400 text-xs">applications</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            @switch($job->status)
                                                @case('active')
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-300 border border-green-500/30">
                                                        <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                                                        Active
                                                    </span>
                                                    @break
                                                @case('inactive')
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-300 border border-yellow-500/30">
                                                        <div class="w-2 h-2 bg-yellow-400 rounded-full mr-2"></div>
                                                        Inactive
                                                    </span>
                                                    @break
                                                @case('closed')
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-300 border border-red-500/30">
                                                        <div class="w-2 h-2 bg-red-400 rounded-full mr-2"></div>
                                                        Closed
                                                    </span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('admin.jobs.show', $job) }}" class="bg-blue-500/20 text-blue-300 hover:bg-blue-500/30 px-3 py-2 rounded-lg text-sm transition-colors border border-blue-500/30">
                                                    <i class="fas fa-eye mr-1"></i>View
                                                </a>
                                                <a href="{{ route('admin.jobs.edit', $job) }}" class="bg-purple-500/20 text-purple-300 hover:bg-purple-500/30 px-3 py-2 rounded-lg text-sm transition-colors border border-purple-500/30">
                                                    <i class="fas fa-edit mr-1"></i>Edit
                                                </a>
                                                <form action="{{ route('admin.jobs.destroy', $job) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this job?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="bg-red-500/20 text-red-300 hover:bg-red-500/30 px-3 py-2 rounded-lg text-sm transition-colors border border-red-500/30">
                                                        <i class="fas fa-trash mr-1"></i>Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($jobs->hasPages())
                        <div class="p-6 border-t border-white/20">
                            <div class="flex justify-between items-center">
                                <div class="text-gray-400 text-sm">
                                    Showing {{ $jobs->firstItem() }} to {{ $jobs->lastItem() }} of {{ $jobs->total() }} results
                                </div>
                                <div class="flex space-x-2">
                                    {{-- Previous Page Link --}}
                                    @if ($jobs->onFirstPage())
                                        <span class="px-3 py-2 text-gray-500 bg-white/5 rounded-lg cursor-not-allowed">
                                            <i class="fas fa-chevron-left"></i>
                                        </span>
                                    @else
                                        <a href="{{ $jobs->previousPageUrl() }}" class="px-3 py-2 text-white bg-white/10 hover:bg-white/20 rounded-lg transition-colors">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach ($jobs->getUrlRange(1, $jobs->lastPage()) as $page => $url)
                                        @if ($page == $jobs->currentPage())
                                            <span class="px-3 py-2 text-white bg-blue-500 rounded-lg">{{ $page }}</span>
                                        @else
                                            <a href="{{ $url }}" class="px-3 py-2 text-white bg-white/10 hover:bg-white/20 rounded-lg transition-colors">{{ $page }}</a>
                                        @endif
                                    @endforeach

                                    {{-- Next Page Link --}}
                                    @if ($jobs->hasMorePages())
                                        <a href="{{ $jobs->nextPageUrl() }}" class="px-3 py-2 text-white bg-white/10 hover:bg-white/20 rounded-lg transition-colors">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    @else
                                        <span class="px-3 py-2 text-gray-500 bg-white/5 rounded-lg cursor-not-allowed">
                                            <i class="fas fa-chevron-right"></i>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="p-12 text-center">
                        <div class="w-24 h-24 bg-gray-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-briefcase text-gray-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-medium text-white mb-2">No Job Postings</h3>
                        <p class="text-gray-400 mb-6">Create your first job posting to get started.</p>
                        <a href="{{ route('admin.jobs.create') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-blue-600 hover:to-purple-700 transition-all duration-200">
                            <i class="fas fa-plus mr-2"></i>
                            Create New Job
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>