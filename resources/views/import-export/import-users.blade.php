<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Import Users</h1>
                <p class="text-gray-600 mt-1">Bulk import users from Excel or CSV file</p>
            </div>
            <a href="{{ route('users.index') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                <x-lucide-icon name="arrow-left" size="18" />
                <span>Back to Users</span>
            </a>
        </div>
    </div>

    <!-- Instructions Card -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
        <div class="flex items-start gap-3">
            <x-lucide-icon name="info" size="24" class="text-blue-600 flex-shrink-0 mt-0.5" />
            <div>
                <h3 class="font-semibold text-blue-900 mb-2">Before You Import</h3>
                <ol class="list-decimal list-inside space-y-1 text-blue-800 text-sm">
                    <li>Download the import template below</li>
                    <li>Fill in your user data following the template format</li>
                    <li>Save the file as .xlsx or .csv</li>
                    <li>Upload the file using the form below</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Download Template Button -->
    <div class="mb-6">
        <a href="{{ route('users.template') }}" 
           class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
            <x-lucide-icon name="download" size="20" />
            <span>Download Import Template</span>
        </a>
    </div>

    <!-- Upload Form Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">Upload File</h2>
        </div>
        
        <form method="POST" action="{{ route('users.import.process') }}" enctype="multipart/form-data" class="p-6">
            @csrf

            <!-- File Upload -->
            <div class="mb-6">
                <label for="file" class="block text-sm font-medium text-gray-700 mb-2">
                    Select Excel or CSV File
                </label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-teal-500 transition-colors">
                    <div class="space-y-1 text-center">
                        <x-lucide-icon name="upload-cloud" size="48" class="mx-auto text-gray-400" />
                        <div class="flex text-sm text-gray-600">
                            <label for="file" class="relative cursor-pointer bg-white rounded-md font-medium text-teal-600 hover:text-teal-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-teal-500">
                                <span>Upload a file</span>
                                <input id="file" name="file" type="file" class="sr-only" accept=".xlsx,.xls,.csv" required>
                            </label>
                            <p class="pl-1">or drag and drop</p>
                        </div>
                        <p class="text-xs text-gray-500">Excel (.xlsx, .xls) or CSV up to 5MB</p>
                    </div>
                </div>
                @error('file')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Selected File Display -->
            <div id="file-info" class="hidden mb-6">
                <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg">
                    <x-lucide-icon name="file-text" size="24" class="text-teal-600" />
                    <div class="flex-1">
                        <p id="file-name" class="text-sm font-medium text-gray-900"></p>
                        <p id="file-size" class="text-xs text-gray-500"></p>
                    </div>
                    <button type="button" onclick="clearFile()" class="text-red-600 hover:text-red-700">
                        <x-lucide-icon name="x" size="20" />
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('users.index') }}" 
                   class="px-6 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-2.5 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                    <x-lucide-icon name="upload" size="18" />
                    <span>Import Users</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Error Messages -->
    @if(session('import_errors'))
        <div class="mt-6 bg-red-50 border border-red-200 rounded-lg p-6">
            <div class="flex items-start gap-3">
                <x-lucide-icon name="alert-circle" size="24" class="text-red-600 flex-shrink-0 mt-0.5" />
                <div class="flex-1">
                    <h3 class="font-semibold text-red-900 mb-2">Import Errors</h3>
                    <ul class="list-disc list-inside space-y-1 text-red-800 text-sm">
                        @foreach(session('import_errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    @push('scripts')
    <script>
        // File input handling
        const fileInput = document.getElementById('file');
        const fileInfo = document.getElementById('file-info');
        const fileName = document.getElementById('file-name');
        const fileSize = document.getElementById('file-size');

        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                fileInfo.classList.remove('hidden');
            }
        });

        function clearFile() {
            fileInput.value = '';
            fileInfo.classList.add('hidden');
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }

        // Drag and drop support
        const dropZone = document.querySelector('.border-dashed');
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            dropZone.classList.add('border-teal-500', 'bg-teal-50');
        }

        function unhighlight(e) {
            dropZone.classList.remove('border-teal-500', 'bg-teal-50');
        }

        dropZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            
            const event = new Event('change', { bubbles: true });
            fileInput.dispatchEvent(event);
        }
    </script>
    @endpush
</x-app-layout>

