<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\District;
use App\Models\Ward;
use App\Models\School;
use App\Models\User;
use App\Models\InfrastructureItem;
use App\Services\StatisticsService;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected StatisticsService $statsService;

    public function __construct(StatisticsService $statsService)
    {
        $this->statsService = $statsService;
    }

    public function index()
    {
        $user = Auth::user();
        
        // Get first role or use default
        $roles = $user->getRoleNames();
        if ($roles->isEmpty()) {
            return view('dashboards.no-role', ['user' => $user]);
        }
        
        $role = $roles->first();

        return match ($role) {
            'super_admin' => $this->superAdminDashboard(),
            'aem' => $this->aemDashboard($user),
            'aet' => $this->aetDashboard($user),
            'aek' => $this->aekDashboard($user),
            'headteacher' => $this->htDashboard($user),
            'teacher' => $this->teacherDashboard($user),
            'student' => $this->studentDashboard($user),
            default => view('dashboards.no-role', ['user' => $user, 'role' => $role]),
        };
    }

    private function superAdminDashboard()
    {
        // Use cached statistics service for much better performance
        $stats = $this->statsService->getSuperAdminStats();
        
        // Get retiring teachers list (also cached)
        $retiringTeachers = $this->statsService->getRetiringTeachers(5);
        
        // Get regions with district counts (cached query)
        $regions = Region::withCount('districts')->get();

        return view('dashboards.super-admin', [
            'stats' => $stats,
            'regions' => $regions,
            'retiringTeachers' => $retiringTeachers,
        ]);
    }

    private function aemDashboard(User $user)
    {
        // Get region_id from UserScope
        $regionId = $user->scope?->region_id;
        
        if (!$regionId) {
            return view('dashboards.no-role', ['user' => $user, 'error' => 'No region assigned']);
        }
        
        $region = Region::find($regionId);
        
        // Use cached statistics service
        $stats = $this->statsService->getRegionalStats($regionId);

        return view('dashboards.regional', [
            'stats' => $stats,
            'region' => $region,
            'districts' => District::where('region_id', $regionId)->withCount('schools')->get(),
        ]);
    }

    private function aetDashboard(User $user)
    {
        // Get district_id from UserScope
        $districtId = $user->scope?->district_id;
        
        if (!$districtId) {
            return view('dashboards.no-role', ['user' => $user, 'error' => 'No district assigned']);
        }
        
        $district = District::find($districtId);
        
        // Use cached statistics service
        $stats = $this->statsService->getDistrictStats($districtId);

        return view('dashboards.district', [
            'stats' => $stats,
            'district' => $district,
            'schools' => School::where('district_id', $districtId)
                ->where('status', 'operational')
                ->select('id', 'name', 'type', 'status', 'ward_id') // Only select needed columns
                ->get(),
            'wards' => Ward::where('district_id', $districtId)->withCount('schools')->get(),
        ]);
    }

    private function aekDashboard(User $user)
    {
        // Get ward_id from UserScope
        $wardId = $user->scope?->ward_id;
        
        if (!$wardId) {
            return view('dashboards.no-role', ['user' => $user, 'error' => 'No ward assigned']);
        }
        
        $ward = Ward::find($wardId);
        
        // Use cached statistics service
        $stats = $this->statsService->getWardStats($wardId);
        
        // Get schools for this ward
        $schools = School::where('ward_id', $wardId)
            ->where('status', 'operational')
            ->select('id', 'name', 'type', 'status', 'classroom_count')
            ->get();

        // Calculate overcrowded schools (this is dynamic and shouldn't be cached long)
        $stats['overcrowded_schools'] = $schools->filter(function($s) {
            if (!$s->classroom_count) return false;
            $studentCount = User::whereHas('roles', fn($q) => $q->where('name', 'student'))
                ->whereHas('scope', fn($q) => $q->where('school_id', $s->id))
                ->where('status', 'active')
                ->count();
            return $studentCount > $s->classroom_count * 50;
        })->count();

        return view('dashboards.ward', [
            'stats' => $stats,
            'ward' => $ward,
            'schools' => $schools,
        ]);
    }

    private function htDashboard(User $user)
    {
        // Get school_id from UserScope, not from user table
        $schoolId = $user->scope?->school_id;
        
        if (!$schoolId) {
            return view('dashboards.no-role', ['user' => $user, 'error' => 'No school assigned']);
        }
        
        $school = School::select('id', 'name', 'type', 'status', 'ward_id', 'district_id', 'region_id')
            ->find($schoolId);
        
        // Use cached statistics service
        $stats = $this->statsService->getSchoolStats($schoolId);

        // Get teachers list with minimal data
        $teachers = User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))
            ->whereHas('scope', fn($q) => $q->where('school_id', $schoolId))
            ->where('status', 'active')
            ->select('id', 'name', 'email', 'gender', 'phone')
            ->with('roles:id,name')
            ->get();
        
        // Get recent infrastructure
        $infrastructure = InfrastructureItem::where('school_id', $schoolId)
            ->select('id', 'name', 'category', 'condition', 'status', 'quantity')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboards.school', [
            'stats' => $stats,
            'school' => $school,
            'teachers' => $teachers,
            'infrastructure' => $infrastructure,
        ]);
    }

    private function teacherDashboard(User $user)
    {
        $schoolId = $user->scope?->school_id;
        return view('dashboards.teacher', [
            'teacher' => $user,
            'school' => $schoolId ? School::find($schoolId) : null,
        ]);
    }

    private function studentDashboard(User $user)
    {
        $expectedGraduation = $user->expected_graduation_date;
        $schoolId = $user->scope?->school_id;

        return view('dashboards.student', [
            'student' => $user,
            'school' => $schoolId ? School::find($schoolId) : null,
            'monthsUntilGraduation' => $expectedGraduation ? now()->diffInMonths($expectedGraduation, false) : null,
        ]);
    }
}
