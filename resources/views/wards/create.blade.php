<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Create New Ward</h1>
                <p class="text-gray-600 mt-1">Add a new ward to the system</p>
            </div>
            <a href="{{ route('wards.index') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                <x-lucide-icon name="arrow-left" size="18" />
                <span>Back to Wards</span>
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">Ward Information</h2>
        </div>
        
        <form method="POST" action="{{ route('wards.store') }}" class="p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="name" :value="__('Ward Name')" class="text-gray-700 font-medium mb-1.5" />
                    <x-text-input id="name" 
                                 class="block mt-1 w-full" 
                                 type="text" 
                                 name="name" 
                                 :value="old('name')" 
                                 required 
                                 autofocus 
                                 placeholder="Enter ward name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="code" :value="__('Ward Code')" class="text-gray-700 font-medium mb-1.5" />
                    <x-text-input id="code" 
                                 class="block mt-1 w-full" 
                                 type="text" 
                                 name="code" 
                                 :value="old('code')" 
                                 required 
                                 placeholder="Enter ward code" />
                    <x-input-error :messages="$errors->get('code')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="district_id" :value="__('District')" class="text-gray-700 font-medium mb-1.5" />
                    <select id="district_id" 
                            name="district_id" 
                            class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                            required>
                        <option value="">Select District</option>
                        @foreach($districts as $district)
                            <option value="{{ $district->id }}" {{ old('district_id', request('district_id')) == $district->id ? 'selected' : '' }}>
                                {{ $district->name }} ({{ $district->region->name ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('district_id')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="description" :value="__('Description')" class="text-gray-700 font-medium mb-1.5" />
                    <textarea id="description" 
                              name="description" 
                              rows="4"
                              class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                              placeholder="Enter ward description (optional)">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('wards.index') }}" 
                   class="px-6 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <x-primary-button>
                    <x-lucide-icon name="save" size="18" class="mr-2" />
                    Create Ward
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
