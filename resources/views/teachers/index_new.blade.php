<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Teachers Management</h2>
                        <a href="{{ route('teachers.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium">+ Add Teacher</a>
                    </div>

                    <!-- Filters -->
                    <div class="bg-gray-50 p-4 rounded-lg mb-6">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Status</label>
                                <select class="w-full px-3 py-2 border rounded text-sm" id="statusFilter">
                                    <option value="">All</option>
                                    <option value="active">Active</option>
                                    <option value="retired">Retired</option>
                                    <option value="deceased">Deceased</option>
                                    <option value="transferred">Transferred</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Gender</label>
                                <select class="w-full px-3 py-2 border rounded text-sm" id="genderFilter">
                                    <option value="">All</option>
                                    <option value="M">Male</option>
                                    <option value="F">Female</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Search TSC/Name</label>
                                <input type="text" placeholder="Search..." class="w-full px-3 py-2 border rounded text-sm" id="searchFilter">
                            </div>
                            <div class="flex items-end">
                                <button onclick="resetFilters()" class="w-full px-3 py-2 bg-gray-400 text-white rounded text-sm hover:bg-gray-500">Reset</button>
                            </div>
                        </div>
                    </div>

                    @if($teachers->count())
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse border border-gray-300 text-sm">
                                <thead class="bg-gray-200">
                                    <tr>
                                        <th class="border border-gray-300 px-3 py-2 text-left font-semibold">Name</th>
                                        <th class="border border-gray-300 px-3 py-2 text-left font-semibold">TSC #</th>
                                        <th class="border border-gray-300 px-3 py-2 text-center font-semibold">Gender</th>
                                        <th class="border border-gray-300 px-3 py-2 text-center font-semibold">Age</th>
                                        <th class="border border-gray-300 px-3 py-2 text-left font-semibold">Check #</th>
                                        <th class="border border-gray-300 px-3 py-2 text-left font-semibold">School</th>
                                        <th class="border border-gray-300 px-3 py-2 text-center font-semibold">Status</th>
                                        <th class="border border-gray-300 px-3 py-2 text-center font-semibold">Disability</th>
                                        <th class="border border-gray-300 px-3 py-2 text-center font-semibold">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="teachersTable">
                                    @foreach($teachers as $teacher)
                                        <tr class="hover:bg-gray-50 teacher-row" data-status="{{ $teacher->status }}" data-gender="{{ $teacher->gender }}">
                                            <td class="border border-gray-300 px-3 py-2">{{ $teacher->name }}</td>
                                            <td class="border border-gray-300 px-3 py-2 font-mono text-xs">{{ $teacher->tsc_number ?? 'N/A' }}</td>
                                            <td class="border border-gray-300 px-3 py-2 text-center">{{ $teacher->gender === 'M' ? '👨' : '👩' }} {{ $teacher->gender }}</td>
                                            <td class="border border-gray-300 px-3 py-2 text-center">{{ $teacher->dob ? \Carbon\Carbon::parse($teacher->dob)->age : 'N/A' }}</td>
                                            <td class="border border-gray-300 px-3 py-2 font-mono text-xs">{{ $teacher->check_number ?? 'N/A' }}</td>
                                            <td class="border border-gray-300 px-3 py-2 text-xs">{{ $teacher->current_school_id ? \App\Models\School::find($teacher->current_school_id)?->name : 'Unassigned' }}</td>
                                            <td class="border border-gray-300 px-3 py-2 text-center">
                                                <span class="px-2 py-1 rounded text-xs font-medium {{ 
                                                    $teacher->status === 'active' ? 'bg-green-100 text-green-800' : 
                                                    ($teacher->status === 'retired' ? 'bg-yellow-100 text-yellow-800' : 
                                                    'bg-red-100 text-red-800') 
                                                }}">
                                                    {{ ucfirst($teacher->status) }}
                                                </span>
                                            </td>
                                            <td class="border border-gray-300 px-3 py-2 text-center text-xs">
                                                @if($teacher->disability_type)
                                                    <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded">{{ $teacher->disability_type }}</span>
                                                @else
                                                    <span class="text-gray-500">None</span>
                                                @endif
                                            </td>
                                            <td class="border border-gray-300 px-3 py-2 text-center space-x-1">
                                                <a href="{{ route('teachers.show', $teacher) }}" class="text-blue-600 hover:text-blue-900 text-xs font-medium" title="View">👁️</a>
                                                <a href="{{ route('teachers.edit', $teacher) }}" class="text-amber-600 hover:text-amber-900 text-xs font-medium" title="Edit">✏️</a>
                                                <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" class="inline" onsubmit="return confirm('Delete this teacher?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-xs font-medium" title="Delete">🗑️</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6">
                            {{ $teachers->links() }}
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <p class="mb-4">No teachers found.</p>
                            <a href="{{ route('teachers.create') }}" class="text-blue-600 hover:underline font-medium">Add the first teacher</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function resetFilters() {
            document.getElementById('statusFilter').value = '';
            document.getElementById('genderFilter').value = '';
            document.getElementById('searchFilter').value = '';
            filterTeachers();
        }

        function filterTeachers() {
            const statusFilter = document.getElementById('statusFilter').value.toLowerCase();
            const genderFilter = document.getElementById('genderFilter').value.toLowerCase();
            const searchFilter = document.getElementById('searchFilter').value.toLowerCase();
            const rows = document.querySelectorAll('.teacher-row');

            rows.forEach(row => {
                let show = true;
                
                if (statusFilter && row.getAttribute('data-status') !== statusFilter) {
                    show = false;
                }
                if (genderFilter && row.getAttribute('data-gender') !== genderFilter) {
                    show = false;
                }
                if (searchFilter) {
                    const text = row.textContent.toLowerCase();
                    if (!text.includes(searchFilter)) {
                        show = false;
                    }
                }
                
                row.style.display = show ? '' : 'none';
            });
        }

        document.getElementById('statusFilter').addEventListener('change', filterTeachers);
        document.getElementById('genderFilter').addEventListener('change', filterTeachers);
        document.getElementById('searchFilter').addEventListener('keyup', filterTeachers);
    </script>
</x-app-layout>
