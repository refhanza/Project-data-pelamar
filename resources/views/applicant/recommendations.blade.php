@extends('layouts.main')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Rekomendasi Pekerjaan</h1>
            <p class="mt-2 text-gray-600">Lowongan pekerjaan yang cocok dengan profil dan pengalaman Anda</p>
        </div>

        <!-- User Experience Summary -->
        <div class="bg-white shadow-sm rounded-lg p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Profil Pengalaman Anda</h3>
                    <p class="text-gray-600">Total pengalaman kerja: <span class="font-medium text-indigo-600">{{ number_format($totalExperience, 1) }} tahun</span></p>
                </div>
                <div class="text-right">
                    <a href="{{ route('applicant.profile') }}" class="inline-flex items-center px-4 py-2 border border-indigo-300 rounded-md text-sm font-medium text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition-colors">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Profil
                    </a>
                </div>
            </div>
        </div>

        @if($recommendedJobs->count() > 0)
            <!-- Recommended Jobs Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($recommendedJobs as $job)
                    <div class="bg-white shadow-sm rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                        <div class="p-6">
                            <!-- Job Header -->
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $job->title }}</h3>
                                    <p class="text-sm text-gray-600">{{ $job->department }}</p>
                                </div>
                                @php
                                    $hasApplied = $job->applications->where('user_id', auth()->id())->count() > 0;
                                @endphp
                                @if($hasApplied)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check mr-1"></i>
                                        Applied
                                    </span>
                                @endif
                            </div>

                            <!-- Job Details -->
                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-map-marker-alt w-4 h-4 mr-2"></i>
                                    {{ $job->location }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-briefcase w-4 h-4 mr-2"></i>
                                    {{ ucfirst($job->type) }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-clock w-4 h-4 mr-2"></i>
                                    Min. {{ $job->min_experience }} tahun pengalaman
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-dollar-sign w-4 h-4 mr-2"></i>
                                    Rp {{ number_format($job->min_salary, 0, ',', '.') }} - Rp {{ number_format($job->max_salary, 0, ',', '.') }}
                                </div>
                            </div>

                            <!-- Job Description Preview -->
                            <div class="mb-4">
                                <p class="text-sm text-gray-700 line-clamp-3">
                                    {{ Str::limit($job->description, 120) }}
                                </p>
                            </div>

                            <!-- Match Score -->
                            @php
                                $matchScore = min(100, max(50, 100 - abs($totalExperience - $job->min_experience) * 10));
                            @endphp
                            <div class="mb-4">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-xs font-medium text-gray-700">Match Score</span>
                                    <span class="text-xs font-medium text-indigo-600">{{ $matchScore }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-indigo-600 h-1.5 rounded-full transition-all duration-300" style="width: {{ $matchScore }}%"></div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex space-x-2">
                                <a href="{{ route('applicant.jobs') }}?job_id={{ $job->id }}" 
                                   class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-eye mr-1"></i>
                                    Detail
                                </a>
                                @if(!$hasApplied)
                                    <button onclick="openApplyModal({{ $job->id }}, '{{ $job->title }}')"
                                            class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-transparent rounded-md text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                                        <i class="fas fa-paper-plane mr-1"></i>
                                        Lamar
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination or Load More -->
            <div class="mt-8 text-center">
                <a href="{{ route('applicant.jobs') }}" 
                   class="inline-flex items-center px-6 py-3 border border-indigo-300 rounded-md text-base font-medium text-indigo-700 bg-white hover:bg-indigo-50 transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    Lihat Semua Lowongan
                </a>
            </div>

        @else
            <!-- No Recommendations -->
            <div class="bg-white shadow-sm rounded-lg p-12 text-center">
                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-search text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Rekomendasi</h3>
                <p class="text-gray-600 mb-6 max-w-md mx-auto">
                    Saat ini belum ada lowongan yang cocok dengan profil Anda. Lengkapi profil dan skills untuk mendapatkan rekomendasi yang lebih baik.
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('applicant.profile') }}" 
                       class="inline-flex items-center px-4 py-2 border border-transparent rounded-md text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                        <i class="fas fa-user-edit mr-2"></i>
                        Lengkapi Profil
                    </a>
                    <a href="{{ route('applicant.jobs') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                        <i class="fas fa-briefcase mr-2"></i>
                        Browse Semua Jobs
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Apply Modal -->
<div id="applyModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Lamar Pekerjaan</h3>
            <p id="jobTitle" class="text-gray-600 mb-4"></p>
            
            <form id="applyForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="cover_letter" class="block text-sm font-medium text-gray-700 mb-2">
                        Cover Letter <span class="text-red-500">*</span>
                    </label>
                    <textarea id="cover_letter" name="cover_letter" rows="6" required
                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                              placeholder="Tuliskan cover letter Anda di sini... (minimal 50 karakter)"></textarea>
                    <p class="mt-1 text-sm text-gray-500">Minimal 50 karakter, maksimal 2000 karakter</p>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="closeApplyModal()" 
                            class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 border border-transparent rounded-md text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                        <i class="fas fa-paper-plane mr-1"></i>
                        Kirim Lamaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openApplyModal(jobId, jobTitle) {
        document.getElementById('applyModal').classList.remove('hidden');
        document.getElementById('jobTitle').textContent = 'Melamar untuk posisi: ' + jobTitle;
        document.getElementById('applyForm').action = `/applicant/jobs/${jobId}/apply`;
    }

    function closeApplyModal() {
        document.getElementById('applyModal').classList.add('hidden');
        document.getElementById('applyForm').reset();
    }

    // Close modal when clicking outside
    document.getElementById('applyModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeApplyModal();
        }
    });

    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeApplyModal();
        }
    });
</script>

<style>
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection