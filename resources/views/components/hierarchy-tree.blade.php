@php
    use App\Traits\HierarchicalScope;
    
    $hierarchy = HierarchicalScope::getUserHierarchyTree();
    $currentScope = HierarchicalScope::getCurrentUserScope();
    $user = auth()->user();
@endphp

<!-- Dynamic Hierarchical Tree Navigation with Dark Teal Theme -->
<div class="space-y-1.5" x-data="{ openSys: true, openMgmt: true, openRegionTree: true, openDistrictTree: true, openWardTree: true, openSchoolMgmt: true }">
    @if($user && $user->hasRole('super_admin'))
        <!-- SUPER ADMIN VIEW - Full System Access -->
        <div class="px-4 py-2.5 text-xs font-bold text-teal-300 uppercase tracking-wider">System Admin</div>
        
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('dashboard')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
            <x-lucide-icon name="dashboard" size="18" class="flex-shrink-0" />
            <span class="font-medium">Dashboard</span>
        </a>

        <!-- Hierarchy Navigation -->
        <details class="px-2 py-1 group" :open="openRegionTree" @toggle="openRegionTree = $event.target.open">
            <summary class="flex items-center gap-3 px-2 py-2.5 cursor-pointer text-sm font-semibold text-teal-100 hover:bg-teal-700/40 rounded-lg transition-all duration-200">
                <x-lucide-icon name="globe" size="18" class="flex-shrink-0" />
                <span>Regions ({{ count($hierarchy['regions'] ?? []) }})</span>
                <x-lucide-icon name="chevron-down" size="16" class="ml-auto group-open:rotate-180 transition-transform duration-200" />
            </summary>
            
            <div class="ml-4 space-y-1 mt-2 border-l-2 border-teal-700/30 pl-3">
                @forelse(\App\Models\Region::all() as $region)
                    <details class="px-2 py-1 group">
                        <summary class="flex items-center gap-3 px-2 py-1.5 cursor-pointer text-sm text-teal-200 hover:bg-teal-700/30 hover:text-white rounded transition-all duration-200">
                            <x-lucide-icon name="map-pin" size="16" class="flex-shrink-0" />
                            <span class="truncate">{{ $region->name }}</span>
                            <x-lucide-icon name="chevron-down" size="14" class="ml-auto group-open:rotate-180 transition-transform duration-200" />
                        </summary>
                        
                        <div class="ml-4 space-y-1 mt-1 border-l-2 border-teal-700/20 pl-3">
                            @forelse($region->districts as $district)
                                <details class="px-2 py-1 group">
                                    <summary class="flex items-center gap-2 px-2 py-1 cursor-pointer text-xs text-teal-300 hover:bg-teal-700/20 hover:text-teal-100 rounded transition-all duration-200">
                                        <x-lucide-icon name="layers" size="14" class="flex-shrink-0" />
                                        <span class="truncate">{{ $district->name }}</span>
                                        <x-lucide-icon name="chevron-down" size="12" class="ml-auto group-open:rotate-180 transition-transform duration-200" />
                                    </summary>
                                    
                                    <div class="ml-4 space-y-1 mt-1 border-l-2 border-teal-700/10 pl-3">
                                        @forelse($district->wards as $ward)
                                            <details class="px-2 py-1 group">
                                                <summary class="flex items-center gap-2 px-2 py-1 cursor-pointer text-xs text-teal-400 hover:bg-teal-700/20 hover:text-teal-100 rounded transition-all duration-200">
                                                    <x-lucide-icon name="building-2" size="12" class="flex-shrink-0" />
                                                    <span class="truncate">{{ $ward->name }}</span>
                                                    <x-lucide-icon name="chevron-down" size="11" class="ml-auto group-open:rotate-180 transition-transform duration-200" />
                                                </summary>
                                                
                                                <div class="ml-4 space-y-1 mt-1">
                                                    @forelse($ward->schools as $school)
                                                        <a href="{{ route('schools.show', $school) }}" 
                                                           class="flex items-center gap-2 px-2 py-1.5 text-xs text-teal-300 hover:text-white hover:bg-teal-600/40 rounded transition-all duration-200 group/item">
                                                            <x-lucide-icon name="school" size="12" class="flex-shrink-0 group-hover/item:scale-110 transition-transform" />
                                                            <span class="truncate">{{ $school->name }}</span>
                                                        </a>
                                                    @empty
                                                        <span class="text-xs text-teal-500/60 px-2 py-1 italic">No schools</span>
                                                    @endforelse
                                                </div>
                                            </details>
                                        @empty
                                            <span class="text-xs text-teal-500/60 px-2 py-1 italic">No wards</span>
                                        @endforelse
                                    </div>
                                </details>
                            @empty
                                <span class="text-xs text-teal-500/60 px-2 py-1 italic">No districts</span>
                            @endforelse
                        </div>
                    </details>
                @empty
                    <span class="text-xs text-teal-500/60 px-2 py-1 italic">No regions</span>
                @endforelse
            </div>
        </details>

        <!-- Quick Navigation Menu -->
        <div class="border-t border-teal-700/50 pt-3 mt-3">
            <div class="px-4 py-2 text-xs font-bold text-teal-300 uppercase tracking-wider">Management</div>
            
            <a href="{{ route('teachers.index') }}" 
               class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('teachers.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                <x-lucide-icon name="user-check" size="18" class="flex-shrink-0" />
                <span class="font-medium">Teachers</span>
            </a>

            <a href="{{ route('students.index') }}" 
               class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('students.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                <x-lucide-icon name="graduation-cap" size="18" class="flex-shrink-0" />
                <span class="font-medium">Students</span>
            </a>

            <a href="{{ route('schools.index') }}" 
               class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('schools.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                <x-lucide-icon name="school" size="18" class="flex-shrink-0" />
                <span class="font-medium">Schools</span>
            </a>

            <a href="{{ route('infrastructure.index') }}" 
               class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('infrastructure.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                <x-lucide-icon name="hard-hat" size="18" class="flex-shrink-0" />
                <span class="font-medium">Infrastructure</span>
            </a>

            <a href="{{ route('assets.index') }}" 
               class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('assets.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                <x-lucide-icon name="package" size="18" class="flex-shrink-0" />
                <span class="font-medium">Assets & Equipment</span>
            </a>

            <a href="{{ route('reports.index') }}" 
               class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('reports.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                <x-lucide-icon name="bar-chart" size="18" class="flex-shrink-0" />
                <span class="font-medium">Reports</span>
            </a>

            <a href="{{ route('users.index') }}" 
               class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('users.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                <x-lucide-icon name="users" size="18" class="flex-shrink-0" />
                <span class="font-medium">Users</span>
            </a>
        </div>
        @elseif($user && $user->hasRole('aem'))
        <!-- AEM VIEW - Regional Education Manager -->
        <div class="px-4 py-2.5 text-xs font-bold text-teal-300 uppercase tracking-wider">Regional Manager</div>
        
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('dashboard')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
            <x-lucide-icon name="dashboard" size="18" class="flex-shrink-0" />
            <span class="font-medium">Dashboard</span>
        </a>
        
        @php
            $region = \App\Models\Region::find($hierarchy['region_id'] ?? null);
        @endphp
        
        @if($region)
            <details :open="openDistrictTree" class="px-2 py-1 group" @toggle="openDistrictTree = $event.target.open">
                <summary class="flex items-center gap-3 px-2 py-2.5 cursor-pointer text-sm font-semibold text-teal-100 hover:bg-teal-700/40 rounded-lg transition-all duration-200">
                    <x-lucide-icon name="globe" size="18" class="flex-shrink-0" />
                    <span class="truncate">{{ $region->name }}</span>
                    <x-lucide-icon name="chevron-down" size="16" class="ml-auto group-open:rotate-180 transition-transform duration-200" />
                </summary>
                <div class="ml-4 space-y-1 mt-2 border-l-2 border-teal-700/30 pl-3">
                    <a href="{{ route('districts.index') }}" 
                       class="flex items-center gap-3 px-3 py-2 text-sm text-teal-200 hover:text-white hover:bg-teal-700/40 rounded transition-all duration-200 @if(request()->routeIs('districts.*')) bg-teal-700/50 text-white @endif">
                        <x-lucide-icon name="map-pin" size="16" class="flex-shrink-0" />
                        <span>All Districts ({{ count($hierarchy['districts'] ?? []) }})</span>
                    </a>
                    
                    @forelse($region->districts as $district)
                        <details class="px-2 py-1 group">
                            <summary class="flex items-center gap-2 px-2 py-1.5 cursor-pointer text-sm text-teal-200 hover:bg-teal-700/30 hover:text-white rounded transition-all duration-200">
                                <x-lucide-icon name="layers" size="14" class="flex-shrink-0" />
                                <span class="truncate">{{ $district->name }}</span>
                                <x-lucide-icon name="chevron-down" size="12" class="ml-auto group-open:rotate-180 transition-transform duration-200" />
                            </summary>
                            <div class="ml-4 space-y-1 mt-1 border-l-2 border-teal-700/20 pl-3">
                                @forelse($district->wards as $ward)
                                    <a href="{{ route('wards.show', $ward) }}" 
                                       class="flex items-center gap-2 px-2 py-1.5 text-xs text-teal-300 hover:text-white hover:bg-teal-600/40 rounded transition-all duration-200">
                                        <x-lucide-icon name="building-2" size="12" class="flex-shrink-0" />
                                        <span class="truncate">{{ $ward->name }}</span>
                                    </a>
                                @empty
                                    <span class="text-xs text-teal-500/60 px-2 py-1 italic">No wards</span>
                                @endforelse
                            </div>
                        </details>
                    @empty
                        <span class="text-xs text-teal-500/60 px-2 py-1 italic">No districts</span>
                    @endforelse
                </div>
            </details>

            <!-- Region Management Menu -->
            <div class="border-t border-teal-700/50 pt-3 mt-3" x-data="{ openMgmtAem: true }">
                <div class="px-4 py-2 text-xs font-bold text-teal-300 uppercase tracking-wider">Management</div>
                
                <a href="{{ route('teachers.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('teachers.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="user-check" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Teachers</span>
                </a>

                <a href="{{ route('students.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('students.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="graduation-cap" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Students</span>
                </a>

                <a href="{{ route('schools.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('schools.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="school" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Schools</span>
                </a>

                <a href="{{ route('infrastructure.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('infrastructure.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="hard-hat" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Infrastructure</span>
                </a>

                <a href="{{ route('assets.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('assets.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="package" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Assets & Equipment</span>
                </a>

                <a href="{{ route('approvals.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('approvals.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="check-circle-2" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Approvals</span>
                </a>

                <a href="{{ route('reports.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('reports.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="bar-chart" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Reports</span>
                </a>
            </div>
        @endif
    @elseif($user && $user->hasRole('aet'))
        <!-- AET VIEW - District Education Manager -->
        <div class="px-4 py-2.5 text-xs font-bold text-teal-300 uppercase tracking-wider">District Manager</div>
        
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('dashboard')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
            <x-lucide-icon name="dashboard" size="18" class="flex-shrink-0" />
            <span class="font-medium">Dashboard</span>
        </a>
        
        @php
            $district = \App\Models\District::find($hierarchy['district_id'] ?? null);
        @endphp
        
        @if($district)
            <details open class="px-2 py-1 group">
                <summary class="flex items-center gap-3 px-2 py-2.5 cursor-pointer text-sm font-semibold text-teal-100 hover:bg-teal-700/40 rounded-lg transition-all duration-200">
                    <x-lucide-icon name="globe" size="18" class="flex-shrink-0" />
                    <span class="truncate">{{ $district->region->name }}</span>
                    <x-lucide-icon name="chevron-down" size="16" class="ml-auto group-open:rotate-180 transition-transform duration-200" />
                </summary>
                <div class="ml-4 space-y-1 mt-2 border-l-2 border-teal-700/30 pl-3">
                    <a href="{{ route('wards.index') }}" 
                       class="flex items-center gap-3 px-3 py-2 text-sm text-teal-200 hover:text-white hover:bg-teal-700/40 rounded transition-all duration-200 @if(request()->routeIs('wards.*')) bg-teal-700/50 text-white @endif">
                        <x-lucide-icon name="layers" size="16" class="flex-shrink-0" />
                        <span class="truncate">{{ $district->name }}: All Wards ({{ count($hierarchy['wards'] ?? []) }})</span>
                    </a>
                    
                    @forelse($district->wards as $ward)
                        <details class="px-2 py-1 group">
                            <summary class="flex items-center gap-2 px-2 py-1.5 cursor-pointer text-sm text-teal-200 hover:bg-teal-700/30 hover:text-white rounded transition-all duration-200">
                                <x-lucide-icon name="building-2" size="14" class="flex-shrink-0" />
                                <span class="truncate">{{ $ward->name }}</span>
                                <x-lucide-icon name="chevron-down" size="12" class="ml-auto group-open:rotate-180 transition-transform duration-200" />
                            </summary>
                            <div class="ml-4 space-y-1 mt-1 border-l-2 border-teal-700/20 pl-3">
                                @forelse($ward->schools as $school)
                                    <a href="{{ route('schools.show', $school) }}" 
                                       class="flex items-center gap-2 px-2 py-1.5 text-xs text-teal-300 hover:text-white hover:bg-teal-600/40 rounded transition-all duration-200">
                                        <x-lucide-icon name="school" size="12" class="flex-shrink-0" />
                                        <span class="truncate">{{ $school->name }}</span>
                                    </a>
                                @empty
                                    <span class="text-xs text-teal-500/60 px-2 py-1 italic">No schools</span>
                                @endforelse
                            </div>
                        </details>
                    @empty
                        <span class="text-xs text-teal-500/60 px-2 py-1 italic">No wards</span>
                    @endforelse
                </div>
            </details>

            <!-- AET (District) Management Menu -->
            <div class="border-t border-teal-700/50 pt-3 mt-3">
                <div class="px-4 py-2 text-xs font-bold text-teal-300 uppercase tracking-wider">Management</div>
                
                <a href="{{ route('teachers.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('teachers.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="user-check" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Teachers</span>
                </a>

                <a href="{{ route('students.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('students.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="graduation-cap" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Students</span>
                </a>

                <a href="{{ route('schools.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('schools.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="school" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Schools</span>
                </a>

                <a href="{{ route('infrastructure.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('infrastructure.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="hard-hat" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Infrastructure</span>
                </a>

                <a href="{{ route('assets.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('assets.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="package" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Assets & Equipment</span>
                </a>

                <a href="{{ route('approvals.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('approvals.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="check-circle-2" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Approvals</span>
                </a>

                <a href="{{ route('reports.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('reports.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="bar-chart" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Reports</span>
                </a>
            </div>
        @endif
    @elseif($user && $user->hasRole('aek'))
        <!-- AEK VIEW - Ward Education Manager -->
        <div class="px-4 py-2.5 text-xs font-bold text-teal-300 uppercase tracking-wider">Ward Manager</div>
        
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('dashboard')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
            <x-lucide-icon name="dashboard" size="18" class="flex-shrink-0" />
            <span class="font-medium">Dashboard</span>
        </a>
        
        @php
            $ward = \App\Models\Ward::find($hierarchy['ward_id'] ?? null);
        @endphp
        
        @if($ward)
            <details open class="px-2 py-1 group">
                <summary class="flex items-center gap-3 px-2 py-2.5 cursor-pointer text-sm font-semibold text-teal-100 hover:bg-teal-700/40 rounded-lg transition-all duration-200">
                    <x-lucide-icon name="globe" size="18" class="flex-shrink-0" />
                    <span class="truncate">{{ $ward->district->region->name }} → {{ $ward->district->name }}</span>
                    <x-lucide-icon name="chevron-down" size="16" class="ml-auto group-open:rotate-180 transition-transform duration-200" />
                </summary>
                <div class="ml-4 space-y-1 mt-2 border-l-2 border-teal-700/30 pl-3">
                    <a href="{{ route('schools.index') }}" 
                       class="flex items-center gap-3 px-3 py-2 text-sm text-teal-200 hover:text-white hover:bg-teal-700/40 rounded transition-all duration-200 @if(request()->routeIs('schools.*')) bg-teal-700/50 text-white @endif">
                        <x-lucide-icon name="building-2" size="16" class="flex-shrink-0" />
                        <span class="truncate">{{ $ward->name }}: All Schools ({{ count($hierarchy['schools'] ?? []) }})</span>
                    </a>
                    
                    @forelse($ward->schools as $school)
                        <a href="{{ route('schools.show', $school) }}" 
                           class="flex items-center gap-2 px-2 py-1.5 text-sm text-teal-300 hover:text-white hover:bg-teal-600/40 rounded transition-all duration-200">
                            <x-lucide-icon name="school" size="14" class="flex-shrink-0" />
                            <span class="truncate">{{ $school->name }}</span>
                        </a>
                    @empty
                        <span class="text-xs text-teal-500/60 px-2 py-1 italic">No schools</span>
                    @endforelse
                </div>
            </details>

            <!-- Ward Management Menu -->
            <div class="border-t border-teal-700/50 pt-3 mt-3">
                <div class="px-4 py-2 text-xs font-bold text-teal-300 uppercase tracking-wider">Management</div>
                
                <a href="{{ route('teachers.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('teachers.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="user-check" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Teachers</span>
                </a>

                <a href="{{ route('students.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('students.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="graduation-cap" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Students</span>
                </a>

                <a href="{{ route('schools.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('schools.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="school" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Schools</span>
                </a>

                <a href="{{ route('infrastructure.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('infrastructure.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="hard-hat" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Infrastructure</span>
                </a>

                <a href="{{ route('assets.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('assets.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="package" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Assets & Equipment</span>
                </a>

                <a href="{{ route('approvals.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('approvals.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="check-circle-2" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Approvals</span>
                </a>

                <a href="{{ route('reports.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('reports.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                    <x-lucide-icon name="bar-chart" size="18" class="flex-shrink-0" />
                    <span class="font-medium">Reports</span>
                </a>
            </div>
        @endif
    @elseif($user && $user->hasAnyRole(['headteacher', 'teacher', 'student']))
        <!-- SCHOOL VIEW - Headteacher, Teacher, Student Access -->
        <div class="px-4 py-2.5 text-xs font-bold text-teal-300 uppercase tracking-wider">School Dashboard</div>
        
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('dashboard')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
            <x-lucide-icon name="dashboard" size="18" class="flex-shrink-0" />
            <span class="font-medium">Dashboard</span>
        </a>
        
        @php
            $school = \App\Models\School::find($hierarchy['school_id'] ?? null);
        @endphp
        
        @if($school)
            <!-- School Info -->
            <div class="px-4 py-3 border-t border-teal-700/50 mt-3 bg-teal-900/20 rounded-lg">
                <div class="flex items-center gap-2 font-semibold text-white mb-1">
                    <x-lucide-icon name="school" size="18" class="flex-shrink-0" />
                    <span class="truncate">{{ $school->name }}</span>
                </div>
                <div class="flex items-center gap-2 text-xs text-teal-300 ml-7">
                    <x-lucide-icon name="map-pin" size="14" class="flex-shrink-0" />
                    <span class="truncate">{{ $school->ward->name }}, {{ $school->district->name }}</span>
                </div>
            </div>
            
            <!-- School-specific Menu Items -->
            <nav class="space-y-1 border-t border-teal-700/50 pt-3 mt-3">
                @if($user->hasRole('headteacher'))
                    <a href="{{ route('teachers.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('teachers.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="user-check" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Teachers</span>
                    </a>

                    <a href="{{ route('students.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('students.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="graduation-cap" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Students</span>
                    </a>

                    <a href="{{ route('infrastructure.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('infrastructure.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="hard-hat" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Infrastructure</span>
                    </a>

                    <a href="{{ route('assets.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('assets.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="package" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Assets & Equipment</span>
                    </a>

                    <a href="{{ route('classes.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('classes.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="rows" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Classes</span>
                    </a>

                    <a href="{{ route('staff.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('staff.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="users" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Staff</span>
                    </a>
                @endif

                @if($user->hasRole('teacher'))
                    <a href="{{ route('my-classes.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('my-classes.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="notebook-text" size="18" class="flex-shrink-0" />
                        <span class="font-medium">My Classes</span>
                    </a>

                    <a href="{{ route('attendance.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('attendance.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="check-square" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Attendance</span>
                    </a>

                    <a href="{{ route('grades.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('grades.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="clipboard-list" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Grades</span>
                    </a>

                    <a href="{{ route('timetable.view') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('timetable.view')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="calendar-range" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Timetable</span>
                    </a>

                    <a href="{{ route('submissions.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('submissions.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="send" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Submissions</span>
                    </a>
                @endif

                @if($user->hasRole('student'))
                    <a href="{{ route('courses.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('courses.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="book-open" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Courses</span>
                    </a>

                    <a href="{{ route('my-grades.index') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('my-grades.*')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="clipboard-check" size="18" class="flex-shrink-0" />
                        <span class="font-medium">My Grades</span>
                    </a>

                    <a href="{{ route('attendance.view') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('attendance.view')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="check-circle-2" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Attendance</span>
                    </a>

                    <a href="{{ route('schedule.view') }}" 
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-teal-100 hover:bg-teal-700/50 hover:text-white rounded-lg transition-all duration-200 @if(request()->routeIs('schedule.view')) bg-teal-700/60 text-white shadow-lg shadow-teal-900/20 @endif">
                        <x-lucide-icon name="clock-4" size="18" class="flex-shrink-0" />
                        <span class="font-medium">Schedule</span>
                    </a>
                @endif
            </nav>
        @endif
    @endif
</div>
