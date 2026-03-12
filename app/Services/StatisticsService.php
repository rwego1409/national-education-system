<?php

namespace App\Services;

use App\Models\User;
use App\Models\School;
use App\Models\Region;
use App\Models\District;
use App\Models\Ward;
use App\Models\InfrastructureItem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatisticsService
{
    private const CACHE_TTL = 3600; // 1 hour
    private const CACHE_PREFIX = 'stats:';

    /**
     * Get or cache statistics for super admin dashboard
     */
    public function getSuperAdminStats(): array
    {
        return Cache::remember(self::CACHE_PREFIX . 'super_admin', self::CACHE_TTL, function () {
            $now = Carbon::now();
            
            // Get counts in a single optimized query batch
            $stats = [
                'total_regions' => Region::count(),
                'total_districts' => District::count(),
                'total_wards' => Ward::count(),
                'total_schools' => School::count(),
                'total_users' => User::count(),
            ];

            // Optimized role-based counts using single queries with conditionals
            $roleStats = DB::table('users')
                ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->where('model_has_roles.model_type', User::class)
                ->where('users.status', 'active')
                ->whereIn('roles.name', ['teacher', 'student'])
                ->select('roles.name', DB::raw('COUNT(*) as count'))
                ->groupBy('roles.name')
                ->get()
                ->keyBy('name');

            $stats['total_teachers'] = $roleStats->get('teacher')?->count ?? 0;
            $stats['total_students'] = $roleStats->get('student')?->count ?? 0;
            $stats['pending_approvals'] = User::where('status', 'pending')->count();

            // Optimized retiring teachers count (using database for filtering)
            $retirementDate = $now->copy()->subYears(59);
            $stats['retiring_soon'] = User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))
                ->where('status', 'active')
                ->whereNotNull('dob')
                ->where('dob', '<=', $retirementDate)
                ->count();

            // Infrastructure critical count
            $stats['infrastructure_critical'] = InfrastructureItem::where('condition', 'critical')
                ->where('status', 'operational')
                ->count();

            $stats['inactive_schools'] = School::where('status', '!=', 'operational')->count();

            return $stats;
        });
    }

    /**
     * Get retiring teachers list (cached separately)
     */
    public function getRetiringTeachers(int $limit = 5): \Illuminate\Support\Collection
    {
        return Cache::remember(self::CACHE_PREFIX . "retiring_teachers:{$limit}", self::CACHE_TTL, function () use ($limit) {
            $now = Carbon::now();
            $retirementDate = $now->copy()->subYears(59);
            
            return User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))
                ->where('status', 'active')
                ->whereNotNull('dob')
                ->where('dob', '<=', $retirementDate)
                ->with(['school:id,name', 'district:id,name'])
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Get regional statistics
     */
    public function getRegionalStats(int $regionId): array
    {
        return Cache::remember(self::CACHE_PREFIX . "region:{$regionId}", self::CACHE_TTL, function () use ($regionId) {
            $now = Carbon::now();
            
            $stats = [
                'total_schools' => School::where('region_id', $regionId)
                    ->where('status', 'operational')
                    ->count(),
            ];

            // Optimized role-based counts for region
            $roleStats = DB::table('users')
                ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->where('model_has_roles.model_type', User::class)
                ->where('users.region_id', $regionId)
                ->where('users.status', 'active')
                ->whereIn('roles.name', ['teacher', 'student'])
                ->select('roles.name', DB::raw('COUNT(*) as count'))
                ->groupBy('roles.name')
                ->get()
                ->keyBy('name');

            $stats['total_teachers'] = $roleStats->get('teacher')?->count ?? 0;
            $stats['total_students'] = $roleStats->get('student')?->count ?? 0;
            
            $stats['pending_approvals'] = User::where('region_id', $regionId)
                ->where('status', 'pending')
                ->count();

            $retirementDate = $now->copy()->subYears(59);
            $stats['retiring_soon'] = User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))
                ->where('region_id', $regionId)
                ->where('dob', '<=', $retirementDate)
                ->whereNotNull('dob')
                ->count();

            $stats['infrastructure_critical'] = InfrastructureItem::where('region_id', $regionId)
                ->where('condition', 'critical')
                ->count();

            return $stats;
        });
    }

    /**
     * Get district statistics
     */
    public function getDistrictStats(int $districtId): array
    {
        return Cache::remember(self::CACHE_PREFIX . "district:{$districtId}", self::CACHE_TTL, function () use ($districtId) {
            $now = Carbon::now();
            
            $stats = [
                'total_schools' => School::where('district_id', $districtId)
                    ->where('status', 'operational')
                    ->count(),
            ];

            // Optimized role-based counts for district
            $roleStats = DB::table('users')
                ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->where('model_has_roles.model_type', User::class)
                ->where('users.district_id', $districtId)
                ->where('users.status', 'active')
                ->whereIn('roles.name', ['teacher', 'student'])
                ->select('roles.name', DB::raw('COUNT(*) as count'))
                ->groupBy('roles.name')
                ->get()
                ->keyBy('name');

            $stats['total_teachers'] = $roleStats->get('teacher')?->count ?? 0;
            $stats['total_students'] = $roleStats->get('student')?->count ?? 0;
            
            $stats['pending_approvals'] = User::where('district_id', $districtId)
                ->where('status', 'pending')
                ->count();

            $retirementDate = $now->copy()->subYears(59);
            $stats['retiring_soon'] = User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))
                ->where('district_id', $districtId)
                ->where('dob', '<=', $retirementDate)
                ->whereNotNull('dob')
                ->count();

            $stats['infrastructure_critical'] = InfrastructureItem::where('district_id', $districtId)
                ->where('condition', 'critical')
                ->count();

            return $stats;
        });
    }

    /**
     * Get ward statistics
     */
    public function getWardStats(int $wardId): array
    {
        return Cache::remember(self::CACHE_PREFIX . "ward:{$wardId}", self::CACHE_TTL, function () use ($wardId) {
            $stats = [
                'total_schools' => School::where('ward_id', $wardId)
                    ->where('status', 'operational')
                    ->count(),
            ];

            // Optimized role-based counts for ward
            $roleStats = DB::table('users')
                ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->where('model_has_roles.model_type', User::class)
                ->where('users.ward_id', $wardId)
                ->where('users.status', 'active')
                ->whereIn('roles.name', ['teacher', 'student'])
                ->select('roles.name', DB::raw('COUNT(*) as count'))
                ->groupBy('roles.name')
                ->get()
                ->keyBy('name');

            $stats['total_teachers'] = $roleStats->get('teacher')?->count ?? 0;
            $stats['total_students'] = $roleStats->get('student')?->count ?? 0;
            
            $stats['pending_approvals'] = User::where('ward_id', $wardId)
                ->where('status', 'pending')
                ->count();

            $stats['infrastructure_critical'] = InfrastructureItem::where('ward_id', $wardId)
                ->where('condition', 'critical')
                ->count();

            return $stats;
        });
    }

    /**
     * Get school statistics with optimized queries
     */
    public function getSchoolStats(int $schoolId): array
    {
        return Cache::remember(self::CACHE_PREFIX . "school:{$schoolId}", self::CACHE_TTL, function () use ($schoolId) {
            // Use a single query with conditional aggregation for better performance
            $userStats = DB::table('users')
                ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->join('user_scopes', 'users.id', '=', 'user_scopes.user_id')
                ->where('user_scopes.school_id', $schoolId)
                ->where('users.status', 'active')
                ->whereIn('roles.name', ['teacher', 'student'])
                ->select(
                    'roles.name as role',
                    DB::raw('COUNT(*) as count'),
                    DB::raw('SUM(CASE WHEN users.gender = "M" THEN 1 ELSE 0 END) as male_count'),
                    DB::raw('SUM(CASE WHEN users.gender = "F" THEN 1 ELSE 0 END) as female_count')
                )
                ->groupBy('roles.name')
                ->get()
                ->keyBy('role');

            $teacherStats = $userStats->get('teacher');
            $studentStats = $userStats->get('student');

            $stats = [
                'total_teachers' => $teacherStats?->count ?? 0,
                'total_students' => $studentStats?->count ?? 0,
                'male_teachers' => $teacherStats?->male_count ?? 0,
                'female_teachers' => $teacherStats?->female_count ?? 0,
                'male_students' => $studentStats?->male_count ?? 0,
                'female_students' => $studentStats?->female_count ?? 0,
                'pending_approvals' => 0,
            ];

            // Infrastructure stats using conditional aggregation
            $infraStats = InfrastructureItem::where('school_id', $schoolId)
                ->select(
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN `condition` = "critical" THEN 1 ELSE 0 END) as critical'),
                    DB::raw('SUM(CASE WHEN category = "classroom" THEN 1 ELSE 0 END) as classrooms'),
                    DB::raw('SUM(CASE WHEN category = "laboratory" THEN 1 ELSE 0 END) as laboratories'),
                    DB::raw('SUM(CASE WHEN category = "dormitory" THEN 1 ELSE 0 END) as dormitories')
                )
                ->first();

            $stats['infrastructure_critical'] = $infraStats?->critical ?? 0;
            $stats['classrooms'] = $infraStats?->classrooms ?? 0;
            $stats['laboratories'] = $infraStats?->laboratories ?? 0;
            $stats['dormitories'] = $infraStats?->dormitories ?? 0;

            return $stats;
        });
    }

    /**
     * Invalidate all statistics caches
     */
    public function clearAllStats(): void
    {
        // Clear all cached statistics by pattern
        // Note: This is a simple implementation - for production with Redis, use tags
        Cache::flush();
    }

    /**
     * Invalidate statistics for a specific region
     */
    public function clearRegionStats(int $regionId): void
    {
        Cache::forget(self::CACHE_PREFIX . "region:{$regionId}");
        Cache::forget(self::CACHE_PREFIX . 'super_admin');
    }

    /**
     * Invalidate statistics for a specific district
     */
    public function clearDistrictStats(int $districtId): void
    {
        Cache::forget(self::CACHE_PREFIX . "district:{$districtId}");
        
        // Also clear parent region cache
        $district = District::find($districtId);
        if ($district) {
            $this->clearRegionStats($district->region_id);
        }
    }

    /**
     * Invalidate statistics for a specific ward
     */
    public function clearWardStats(int $wardId): void
    {
        Cache::forget(self::CACHE_PREFIX . "ward:{$wardId}");
        
        // Also clear parent caches
        $ward = Ward::find($wardId);
        if ($ward) {
            $this->clearDistrictStats($ward->district_id);
        }
    }

    /**
     * Invalidate statistics for a specific school
     */
    public function clearSchoolStats(int $schoolId): void
    {
        Cache::forget(self::CACHE_PREFIX . "school:{$schoolId}");
        
        // Also clear parent caches
        $school = School::find($schoolId);
        if ($school) {
            $this->clearWardStats($school->ward_id);
        }
    }
}

