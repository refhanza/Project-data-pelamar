<x-app-layout>
    <!-- Navigation Theme Override -->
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
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.375rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
    </style>

    <div class="min-h-screen bg-gray-50">
        <!-- Modern Header -->
        <div class="bg-gradient-to-br from-slate-700 via-slate-800 to-slate-900 relative overflow-hidden">
            <div class="absolute inset-0 bg-black opacity-10"></div>
            
            <!-- Decorative elements -->
            <div class="absolute top-10 left-10 w-16 h-16 bg-white opacity-5 rounded-full"></div>
            <div class="absolute bottom-10 right-10 w-12 h-12 bg-white opacity-5 rounded-full"></div>
            <div class="absolute top-1/2 right-1/4 w-8 h-8 bg-white opacity-5 rounded-full"></div>
            
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 pt-24">
                <div class="text-center">
                    <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                        Status Lamaran Saya
                    </h1>
                    <p class="text-xl text-white opacity-90 max-w-2xl mx-auto">
                        Pantau perkembangan aplikasi dan lamaran kerja Anda
                    </p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-4 pb-12">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Applications -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Total Lamaran</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $applications->total() }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            Total aplikasi yang diajukan
                        </div>
                    </div>
                </div>

                <!-- Pending -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Menunggu Review</p>
                            <p class="text-3xl font-bold text-yellow-600">{{ auth()->user()->applications()->where('status', 'pending')->count() }}</p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            Sedang ditinjau HRD
                        </div>
                    </div>
                </div>

                <!-- Accepted -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Diterima</p>
                            <p class="text-3xl font-bold text-green-600">{{ auth()->user()->applications()->where('status', 'accepted')->count() }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Lolos ke tahap selanjutnya
                        </div>
                    </div>
                </div>

                <!-- Average Score -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Rata-rata Skor</p>
                            <p class="text-3xl font-bold text-purple-600">{{ round(auth()->user()->applications()->avg('experience_score') ?? 0) }}</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        @php $avgScore = round(auth()->user()->applications()->avg('experience_score') ?? 0) @endphp
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $avgScore }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Applications History -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-gray-900">Riwayat Lamaran</h2>
                        <div class="flex items-center space-x-2">
                            <form method="GET" action="{{ route('applicant.applications') }}" class="flex items-center space-x-2">
                                <select name="status" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <option value="">Semua Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="reviewing" {{ request('status') == 'reviewing' ? 'selected' : '' }}>Under Review</option>
                                    <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="divide-y divide-gray-200">
                    @forelse($applications as $application)
                        <div class="p-8 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <!-- Job Title and Company Info -->
                                    <div class="flex items-start justify-between mb-4">
                                        <div>
                                            <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $application->job->title }}</h3>
                                            <p class="text-indigo-600 font-semibold">{{ $application->job->department }} • {{ $application->job->location }}</p>
                                        </div>
                                        <div class="flex items-center space-x-3">
                                            <span class="status-badge {{ $application->getStatusBadgeClass() }}">
                                                {{ $application->getStatusInIndonesian() }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Application Details -->
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                                        <div>
                                            <p class="text-sm font-medium text-gray-600 mb-1">Tanggal Melamar</p>
                                            <p class="text-gray-900">{{ $application->applied_at->format('d M Y') }}</p>
                                            <p class="text-xs text-gray-500">{{ $application->applied_at->diffForHumans() }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-600 mb-1">Experience Score</p>
                                            <div class="flex items-center">
                                                <span class="text-2xl font-bold text-gray-900">{{ $application->experience_score ?? 'N/A' }}</span>
                                                @if($application->experience_score)
                                                    <span class="text-gray-500 ml-1">/100</span>
                                                @endif
                                            </div>
                                            @if($application->experience_score)
                                                <div class="w-24 bg-gray-200 rounded-full h-2 mt-1">
                                                    <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $application->experience_score }}%"></div>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-600 mb-1">Job Type</p>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                {{ ucfirst($application->job->type) }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Cover Letter Preview -->
                                    @if($application->cover_letter)
                                        <div class="mb-6">
                                            <p class="text-sm font-medium text-gray-600 mb-2">Cover Letter</p>
                                            <div class="text-gray-700 text-sm leading-relaxed bg-gray-50 p-4 rounded-lg">
                                                <div id="cover-short-{{ $application->id }}">
                                                    {{ Str::limit($application->cover_letter, 150) }}
                                                    @if(strlen($application->cover_letter) > 150)
                                                        <button onclick="toggleCoverLetter({{ $application->id }})" class="text-indigo-600 hover:text-indigo-800 ml-1 font-medium">
                                                            Lihat selengkapnya
                                                        </button>
                                                    @endif
                                                </div>
                                                @if(strlen($application->cover_letter) > 150)
                                                    <div id="cover-full-{{ $application->id }}" class="hidden">
                                                        {{ $application->cover_letter }}
                                                        <button onclick="toggleCoverLetter({{ $application->id }})" class="text-indigo-600 hover:text-indigo-800 ml-1 font-medium">
                                                            Sembunyikan
                                                        </button>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Admin Notes -->
                                    @if($application->admin_notes && in_array($application->status, ['accepted', 'rejected']))
                                        <div class="mb-6">
                                            <p class="text-sm font-medium text-gray-600 mb-2">Catatan HR</p>
                                            <div class="text-gray-700 text-sm leading-relaxed bg-blue-50 p-4 rounded-lg border-l-4 border-blue-400">
                                                {{ $application->admin_notes }}
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Application Progress -->
                                    <div class="mb-4">
                                        <div class="flex items-center justify-between mb-2">
                                            <p class="text-sm font-medium text-gray-600">Application Progress</p>
                                            <p class="text-xs text-gray-500">Last updated: {{ $application->updated_at->diffForHumans() }}</p>
                                        </div>
                                        
                                        <div class="flex items-center space-x-4">
                                            <!-- Applied -->
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </div>
                                                <span class="ml-2 text-xs font-medium text-gray-700">Applied</span>
                                            </div>
                                            
                                            <div class="flex-1 h-1 bg-gray-200 rounded">
                                                <div class="h-1 bg-green-500 rounded" style="width: {{ $application->status === 'pending' ? '33%' : (in_array($application->status, ['reviewing', 'accepted', 'rejected']) ? '66%' : '100%') }}"></div>
                                            </div>
                                            
                                            <!-- Under Review -->
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 rounded-full {{ in_array($application->status, ['reviewing', 'accepted', 'rejected']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center">
                                                    @if(in_array($application->status, ['reviewing', 'accepted', 'rejected']))
                                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                    @else
                                                        <div class="w-2 h-2 bg-gray-500 rounded-full"></div>
                                                    @endif
                                                </div>
                                                <span class="ml-2 text-xs font-medium text-gray-700">Under Review</span>
                                            </div>
                                            
                                            <div class="flex-1 h-1 bg-gray-200 rounded">
                                                <div class="h-1 {{ in_array($application->status, ['accepted', 'rejected']) ? 'bg-green-500' : 'bg-gray-200' }} rounded"></div>
                                            </div>
                                            
                                            <!-- Decision -->
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 rounded-full {{ in_array($application->status, ['accepted', 'rejected']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center">
                                                    @if(in_array($application->status, ['accepted', 'rejected']))
                                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                    @else
                                                        <div class="w-2 h-2 bg-gray-500 rounded-full"></div>
                                                    @endif
                                                </div>
                                                <span class="ml-2 text-xs font-medium text-gray-700">Decision</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Status Messages -->
                                    @if($application->status === 'reviewing')
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-yellow-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                <div>
                                                    <h4 class="text-sm font-medium text-yellow-800">Sedang Ditinjau</h4>
                                                    <p class="text-sm text-yellow-700">Lamaran Anda sedang dalam proses review oleh tim HRD. Kami akan menghubungi Anda segera.</p>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($application->status === 'accepted')
                                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-green-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                                <div>
                                                    <h4 class="text-sm font-medium text-green-800">Selamat! Lamaran Diterima</h4>
                                                    <p class="text-sm text-green-700">Tim HRD akan menghubungi Anda untuk proses selanjutnya.</p>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($application->status === 'rejected')
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <svg class="w-5 h-5 text-red-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    <div>
                                                        <h4 class="text-sm font-medium text-red-800">Lamaran Ditolak</h4>
                                                        <p class="text-sm text-red-700">Terima kasih atas minat Anda. Tetap semangat untuk mencari peluang lainnya!</p>
                                                    </div>
                                                </div>
                                                <div>
                                                    <a href="{{ route('applicant.jobs') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200">
                                                        Cari Lowongan Lain
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-16 text-center">
                            <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Lamaran</h3>
                            <p class="text-gray-500 mb-6 max-w-md mx-auto">
                                Anda belum mengajukan lamaran pekerjaan. Mari mulai mencari posisi yang sesuai dengan keahlian Anda.
                            </p>
                            <a href="{{ route('applicant.jobs') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 transform hover:scale-105">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Cari Lowongan
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($applications->hasPages())
                    <div class="px-8 py-6 border-t border-gray-200">
                        <div class="flex justify-center">
                            {{ $applications->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function toggleCoverLetter(applicationId) {
            const shortVersion = document.getElementById(`cover-short-${applicationId}`);
            const fullVersion = document.getElementById(`cover-full-${applicationId}`);
            
            if (fullVersion.classList.contains('hidden')) {
                shortVersion.classList.add('hidden');
                fullVersion.classList.remove('hidden');
            } else {
                shortVersion.classList.remove('hidden');
                fullVersion.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>