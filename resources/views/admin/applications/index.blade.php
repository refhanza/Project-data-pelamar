<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    {{ __('Application Management') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">Manage and review job applications from candidates</p>
            </div>
            <div class="flex items-center space-x-4">
                <!-- Statistics Cards -->
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-50 px-3 py-2 rounded-lg border border-blue-200">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="text-sm font-semibold text-blue-900">{{ $applications->total() }}</span>
                            <span class="text-xs text-blue-700">Total</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Success Message -->
            @if (session('success'))
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl p-4 shadow-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Enhanced Filters with Glass Effect -->
            <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white">Smart Filters</h3>
                        </div>
                        <div class="text-sm text-blue-100">
                            {{ $applications->total() }} applications found
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <form method="GET" action="{{ route('admin.applications.index') }}" class="space-y-6">
                        <!-- Primary Filters -->
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <!-- Enhanced Search with Icon -->
                            <div class="lg:col-span-1">
                                <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Search Candidates
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                           class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 bg-gray-50/50" 
                                           placeholder="Name, email, or phone...">
                                </div>
                            </div>

                            <!-- Status Filter -->
                            <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Application Status
                                </label>
                                <div class="relative">
                                    <select name="status" id="status" class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 appearance-none">
                                        <option value="">All Statuses</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending Review</option>
                                        <option value="reviewing" {{ request('status') == 'reviewing' ? 'selected' : '' }}>🔍 Under Review</option>
                                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>✅ Accepted</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Job Position Filter -->
                            <div>
                                <label for="job_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Job Position
                                </label>
                                <div class="relative">
                                    <select name="job_id" id="job_id" class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 appearance-none">
                                        <option value="">All Positions</option>
                                        @foreach($jobs as $job)
                                            <option value="{{ $job->id }}" {{ request('job_id') == $job->id ? 'selected' : '' }}>
                                                {{ $job->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Secondary Controls -->
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-4 border-t border-gray-100">
                            <!-- Sort Controls -->
                            <div class="flex items-center space-x-4">
                                <label for="sort" class="text-sm font-semibold text-gray-700">Sort by:</label>
                                <div class="relative">
                                    <select name="sort" id="sort" class="px-4 py-2 border border-gray-200 rounded-lg shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-white appearance-none pr-8">
                                        <option value="score_desc" {{ request('sort', 'score_desc') == 'score_desc' ? 'selected' : '' }}>🏆 Highest Score</option>
                                        <option value="score_asc" {{ request('sort') == 'score_asc' ? 'selected' : '' }}>📉 Lowest Score</option>
                                        <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>🕒 Latest First</option>
                                        <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>⏰ Oldest First</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center space-x-3">
                                <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z" />
                                    </svg>
                                    Apply Filters
                                </button>
                                <a href="{{ route('admin.applications.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-100 to-gray-200 hover:from-gray-200 hover:to-gray-300 text-gray-700 font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    Clear All
                                </a>
                            </div>
                        </div>

                        <!-- Results Info -->
                        <div class="flex items-center justify-between pt-2 text-sm">
                            <div class="text-gray-600">
                                Showing <span class="font-semibold text-gray-900">{{ $applications->firstItem() ?? 0 }}</span> 
                                to <span class="font-semibold text-gray-900">{{ $applications->lastItem() ?? 0 }}</span> 
                                of <span class="font-semibold text-gray-900">{{ $applications->total() }}</span> applications
                            </div>
                            @if(request()->hasAny(['search', 'status', 'job_id']))
                                <div class="flex items-center text-blue-600 bg-blue-50 px-3 py-1 rounded-full">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z" />
                                    </svg>
                                    <span class="font-medium">Filters Active</span>
                                </div>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modern Applications List -->
            <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-900">Applications Dashboard</h3>
                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                            <span>Live Data</span>
                        </div>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    @forelse($applications as $index => $application)
                        <div class="border-b border-gray-100 hover:bg-blue-50/50 transition-all duration-200 {{ $index % 2 === 0 ? 'bg-gray-50/30' : 'bg-white' }}">
                            <div class="px-6 py-6">
                                <div class="flex flex-col lg:flex-row lg:items-center gap-6">
                                    <!-- Candidate Profile -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center space-x-4">
                                            <!-- Enhanced Avatar -->
                                            <div class="relative flex-shrink-0">
                                                @if($application->user->applicant && $application->user->applicant->photo_path)
                                                    <img class="h-16 w-16 rounded-2xl object-cover border-3 border-white shadow-md" 
                                                         src="{{ $application->user->applicant->photo_url }}" 
                                                         alt="{{ $application->user->name }}">
                                                @else
                                                    <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center shadow-md border-3 border-white">
                                                        <span class="text-white font-bold text-xl">
                                                            {{ substr($application->user->name, 0, 1) }}
                                                        </span>
                                                    </div>
                                                @endif
                                                <!-- Online Indicator -->
                                                <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-400 border-2 border-white rounded-full"></div>
                                            </div>

                                            <!-- Candidate Info -->
                                            <div class="flex-1 min-w-0">
                                                <h4 class="text-lg font-bold text-gray-900 truncate">
                                                    {{ $application->user->name }}
                                                </h4>
                                                <div class="mt-1 space-y-1">
                                                    <div class="flex items-center text-sm text-gray-600">
                                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                        </svg>
                                                        {{ $application->user->email }}
                                                    </div>
                                                    @if($application->user->applicant && $application->user->applicant->phone)
                                                        <div class="flex items-center text-sm text-gray-600">
                                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                            </svg>
                                                            {{ $application->user->applicant->phone }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Job & Score Section -->
                                    <div class="flex-1">
                                        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
                                            <div class="flex items-center justify-between mb-3">
                                                <div>
                                                    <h5 class="font-bold text-gray-900">{{ $application->job->title }}</h5>
                                                    <p class="text-sm text-gray-600">{{ $application->job->department }}</p>
                                                </div>
                                                <!-- Enhanced Score Display -->
                                                <div class="text-center">
                                                    <div class="relative inline-flex items-center justify-center w-16 h-16">
                                                        <svg class="w-16 h-16 transform -rotate-90" viewBox="0 0 36 36">
                                                            <path class="text-gray-200" stroke="currentColor" stroke-width="3" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"></path>
                                                            <path class="{{ $application->experience_score >= 80 ? 'text-green-500' : ($application->experience_score >= 60 ? 'text-yellow-500' : 'text-red-500') }}" stroke="currentColor" stroke-width="3" stroke-linecap="round" fill="none" stroke-dasharray="{{ $application->experience_score }}, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"></path>
                                                        </svg>
                                                        <div class="absolute inset-0 flex items-center justify-center">
                                                            <span class="text-sm font-bold text-gray-900">{{ $application->experience_score }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Experience Info -->
                                            @if($application->user->experiences && $application->user->experiences->count() > 0)
                                                <div class="flex items-center text-xs text-gray-500 mb-2">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    {{ $application->user->experiences->sum('years') }} years experience
                                                </div>
                                            @endif
                                            
                                            <!-- Location -->
                                            <div class="flex items-center text-xs text-gray-500">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                {{ $application->job->location }}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Status & Date Section -->
                                    <div class="flex-1">
                                        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
                                            <!-- Enhanced Status Badge -->
                                            <div class="flex items-center justify-center mb-3">
                                                @switch($application->status)
                                                    @case('pending')
                                                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold text-amber-800 bg-gradient-to-r from-amber-100 to-yellow-100 border border-amber-200">
                                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 001.414-1.415L11 9.586V6z" clip-rule="evenodd" />
                                                            </svg>
                                                            Pending Review
                                                        </span>
                                                        @break
                                                    @case('reviewing')
                                                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold text-blue-800 bg-gradient-to-r from-blue-100 to-indigo-100 border border-blue-200">
                                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.293l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd" />
                                                            </svg>
                                                            Under Review
                                                        </span>
                                                        @break
                                                    @case('accepted')
                                                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold text-green-800 bg-gradient-to-r from-green-100 to-emerald-100 border border-green-200">
                                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                            </svg>
                                                            Accepted
                                                        </span>
                                                        @break
                                                    @case('rejected')
                                                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold text-red-800 bg-gradient-to-r from-red-100 to-pink-100 border border-red-200">
                                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                            </svg>
                                                            Rejected
                                                        </span>
                                                        @break
                                                @endswitch
                                            </div>
                                            
                                            <!-- Date Info -->
                                            <div class="text-center">
                                                <p class="text-sm font-semibold text-gray-900">{{ $application->applied_at->format('M d, Y') }}</p>
                                                <p class="text-xs text-gray-500">{{ $application->applied_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Enhanced Action Buttons -->
                                    <div class="flex-shrink-0">
                                        <div class="flex flex-col space-y-2">
                                            <!-- Primary Review Button -->
                                            <a href="{{ route('admin.applications.show', $application) }}" 
                                               class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                Review Details
                                            </a>

                                            <!-- Quick Actions for Pending -->
                                            @if($application->status == 'pending')
                                                <form action="{{ route('admin.applications.updateStatus', $application) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="reviewing">
                                                    <button type="submit" 
                                                            class="w-full inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-yellow-500 to-amber-500 hover:from-yellow-600 hover:to-amber-600 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-200">
                                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                        </svg>
                                                        Start Review
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- Quick Actions for Reviewing -->
                                            @if($application->status == 'reviewing')
                                                <div class="flex space-x-2">
                                                    <form action="{{ route('admin.applications.updateStatus', $application) }}" method="POST" class="flex-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="accepted">
                                                        <button type="submit" 
                                                                onclick="return confirm('Accept this application?')"
                                                                class="w-full inline-flex items-center justify-center px-3 py-2 bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-200">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.applications.updateStatus', $application) }}" method="POST" class="flex-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="rejected">
                                                        <button type="submit" 
                                                                onclick="return confirm('Reject this application?')"
                                                                class="w-full inline-flex items-center justify-center px-3 py-2 bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-200">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <!-- Enhanced Empty State -->
                        <div class="px-6 py-20">
                            <div class="text-center">
                                <div class="mx-auto h-24 w-24 bg-gradient-to-br from-gray-400 to-gray-500 rounded-2xl flex items-center justify-center mb-6">
                                    <svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-3">No Applications Found</h3>
                                <p class="text-lg text-gray-600 max-w-md mx-auto mb-6">
                                    @if(request()->hasAny(['search', 'status', 'job_id']))
                                        No applications match your current search criteria. Try adjusting your filters to see more results.
                                    @else
                                        No job applications have been submitted yet. New applications will appear here when candidates apply.
                                    @endif
                                </p>
                                @if(request()->hasAny(['search', 'status', 'job_id']))
                                    <a href="{{ route('admin.applications.index') }}" 
                                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        View All Applications
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Enhanced Pagination -->
                @if($applications->hasPages())
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-5 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <!-- Mobile Pagination -->
                            <div class="flex-1 flex justify-between sm:hidden">
                                @if($applications->onFirstPage())
                                    <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-lg">
                                        Previous
                                    </span>
                                @else
                                    <a href="{{ $applications->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                        Previous
                                    </a>
                                @endif

                                @if($applications->hasMorePages())
                                    <a href="{{ $applications->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                        Next
                                    </a>
                                @else
                                    <span class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-lg">
                                        Next
                                    </span>
                                @endif
                            </div>

                            <!-- Desktop Pagination -->
                            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-700">
                                        Showing
                                        <span class="font-bold text-gray-900">{{ $applications->firstItem() ?? 0 }}</span>
                                        to
                                        <span class="font-bold text-gray-900">{{ $applications->lastItem() ?? 0 }}</span>
                                        of
                                        <span class="font-bold text-gray-900">{{ $applications->total() }}</span>
                                        results
                                    </p>
                                </div>
                                <div>
                                    {{ $applications->appends(request()->query())->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Quick Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-xl">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-1a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-2xl font-bold text-gray-900">{{ $applications->total() }}</p>
                            <p class="text-sm text-gray-600">Total Applications</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-xl">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-2xl font-bold text-gray-900">{{ $applications->where('status', 'pending')->count() }}</p>
                            <p class="text-sm text-gray-600">Pending Review</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-xl">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-2xl font-bold text-gray-900">{{ $applications->where('status', 'reviewing')->count() }}</p>
                            <p class="text-sm text-gray-600">Under Review</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-xl">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-2xl font-bold text-gray-900">{{ $applications->where('status', 'accepted')->count() }}</p>
                            <p class="text-sm text-gray-600">Accepted</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>