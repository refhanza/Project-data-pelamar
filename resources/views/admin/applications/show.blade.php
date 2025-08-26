<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.applications.index') }}" 
                   class="text-gray-500 hover:text-gray-700 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Application Review
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ $application->job->title }} - {{ $application->user->name }}
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <!-- Status Badge -->
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $application->getStatusBadgeClass() }}">
                    {{ $application->getStatusInIndonesian() }}
                </span>
                <!-- Score Badge -->
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold text-white {{ $application->experience_score >= 80 ? 'bg-green-500' : ($application->experience_score >= 60 ? 'bg-yellow-500' : 'bg-red-500') }}">
                    {{ $application->experience_score }}/100
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Applicant Overview -->
                    <div class="bg-white shadow-sm rounded-xl border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-xl">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Applicant Information
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="flex items-start space-x-6">
                                <!-- Photo -->
                                <div class="flex-shrink-0">
                                    @if($application->user->applicant && $application->user->applicant->photo_path)
                                        <img class="h-24 w-24 rounded-xl object-cover border-2 border-gray-200 shadow-sm" 
                                             src="{{ $application->user->applicant->photo_url }}" 
                                             alt="{{ $application->user->name }}">
                                    @else
                                        <div class="h-24 w-24 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center shadow-sm">
                                            <span class="text-white font-bold text-2xl">
                                                {{ substr($application->user->name, 0, 1) }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Basic Info -->
                                <div class="flex-1">
                                    <h4 class="text-2xl font-bold text-gray-900 mb-2">{{ $application->user->name }}</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                        <div class="flex items-center text-gray-600">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            {{ $application->user->email }}
                                        </div>
                                        @if($application->user->applicant && $application->user->applicant->phone)
                                            <div class="flex items-center text-gray-600">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                </svg>
                                                {{ $application->user->applicant->phone }}
                                            </div>
                                        @endif
                                        @if($application->user->applicant && $application->user->applicant->date_of_birth)
                                            <div class="flex items-center text-gray-600">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                {{ $application->user->applicant->date_of_birth->format('d M Y') }} ({{ $application->user->applicant->age }} years)
                                            </div>
                                        @endif
                                        @if($application->user->applicant && $application->user->applicant->address)
                                            <div class="flex items-center text-gray-600">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                {{ $application->user->applicant->address }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Job Position Details -->
                    <div class="bg-white shadow-sm rounded-xl border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-xl">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6" />
                                </svg>
                                Applied Position
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h4 class="text-xl font-bold text-gray-900 mb-2">{{ $application->job->title }}</h4>
                                    <div class="space-y-2 text-sm text-gray-600">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                            {{ $application->job->department }}
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            {{ $application->job->location }}
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                            </svg>
                                            Rp {{ number_format($application->job->salary_min, 0, ',', '.') }} - 
                                            Rp {{ number_format($application->job->salary_max, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-medium text-gray-900 mb-2">Application Details</h5>
                                    <div class="space-y-2 text-sm text-gray-600">
                                        <div>Applied: {{ $application->applied_at->format('d M Y, H:i') }}</div>
                                        <div>{{ $application->applied_at->diffForHumans() }}</div>
                                        <div class="flex items-center">
                                            <span class="mr-2">Experience Score:</span>
                                            <div class="flex items-center">
                                                <div class="w-20 bg-gray-200 rounded-full h-2 mr-2">
                                                    <div class="h-2 rounded-full {{ $application->experience_score >= 80 ? 'bg-green-500' : ($application->experience_score >= 60 ? 'bg-yellow-500' : 'bg-red-500') }}" 
                                                         style="width: {{ $application->experience_score }}%"></div>
                                                </div>
                                                <span class="font-medium">{{ $application->experience_score }}/100</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cover Letter -->
                    @if($application->cover_letter)
                    <div class="bg-white shadow-sm rounded-xl border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-xl">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Cover Letter
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="prose max-w-none">
                                <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $application->cover_letter }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Work Experience -->
                    @if($application->user->experiences && $application->user->experiences->count() > 0)
                    <div class="bg-white shadow-sm rounded-xl border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-xl">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6" />
                                </svg>
                                Work Experience ({{ $application->user->experiences->sum('years') }} years total)
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                @foreach($application->user->experiences as $experience)
                                <div class="border-l-4 border-blue-500 pl-4 py-2">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">{{ $experience->job_title }}</h4>
                                            <p class="text-gray-600">{{ $experience->company }}</p>
                                        </div>
                                        <div class="text-sm text-gray-500 text-right">
                                            <div>{{ $experience->start_date->format('M Y') }} - 
                                                {{ $experience->is_current ? 'Present' : $experience->end_date->format('M Y') }}
                                            </div>
                                            <div class="font-medium">{{ $experience->years }} 
                                                {{ $experience->years > 1 ? 'years' : 'year' }}
                                            </div>
                                        </div>
                                    </div>
                                    @if($experience->description)
                                        <p class="text-sm text-gray-700 mt-2">{{ $experience->description }}</p>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Additional Information -->
                    @if($application->user->applicant && ($application->user->applicant->education || $application->user->applicant->skills))
                    <div class="bg-white shadow-sm rounded-xl border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-xl">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                Additional Information
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @if($application->user->applicant->education)
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">Education</h4>
                                    <p class="text-gray-700">{{ $application->user->applicant->education }}</p>
                                </div>
                                @endif
                                @if($application->user->applicant->skills)
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">Skills</h4>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach(explode(',', $application->user->applicant->skills) as $skill)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ trim($skill) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Status Update -->
                    <div class="bg-white shadow-sm rounded-xl border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-xl">
                            <h3 class="text-lg font-semibold text-gray-900">Update Status</h3>
                        </div>
                        <div class="p-6">
                            <form action="{{ route('admin.applications.updateStatus', $application) }}" method="POST" class="space-y-4">
                                @csrf
                                @method('PATCH')
                                
                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                    <select name="status" id="status" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>
                                            Pending Review
                                        </option>
                                        <option value="reviewing" {{ $application->status == 'reviewing' ? 'selected' : '' }}>
                                            Under Review
                                        </option>
                                        <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>
                                            Accepted
                                        </option>
                                        <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>
                                            Rejected
                                        </option>
                                    </select>
                                </div>

                                <div>
                                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Admin Notes</label>
                                    <textarea name="notes" id="notes" rows="4" 
                                              placeholder="Add your review notes..."
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ $application->admin_notes }}</textarea>
                                </div>

                                <button type="submit" 
                                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                    Update Application
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white shadow-sm rounded-xl border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-xl">
                            <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                        </div>
                        <div class="p-6 space-y-3">
                            @if($application->user->applicant && $application->user->applicant->cv_path)
                                <a href="{{ route('admin.applicant.cv.preview', $application->user->applicant) }}" 
                                   target="_blank"
                                   class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    View CV
                                </a>
                            @endif

                            <button onclick="loadBiodata({{ $application->user->applicant->id ?? 0 }})"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                View Full Biodata
                            </button>

                            @if($application->status == 'reviewing')
                                <div class="flex space-x-2">
                                    <form action="{{ route('admin.applications.updateStatus', $application) }}" method="POST" class="flex-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="accepted">
                                        <button type="submit" 
                                                onclick="return confirm('Accept this application?')"
                                                class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                            Accept
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.applications.updateStatus', $application) }}" method="POST" class="flex-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" 
                                                onclick="return confirm('Reject this application?')"
                                                class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Application Timeline -->
                    <div class="bg-white shadow-sm rounded-xl border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-xl">
                            <h3 class="text-lg font-semibold text-gray-900">Timeline</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                <div class="flex items-center text-sm">
                                    <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                                    <div>
                                        <span class="text-gray-900 font-medium">Application Submitted</span>
                                        <div class="text-gray-500">{{ $application->applied_at->format('d M Y, H:i') }}</div>
                                    </div>
                                </div>
                                @if($application->status != 'pending')
                                    <div class="flex items-center text-sm">
                                        <div class="w-2 h-2 bg-yellow-500 rounded-full mr-3"></div>
                                        <div>
                                            <span class="text-gray-900 font-medium">Status: {{ $application->getStatusInIndonesian() }}</span>
                                            <div class="text-gray-500">{{ $application->updated_at->format('d M Y, H:i') }}</div>
                                        </div>
                                    </div>
                                @endif
                                @if($application->admin_notes)
                                    <div class="bg-gray-50 p-3 rounded-lg">
                                        <div class="text-sm font-medium text-gray-900 mb-1">Admin Notes</div>
                                        <div class="text-sm text-gray-700">{{ $application->admin_notes }}</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Biodata Modal -->
    <div id="biodataModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Complete Biodata</h3>
                    <button onclick="closeBiodataModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div id="biodataContent">
                    <div class="flex justify-center items-center h-32">
                        <svg class="animate-spin h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="ml-2 text-gray-600">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function loadBiodata(applicantId) {
            if (!applicantId) {
                alert('Applicant ID not found');
                return;
            }

            document.getElementById('biodataModal').classList.remove('hidden');
            
            fetch(`/admin/applicant/${applicantId}/biodata`)
                .then(response => response.json())
                .then(data => {
                    let content = `
                        <div class="space-y-6">
                            <!-- Basic Info -->
                            <div>
                                <h4 class="font-medium text-gray-900 mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Basic Information
                                </h4>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div><span class="font-medium">Name:</span> ${data.basic_info.name || 'N/A'}</div>
                                    <div><span class="font-medium">Email:</span> ${data.basic_info.email || 'N/A'}</div>
                                    <div><span class="font-medium">Phone:</span> ${data.basic_info.phone || 'N/A'}</div>
                                    <div><span class="font-medium">Address:</span> ${data.basic_info.address || 'N/A'}</div>
                                </div>
                            </div>

                            <!-- Personal Info -->
                            <div>
                                <h4 class="font-medium text-gray-900 mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-1a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                                    </svg>
                                    Personal Information
                                </h4>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div><span class="font-medium">Date of Birth:</span> ${data.personal_info.date_of_birth || 'N/A'}</div>
                                    <div><span class="font-medium">Age:</span> ${data.personal_info.age || 'N/A'}</div>
                                    <div><span class="font-medium">Gender:</span> ${data.personal_info.gender || 'N/A'}</div>
                                    <div><span class="font-medium">Nationality:</span> ${data.personal_info.nationality || 'N/A'}</div>
                                    <div><span class="font-medium">Marital Status:</span> ${data.personal_info.marital_status || 'N/A'}</div>
                                    <div><span class="font-medium">Religion:</span> ${data.personal_info.religion || 'N/A'}</div>
                                </div>
                            </div>

                            <!-- Professional Info -->
                            <div>
                                <h4 class="font-medium text-gray-900 mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6" />
                                    </svg>
                                    Professional Information
                                </h4>
                                <div class="space-y-3 text-sm">
                                    <div><span class="font-medium">Education:</span> ${data.professional_info.education || 'N/A'}</div>
                                    <div><span class="font-medium">Skills:</span> ${data.professional_info.skills || 'N/A'}</div>
                                    ${data.professional_info.summary ? `<div><span class="font-medium">Summary:</span><br><div class="mt-1 p-3 bg-gray-50 rounded">${data.professional_info.summary}</div></div>` : ''}
                                    ${data.professional_info.linkedin_url ? `<div><span class="font-medium">LinkedIn:</span> <a href="${data.professional_info.linkedin_url}" target="_blank" class="text-blue-600 hover:underline">${data.professional_info.linkedin_url}</a></div>` : ''}
                                    ${data.professional_info.portfolio_url ? `<div><span class="font-medium">Portfolio:</span> <a href="${data.professional_info.portfolio_url}" target="_blank" class="text-blue-600 hover:underline">${data.professional_info.portfolio_url}</a></div>` : ''}
                                </div>
                            </div>

                            <!-- Emergency Contact -->
                            ${data.emergency_contact ? `
                            <div>
                                <h4 class="font-medium text-gray-900 mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    Emergency Contact
                                </h4>
                                <div class="text-sm p-3 bg-gray-50 rounded">
                                    ${data.emergency_contact}
                                </div>
                            </div>
                            ` : ''}

                            <!-- Files & Completion -->
                            <div>
                                <h4 class="font-medium text-gray-900 mb-3">Files & Profile Completion</h4>
                                <div class="space-y-2 text-sm">
                                    <div class="flex items-center justify-between">
                                        <span>Profile Photo:</span>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs ${data.files.has_photo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                            ${data.files.has_photo ? '✓ Uploaded' : '✗ Missing'}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span>CV Document:</span>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs ${data.files.has_cv ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                            ${data.files.has_cv ? '✓ ' + (data.files.cv_filename || 'Uploaded') : '✗ Missing'}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span>Profile Completion:</span>
                                        <div class="flex items-center">
                                            <div class="w-20 bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="h-2 rounded-full ${data.completion >= 80 ? 'bg-green-500' : data.completion >= 60 ? 'bg-yellow-500' : 'bg-red-500'}" style="width: ${data.completion}%"></div>
                                            </div>
                                            <span class="text-xs font-medium">${data.completion}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    document.getElementById('biodataContent').innerHTML = content;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('biodataContent').innerHTML = `
                        <div class="text-center text-red-600">
                            <svg class="mx-auto h-12 w-12 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="mt-2">Failed to load biodata. Please try again.</p>
                        </div>
                    `;
                });
        }

        function closeBiodataModal() {
            document.getElementById('biodataModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('biodataModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeBiodataModal();
            }
        });
    </script>
</x-app-layout>