<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Infrastructure Item</h1>
                <p class="text-gray-600 mt-1">Update infrastructure item information</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('infrastructure.show', $item) }}" 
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
            <h2 class="text-lg font-semibold text-gray-900">Update Infrastructure Item Information</h2>
        </div>
        
        <form method="POST" action="{{ route('infrastructure.update', $item) }}" class="p-6 space-y-6">
            @csrf
            @method('PATCH')

            <!-- Basic Information -->
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">Basic Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="item_code" :value="__('Item Code')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="item_code" 
                                     class="block mt-1 w-full bg-gray-50" 
                                     type="text" 
                                     value="{{ $item->item_code }}" 
                                     disabled />
                        <p class="mt-1 text-xs text-gray-500">Item code cannot be changed</p>
                    </div>

                    <div>
                        <x-input-label for="school_id" :value="__('School')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="school_id" 
                                name="school_id" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="">Select School (Optional)</option>
                            @foreach($schools ?? [] as $school)
                                <option value="{{ $school->id }}" {{ old('school_id', $item->school_id) == $school->id ? 'selected' : '' }}>
                                    {{ $school->name }} ({{ $school->code ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('school_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category" :value="__('Category')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="category" 
                                name="category" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                                required>
                            <option value="">Select Category</option>
                            <option value="classroom" {{ old('category', $item->category) == 'classroom' ? 'selected' : '' }}>Classroom</option>
                            <option value="dormitory" {{ old('category', $item->category) == 'dormitory' ? 'selected' : '' }}>Dormitory</option>
                            <option value="laboratory" {{ old('category', $item->category) == 'laboratory' ? 'selected' : '' }}>Laboratory</option>
                            <option value="library" {{ old('category', $item->category) == 'library' ? 'selected' : '' }}>Library</option>
                            <option value="toilet" {{ old('category', $item->category) == 'toilet' ? 'selected' : '' }}>Toilet/Latrine</option>
                            <option value="water" {{ old('category', $item->category) == 'water' ? 'selected' : '' }}>Water System</option>
                            <option value="electricity" {{ old('category', $item->category) == 'electricity' ? 'selected' : '' }}>Electricity</option>
                            <option value="furniture" {{ old('category', $item->category) == 'furniture' ? 'selected' : '' }}>Furniture</option>
                            <option value="equipment" {{ old('category', $item->category) == 'equipment' ? 'selected' : '' }}>Equipment</option>
                            <option value="ict" {{ old('category', $item->category) == 'ict' ? 'selected' : '' }}>ICT Device</option>
                            <option value="vehicle" {{ old('category', $item->category) == 'vehicle' ? 'selected' : '' }}>Vehicle</option>
                            <option value="other" {{ old('category', $item->category) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="sub_category" :value="__('Sub Category')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="sub_category" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="sub_category" 
                                     :value="old('sub_category', $item->sub_category)" />
                        <x-input-error :messages="$errors->get('sub_category')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="name" :value="__('Item Name')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="name" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="name" 
                                     :value="old('name', $item->name)" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="quantity" :value="__('Quantity')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="quantity" 
                                     class="block mt-1 w-full" 
                                     type="number" 
                                     name="quantity" 
                                     :value="old('quantity', $item->quantity)" 
                                     required 
                                     min="1" />
                        <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Status Information -->
            <div class="space-y-6 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">Status Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="condition" :value="__('Condition')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="condition" 
                                name="condition" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                                required>
                            <option value="new" {{ old('condition', $item->condition) == 'new' ? 'selected' : '' }}>New</option>
                            <option value="good" {{ old('condition', $item->condition) == 'good' ? 'selected' : '' }}>Good</option>
                            <option value="fair" {{ old('condition', $item->condition) == 'fair' ? 'selected' : '' }}>Fair</option>
                            <option value="poor" {{ old('condition', $item->condition) == 'poor' ? 'selected' : '' }}>Poor</option>
                            <option value="condemned" {{ old('condition', $item->condition) == 'condemned' ? 'selected' : '' }}>Condemned</option>
                        </select>
                        <x-input-error :messages="$errors->get('condition')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="status" 
                                name="status" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                                required>
                            <option value="active" {{ old('status', $item->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="under_repair" {{ old('status', $item->status) == 'under_repair' ? 'selected' : '' }}>Under Repair</option>
                            <option value="condemned" {{ old('status', $item->status) == 'condemned' ? 'selected' : '' }}>Condemned</option>
                            <option value="decommissioned" {{ old('status', $item->status) == 'decommissioned' ? 'selected' : '' }}>Decommissioned</option>
                            <option value="demolished" {{ old('status', $item->status) == 'demolished' ? 'selected' : '' }}>Demolished</option>
                            <option value="archived" {{ old('status', $item->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Additional Details -->
            <div class="space-y-6 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">Additional Details</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="capacity" :value="__('Capacity')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="capacity" 
                                     class="block mt-1 w-full" 
                                     type="number" 
                                     name="capacity" 
                                     :value="old('capacity', $item->capacity)" 
                                     min="1" />
                        <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="year_built" :value="__('Year Built')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="year_built" 
                                     class="block mt-1 w-full" 
                                     type="number" 
                                     name="year_built" 
                                     :value="old('year_built', $item->year_built)" 
                                     min="1900"
                                     max="{{ date('Y') }}" />
                        <x-input-error :messages="$errors->get('year_built')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="last_inspection_at" :value="__('Last Inspection Date')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="last_inspection_at" 
                                     class="block mt-1 w-full" 
                                     type="date" 
                                     name="last_inspection_at" 
                                     :value="old('last_inspection_at', $item->last_inspection_at?->format('Y-m-d'))" />
                        <x-input-error :messages="$errors->get('last_inspection_at')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="next_maintenance_due" :value="__('Next Maintenance Due')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="next_maintenance_due" 
                                     class="block mt-1 w-full" 
                                     type="date" 
                                     name="next_maintenance_due" 
                                     :value="old('next_maintenance_due', $item->next_maintenance_due?->format('Y-m-d'))" />
                        <x-input-error :messages="$errors->get('next_maintenance_due')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="estimated_value" :value="__('Estimated Value (TZS)')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="estimated_value" 
                                     class="block mt-1 w-full" 
                                     type="number" 
                                     name="estimated_value" 
                                     :value="old('estimated_value', $item->estimated_value)" 
                                     min="0"
                                     step="0.01" />
                        <x-input-error :messages="$errors->get('estimated_value')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="latitude" :value="__('Latitude (GPS)')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="latitude" 
                                     class="block mt-1 w-full" 
                                     type="number" 
                                     name="latitude" 
                                     :value="old('latitude', $item->latitude)" 
                                     step="any" />
                        <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="longitude" :value="__('Longitude (GPS)')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="longitude" 
                                     class="block mt-1 w-full" 
                                     type="number" 
                                     name="longitude" 
                                     :value="old('longitude', $item->longitude)" 
                                     step="any" />
                        <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Notes')" class="text-gray-700 font-medium mb-1.5" />
                    <textarea id="notes" 
                              name="notes" 
                              rows="4"
                              class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">{{ old('notes', $item->notes) }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('infrastructure.show', $item) }}" 
                   class="px-6 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <x-primary-button>
                    <x-lucide-icon name="save" size="18" class="mr-2" />
                    Update Infrastructure Item
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
