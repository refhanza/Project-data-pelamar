<x-app-layout>
    <!-- Override navigation background to match theme -->
    <style>
        nav {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
        }
        
        nav .text-gray-800 {
            color: white !important;
        }
        
        nav .text-gray-500 {
            color: rgba(255, 255, 255, 0.7) !important;
        }
        
        nav .hover\:text-gray-700:hover {
            color: white !important;
        }
        
        nav .bg-white {
            background-color: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px);
        }
        
        nav .border-gray-100 {
            border-color: rgba(255, 255, 255, 0.2) !important;
        }
    </style>

    <div class="min-h-screen bg-gray-50">
        <!-- Modern Header with Gradient -->
        <div class="bg-gradient-to-br from-indigo-600 via-purple-600 to-blue-700 relative overflow-hidden">
            <div class="absolute inset-0 bg-black opacity-10"></div>
            
            <!-- Decorative circles -->
            <div class="absolute top-10 left-10 w-20 h-20 bg-white opacity-10 rounded-full animate-pulse"></div>
            <div class="absolute bottom-10 right-10 w-16 h-16 bg-white opacity-10 rounded-full animate-pulse" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/4 w-12 h-12 bg-white opacity-5 rounded-full animate-pulse" style="animation-delay: 4s;"></div>
            
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 pt-24">
                <div class="text-center">
                    <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                        Temukan Karier Impian Anda
                    </h1>
                    <p class="text-xl text-white opacity-90 max-w-2xl mx-auto">
                        Jelajahi ribuan peluang karier yang menanti Anda
                    </p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-4 pb-12">
            <!-- Success/Error Messages -->
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r-lg mb-6 shadow-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-r-lg mb-6 shadow-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- Enhanced Search Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8 border border-gray-100">
                <form method="GET" action="{{ route('applicant.jobs') }}" class="space-y-6">
                    <!-- Search Input Row -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Main Search -->
                        <div class="lg:col-span-1">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <svg class="w-4 h-4 inline mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Pencarian
                            </label>
                            <div class="relative">
                                <input type="text" name="search" value="{{ request('search') }}" 
                                       placeholder="Cari posisi, departemen, lokasi..." 
                                       class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-0 transition-all duration-200">
                                <svg class="w-5 h-5 absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Department Filter -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <svg class="w-4 h-4 inline mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                Departemen
                            </label>
                            <select name="department" class="w-full py-3 px-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-0 transition-all duration-200">
                                <option value="">Semua Departemen</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department }}" {{ request('department') == $department ? 'selected' : '' }}>
                                        {{ $department }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Location Filter -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <svg class="w-4 h-4 inline mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Lokasi
                            </label>
                            <select name="location" class="w-full py-3 px-4 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-0 transition-all duration-200">
                                <option value="">Semua Lokasi</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location }}" {{ request('location') == $location ? 'selected' : '' }}>
                                        {{ $location }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Job Type Filters -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            <svg class="w-4 h-4 inline mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6m8 0V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2"></path>
                            </svg>
                            Tipe Pekerjaan
                        </label>
                        <div class="flex flex-wrap gap-3">
                            <label class="inline-flex items-center">
                                <input type="radio" name="type" value="" {{ !request('type') ? 'checked' : '' }} class="sr-only">
                                <span class="px-4 py-2 {{ !request('type') ? 'bg-indigo-500 text-white' : 'bg-gray-100 text-gray-700' }} rounded-full cursor-pointer hover:bg-indigo-100 hover:text-indigo-700 transition-all duration-200">
                                    Semua Tipe
                                </span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="type" value="full-time" {{ request('type') == 'full-time' ? 'checked' : '' }} class="sr-only">
                                <span class="px-4 py-2 {{ request('type') == 'full-time' ? 'bg-indigo-500 text-white' : 'bg-gray-100 text-gray-700' }} rounded-full cursor-pointer hover:bg-green-100 hover:text-green-700 transition-all duration-200">
                                    <svg class="w-3 h-3 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                    </svg>
                                    Full Time
                                </span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="type" value="part-time" {{ request('type') == 'part-time' ? 'checked' : '' }} class="sr-only">
                                <span class="px-4 py-2 {{ request('type') == 'part-time' ? 'bg-indigo-500 text-white' : 'bg-gray-100 text-gray-700' }} rounded-full cursor-pointer hover:bg-yellow-100 hover:text-yellow-700 transition-all duration-200">
                                    <svg class="w-3 h-3 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                    </svg>
                                    Part Time
                                </span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="type" value="contract" {{ request('type') == 'contract' ? 'checked' : '' }} class="sr-only">
                                <span class="px-4 py-2 {{ request('type') == 'contract' ? 'bg-indigo-500 text-white' : 'bg-gray-100 text-gray-700' }} rounded-full cursor-pointer hover:bg-blue-100 hover:text-blue-700 transition-all duration-200">
                                    <svg class="w-3 h-3 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Kontrak
                                </span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="type" value="internship" {{ request('type') == 'internship' ? 'checked' : '' }} class="sr-only">
                                <span class="px-4 py-2 {{ request('type') == 'internship' ? 'bg-indigo-500 text-white' : 'bg-gray-100 text-gray-700' }} rounded-full cursor-pointer hover:bg-pink-100 hover:text-pink-700 transition-all duration-200">
                                    <svg class="w-3 h-3 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
                                    </svg>
                                    Magang
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-4 border-t border-gray-200">
                        <div class="flex gap-3">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Cari Lowongan
                            </button>
                            <a href="{{ route('applicant.jobs') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Reset Filter
                            </a>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="font-semibold">Ditemukan {{ $jobs->total() }} lowongan</span>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Jobs Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                @forelse($jobs as $job)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="p-6">
                            <!-- Job Header -->
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-900 mb-1 leading-tight">{{ $job->title }}</h3>
                                    <p class="text-indigo-600 font-semibold">{{ $job->department }}</p>
                                </div>
                                @if($job->applications->where('user_id', auth()->id())->count() > 0)
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold ml-2 flex-shrink-0">
                                        APPLIED
                                    </span>
                                @endif
                            </div>

                            <!-- Job Details -->
                            <div class="space-y-3 mb-6">
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-3 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span>{{ $job->location }}</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-3 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6m8 0V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2"></path>
                                    </svg>
                                    <span>
                                        @switch($job->type)
                                            @case('full-time')
                                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Full Time</span>
                                                @break
                                            @case('part-time')
                                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-medium">Part Time</span>
                                                @break
                                            @case('contract')
                                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-medium">Kontrak</span>
                                                @break
                                            @case('internship')
                                                <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-xs font-medium">Magang</span>
                                                @break
                                            @default
                                                <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-xs font-medium">{{ ucfirst($job->type) }}</span>
                                        @endswitch
                                    </span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-3 text-indigo-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                    <span>Min {{ $job->min_experience }} tahun pengalaman</span>
                                </div>
                            </div>

                            <!-- Job Description -->
                            <p class="text-gray-700 text-sm mb-6 leading-relaxed line-clamp-3">
                                {{ Str::limit($job->description, 120) }}
                            </p>

                            <!-- Footer -->
                            <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                                <span class="text-xs text-gray-500">
                                    <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $job->created_at->diffForHumans() }}
                                </span>
                                
                                @if($job->applications->where('user_id', auth()->id())->count() > 0)
                                    <button class="bg-gray-400 text-white px-4 py-2 rounded-xl text-sm font-semibold cursor-not-allowed">
                                        Sudah Melamar
                                    </button>
                                @else
                                    <button onclick="openApplyModal({{ $job->id }}, '{{ addslashes($job->title) }}')" 
                                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-xl text-sm transition-all duration-200 transform hover:scale-105">
                                        <svg class="w-3 h-3 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
                                        </svg>
                                        Lamar Sekarang
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="text-center py-16 bg-white rounded-2xl shadow-lg">
                            <div class="max-w-md mx-auto">
                                <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">Tidak ada lowongan ditemukan</h3>
                                <p class="text-gray-500 mb-6">
                                    Tidak ada lowongan pekerjaan yang sesuai dengan kriteria pencarian Anda. Coba sesuaikan filter pencarian.
                                </p>
                                <a href="{{ route('applicant.jobs') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200">
                                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                    Reset Pencarian
                                </a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($jobs->hasPages())
                <div class="mt-12 flex justify-center">
                    <div class="bg-white rounded-xl shadow-lg p-4">
                        {{ $jobs->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Enhanced Apply Modal -->
    <div id="applyModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
            <div class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 id="modalTitle" class="text-2xl font-bold text-gray-900">Lamar untuk: </h3>
                    <button onclick="closeApplyModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form id="applyForm" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <svg class="w-4 h-4 inline mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Cover Letter
                        </label>
                        <textarea name="cover_letter" id="cover_letter" rows="6" required
                                  class="w-full border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-0 transition-all duration-200" 
                                  placeholder="Ceritakan mengapa Anda tertarik dengan posisi ini dan mengapa Anda cocok untuk peran tersebut..."></textarea>
                        <p class="mt-2 text-sm text-gray-500">Minimal 50 karakter diperlukan.</p>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-4">
                        <h4 class="font-semibold text-gray-900 mb-2">
                            <svg class="w-4 h-4 inline mr-2 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                            </svg>
                            Tips Menulis Cover Letter:
                        </h4>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>• Jelaskan pengalaman relevan yang Anda miliki</li>
                            <li>• Tunjukkan antusiasme terhadap perusahaan dan posisi</li>
                            <li>• Sebutkan skill atau pencapaian yang menonjol</li>
                            <li>• Gunakan bahasa yang profesional namun personal</li>
                        </ul>
                    </div>

                    <div class="flex justify-end space-x-4">
                        <button type="button" onclick="closeApplyModal()" class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-xl font-semibold transition-all duration-200">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold transition-all duration-200 transform hover:scale-105">
                            <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
                            </svg>
                            Kirim Lamaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        input[type="radio"]:checked + span {
            background-color: #4f46e5 !important;
            color: white !important;
        }
        
        .hover\:scale-105:hover {
            transform: scale(1.05);
        }
        
        .backdrop-blur-sm {
            backdrop-filter: blur(4px);
        }
    </style>

    <!-- JavaScript -->
    <script>
        function openApplyModal(jobId, jobTitle) {
            document.getElementById('modalTitle').textContent = 'Lamar untuk: ' + jobTitle;
            document.getElementById('applyForm').action = '/applicant/jobs/' + jobId + '/apply';
            
            const modal = document.getElementById('applyModal');
            const content = document.getElementById('modalContent');
            
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Animate modal in
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeApplyModal() {
            const modal = document.getElementById('applyModal');
            const content = document.getElementById('modalContent');
            
            // Animate modal out
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
                document.getElementById('cover_letter').value = '';
            }, 300);
        }

        // Close modal when clicking outside
        document.getElementById('applyModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeApplyModal();
            }
        });

        // Keyboard shortcut
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeApplyModal();
            }
        });

        // Form submission handling
        document.getElementById('applyForm').addEventListener('submit', function(e) {
            const coverLetter = document.getElementById('cover_letter').value;
            
            if (coverLetter.length < 50) {
                e.preventDefault();
                alert('Cover letter harus minimal 50 karakter.');
                return false;
            }
        });

        // Radio button styling for job type filters
        document.querySelectorAll('input[name="type"]').forEach(radio => {
            radio.addEventListener('change', function() {
                // Update visual state of all radio buttons
                document.querySelectorAll('input[name="type"] + span').forEach(span => {
                    if (span.previousElementSibling.checked) {
                        span.className = span.className.replace(/bg-gray-100 text-gray-700/, 'bg-indigo-500 text-white');
                    } else {
                        span.className = span.className.replace(/bg-indigo-500 text-white/, 'bg-gray-100 text-gray-700');
                    }
                });
            });
        });
    </script>
</x-app-layout>