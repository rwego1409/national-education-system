<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Create New Teacher</h1>
                <p class="text-gray-600 mt-1">Add a new teacher to the system</p>
            </div>
            <a href="{{ route('teachers.index') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                <x-lucide-icon name="arrow-left" size="18" />
                <span>Back to Teachers</span>
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">Teacher Information</h2>
        </div>
        
        <form method="POST" action="{{ route('teachers.store') }}" class="p-6 space-y-6">
            @csrf

            <!-- Personal Information -->
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">Personal Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="name" :value="__('Full Name')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="name" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="name" 
                                     :value="old('name')" 
                                     required 
                                     autofocus 
                                     placeholder="Enter full name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email Address')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="email" 
                                     class="block mt-1 w-full" 
                                     type="email" 
                                     name="email" 
                                     :value="old('email')" 
                                     required 
                                     placeholder="Enter email address" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="tsc_number" :value="__('TSC Number')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="tsc_number" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="tsc_number" 
                                     :value="old('tsc_number')" 
                                     required 
                                     placeholder="Enter TSC number" />
                        <x-input-error :messages="$errors->get('tsc_number')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="check_number" :value="__('Check Number')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="check_number" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="check_number" 
                                     :value="old('check_number')" 
                                     placeholder="Enter check number" />
                        <x-input-error :messages="$errors->get('check_number')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="dob" :value="__('Date of Birth')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="dob" 
                                     class="block mt-1 w-full" 
                                     type="date" 
                                     name="dob" 
                                     :value="old('dob')" />
                        <x-input-error :messages="$errors->get('dob')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="gender" :value="__('Gender')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="gender" 
                                name="gender" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="">Select Gender</option>
                            <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}>Male</option>
                            <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>Female</option>
                        </select>
                        <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="phone" :value="__('Phone Number')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="phone" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="phone" 
                                     :value="old('phone')" 
                                     placeholder="Enter phone number" />
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="nida_number" :value="__('NIDA Number')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="nida_number" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="nida_number" 
                                     :value="old('nida_number')" 
                                     placeholder="Enter NIDA number" />
                        <x-input-error :messages="$errors->get('nida_number')" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Professional Information -->
            <div class="space-y-6 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">Professional Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="school_id" :value="__('School')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="school_id" 
                                name="school_id" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="">Select School</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>
                                    {{ $school->name }} ({{ $school->code ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('school_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="specialization" :value="__('Specialization')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="specialization" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="specialization" 
                                     :value="old('specialization')" 
                                     placeholder="e.g., Mathematics, Science, English" />
                        <x-input-error :messages="$errors->get('specialization')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="employment_type" :value="__('Employment Type')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="employment_type" 
                                name="employment_type" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="">Select Employment Type</option>
                            <option value="permanent" {{ old('employment_type') == 'permanent' ? 'selected' : '' }}>Permanent</option>
                            <option value="contract" {{ old('employment_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                            <option value="temporary" {{ old('employment_type') == 'temporary' ? 'selected' : '' }}>Temporary</option>
                        </select>
                        <x-input-error :messages="$errors->get('employment_type')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="appointment_date" :value="__('Appointment Date')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="appointment_date" 
                                     class="block mt-1 w-full" 
                                     type="date" 
                                     name="appointment_date" 
                                     :value="old('appointment_date')" />
                        <x-input-error :messages="$errors->get('appointment_date')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="expected_retirement_date" :value="__('Expected Retirement Date')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="expected_retirement_date" 
                                     class="block mt-1 w-full" 
                                     type="date" 
                                     name="expected_retirement_date" 
                                     :value="old('expected_retirement_date')" />
                        <x-input-error :messages="$errors->get('expected_retirement_date')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="disability_type" :value="__('Disability Type (if applicable)')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="disability_type" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="disability_type" 
                                     :value="old('disability_type')" 
                                     placeholder="Leave blank if none" />
                        <x-input-error :messages="$errors->get('disability_type')" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('teachers.index') }}" 
                   class="px-6 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <x-primary-button>
                    <x-lucide-icon name="save" size="18" class="mr-2" />
                    Create Teacher
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
