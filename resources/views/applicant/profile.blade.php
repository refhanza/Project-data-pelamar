<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    Complete Your Profile
                </h2>
                <p class="mt-1 text-sm text-gray-600">Build a compelling profile to increase your chances of getting hired</p>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('applicant.my-profile') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Preview Profile
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-8 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl p-4 shadow-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 rounded-xl p-4 shadow-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Profile Completion Card -->
                    <div class="bg-white rounded-2xl shadow-lg border p-6">
                        <div class="text-center mb-6">
                            @if($applicant->photo_path)
                                <img src="{{ $applicant->photo_url }}" alt="Profile Photo" 
                                     class="w-20 h-20 rounded-full object-cover mx-auto border-4 border-white shadow-lg">
                            @else
                                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center mx-auto shadow-lg border-4 border-white">
                                    <span class="text-white font-bold text-2xl">
                                        {{ substr($user->name, 0, 1) }}
                                    </span>
                                </div>
                            @endif
                            <h3 class="mt-4 text-lg font-bold text-gray-900">{{ $user->name }}</h3>
                            <p class="text-sm text-gray-600">{{ $user->email }}</p>
                        </div>

                        @php
                            $completion = $applicant->profile_completion ?? 0;
                        @endphp
                        
                        <!-- Progress Circle -->
                        <div class="relative flex items-center justify-center mb-4">
                            <svg class="w-24 h-24 transform -rotate-90" viewBox="0 0 36 36">
                                <path class="text-gray-200" stroke="currentColor" stroke-width="3" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"></path>
                                <path class="{{ $completion >= 80 ? 'text-green-500' : ($completion >= 60 ? 'text-yellow-500' : 'text-red-500') }}" stroke="currentColor" stroke-width="3" stroke-linecap="round" fill="none" stroke-dasharray="{{ $completion }}, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"></path>
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="text-2xl font-bold text-gray-900">{{ $completion }}%</span>
                            </div>
                        </div>

                        <div class="text-center">
                            <h4 class="font-semibold text-gray-900 mb-2">Profile Completion</h4>
                            @if($completion < 100)
                                <p class="text-sm text-gray-600 mb-4">Complete all sections to boost your profile!</p>
                            @else
                                <p class="text-sm text-green-600 mb-4">Perfect! Your profile is complete</p>
                            @endif
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="bg-white rounded-2xl shadow-lg border p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Your Stats</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-blue-50 rounded-xl">
                                <span class="text-sm text-gray-600">Experience</span>
                                <span class="text-lg font-bold text-blue-600">{{ number_format($user->experiences()->sum('years'), 1) }}y</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-green-50 rounded-xl">
                                <span class="text-sm text-gray-600">Applications</span>
                                <span class="text-lg font-bold text-green-600">{{ $user->applications()->count() }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-xl">
                                <span class="text-sm text-gray-600">Pending</span>
                                <span class="text-lg font-bold text-yellow-600">{{ $user->applications()->where('status', 'pending')->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-2xl shadow-lg border overflow-hidden">
                        <!-- Form Header -->
                        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-6">
                            <h3 class="text-xl font-bold text-white">Profile Information</h3>
                            <p class="text-blue-100">Tell us about yourself to create an impressive profile</p>
                        </div>

                        <form action="{{ route('applicant.profile.update') }}" method="POST" enctype="multipart/form-data" class="p-8">
                            @csrf
                            
                            <!-- Personal Information -->
                            <div class="mb-10">
                                <h4 class="text-lg font-bold text-gray-900 mb-6">Personal Information</h4>
                                
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                    <!-- Phone -->
                                    <div class="space-y-2">
                                        <label for="phone" class="block text-sm font-semibold text-gray-700">
                                            Phone Number <span class="text-red-500">*</span>
                                        </label>
                                        <input type="tel" name="phone" id="phone" value="{{ old('phone', $applicant->phone) }}" 
                                               class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200 @error('phone') border-red-500 ring-2 ring-red-200 @enderror"
                                               placeholder="Enter your phone number">
                                        @error('phone')
                                            <p class="text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Date of Birth -->
                                    <div class="space-y-2">
                                        <label for="date_of_birth" class="block text-sm font-semibold text-gray-700">
                                            Date of Birth <span class="text-red-500">*</span>
                                        </label>
                                        <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', $applicant->date_of_birth?->format('Y-m-d')) }}" 
                                               class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200 @error('date_of_birth') border-red-500 ring-2 ring-red-200 @enderror">
                                        @error('date_of_birth')
                                            <p class="text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Gender -->
                                    <div class="space-y-2">
                                        <label for="gender" class="block text-sm font-semibold text-gray-700">
                                            Gender <span class="text-red-500">*</span>
                                        </label>
                                        <select name="gender" id="gender" class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200 appearance-none @error('gender') border-red-500 ring-2 ring-red-200 @enderror">
                                            <option value="">Select gender</option>
                                            <option value="male" {{ old('gender', $applicant->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ old('gender', $applicant->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                            <option value="other" {{ old('gender', $applicant->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('gender')
                                            <p class="text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Nationality -->
                                    <div class="space-y-2">
                                        <label for="nationality" class="block text-sm font-semibold text-gray-700">
                                            Nationality <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="nationality" id="nationality" value="{{ old('nationality', $applicant->nationality) }}" 
                                               class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200 @error('nationality') border-red-500 ring-2 ring-red-200 @enderror"
                                               placeholder="e.g., Indonesian">
                                        @error('nationality')
                                            <p class="text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Religion -->
                                    <div class="space-y-2">
                                        <label for="religion" class="block text-sm font-semibold text-gray-700">Religion</label>
                                        <input type="text" name="religion" id="religion" value="{{ old('religion', $applicant->religion) }}" 
                                               class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200"
                                               placeholder="Your religion">
                                    </div>

                                    <!-- Marital Status -->
                                    <div class="space-y-2">
                                        <label for="marital_status" class="block text-sm font-semibold text-gray-700">Marital Status</label>
                                        <select name="marital_status" id="marital_status" class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200 appearance-none">
                                            <option value="">Select status</option>
                                            <option value="single" {{ old('marital_status', $applicant->marital_status) == 'single' ? 'selected' : '' }}>Single</option>
                                            <option value="married" {{ old('marital_status', $applicant->marital_status) == 'married' ? 'selected' : '' }}>Married</option>
                                            <option value="divorced" {{ old('marital_status', $applicant->marital_status) == 'divorced' ? 'selected' : '' }}>Divorced</option>
                                            <option value="widowed" {{ old('marital_status', $applicant->marital_status) == 'widowed' ? 'selected' : '' }}>Widowed</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Address -->
                                <div class="mt-6 space-y-2">
                                    <label for="address" class="block text-sm font-semibold text-gray-700">
                                        Complete Address <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="address" id="address" rows="3" 
                                              class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200 resize-none @error('address') border-red-500 ring-2 ring-red-200 @enderror"
                                              placeholder="Enter your complete address">{{ old('address', $applicant->address) }}</textarea>
                                    @error('address')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Professional Information -->
                            <div class="mb-10">
                                <h4 class="text-lg font-bold text-gray-900 mb-6">Professional Information</h4>
                                
                                <!-- Education -->
                                <div class="mb-6 space-y-2">
                                    <label for="education" class="block text-sm font-semibold text-gray-700">
                                        Education <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="education" id="education" rows="3" 
                                              class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200 resize-none @error('education') border-red-500 ring-2 ring-red-200 @enderror"
                                              placeholder="e.g., Bachelor of Computer Science - ABC University (2018-2022)">{{ old('education', $applicant->education) }}</textarea>
                                    @error('education')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Skills -->
                                <div class="mb-6 space-y-2">
                                    <label for="skills" class="block text-sm font-semibold text-gray-700">
                                        Skills <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="skills" id="skills" rows="3" 
                                              class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200 resize-none @error('skills') border-red-500 ring-2 ring-red-200 @enderror"
                                              placeholder="e.g., JavaScript, React, Node.js, MySQL, Git">{{ old('skills', $applicant->skills) }}</textarea>
                                    <p class="text-xs text-gray-500">Separate each skill with a comma</p>
                                    @error('skills')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Summary -->
                                <div class="mb-6 space-y-2">
                                    <label for="summary" class="block text-sm font-semibold text-gray-700">
                                        Professional Summary <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="summary" id="summary" rows="4" 
                                              class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200 resize-none @error('summary') border-red-500 ring-2 ring-red-200 @enderror"
                                              placeholder="Tell us about yourself, your experience, and career goals...">{{ old('summary', $applicant->summary) }}</textarea>
                                    <p class="text-xs text-gray-500">Minimum 50 characters</p>
                                    @error('summary')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Social Links -->
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label for="linkedin_url" class="block text-sm font-semibold text-gray-700">LinkedIn URL</label>
                                        <input type="url" name="linkedin_url" id="linkedin_url" value="{{ old('linkedin_url', $applicant->linkedin_url) }}" 
                                               class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200"
                                               placeholder="https://linkedin.com/in/username">
                                    </div>

                                    <div class="space-y-2">
                                        <label for="portfolio_url" class="block text-sm font-semibold text-gray-700">Portfolio URL</label>
                                        <input type="url" name="portfolio_url" id="portfolio_url" value="{{ old('portfolio_url', $applicant->portfolio_url) }}" 
                                               class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200"
                                               placeholder="https://yourportfolio.com">
                                    </div>
                                </div>
                            </div>

                            <!-- Emergency Contact -->
                            <div class="mb-10">
                                <h4 class="text-lg font-bold text-gray-900 mb-6">Emergency Contact</h4>
                                
                                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                    <div class="space-y-2">
                                        <label for="emergency_contact_name" class="block text-sm font-semibold text-gray-700">Full Name</label>
                                        <input type="text" name="emergency_contact_name" id="emergency_contact_name" value="{{ old('emergency_contact_name', $applicant->emergency_contact_name) }}" 
                                               class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200"
                                               placeholder="Emergency contact name">
                                    </div>

                                    <div class="space-y-2">
                                        <label for="emergency_contact_phone" class="block text-sm font-semibold text-gray-700">Phone Number</label>
                                        <input type="tel" name="emergency_contact_phone" id="emergency_contact_phone" value="{{ old('emergency_contact_phone', $applicant->emergency_contact_phone) }}" 
                                               class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200"
                                               placeholder="Emergency contact phone">
                                    </div>

                                    <div class="space-y-2">
                                        <label for="emergency_contact_relation" class="block text-sm font-semibold text-gray-700">Relationship</label>
                                        <input type="text" name="emergency_contact_relation" id="emergency_contact_relation" value="{{ old('emergency_contact_relation', $applicant->emergency_contact_relation) }}" 
                                               class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200"
                                               placeholder="e.g., Parent, Spouse, Sibling">
                                    </div>
                                </div>
                            </div>

                            <!-- File Upload -->
                            <div class="mb-10">
                                <h4 class="text-lg font-bold text-gray-900 mb-6">Upload Documents</h4>
                                
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                    <!-- Photo Upload -->
                                    <div class="bg-blue-50 rounded-2xl p-6 border border-blue-100">
                                        <h5 class="font-bold text-gray-900 mb-4">Profile Photo</h5>
                                        
                                        @if($applicant->photo_path)
                                            <div class="mb-4 bg-white rounded-xl p-4">
                                                <div class="flex items-center space-x-4">
                                                    <img src="{{ $applicant->photo_url }}" alt="Current Photo" 
                                                         class="w-16 h-16 rounded-xl object-cover border-2 border-gray-200">
                                                    <div class="flex-1">
                                                        <p class="text-sm font-semibold text-gray-900">Current photo</p>
                                                        <button type="button" onclick="deleteFile('photo')" 
                                                                class="text-xs text-red-600 hover:text-red-800 font-medium mt-1">
                                                            Remove
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="relative">
                                            <input type="file" name="photo" id="photo" accept="image/jpeg,image/jpg,image/png" 
                                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                            
                                            <div class="border-2 border-dashed border-blue-300 rounded-xl p-6 text-center hover:border-blue-400 hover:bg-blue-50/50 transition-all duration-300">
                                                <svg class="w-12 h-12 text-blue-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <p class="text-sm font-semibold text-gray-700">Click to upload</p>
                                                <p class="text-xs text-gray-500">JPEG, JPG, PNG (Max: 2MB)</p>
                                            </div>
                                        </div>

                                        @error('photo')
                                            <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- CV Upload -->
                                    <div class="bg-green-50 rounded-2xl p-6 border border-green-100">
                                        <h5 class="font-bold text-gray-900 mb-4">CV/Resume</h5>
                                        
                                        @if($applicant->cv_path)
                                            <div class="mb-4 bg-white rounded-xl p-4">
                                                <div class="flex items-center space-x-4">
                                                    <div class="w-16 h-16 bg-red-100 rounded-xl flex items-center justify-center">
                                                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-sm font-semibold text-gray-900">{{ $applicant->cv_filename }}</p>
                                                        <div class="flex space-x-3 mt-2">
                                                            <a href="{{ route('applicant.cv.preview') }}" target="_blank" 
                                                               class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                                                Preview
                                                            </a>
                                                            <button type="button" onclick="deleteFile('cv')" 
                                                                    class="text-xs text-red-600 hover:text-red-800 font-medium">
                                                                Remove
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="relative">
                                            <input type="file" name="cv" id="cv" accept=".pdf,.doc,.docx" 
                                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                            
                                            <div class="border-2 border-dashed border-green-300 rounded-xl p-6 text-center hover:border-green-400 hover:bg-green-50/50 transition-all duration-300">
                                                <svg class="w-12 h-12 text-green-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                <p class="text-sm font-semibold text-gray-700">Click to upload</p>
                                                <p class="text-xs text-gray-500">PDF, DOC, DOCX (Max: 5MB)</p>
                                            </div>
                                        </div>

                                        @error('cv')
                                            <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="flex justify-end pt-8 border-t border-gray-200">
                                <button type="submit" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Save Profile
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Experience Modal -->
    <div id="experienceModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-6 border w-11/12 md:w-3/4 lg:w-1/2 max-w-2xl shadow-2xl rounded-2xl bg-white">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-900">Add Work Experience</h3>
                <button onclick="closeExperienceModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <form id="experienceForm" method="POST" action="{{ route('applicant.experience.store') }}">
                @csrf
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Job Title <span class="text-red-500">*</span></label>
                            <input type="text" name="job_title" required 
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200"
                                   placeholder="e.g., Software Developer">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Company <span class="text-red-500">*</span></label>
                            <input type="text" name="company" required 
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200"
                                   placeholder="Company name">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">Start Date <span class="text-red-500">*</span></label>
                            <input type="date" name="start_date" required 
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">End Date</label>
                            <input type="date" name="end_date" 
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200">
                            <p class="text-xs text-gray-500">Leave empty if currently working</p>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">Job Description</label>
                        <textarea name="description" rows="4" 
                                  class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 bg-gray-50/50 transition-all duration-200 resize-none"
                                  placeholder="Describe your responsibilities and achievements..."></textarea>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <button type="button" onclick="closeExperienceModal()" 
                            class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-colors">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                        Add Experience
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Experience Modal Functions
        function openExperienceModal() {
            document.getElementById('experienceModal').classList.remove('hidden');
        }

        function closeExperienceModal() {
            document.getElementById('experienceModal').classList.add('hidden');
            document.getElementById('experienceForm').reset();
        }

        // File Delete Function
        function deleteFile(type) {
            if (confirm('Are you sure you want to delete this file?')) {
                fetch('{{ route("applicant.file.delete") }}', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ type: type })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error deleting file');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting file');
                });
            }
        }

        // Close modal when clicking outside
        document.getElementById('experienceModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeExperienceModal();
            }
        });
    </script>
</x-app-layout>