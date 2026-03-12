<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit District</h1>
                <p class="text-gray-600 mt-1">Update district information</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('districts.show', $district) }}" 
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
            <h2 class="text-lg font-semibold text-gray-900">Update District Information</h2>
        </div>
        
        <form method="POST" action="{{ route('districts.update', $district) }}" class="p-6 space-y-6">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="name" :value="__('District Name')" class="text-gray-700 font-medium mb-1.5" />
                    <x-text-input id="name" 
                                 class="block mt-1 w-full" 
                                 type="text" 
                                 name="name" 
                                 :value="old('name', $district->name)" 
                                 required 
                                 autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="code" :value="__('District Code')" class="text-gray-700 font-medium mb-1.5" />
                    <x-text-input id="code" 
                                 class="block mt-1 w-full" 
                                 type="text" 
                                 name="code" 
                                 :value="old('code', $district->code)" 
                                 required />
                    <x-input-error :messages="$errors->get('code')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="region_id" :value="__('Region')" class="text-gray-700 font-medium mb-1.5" />
                    <select id="region_id" 
                            name="region_id" 
                            class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                            required>
                        <option value="">Select Region</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}" {{ old('region_id', $district->region_id) == $region->id ? 'selected' : '' }}>
                                {{ $region->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('region_id')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="description" :value="__('Description')" class="text-gray-700 font-medium mb-1.5" />
                    <textarea id="description" 
                              name="description" 
                              rows="4"
                              class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">{{ old('description', $district->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('districts.show', $district) }}" 
                   class="px-6 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <x-primary-button>
                    <x-lucide-icon name="save" size="18" class="mr-2" />
                    Update District
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
