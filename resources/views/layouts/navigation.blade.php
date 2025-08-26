<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @if(auth()->user()->isApplicant())
                        <!-- Applicant Navigation -->
                        <x-nav-link :href="route('applicant.dashboard')" :active="request()->routeIs('applicant.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('applicant.jobs')" :active="request()->routeIs('applicant.jobs')">
                            {{ __('Cari Lowongan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('applicant.applications')" :active="request()->routeIs('applicant.applications*')">
                            {{ __('Lamaran Saya') }}
                        </x-nav-link>
                        <x-nav-link :href="route('applicant.profile')" :active="request()->routeIs('applicant.profile')">
                            {{ __('Profil') }}
                        </x-nav-link>
                        <x-nav-link :href="route('applicant.my-profile')" :active="request()->routeIs('applicant.my-profile')">
                            {{ __('Lihat Profil Saya') }}
                        </x-nav-link>
                    @elseif(auth()->user()->isAdmin())
                        <!-- Admin Navigation -->
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.jobs.index')" :active="request()->routeIs('admin.jobs*')">
                            {{ __('Kelola Lowongan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.applications.index')" :active="request()->routeIs('admin.applications*')">
                            {{ __('Kelola Lamaran') }}
                        </x-nav-link>
                    @else
                        <!-- Default Navigation -->
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Notification Badge for Applicants -->
                @if(auth()->user()->isApplicant())
                    @php
                        $pendingCount = auth()->user()->applications()->where('status', 'pending')->count();
                    @endphp
                    @if($pendingCount > 0)
                        <div class="relative mr-4">
                            <a href="{{ route('applicant.applications') }}" class="flex items-center text-gray-500 hover:text-gray-700 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5-5-5h5V3h0v14z"></path>
                                </svg>
                                @if($pendingCount > 0)
                                    <span class="absolute -top-2 -right-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
                                        {{ $pendingCount }}
                                    </span>
                                @endif
                            </a>
                        </div>
                    @endif
                @endif

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1 text-xs text-gray-400">
                                ({{ ucfirst(Auth::user()->role) }})
                            </div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if(auth()->user()->isApplicant())
                            <!-- Applicant Dropdown Menu -->
                            <x-dropdown-link :href="route('applicant.my-profile')">
                                <i class="fas fa-user-circle mr-2"></i>
                                {{ __('Lihat Profil Saya') }}
                            </x-dropdown-link>
                            
                            <x-dropdown-link :href="route('applicant.profile')">
                                <i class="fas fa-user-edit mr-2"></i>
                                {{ __('Edit Profil') }}
                            </x-dropdown-link>
                            
                            @if(auth()->user()->applicant && auth()->user()->applicant->cv_path)
                                <x-dropdown-link :href="route('applicant.cv.download')">
                                    <i class="fas fa-download mr-2"></i>
                                    {{ __('Download CV') }}
                                </x-dropdown-link>
                            @endif
                            
                            <x-dropdown-link :href="route('applicant.recommendations')">
                                <i class="fas fa-lightbulb mr-2"></i>
                                {{ __('Rekomendasi Pekerjaan') }}
                            </x-dropdown-link>
                            
                            <div class="border-t border-gray-100"></div>
                        @endif

                        <x-dropdown-link :href="route('profile.edit')">
                            <i class="fas fa-cog mr-2"></i>
                            {{ __('Pengaturan Akun') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @if(auth()->user()->isApplicant())
                <!-- Applicant Mobile Navigation -->
                <x-responsive-nav-link :href="route('applicant.dashboard')" :active="request()->routeIs('applicant.dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('applicant.jobs')" :active="request()->routeIs('applicant.jobs')">
                    {{ __('Cari Lowongan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('applicant.applications')" :active="request()->routeIs('applicant.applications*')">
                    {{ __('Lamaran Saya') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('applicant.profile')" :active="request()->routeIs('applicant.profile')">
                    {{ __('Profil') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('applicant.my-profile')" :active="request()->routeIs('applicant.my-profile')">
                    {{ __('Lihat Profil Saya') }}
                </x-responsive-nav-link>
            @elseif(auth()->user()->isAdmin())
                <!-- Admin Mobile Navigation -->
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.jobs.index')" :active="request()->routeIs('admin.jobs*')">
                    {{ __('Kelola Lowongan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.applications.index')" :active="request()->routeIs('admin.applications*')">
                    {{ __('Kelola Lamaran') }}
                </x-responsive-nav-link>
            @else
                <!-- Default Mobile Navigation -->
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                <div class="text-xs text-gray-400 mt-1">{{ ucfirst(Auth::user()->role) }}</div>
            </div>

            <div class="mt-3 space-y-1">
                @if(auth()->user()->isApplicant())
                    <x-responsive-nav-link :href="route('applicant.my-profile')">
                        {{ __('Lihat Profil Saya') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('applicant.profile')">
                        {{ __('Edit Profil') }}
                    </x-responsive-nav-link>
                @endif
                
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Pengaturan Akun') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>