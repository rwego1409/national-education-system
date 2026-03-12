<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Create Infrastructure Item</h1>
                <p class="text-gray-600 mt-1">Add a new infrastructure item to the system</p>
            </div>
            <a href="{{ route('infrastructure.index') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                <x-lucide-icon name="arrow-left" size="18" />
                <span>Back to Infrastructure</span>
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">Infrastructure Item Information</h2>
        </div>
        
        <form method="POST" action="{{ route('infrastructure.store') }}" class="p-6 space-y-6">
            @csrf

            <!-- Basic Information -->
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-2">Basic Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="item_code" :value="__('Item Code')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="item_code" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="item_code" 
                                     :value="old('item_code')" 
                                     required 
                                     autofocus 
                                     placeholder="Enter unique item code" />
                        <x-input-error :messages="$errors->get('item_code')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="school_id" :value="__('School')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="school_id" 
                                name="school_id" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="">Select School (Optional)</option>
                            @foreach($schools ?? [] as $school)
                                <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>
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
                            <option value="classroom" {{ old('category') == 'classroom' ? 'selected' : '' }}>Classroom</option>
                            <option value="dormitory" {{ old('category') == 'dormitory' ? 'selected' : '' }}>Dormitory</option>
                            <option value="laboratory" {{ old('category') == 'laboratory' ? 'selected' : '' }}>Laboratory</option>
                            <option value="library" {{ old('category') == 'library' ? 'selected' : '' }}>Library</option>
                            <option value="toilet" {{ old('category') == 'toilet' ? 'selected' : '' }}>Toilet/Latrine</option>
                            <option value="water" {{ old('category') == 'water' ? 'selected' : '' }}>Water System</option>
                            <option value="electricity" {{ old('category') == 'electricity' ? 'selected' : '' }}>Electricity</option>
                            <option value="furniture" {{ old('category') == 'furniture' ? 'selected' : '' }}>Furniture</option>
                            <option value="equipment" {{ old('category') == 'equipment' ? 'selected' : '' }}>Equipment</option>
                            <option value="ict" {{ old('category') == 'ict' ? 'selected' : '' }}>ICT Device</option>
                            <option value="vehicle" {{ old('category') == 'vehicle' ? 'selected' : '' }}>Vehicle</option>
                            <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="sub_category" :value="__('Sub Category')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="sub_category" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="sub_category" 
                                     :value="old('sub_category')" 
                                     placeholder="Enter sub category (optional)" />
                        <x-input-error :messages="$errors->get('sub_category')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="name" :value="__('Item Name')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="name" 
                                     class="block mt-1 w-full" 
                                     type="text" 
                                     name="name" 
                                     :value="old('name')" 
                                     placeholder="Enter item name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="quantity" :value="__('Quantity')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="quantity" 
                                     class="block mt-1 w-full" 
                                     type="number" 
                                     name="quantity" 
                                     :value="old('quantity', 1)" 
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
                            <option value="">Select Condition</option>
                            <option value="new" {{ old('condition') == 'new' ? 'selected' : '' }}>New</option>
                            <option value="good" {{ old('condition') == 'good' ? 'selected' : '' }}>Good</option>
                            <option value="fair" {{ old('condition') == 'fair' ? 'selected' : '' }}>Fair</option>
                            <option value="poor" {{ old('condition') == 'poor' ? 'selected' : '' }}>Poor</option>
                            <option value="condemned" {{ old('condition') == 'condemned' ? 'selected' : '' }}>Condemned</option>
                        </select>
                        <x-input-error :messages="$errors->get('condition')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" class="text-gray-700 font-medium mb-1.5" />
                        <select id="status" 
                                name="status" 
                                class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                                required>
                            <option value="">Select Status</option>
                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="under_repair" {{ old('status') == 'under_repair' ? 'selected' : '' }}>Under Repair</option>
                            <option value="condemned" {{ old('status') == 'condemned' ? 'selected' : '' }}>Condemned</option>
                            <option value="decommissioned" {{ old('status') == 'decommissioned' ? 'selected' : '' }}>Decommissioned</option>
                            <option value="demolished" {{ old('status') == 'demolished' ? 'selected' : '' }}>Demolished</option>
                            <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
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
                                     :value="old('capacity')" 
                                     min="1"
                                     placeholder="Enter capacity" />
                        <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="year_built" :value="__('Year Built')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="year_built" 
                                     class="block mt-1 w-full" 
                                     type="number" 
                                     name="year_built" 
                                     :value="old('year_built')" 
                                     min="1900"
                                     max="{{ date('Y') }}"
                                     placeholder="Enter year built" />
                        <x-input-error :messages="$errors->get('year_built')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="last_inspection_at" :value="__('Last Inspection Date')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="last_inspection_at" 
                                     class="block mt-1 w-full" 
                                     type="date" 
                                     name="last_inspection_at" 
                                     :value="old('last_inspection_at')" />
                        <x-input-error :messages="$errors->get('last_inspection_at')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="next_maintenance_due" :value="__('Next Maintenance Due')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="next_maintenance_due" 
                                     class="block mt-1 w-full" 
                                     type="date" 
                                     name="next_maintenance_due" 
                                     :value="old('next_maintenance_due')" />
                        <x-input-error :messages="$errors->get('next_maintenance_due')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="estimated_value" :value="__('Estimated Value (TZS)')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="estimated_value" 
                                     class="block mt-1 w-full" 
                                     type="number" 
                                     name="estimated_value" 
                                     :value="old('estimated_value')" 
                                     min="0"
                                     step="0.01"
                                     placeholder="Enter estimated value" />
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
                                     :value="old('latitude')" 
                                     step="any"
                                     placeholder="Enter latitude" />
                        <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="longitude" :value="__('Longitude (GPS)')" class="text-gray-700 font-medium mb-1.5" />
                        <x-text-input id="longitude" 
                                     class="block mt-1 w-full" 
                                     type="number" 
                                     name="longitude" 
                                     :value="old('longitude')" 
                                     step="any"
                                     placeholder="Enter longitude" />
                        <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Notes')" class="text-gray-700 font-medium mb-1.5" />
                    <textarea id="notes" 
                              name="notes" 
                              rows="4"
                              class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                              placeholder="Enter any additional notes">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>
            </div>

            <!-- Form Actions -->
            <!-- Related Assets -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-purple-50 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Related Assets (Optional)</h3>
                        <p class="text-sm text-gray-600 mt-1">Add movable assets associated with this infrastructure (e.g., desks in a classroom)</p>
                    </div>
                    <button type="button" onclick="addAssetRow()" 
                            class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Add Asset</span>
                    </button>
                </div>
                <div class="p-6">
                    <div id="assets-container" class="space-y-4">
                        <!-- Asset rows will be added here dynamically -->
                        <p class="text-gray-500 text-sm italic" id="no-assets-message">No assets added yet. Click "Add Asset" to add related assets.</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('infrastructure.index') }}" 
                   class="px-6 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <x-primary-button>
                    <x-lucide-icon name="save" size="18" class="mr-2" />
                    Create Infrastructure Item
                </x-primary-button>
            </div>
        </form>
    </div>

    <script>
        let assetCounter = 0;

        function addAssetRow() {
            const container = document.getElementById('assets-container');
            const noAssetsMessage = document.getElementById('no-assets-message');
            
            if (noAssetsMessage) {
                noAssetsMessage.remove();
            }

            const assetRow = document.createElement('div');
            assetRow.className = 'bg-gray-50 rounded-lg p-4 border border-gray-200';
            assetRow.id = `asset-row-${assetCounter}`;
            
            assetRow.innerHTML = `
                <div class="flex items-start gap-4">
                    <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Asset Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Asset Name <span class="text-red-500">*</span></label>
                            <input type="text" name="assets[${assetCounter}][name]" required
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                   placeholder="e.g., Student Desk">
                        </div>

                        <!-- Asset Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Asset Type <span class="text-red-500">*</span></label>
                            <select name="assets[${assetCounter}][asset_type]" required
                                    class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                                <option value="">Select Type</option>
                                <option value="Furniture">Furniture</option>
                                <option value="Equipment">Equipment</option>
                                <option value="Computer">Computer/IT Equipment</option>
                                <option value="Laboratory">Laboratory Equipment</option>
                                <option value="Sports">Sports Equipment</option>
                                <option value="Books">Books/Library</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <!-- Quantity -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                            <input type="number" name="assets[${assetCounter}][quantity]" value="1" min="1"
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                        </div>

                        <!-- Condition -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                            <select name="assets[${assetCounter}][condition]"
                                    class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                                <option value="excellent">Excellent</option>
                                <option value="good" selected>Good</option>
                                <option value="fair">Fair</option>
                                <option value="poor">Poor</option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="assets[${assetCounter}][description]" rows="2"
                                      class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                      placeholder="Optional description"></textarea>
                        </div>
                    </div>

                    <!-- Remove Button -->
                    <button type="button" onclick="removeAssetRow(${assetCounter})" 
                            class="flex-shrink-0 p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Remove Asset">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            `;

            container.appendChild(assetRow);
            assetCounter++;
        }

        function removeAssetRow(id) {
            const row = document.getElementById(`asset-row-${id}`);
            if (row) {
                row.remove();
            }

            // Show "no assets" message if all removed
            const container = document.getElementById('assets-container');
            if (container.children.length === 0) {
                const message = document.createElement('p');
                message.className = 'text-gray-500 text-sm italic';
                message.id = 'no-assets-message';
                message.textContent = 'No assets added yet. Click "Add Asset" to add related assets.';
                container.appendChild(message);
            }
        }
    </script>
</x-app-layout>
