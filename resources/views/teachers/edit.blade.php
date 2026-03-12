<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Teacher</h1>
                <p class="text-gray-600 mt-1">Update teacher information</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('teachers.show', $teacher) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    <x-lucide-icon name="arrow-left" size="18" />
                    <span>Back to Details</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">Update Teacher Information</h2>
        </div>
        
        <form method="POST" action="{{ route('teachers.update', $teacher) }}" class="p-6 space-y-6">
            @csrf
            @method('PATCH')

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
                                     :value="old('name', $teacher->name)" 
                                     required 
                                     autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email Address')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="email" 
                                     class="block mt-1 w-full" 
                                     type="email" 
                                     name="email" 
                                     :value="old('email', $teacher->email)" 
                                     required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="dob" :value="__('Date of Birth')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="dob" 
                                     class="block mt-1 w-full" 
                                     type="date" 
                                     name="dob" 
                                     :value="old('dob', $teacher->dob?->format('Y-m-d'))" />
                        <x-input-error :messages="$errors->get('dob')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="gender" :value="__('Gender')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="gender" 
                                name="gender" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="">Select Gender</option>
                            <option value="M" {{ old('gender', $teacher->gender) == 'M' ? 'selected' : '' }}>Male</option>
                            <option value="F" {{ old('gender', $teacher->gender) == 'F' ? 'selected' : '' }}>Female</option>
                        </select>
                        <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="phone" :value="__('Phone Number')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="phone" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="phone" 
                                     :value="old('phone', $teacher->phone)" />
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="disability_type" :value="__('Disability Type')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="disability_type" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="disability_type" 
                                     :value="old('disability_type', $teacher->disability_type)" 
                                     placeholder="Leave blank if none" />
                        <x-input-error :messages="$errors->get('disability_type')" class="mt-2" />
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
                                <option value="{{ $school->id }}" {{ old('school_id', $teacher->current_school_id) == $school->id ? 'selected' : '' }}>
                                    {{ $school->name }} ({{ $school->code ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('school_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="status" 
                                name="status" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="active" {{ old('status', $teacher->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $teacher->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="retired" {{ old('status', $teacher->status) == 'retired' ? 'selected' : '' }}>Retired</option>
                            <option value="deceased" {{ old('status', $teacher->status) == 'deceased' ? 'selected' : '' }}>Deceased</option>
                            <option value="fired" {{ old('status', $teacher->status) == 'fired' ? 'selected' : '' }}>Fired</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="specialization" :value="__('Specialization')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="specialization" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="specialization" 
                                     :value="old('specialization', $teacher->specialization)" 
                                     placeholder="e.g., Mathematics, Science" />
                        <x-input-error :messages="$errors->get('specialization')" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('teachers.show', $teacher) }}" 
                   class="px-6 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <x-primary-button>
                    <x-lucide-icon name="save" size="18" class="mr-2" />
                    Update Teacher
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
