<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between bg-white rounded-xl p-4 shadow-lg">
            <h2 class="font-bold text-3xl text-gray-800 leading-tight">
                Dashboard
            </h2>
            <div class="text-sm text-gray-600 flex items-center bg-gray-100 px-4 py-2 rounded-full">
                <div class="w-3 h-3 bg-green-500 rounded-full mr-2 animate-pulse"></div>
                <i class="fas fa-calendar-alt mr-2 text-green-600"></i>
                {{ now()->format('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
        <!-- Decorative Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-20 w-64 h-64 bg-gradient-to-r from-pink-300 to-purple-400 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
            <div class="absolute top-40 right-20 w-64 h-64 bg-gradient-to-r from-yellow-300 to-orange-400 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
            <div class="absolute bottom-20 left-40 w-64 h-64 bg-gradient-to-r from-blue-300 to-indigo-400 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000"></div>
        </div>

        <div class="relative py-8 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="mb-8 animate-slide-down">
                        <div class="bg-white border-l-4 border-green-500 rounded-xl shadow-xl p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-check text-white text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-900">Berhasil!</h4>
                                    <p class="text-gray-700">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-8 animate-slide-down">
                        <div class="bg-white border-l-4 border-red-500 rounded-xl shadow-xl p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-red-500 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-exclamation-triangle text-white text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-900">Oops!</h4>
                                    <p class="text-gray-700">{{ session('error') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Hero Welcome Section -->
                <div class="mb-10 animate-float-in">
                    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                        <div class="bg-gradient-to-r from-purple-600 via-blue-600 to-indigo-700 p-10 text-white relative">
                            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full -translate-y-32 translate-x-32"></div>
                            <div class="relative z-10">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="flex items-center mb-4">
                                            <div class="w-16 h-16 bg-yellow-400 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                                                <i class="fas fa-crown text-yellow-800 text-2xl"></i>
                                            </div>
                                            <div>
                                                <h1 class="text-4xl font-bold">Halo, <span class="text-yellow-300">{{ auth()->user()->name }}</span>!</h1>
                                                <p class="text-xl text-purple-100 mt-1">Selamat datang kembali di dashboard karir Anda</p>
                                            </div>
                                        </div>
                                        <p class="text-lg text-blue-100 max-w-2xl mb-6">
                                            Mari wujudkan impian karir dengan memanfaatkan setiap peluang terbaik yang tersedia hari ini.
                                        </p>
                                        <div class="flex flex-wrap gap-3">
                                            <span class="bg-green-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                                <i class="fas fa-check-circle mr-2"></i>Profile Complete
                                            </span>
                                            <span class="bg-blue-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                                <i class="fas fa-shield-alt mr-2"></i>Verified Account
                                            </span>
                                            <span class="bg-pink-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                                <i class="fas fa-star mr-2"></i>Top Candidate
                                            </span>
                                        </div>
                                    </div>
                                    <div class="hidden lg:block">
                                        <div class="relative">
                                            <div class="w-32 h-32 bg-white bg-opacity-20 rounded-full flex items-center justify-center border-4 border-white border-opacity-30">
                                                <i class="fas fa-rocket text-6xl text-white"></i>
                                            </div>
                                            <div class="absolute -top-4 -right-4 w-8 h-8 bg-yellow-400 rounded-full animate-ping"></div>
                                            <div class="absolute -bottom-4 -left-4 w-6 h-6 bg-pink-400 rounded-full animate-bounce"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    <!-- Total Applications -->
                    <div class="animate-float-up" style="animation-delay: 0.1s">
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-paper-plane text-white text-xl"></i>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-3xl font-bold text-gray-900 counter" data-target="{{ $stats['total_applications'] }}">0</p>
                                        <p class="text-sm font-semibold text-gray-600">Total Lamaran</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-blue-600 bg-blue-100 px-3 py-1 rounded-full">
                                        {{ $stats['total_applications'] > 0 ? 'Aktif' : 'Mulai melamar' }}
                                    </span>
                                    <i class="fas fa-trending-up text-green-500 text-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Applications -->
                    <div class="animate-float-up" style="animation-delay: 0.2s">
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-clock text-white text-xl"></i>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-3xl font-bold text-gray-900 counter" data-target="{{ $stats['pending_applications'] }}">0</p>
                                        <p class="text-sm font-semibold text-gray-600">Menunggu Review</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-orange-600 bg-orange-100 px-3 py-1 rounded-full">
                                        {{ $stats['pending_applications'] > 0 ? 'Dalam proses' : 'Tidak ada' }}
                                    </span>
                                    <i class="fas fa-hourglass-half text-orange-500 text-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Accepted Applications -->
                    <div class="animate-float-up" style="animation-delay: 0.3s">
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-check-circle text-white text-xl"></i>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-3xl font-bold text-gray-900 counter" data-target="{{ $stats['accepted_applications'] }}">0</p>
                                        <p class="text-sm font-semibold text-gray-600">Diterima</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-green-600 bg-green-100 px-3 py-1 rounded-full">
                                        {{ $stats['accepted_applications'] > 0 ? 'Selamat!' : 'Terus berusaha' }}
                                    </span>
                                    <i class="fas fa-trophy text-green-500 text-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Average Score -->
                    <div class="animate-float-up" style="animation-delay: 0.4s">
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-star text-white text-xl"></i>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-3xl font-bold text-gray-900 counter" data-target="{{ $stats['avg_score'] ?? 0 }}">0</p>
                                        <p class="text-sm font-semibold text-gray-600">Rata-rata Skor</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-purple-600 bg-purple-100 px-3 py-1 rounded-full">
                                        {{ $stats['avg_score'] > 70 ? 'Excellent' : ($stats['avg_score'] > 50 ? 'Good' : 'Keep improving') }}
                                    </span>
                                    <i class="fas fa-chart-line text-purple-500 text-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                    <!-- Left Column - Recent Applications -->
                    <div class="lg:col-span-3 space-y-8">
                        <!-- Recent Applications -->
                        <div class="animate-float-up" style="animation-delay: 0.5s">
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
                                <div class="p-8 border-b border-gray-100">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Lamaran Terbaru</h3>
                                            <p class="text-gray-600">Pantau progress aplikasi terbaru Anda</p>
                                        </div>
                                        <a href="{{ route('applicant.applications') }}" class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                                            Lihat Semua
                                            <i class="fas fa-arrow-right ml-2"></i>
                                        </a>
                                    </div>
                                </div>
                                @if($recentApplications->count() > 0)
                                    <div class="divide-y divide-gray-100">
                                        @foreach($recentApplications as $index => $application)
                                            <div class="p-6 hover:bg-gray-50 transition-all duration-300" style="animation: slideInFromLeft 0.6s ease-out {{ ($index + 1) * 0.1 }}s both">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center flex-1">
                                                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-4 shadow-md">
                                                            <i class="fas fa-briefcase text-white"></i>
                                                        </div>
                                                        <div class="flex-1">
                                                            <h4 class="text-lg font-bold text-gray-900 mb-1">{{ $application->job->title }}</h4>
                                                            <p class="text-gray-600 mb-2">{{ $application->job->company ?? 'HR Management System' }}</p>
                                                            <div class="flex items-center space-x-4 text-sm">
                                                                <span class="flex items-center text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                                                                    <i class="fas fa-calendar mr-1"></i>
                                                                    {{ $application->applied_at->format('d M Y') }}
                                                                </span>
                                                                @if($application->experience_score)
                                                                    <span class="flex items-center text-yellow-700 bg-yellow-100 px-3 py-1 rounded-full">
                                                                        <i class="fas fa-star mr-1"></i>
                                                                        Skor: {{ $application->experience_score }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ml-6">
                                                        @php
                                                            $statusConfig = [
                                                                'pending' => ['bg' => 'bg-orange-500', 'icon' => 'fas fa-clock', 'label' => 'Pending'],
                                                                'reviewing' => ['bg' => 'bg-blue-500', 'icon' => 'fas fa-eye', 'label' => 'Reviewing'],
                                                                'accepted' => ['bg' => 'bg-green-500', 'icon' => 'fas fa-check', 'label' => 'Diterima'],
                                                                'rejected' => ['bg' => 'bg-red-500', 'icon' => 'fas fa-times', 'label' => 'Ditolak']
                                                            ];
                                                            $config = $statusConfig[$application->status] ?? ['bg' => 'bg-gray-500', 'icon' => 'fas fa-question', 'label' => ucfirst($application->status)];
                                                        @endphp
                                                        <span class="inline-flex items-center px-4 py-2 rounded-lg text-white text-sm font-semibold {{ $config['bg'] }} shadow-md">
                                                            <i class="{{ $config['icon'] }} mr-2"></i>
                                                            {{ $config['label'] }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="p-12 text-center">
                                        <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                            <i class="fas fa-paper-plane text-blue-500 text-3xl"></i>
                                        </div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-3">Mulai Perjalanan Karir Anda</h3>
                                        <p class="text-gray-600 mb-6 max-w-md mx-auto">Belum ada lamaran yang dikirim. Saatnya mencari pekerjaan impian!</p>
                                        <a href="{{ route('applicant.jobs') }}" class="inline-flex items-center bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold px-8 py-3 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                                            <i class="fas fa-search mr-2"></i>
                                            Cari Lowongan Sekarang
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Job Market Insights -->
                        <div class="animate-float-up" style="animation-delay: 0.6s">
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
                                <div class="p-8 border-b border-gray-100">
                                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Insight Pasar Kerja</h3>
                                    <p class="text-gray-600">Analisis terkini tentang kondisi pasar kerja</p>
                                </div>
                                <div class="p-8">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <!-- Active Jobs -->
                                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 border border-blue-200">
                                            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mb-4">
                                                <i class="fas fa-briefcase text-white text-lg"></i>
                                            </div>
                                            <p class="text-2xl font-bold text-gray-900 mb-1 counter" data-target="{{ \App\Models\Job::where('status', 'active')->count() }}">0</p>
                                            <p class="text-sm font-semibold text-gray-700">Lowongan Aktif</p>
                                        </div>

                                        <!-- Success Rate -->
                                        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 border border-green-200">
                                            <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center mb-4">
                                                <i class="fas fa-chart-line text-white text-lg"></i>
                                            </div>
                                            <p class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['accepted_applications'] > 0 ? round(($stats['accepted_applications'] / $stats['total_applications']) * 100) : 0 }}%</p>
                                            <p class="text-sm font-semibold text-gray-700">Tingkat Sukses</p>
                                        </div>

                                        <!-- Your Ranking -->
                                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6 border border-purple-200">
                                            <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center mb-4">
                                                <i class="fas fa-trophy text-white text-lg"></i>
                                            </div>
                                            <p class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['avg_score'] ? 'Top ' . (100 - $stats['avg_score']) . '%' : '-' }}</p>
                                            <p class="text-sm font-semibold text-gray-700">Peringkat Anda</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-4">
                        <!-- Quick Actions - Dipindah ke atas dan dipadatkan -->
                        <div class="animate-float-up" style="animation-delay: 0.7s">
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300">
                                <div class="p-4 border-b border-gray-100">
                                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                                        <div class="w-6 h-6 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-2">
                                            <i class="fas fa-bolt text-white text-xs"></i>
                                        </div>
                                        Aksi Cepat
                                    </h3>
                                </div>
                                <div class="p-3 space-y-2">
                                    <a href="{{ route('applicant.jobs') }}" class="flex items-center p-2 bg-gradient-to-r from-blue-50 to-blue-100 hover:from-blue-100 hover:to-blue-200 rounded-lg border border-blue-200 transition-all duration-200 group">
                                        <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center mr-2 shadow-sm">
                                            <i class="fas fa-search text-white text-xs"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-bold text-gray-900 text-xs">Cari Lowongan</p>
                                            <p class="text-xs text-gray-600">Temukan pekerjaan impian</p>
                                        </div>
                                        <i class="fas fa-chevron-right text-gray-400 group-hover:text-blue-600 text-xs"></i>
                                    </a>

                                    <a href="{{ route('applicant.profile') }}" class="flex items-center p-2 bg-gradient-to-r from-green-50 to-green-100 hover:from-green-100 hover:to-green-200 rounded-lg border border-green-200 transition-all duration-200 group">
                                        <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-2 shadow-sm">
                                            <i class="fas fa-user-edit text-white text-xs"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-bold text-gray-900 text-xs">Edit Profil</p>
                                            <p class="text-xs text-gray-600">Perbarui informasi Anda</p>
                                        </div>
                                        <i class="fas fa-chevron-right text-gray-400 group-hover:text-green-600 text-xs"></i>
                                    </a>

                                    <a href="{{ route('applicant.applications') }}" class="flex items-center p-2 bg-gradient-to-r from-purple-50 to-purple-100 hover:from-purple-100 hover:to-purple-200 rounded-lg border border-purple-200 transition-all duration-200 group">
                                        <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center mr-2 shadow-sm">
                                            <i class="fas fa-file-alt text-white text-xs"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-bold text-gray-900 text-xs">Status Lamaran</p>
                                            <p class="text-xs text-gray-600">Lihat progress aplikasi</p>
                                        </div>
                                        <i class="fas fa-chevron-right text-gray-400 group-hover:text-purple-600 text-xs"></i>
                                    </a>

                                    @if($stats['total_experience'] > 0)
                                        <a href="{{ route('applicant.recommendations') }}" class="flex items-center p-2 bg-gradient-to-r from-orange-50 to-orange-100 hover:from-orange-100 hover:to-orange-200 rounded-lg border border-orange-200 transition-all duration-200 group">
                                            <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center mr-2 shadow-sm">
                                                <i class="fas fa-lightbulb text-white text-xs"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-bold text-gray-900 text-xs">Rekomendasi</p>
                                                <p class="text-xs text-gray-600">Pekerjaan yang cocok</p>
                                            </div>
                                            <i class="fas fa-chevron-right text-gray-400 group-hover:text-orange-600 text-xs"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Progress Karir - Dipadatkan -->
                        <div class="animate-float-up" style="animation-delay: 0.8s">
                            <div class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 rounded-2xl shadow-xl text-white overflow-hidden relative">
                                <div class="relative p-4">
                                    <div class="flex items-center justify-between mb-3">
                                        <h3 class="text-sm font-bold flex items-center">
                                            <div class="w-6 h-6 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-2">
                                                <i class="fas fa-chart-line text-xs"></i>
                                            </div>
                                            Progress Karir
                                        </h3>
                                        <div class="w-5 h-5 bg-yellow-400 rounded-full flex items-center justify-center">
                                            <i class="fas fa-star text-yellow-800 text-xs"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="space-y-3">
                                        <!-- Application Activity -->
                                        <div>
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-xs font-semibold text-indigo-100">Aktivitas Melamar</span>
                                                <span class="text-xs font-bold bg-white bg-opacity-20 px-2 py-1 rounded-full">{{ $stats['total_applications'] }}/10</span>
                                            </div>
                                            <div class="w-full bg-white bg-opacity-20 rounded-full h-1.5">
                                                <div class="bg-gradient-to-r from-yellow-400 to-orange-400 h-1.5 rounded-full transition-all duration-1000" style="width: {{ min(($stats['total_applications'] / 10) * 100, 100) }}%"></div>
                                            </div>
                                        </div>

                                        <!-- Success Rate -->
                                        <div>
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-xs font-semibold text-indigo-100">Tingkat Keberhasilan</span>
                                                <span class="text-xs font-bold bg-white bg-opacity-20 px-2 py-1 rounded-full">{{ $stats['accepted_applications'] > 0 ? round(($stats['accepted_applications'] / $stats['total_applications']) * 100) : 0 }}%</span>
                                            </div>
                                            <div class="w-full bg-white bg-opacity-20 rounded-full h-1.5">
                                                <div class="bg-gradient-to-r from-green-400 to-emerald-400 h-1.5 rounded-full transition-all duration-1000" style="width: {{ $stats['accepted_applications'] > 0 ? round(($stats['accepted_applications'] / $stats['total_applications']) * 100) : 0 }}%"></div>
                                            </div>
                                        </div>

                                        <!-- Score Progress -->
                                        <div>
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-xs font-semibold text-indigo-100">Skor Rata-rata</span>
                                                <span class="text-xs font-bold bg-white bg-opacity-20 px-2 py-1 rounded-full">{{ $stats['avg_score'] ?? 0 }}/100</span>
                                            </div>
                                            <div class="w-full bg-white bg-opacity-20 rounded-full h-1.5">
                                                <div class="bg-gradient-to-r from-purple-400 to-pink-400 h-1.5 rounded-full transition-all duration-1000" style="width: {{ $stats['avg_score'] ?? 0 }}%"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Achievement badges -->
                                    <div class="mt-3 pt-3 border-t border-white border-opacity-20">
                                        <div class="flex flex-wrap gap-1 justify-center">
                                            @if($stats['total_applications'] >= 5)
                                                <span class="bg-white bg-opacity-20 px-2 py-1 rounded-full text-xs font-semibold">
                                                    <i class="fas fa-fire mr-1"></i>Active
                                                </span>
                                            @endif
                                            @if($stats['accepted_applications'] > 0)
                                                <span class="bg-white bg-opacity-20 px-2 py-1 rounded-full text-xs font-semibold">
                                                    <i class="fas fa-trophy mr-1"></i>Winner
                                                </span>
                                            @endif
                                            @if($stats['avg_score'] >= 70)
                                                <span class="bg-white bg-opacity-20 px-2 py-1 rounded-full text-xs font-semibold">
                                                    <i class="fas fa-star mr-1"></i>Top
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Experience Summary - Dipadatkan -->
                        <div class="animate-float-up" style="animation-delay: 0.9s">
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300">
                                <div class="p-4 text-center">
                                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                                        <i class="fas fa-briefcase text-white text-sm"></i>
                                    </div>
                                    <p class="text-xl font-bold text-gray-900 mb-1 counter" data-target="{{ $stats['total_experience'] }}">0</p>
                                    <p class="text-gray-600 font-semibold mb-3 text-xs">Tahun Pengalaman</p>
                                    
                                    @if($stats['total_experience'] == 0)
                                        <div class="bg-blue-50 rounded-lg p-2 border border-blue-200">
                                            <p class="text-xs text-blue-800 mb-2">Mulai tambahkan pengalaman kerja Anda</p>
                                            <a href="{{ route('applicant.profile') }}" class="inline-flex items-center bg-blue-500 text-white px-2 py-1 rounded text-xs font-semibold hover:bg-blue-600 transition-colors">
                                                <i class="fas fa-plus mr-1"></i>
                                                Tambah Pengalaman
                                            </a>
                                        </div>
                                    @else
                                        <div class="bg-green-50 rounded-lg p-2 border border-green-200">
                                            <p class="text-xs text-green-800 font-semibold">Pengalaman yang solid untuk berkarir!</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Recommended Jobs - Dipadatkan -->
                        @if($recommendedJobs->count() > 0)
                            <div class="animate-float-up" style="animation-delay: 1s">
                                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300">
                                    <div class="p-3 border-b border-gray-100">
                                        <div class="flex justify-between items-center">
                                            <h3 class="text-sm font-bold text-gray-900">Rekomendasi</h3>
                                            <a href="{{ route('applicant.recommendations') }}" class="text-orange-600 hover:text-orange-700 font-semibold text-xs">
                                                Semua
                                                <i class="fas fa-arrow-right ml-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="divide-y divide-gray-100">
                                        @foreach($recommendedJobs->take(2) as $job)
                                            <div class="p-3 hover:bg-gray-50 transition-colors">
                                                <div class="flex items-start justify-between">
                                                    <div class="flex-1">
                                                        <h4 class="font-bold text-gray-900 mb-1 text-xs">{{ $job->title }}</h4>
                                                        <p class="text-gray-600 text-xs mb-1">{{ $job->department }}</p>
                                                        <div class="flex items-center text-xs text-gray-500 bg-gray-100 px-1 py-0.5 rounded w-fit">
                                                            <i class="fas fa-map-marker-alt mr-1"></i>
                                                            {{ $job->location }}
                                                        </div>
                                                    </div>
                                                    <div class="ml-2">
                                                        @php
                                                            $hasApplied = $job->applications->where('user_id', auth()->id())->count() > 0;
                                                        @endphp
                                                        @if($hasApplied)
                                                            <span class="text-xs bg-gray-200 text-gray-700 px-2 py-1 rounded-full font-semibold">
                                                                Applied
                                                            </span>
                                                        @else
                                                            <a href="{{ route('applicant.jobs') }}?job={{ $job->id }}" class="text-xs bg-orange-500 hover:bg-orange-600 text-white px-2 py-1 rounded-full font-semibold transition-colors">
                                                                View
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Smart Tips - Dipadatkan -->
                        <div class="animate-float-up" style="animation-delay: 1.1s">
                            <div class="bg-gradient-to-br from-slate-700 to-slate-800 rounded-2xl shadow-lg text-white">
                                <div class="p-4">
                                    <div class="flex items-start">
                                        <div class="w-8 h-8 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-3">
                                            <i class="fas fa-lightbulb text-sm"></i>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-sm font-bold mb-2 flex items-center">
                                                Smart Tips
                                                <span class="ml-2 text-xs bg-white bg-opacity-20 px-2 py-1 rounded-full">AI</span>
                                            </h3>
                                            @if($stats['total_applications'] == 0)
                                                <p class="text-slate-200 mb-2 text-xs">Profil Anda sudah siap! Saatnya mulai melamar pekerjaan yang sesuai dengan skill dan pengalaman Anda.</p>
                                                <div class="flex items-center text-xs bg-white bg-opacity-10 rounded-lg p-2">
                                                    <i class="fas fa-rocket mr-2"></i>
                                                    <span>Follow up setelah 1-2 minggu</span>
                                                </div>
                                            @elseif($stats['pending_applications'] > 0)
                                                <p class="text-slate-200 mb-2 text-xs">{{ $stats['pending_applications'] }} lamaran sedang diproses. Manfaatkan waktu ini untuk memperbaiki CV dan mencari peluang lain.</p>
                                                <div class="flex items-center text-xs bg-white bg-opacity-10 rounded-lg p-2">
                                                    <i class="fas fa-clock mr-2"></i>
                                                    <span>Follow up setelah 1-2 minggu</span>
                                                </div>
                                            @elseif($stats['accepted_applications'] > 0)
                                                <p class="text-slate-200 mb-2 text-xs">Selamat! Anda telah diterima di {{ $stats['accepted_applications'] }} tempat. Pertimbangkan untuk negosiasi salary atau benefit.</p>
                                                <div class="flex items-center text-xs bg-white bg-opacity-10 rounded-lg p-2">
                                                    <i class="fas fa-handshake mr-2"></i>
                                                    <span>Waktu yang tepat untuk bernegosiasi</span>
                                                </div>
                                            @else
                                                <p class="text-slate-200 mb-2 text-xs">Terus tingkatkan skill dan jaringan profesional. Pertimbangkan untuk mengikuti kursus online atau webinar industri.</p>
                                                <div class="flex items-center text-xs bg-white bg-opacity-10 rounded-lg p-2">
                                                    <i class="fas fa-graduation-cap mr-2"></i>
                                                    <span>Investasi dalam skill development</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        
        @keyframes float-in {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        @keyframes float-up {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slide-down {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInFromLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }
        
        .animate-float-in {
            animation: float-in 0.8s ease-out forwards;
        }
        
        .animate-float-up {
            animation: float-up 0.6s ease-out forwards;
        }
        
        .animate-slide-down {
            animation: slide-down 0.6s ease-out forwards;
        }
        
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        
        .animation-delay-4000 {
            animation-delay: 4s;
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

            // Intersection Observer for animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animationPlayState = 'running';
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.animate-float-up').forEach(el => {
                el.style.animationPlayState = 'paused';
                observer.observe(el);
            });
        });
    </script>
</x-app-layout>