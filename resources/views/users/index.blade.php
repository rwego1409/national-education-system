<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Users Management</h1>
                <p class="text-gray-600 mt-1">Manage all system users</p>
            </div>
            <div class="flex items-center gap-3">
                <!-- Import/Export Dropdown -->
                <div x-data="{ open: false }" class="relative" @keydown.escape.window="open = false">
                    <button @click="open = !open" 
                            class="inline-flex items-center gap-2 px-4 py-2.5 text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 rounded-lg font-medium transition-colors">
                        <x-lucide-icon name="download" size="18" />
                        <span>Import/Export</span>
                        <x-lucide-icon name="chevron-down" size="16" x-bind:class="{ 'rotate-180': open }" class="transition-transform" />
                    </button>
                    
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         @click.away="open = false"
                         x-cloak
                         class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl border border-gray-200 py-1 z-50">
                        <a href="{{ route('users.import') }}" 
                           class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <x-lucide-icon name="upload" size="16" />
                            <span>Import Users</span>
                        </a>
                        <a href="{{ route('users.export') }}" 
                           class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <x-lucide-icon name="download" size="16" />
                            <span>Export Users</span>
                        </a>
                        <div class="border-t border-gray-200 my-1"></div>
                        <a href="{{ route('users.template') }}" 
                           class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <x-lucide-icon name="file-text" size="16" />
                            <span>Download Template</span>
                        </a>
                    </div>
                </div>
                
                <a href="{{ route('users.create') }}" 
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                    <x-lucide-icon name="plus" size="20" />
                    <span>Add User</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden mb-6" x-data="{ showFilters: {{ request()->hasAny(['role', 'status', 'school_id', 'gender']) ? 'true' : 'false' }} }">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-gray-50/50">
            <button @click="showFilters = !showFilters" class="flex items-center justify-between w-full text-left">
                <div class="flex items-center gap-2">
                    <x-lucide-icon name="filter" size="18" class="text-gray-600" />
                    <h3 class="text-lg font-semibold text-gray-900">Filters</h3>
                    @if(request()->hasAny(['role', 'status', 'school_id', 'gender']))
                        <span class="ml-2 px-2 py-1 bg-teal-100 text-teal-800 text-xs font-semibold rounded-full">Active</span>
                    @endif
                </div>
                <x-lucide-icon name="chevron-down" size="20" class="text-gray-400 transition-transform" x-bind:class="{ 'rotate-180': showFilters }" />
            </button>
        </div>
        
        <form method="GET" action="{{ route('users.index') }}" x-show="showFilters" class="p-6 bg-gray-50">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Role Filter -->
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <select name="role" id="role" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Roles</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                                {{ ucwords(str_replace('_', ' ', $role->name)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="retired" {{ request('status') == 'retired' ? 'selected' : '' }}>Retired</option>
                        <option value="transferred" {{ request('status') == 'transferred' ? 'selected' : '' }}>Transferred</option>
                    </select>
                </div>

                <!-- School Filter -->
                <div>
                    <label for="school_id" class="block text-sm font-medium text-gray-700 mb-1">School</label>
                    <select name="school_id" id="school_id" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Schools</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}" {{ request('school_id') == $school->id ? 'selected' : '' }}>
                                {{ $school->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Gender Filter -->
                <div>
                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                    <select name="gender" id="gender" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Genders</option>
                        <option value="M" {{ request('gender') == 'M' ? 'selected' : '' }}>Male</option>
                        <option value="F" {{ request('gender') == 'F' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
            </div>

            <!-- Filter Actions -->
            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <x-lucide-icon name="search" size="16" />
                    <span>Apply Filters</span>
                </button>
                <a href="{{ route('users.index') }}" class="inline-flex items-center gap-2 text-gray-700 hover:text-gray-900 px-4 py-2 rounded-lg font-medium transition-colors">
                    <x-lucide-icon name="x" size="16" />
                    <span>Clear Filters</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Users Table Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">All Users</h2>
        </div>
        
        <div class="p-6">
            @if($users->count())
                <div class="overflow-x-auto">
                    <table id="usersTable" class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Email</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Role</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider no-export no-filter">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($users as $user)
                                <tr class="hover:bg-teal-50/30 transition-colors">
                                    <td class="px-4 py-4 font-medium text-gray-900">{{ $user->name }}</td>
                                    <td class="px-4 py-4 text-gray-600">{{ $user->email }}</td>
                                    <td class="px-4 py-4">
                                        @php $role = $user->getRoleNames()->first() ?? 'N/A'; @endphp
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            {{ ucfirst($role) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ 
                                            $user->status == 'active' ? 'bg-green-100 text-green-800' : 
                                            'bg-red-100 text-red-800' 
                                        }}">
                                            {{ ucfirst($user->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('users.show', $user) }}" 
                                               class="p-2 text-teal-600 hover:bg-teal-50 rounded-lg transition-colors" 
                                               title="View user details">
                                                <x-lucide-icon name="eye" size="18" />
                                            </a>
                                            <a href="{{ route('users.edit', $user) }}" 
                                               class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" 
                                               title="Edit user">
                                                <x-lucide-icon name="edit" size="18" />
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else
                <div class="text-center py-16">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <p class="text-gray-500 text-lg font-medium mb-2">No users found</p>
                    <p class="text-gray-400 text-sm mb-6">Get started by adding your first user</p>
                    <a href="{{ route('users.create') }}" 
                       class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                        <x-lucide-icon name="plus" size="20" />
                        <span>Add User</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    @include('components.datatable-enhanced', [
        'id' => 'usersTable',
        'exportTitle' => 'Users',
        'order' => [0, 'asc'],
        'searchPlaceholder' => 'Filter users...'
    ])
</x-app-layout>
