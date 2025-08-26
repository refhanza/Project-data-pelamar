<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    My Profile
                </h2>
                <p class="mt-1 text-sm text-gray-600">Complete overview of your profile and personal data</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('applicant.profile') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Profile
                </a>
                @if($applicant->cv_path)
                <a href="{{ route('applicant.cv.download') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 font-semibold shadow-md hover:shadow-lg transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Download CV
                </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                
                <!-- Profile Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 overflow-hidden sticky top-8">
                        <!-- Profile Header -->
                        <div class="bg-gradient-to-br from-blue-600 to-purple-700 px-6 py-8 text-center">
                            <div class="relative inline-block">
                                @if($applicant->photo_path)
                                    <img src="{{ $applicant->photo_url }}" alt="Profile Photo" 
                                         class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-xl mx-auto">
                                @else
                                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-white/20 to-white/40 flex items-center justify-center border-4 border-white shadow-xl mx-auto">
                                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                @endif
                                <!-- Online Status Indicator -->
                                <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-400 border-2 border-white rounded-full"></div>
                            </div>
                            <h3 class="mt-4 text-xl font-bold text-white">{{ $user->name }}</h3>
                            <p class="text-blue-100">{{ $user->email }}</p>
                            @if($applicant->phone)
                                <p class="text-blue-100 text-sm mt-1">{{ $applicant->phone }}</p>
                            @endif
                        </div>

                        <!-- Profile Stats -->
                        <div class="p-6">
                            <div class="mb-6">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-semibold text-gray-700">Profile Completion</span>
                                    <span class="text-lg font-bold {{ $stats['profile_completion'] >= 80 ? 'text-green-600' : ($stats['profile_completion'] >= 60 ? 'text-yellow-600' : 'text-red-600') }}">
                                        {{ $stats['profile_completion'] }}%
                                    </span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="h-3 rounded-full transition-all duration-500 {{ $stats['profile_completion'] >= 80 ? 'bg-green-500' : ($stats['profile_completion'] >= 60 ? 'bg-yellow-500' : 'bg-red-500') }}" 
                                         style="width: {{ $stats['profile_completion'] }}%"></div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="text-center p-3 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                                    <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['total_experience'], 1) }}</div>
                                    <div class="text-xs text-blue-700">Years Experience</div>
                                </div>
                                <div class="text-center p-3 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl border border-green-100">
                                    <div class="text-2xl font-bold text-green-600">{{ $stats['total_applications'] }}</div>
                                    <div class="text-xs text-green-700">Applications</div>
                                </div>
                                <div class="text-center p-3 bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl border border-purple-100">
                                    <div class="text-2xl font-bold text-purple-600">{{ $stats['total_skills'] }}</div>
                                    <div class="text-xs text-purple-700">Skills</div>
                                </div>
                                <div class="text-center p-3 bg-gradient-to-br from-yellow-50 to-amber-50 rounded-xl border border-yellow-100">
                                    <div class="text-2xl font-bold text-yellow-600">{{ $experiences->count() }}</div>
                                    <div class="text-xs text-yellow-700">Jobs</div>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="space-y-3">
                                <a href="{{ route('applicant.jobs') }}" 
                                   class="w-full inline-flex items-center justify-center px-4 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Find Jobs
                                </a>
                                <a href="{{ route('applicant.applications') }}" 
                                   class="w-full inline-flex items-center justify-center px-4 py-3 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    My Applications
                                </a>
                                <a href="{{ route('applicant.recommendations') }}" 
                                   class="w-full inline-flex items-center justify-center px-4 py-3 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                    </svg>
                                    Recommendations
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-3 space-y-8">
                    
                    <!-- Personal Information Card -->
                    <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                            <div class="flex items-center">
                                <div class="p-2 bg-white/20 rounded-lg mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-white">Personal Information</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Full Name</label>
                                    <p class="text-gray-900 font-semibold">{{ $user->name }}</p>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Email</label>
                                    <p class="text-gray-900">{{ $user->email }}</p>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Phone</label>
                                    <p class="text-gray-900">{{ $applicant->phone ?: '-' }}</p>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Date of Birth</label>
                                    <div>
                                        <p class="text-gray-900">{{ $applicant->date_of_birth ? $applicant->date_of_birth->format('d F Y') : '-' }}</p>
                                        @if($applicant->age)
                                            <p class="text-sm text-gray-500">{{ $applicant->age }} years old</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Gender</label>
                                    <p class="text-gray-900">{{ $applicant->gender_label }}</p>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Nationality</label>
                                    <p class="text-gray-900">{{ $applicant->nationality ?: '-' }}</p>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Marital Status</label>
                                    <p class="text-gray-900">{{ $applicant->marital_status_label }}</p>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Religion</label>
                                    <p class="text-gray-900">{{ $applicant->religion ?: '-' }}</p>
                                </div>
                            </div>

                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Complete Address</label>
                                <div class="mt-2 p-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <p class="text-gray-900">{{ $applicant->address ?: 'Address not provided' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Professional Information Card -->
                    <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 overflow-hidden">
                        <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4">
                            <div class="flex items-center">
                                <div class="p-2 bg-white/20 rounded-lg mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-white">Professional Information</h3>
                            </div>
                        </div>
                        <div class="p-6 space-y-6">
                            <!-- Education -->
                            <div>
                                <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3 block">Education</label>
                                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                                    <p class="text-gray-900 whitespace-pre-line">{{ $applicant->education ?: 'Education information not provided' }}</p>
                                </div>
                            </div>

                            <!-- Skills -->
                            <div>
                                <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3 block">Skills & Expertise</label>
                                @if($applicant->skills)
                                    <div class="flex flex-wrap gap-2">
                                        @foreach(explode(',', $applicant->skills) as $skill)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-800 border border-indigo-200">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                {{ trim($skill) }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-6 bg-gray-50 rounded-xl border border-gray-100">
                                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                        <p class="text-gray-500 font-medium">No skills added yet</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Professional Summary -->
                            <div>
                                <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3 block">Professional Summary</label>
                                <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl p-4 border border-gray-100">
                                    <p class="text-gray-900 whitespace-pre-line leading-relaxed">{{ $applicant->summary ?: 'Professional summary not provided' }}</p>
                                </div>
                            </div>

                            <!-- Social Links -->
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <div>
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-2 block">LinkedIn Profile</label>
                                    @if($applicant->linkedin_url)
                                        <a href="{{ $applicant->linkedin_url }}" target="_blank" 
                                           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold transition-colors">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763H6.34v-8.59H3.667v8.59zM17.668 1H2.328C1.595 1 1 1.581 1 2.298v15.403C1 18.418 1.595 19 2.328 19h15.34c.734 0 1.332-.582 1.332-1.299V2.298C19 1.581 18.402 1 17.668 1z" />
                                            </svg>
                                            View LinkedIn
                                        </a>
                                    @else
                                        <p class="text-gray-500 italic">No LinkedIn profile provided</p>
                                    @endif
                                </div>
                                <div>
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-2 block">Portfolio</label>
                                    @if($applicant->portfolio_url)
                                        <a href="{{ $applicant->portfolio_url }}" target="_blank" 
                                           class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-semibold transition-colors">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                            View Portfolio
                                        </a>
                                    @else
                                        <p class="text-gray-500 italic">No portfolio provided</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Work Experience Card -->
                    <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="p-2 bg-white/20 rounded-lg mr-3">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6" />
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-bold text-white">Work Experience</h3>
                                </div>
                                <div class="text-white bg-white/20 px-3 py-1 rounded-lg font-semibold">
                                    {{ number_format($stats['total_experience'], 1) }} years total
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            @if($experiences->count() > 0)
                                <div class="space-y-6">
                                    @foreach($experiences as $experience)
                                        <div class="relative pl-8 pb-6 border-l-2 border-purple-200 last:border-l-0 last:pb-0">
                                            <div class="absolute -left-2 top-0 w-4 h-4 bg-purple-600 rounded-full border-2 border-white shadow-lg"></div>
                                            <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-4 border border-purple-100">
                                                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between mb-3">
                                                    <div>
                                                        <h4 class="text-lg font-bold text-gray-900">{{ $experience->job_title }}</h4>
                                                        <p class="text-purple-700 font-semibold">{{ $experience->company }}</p>
                                                    </div>
                                                    <div class="text-right mt-2 lg:mt-0">
                                                        <span class="inline-flex items-center px-3 py-1 text-sm font-bold text-purple-800 bg-purple-200 rounded-full">
                                                            {{ $experience->years }} {{ $experience->years > 1 ? 'years' : 'year' }}
                                                        </span>
                                                        <p class="text-sm text-gray-500 mt-1">
                                                            {{ $experience->start_date->format('M Y') }} - 
                                                            {{ $experience->end_date ? $experience->end_date->format('M Y') : 'Present' }}
                                                        </p>
                                                    </div>
                                                </div>
                                                @if($experience->description)
                                                    <div class="bg-white rounded-lg p-3 border border-purple-100">
                                                        <p class="text-gray-700 text-sm whitespace-pre-line leading-relaxed">{{ $experience->description }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-12">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6" />
                                        </svg>
                                    </div>
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">No Work Experience Added</h4>
                                    <p class="text-gray-500 mb-4">Start building your professional profile by adding your work experience</p>
                                    <a href="{{ route('applicant.profile') }}" 
                                       class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-xl transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        Add Experience
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Files & Documents Card -->
                    <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 overflow-hidden">
                        <div class="bg-gradient-to-r from-orange-600 to-red-600 px-6 py-4">
                            <div class="flex items-center">
                                <div class="p-2 bg-white/20 rounded-lg mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-white">Documents & Files</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <!-- Profile Photo Section -->
                                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                                    <div class="flex items-center mb-4">
                                        <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </div>
                                        <h4 class="font-bold text-gray-900">Profile Photo</h4>
                                    </div>
                                    
                                    <div class="text-center">
                                        @if($applicant->photo_path)
                                            <img src="{{ $applicant->photo_url }}" alt="Profile Photo" 
                                                 class="w-24 h-24 rounded-xl object-cover mx-auto mb-3 border-2 border-white shadow-lg">
                                            <div class="flex items-center justify-center space-x-2">
                                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414-1.414z" clip-rule="evenodd" />
                                                    </svg>
                                                    Uploaded
                                                </span>
                                            </div>
                                        @else
                                            <div class="w-24 h-24 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-3 border-2 border-gray-200">
                                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                            </div>
                                            <span class="inline-flex items-center px-2 py-1 text-xs font-semibold text-red-800 bg-red-100 rounded-full">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                                Not uploaded
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- CV Section -->
                                <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-6 border border-green-100">
                                    <div class="flex items-center mb-4">
                                        <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <h4 class="font-bold text-gray-900">CV/Resume</h4>
                                    </div>

                                    @if($applicant->cv_path)
                                        <div class="bg-white rounded-lg p-4 border border-green-200 mb-4">
                                            <div class="flex items-center">
                                                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                                <div class="flex-1">
                                                    <p class="font-semibold text-gray-900 text-sm">{{ $applicant->cv_filename }}</p>
                                                    <p class="text-xs text-gray-500">CV Document</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex space-x-2">
                                            <a href="{{ route('applicant.cv.preview') }}" target="_blank" 
                                               class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-blue-100 hover:bg-blue-200 text-blue-700 text-xs font-semibold rounded-lg transition-colors">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                Preview
                                            </a>
                                            <a href="{{ route('applicant.cv.download') }}" 
                                               class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-green-100 hover:bg-green-200 text-green-700 text-xs font-semibold rounded-lg transition-colors">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                Download
                                            </a>
                                        </div>
                                    @else
                                        <div class="text-center py-6">
                                            <div class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </div>
                                            <p class="text-gray-500 font-medium text-sm">No CV uploaded yet</p>
                                            <a href="{{ route('applicant.profile') }}" 
                                               class="mt-2 inline-flex items-center text-green-600 hover:text-green-800 text-xs font-semibold">
                                                Upload your CV
                                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contact Card -->
                    @if($applicant->emergency_contact)
                    <div class="bg-white/80 backdrop-blur-sm shadow-xl rounded-2xl border border-white/20 overflow-hidden">
                        <div class="bg-gradient-to-r from-red-600 to-pink-600 px-6 py-4">
                            <div class="flex items-center">
                                <div class="p-2 bg-white/20 rounded-lg mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-white">Emergency Contact</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                <div class="bg-red-50 rounded-xl p-4 border border-red-100">
                                    <label class="text-sm font-semibold text-red-700 uppercase tracking-wide mb-1 block">Contact Name</label>
                                    <p class="text-gray-900 font-semibold">{{ $applicant->emergency_contact['name'] }}</p>
                                </div>
                                <div class="bg-red-50 rounded-xl p-4 border border-red-100">
                                    <label class="text-sm font-semibold text-red-700 uppercase tracking-wide mb-1 block">Phone Number</label>
                                    <p class="text-gray-900 font-semibold">{{ $applicant->emergency_contact['phone'] }}</p>
                                </div>
                                <div class="bg-red-50 rounded-xl p-4 border border-red-100">
                                    <label class="text-sm font-semibold text-red-700 uppercase tracking-wide mb-1 block">Relationship</label>
                                    <p class="text-gray-900 font-semibold">{{ $applicant->emergency_contact['relation'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>