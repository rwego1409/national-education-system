<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Reports & Analytics</h1>
                <p class="text-gray-600 mt-1">Generate comprehensive reports with custom filters</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions - Downloadable Reports -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- School Performance Report -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden" x-data="{ showFilters: false }">
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-blue-50/50">
                <div class="flex items-center gap-3 mb-2">
                    <div class="h-10 w-10 rounded-lg bg-blue-600 flex items-center justify-center">
                        <x-lucide-icon name="building" size="20" class="text-white" />
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">School Reports</h3>
                </div>
                <p class="text-sm text-gray-600">Generate detailed school performance reports</p>
            </div>
            <div class="p-6">
                <form action="{{ route('reports.school.pdf', ['school' => 1]) }}" method="GET" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select School</label>
                        <select name="school" required onchange="this.form.action = this.form.action.replace(/school\/\d+/, 'school/' + this.value)" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="">Choose a school...</option>
                            @foreach(\App\Models\School::byUserHierarchy()->orderBy('name')->get() as $school)
                                <option value="{{ $school->id }}">{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg font-medium transition-colors">
                        <x-lucide-icon name="download" size="16" />
                        <span>Download PDF Report</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Infrastructure Report -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-green-50 to-green-50/50">
                <div class="flex items-center gap-3 mb-2">
                    <div class="h-10 w-10 rounded-lg bg-green-600 flex items-center justify-center">
                        <x-lucide-icon name="hammer" size="20" class="text-white" />
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Infrastructure Report</h3>
                </div>
                <p class="text-sm text-gray-600">Export infrastructure condition analysis</p>
            </div>
            <div class="p-6">
                <form action="{{ route('reports.infrastructure.pdf') }}" method="GET" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Filter by School</label>
                        <select name="school_id" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="">All Schools</option>
                            @foreach(\App\Models\School::byUserHierarchy()->orderBy('name')->get() as $school)
                                <option value="{{ $school->id }}">{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Filter by Condition</label>
                        <select name="condition" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="">All Conditions</option>
                            <option value="new">New</option>
                            <option value="good">Good</option>
                            <option value="fair">Fair</option>
                            <option value="poor">Poor</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2.5 rounded-lg font-medium transition-colors">
                        <x-lucide-icon name="download" size="16" />
                        <span>Download PDF Report</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Staff Allocation Report -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-purple-50/50">
                <div class="flex items-center gap-3 mb-2">
                    <div class="h-10 w-10 rounded-lg bg-purple-600 flex items-center justify-center">
                        <x-lucide-icon name="users" size="20" class="text-white" />
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Staff Report</h3>
                </div>
                <p class="text-sm text-gray-600">Generate staff allocation and distribution report</p>
            </div>
            <div class="p-6">
                <form action="{{ route('reports.staff.pdf') }}" method="GET" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Filter by School</label>
                        <select name="school_id" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="">All Schools</option>
                            @foreach(\App\Models\School::byUserHierarchy()->orderBy('name')->get() as $school)
                                <option value="{{ $school->id }}">{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg">
                        <p class="text-xs text-gray-600">
                            <strong>Includes:</strong> Teachers, Headteachers, and all active staff members
                        </p>
                    </div>
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-4 py-2.5 rounded-lg font-medium transition-colors">
                        <x-lucide-icon name="download" size="16" />
                        <span>Download PDF Report</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Data Analytics Reports -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">Data Analytics & Insights</h2>
        </div>
        
        <div class="p-6">
            @if(count($reports) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($reports as $report)
                        <a href="{{ route('reports.show', $report['id']) }}" 
                           class="group block border-2 border-gray-200 rounded-lg p-6 hover:border-teal-500 hover:shadow-lg transition-all duration-200">
                            <div class="mb-3">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $report['type'] == 'Users' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $report['type'] == 'Schools' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $report['type'] == 'Infrastructure' ? 'bg-orange-100 text-orange-800' : '' }}
                                    {{ $report['type'] == 'Human Resources' ? 'bg-purple-100 text-purple-800' : '' }}
                                    {{ $report['type'] == 'Students' ? 'bg-pink-100 text-pink-800' : '' }}
                                    {{ $report['type'] == 'Geography' ? 'bg-indigo-100 text-indigo-800' : '' }}">
                                    {{ $report['type'] }}
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-teal-600 transition-colors">
                                {{ $report['title'] }}
                            </h3>
                            <p class="text-gray-600 text-sm mb-4">{{ $report['description'] }}</p>
                            <div class="flex items-center text-teal-600 text-sm font-medium">
                                <span>View Report</span>
                                <x-lucide-icon name="arrow-right" size="16" class="ml-1 group-hover:translate-x-1 transition-transform" />
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <x-lucide-icon name="file-text" size="48" class="mx-auto text-gray-300 mb-4" />
                    <p class="text-gray-500 text-lg">No analytics reports available</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Regional Reports (Only for Super Admin and Regional Managers) -->
    @if(Auth::user()->hasRole(['super_admin', 'aem']))
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-orange-50 to-orange-50/50">
            <h2 class="text-lg font-semibold text-gray-900">Regional Summary Reports</h2>
        </div>
        
        <div class="p-6">
            <form action="{{ route('reports.regional.pdf', ['region' => 1]) }}" method="GET" class="max-w-md">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select Region</label>
                        <select name="region" required onchange="this.form.action = this.form.action.replace(/regional\/\d+/, 'regional/' + this.value)" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                            <option value="">Choose a region...</option>
                            @foreach(\App\Models\Region::byUserHierarchy()->orderBy('name')->get() as $region)
                                <option value="{{ $region->id }}">{{ $region->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="inline-flex items-center gap-2 bg-orange-600 hover:bg-orange-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-colors">
                        <x-lucide-icon name="download" size="18" />
                        <span>Generate Regional Report</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Help Text -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <div class="flex items-start gap-3">
            <x-lucide-icon name="info" size="24" class="text-blue-600 flex-shrink-0 mt-0.5" />
            <div>
                <h3 class="font-semibold text-blue-900 mb-2">How to Use Reports</h3>
                <ul class="list-disc list-inside space-y-1 text-blue-800 text-sm">
                    <li><strong>PDF Reports:</strong> Select your filters and click download to get a professionally formatted PDF report</li>
                    <li><strong>Analytics Reports:</strong> Click to view interactive data analysis in your browser</li>
                    <li><strong>Hierarchical Access:</strong> You can only generate reports for data within your assigned scope</li>
                    <li><strong>Filters:</strong> Use filters to narrow down reports to specific schools, conditions, or categories</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
