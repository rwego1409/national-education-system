<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Create New School</h1>
                <p class="text-gray-600 mt-1">Add a new school to the system</p>
            </div>
            <a href="{{ route('schools.index') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                <x-lucide-icon name="arrow-left" size="18" />
                <span>Back to Schools</span>
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">School Information</h2>
        </div>
        
        <form method="POST" action="{{ route('schools.store') }}" class="p-6 space-y-6">
            @csrf

            <!-- Basic Information -->
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">Basic Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="name" :value="__('School Name')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="name" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="name" 
                                     :value="old('name')" 
                                     required 
                                     autofocus 
                                     placeholder="Enter school name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="code" :value="__('School Code')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="code" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="code" 
                                     :value="old('code')" 
                                     required 
                                     placeholder="Enter school code" />
                        <x-input-error :messages="$errors->get('code')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="type" :value="__('School Type')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="type" 
                                name="type" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                                required>
                            <option value="">Select Type</option>
                            <option value="primary" {{ old('type') == 'primary' ? 'selected' : '' }}>Primary</option>
                            <option value="secondary" {{ old('type') == 'secondary' ? 'selected' : '' }}>Secondary</option>
                            <option value="combined" {{ old('type') == 'combined' ? 'selected' : '' }}>Combined</option>
                            <option value="vocational" {{ old('type') == 'vocational' ? 'selected' : '' }}>Vocational</option>
                            <option value="special_needs" {{ old('type') == 'special_needs' ? 'selected' : '' }}>Special Needs</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="status" 
                                name="status" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="operational" {{ old('status', 'operational') == 'operational' ? 'selected' : '' }}>Operational</option>
                            <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Location Information -->
            <div class="space-y-6 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">Location Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="district_id" :value="__('District')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="district_id" 
                                name="district_id" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                                required>
                            <option value="">Select District</option>
                            @foreach($districts as $district)
                                <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>
                                    {{ $district->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('district_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="ward_id" :value="__('Ward')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="ward_id" 
                                name="ward_id" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                                required>
                            <option value="">Select Ward</option>
                            @foreach($wards as $ward)
                                <option value="{{ $ward->id }}" {{ old('ward_id') == $ward->id ? 'selected' : '' }}>
                                    {{ $ward->name }} ({{ $ward->district->name ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('ward_id')" class="mt-2" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="address" :value="__('Address')" class="text-gray-700 font-medium mb-1.5" />
                        <textarea id="address" 
                                  name="address" 
                                  rows="3"
                                  class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                                  placeholder="Enter school address">{{ old('address') }}</textarea>
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="space-y-6 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">Additional Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="classroom_count" :value="__('Number of Classrooms')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="classroom_count" 
                                     class="block mt-1 w-full" 
                                     type="number" 
                                     name="classroom_count" 
                                     :value="old('classroom_count')" 
                                     min="1"
                                     placeholder="Enter number of classrooms" />
                        <x-input-error :messages="$errors->get('classroom_count')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="ownership" :value="__('Ownership')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="ownership" 
                                name="ownership" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="government" {{ old('ownership', 'government') == 'government' ? 'selected' : '' }}>Government</option>
                            <option value="private" {{ old('ownership') == 'private' ? 'selected' : '' }}>Private</option>
                        </select>
                        <x-input-error :messages="$errors->get('ownership')" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('schools.index') }}" 
                   class="px-6 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <x-primary-button>
                    <x-lucide-icon name="save" size="18" class="mr-2" />
                    Create School
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
