<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\School;
use App\Models\InfrastructureItem;
use App\Models\District;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // System-wide reports
        $reports = [
            [
                'id' => 'user-summary',
                'title' => 'User Summary',
                'description' => 'Overview of all users by role and status',
                'type' => 'Users',
            ],
            [
                'id' => 'schools-overview',
                'title' => 'Schools Overview',
                'description' => 'Schools distribution across regions and districts',
                'type' => 'Schools',
            ],
            [
                'id' => 'infrastructure-status',
                'title' => 'Infrastructure Status',
                'description' => 'Infrastructure items condition and maintenance status',
                'type' => 'Infrastructure',
            ],
            [
                'id' => 'staffing-analysis',
                'title' => 'Staffing Analysis',
                'description' => 'Teacher and staff distribution across schools',
                'type' => 'Human Resources',
            ],
            [
                'id' => 'students-enrollment',
                'title' => 'Student Enrollment',
                'description' => 'Student numbers and enrollment trends',
                'type' => 'Students',
            ],
            [
                'id' => 'geographic-distribution',
                'title' => 'Geographic Distribution',
                'description' => 'Resources distribution by region and district',
                'type' => 'Geography',
            ],
        ];

        return view('reports.index', compact('reports'));
    }

    public function show(string $id)
    {
        $reportData = $this->generateReport($id);

        if (!$reportData) {
            abort(404);
        }

        return view('reports.show', ['report' => $reportData]);
    }

    private function generateReport(string $id): ?array
    {
        return match ($id) {
            'user-summary' => $this->getUserSummary(),
            'schools-overview' => $this->getSchoolsOverview(),
            'infrastructure-status' => $this->getInfrastructureStatus(),
            'staffing-analysis' => $this->getStaffingAnalysis(),
            'students-enrollment' => $this->getStudentsEnrollment(),
            'geographic-distribution' => $this->getGeographicDistribution(),
            default => null,
        };
    }

    private function getUserSummary(): array
    {
        $roles = ['super_admin', 'aem', 'aet', 'aek', 'headteacher', 'teacher', 'student'];
        $roleStats = [];

        foreach ($roles as $role) {
            $roleStats[$role] = [
                'active' => User::whereHas('roles', fn($q) => $q->where('name', $role))
                    ->where('status', 'active')->count(),
                'inactive' => User::whereHas('roles', fn($q) => $q->where('name', $role))
                    ->where('status', 'inactive')->count(),
                'pending' => User::whereHas('roles', fn($q) => $q->where('name', $role))
                    ->where('status', 'pending')->count(),
            ];
        }

        return [
            'id' => 'user-summary',
            'title' => 'User Summary',
            'type' => 'Users',
            'description' => 'Overview of all users by role and status',
            'summary' => [
                'total_users' => User::count(),
                'active_users' => User::where('status', 'active')->count(),
                'inactive_users' => User::where('status', 'inactive')->count(),
                'pending_users' => User::where('status', 'pending')->count(),
            ],
            'roleStats' => $roleStats,
        ];
    }

    private function getSchoolsOverview(): array
    {
        return [
            'id' => 'schools-overview',
            'title' => 'Schools Overview',
            'type' => 'Schools',
            'description' => 'Schools distribution across regions and districts',
            'summary' => [
                'total_schools' => School::count(),
                'primary_schools' => School::where('type', 'primary')->count(),
                'secondary_schools' => School::where('type', 'secondary')->count(),
                'combined_schools' => School::where('type', 'combined')->count(),
                'active_schools' => School::where('status', 'active')->count(),
            ],
            'regionBreakdown' => Region::withCount('schools')->get(),
            'districtBreakdown' => District::withCount('schools')->get(),
        ];
    }

    private function getInfrastructureStatus(): array
    {
        return [
            'id' => 'infrastructure-status',
            'title' => 'Infrastructure Status',
            'type' => 'Infrastructure',
            'description' => 'Infrastructure items condition and maintenance status',
            'summary' => [
                'total_items' => InfrastructureItem::count(),
                'active' => InfrastructureItem::where('status', 'active')->count(),
                'under_repair' => InfrastructureItem::where('status', 'under_repair')->count(),
                'condemned' => InfrastructureItem::where('status', 'condemned')->count(),
            ],
            'conditionBreakdown' => [
                'new' => InfrastructureItem::where('condition', 'new')->count(),
                'good' => InfrastructureItem::where('condition', 'good')->count(),
                'fair' => InfrastructureItem::where('condition', 'fair')->count(),
                'poor' => InfrastructureItem::where('condition', 'poor')->count(),
                'condemned' => InfrastructureItem::where('condition', 'condemned')->count(),
            ],
            'categoryBreakdown' => InfrastructureItem::select('category')
                ->selectRaw('COUNT(*) as count')
                ->groupBy('category')
                ->get(),
        ];
    }

    private function getStaffingAnalysis(): array
    {
        return [
            'id' => 'staffing-analysis',
            'title' => 'Staffing Analysis',
            'type' => 'Human Resources',
            'description' => 'Teacher and staff distribution across schools',
            'summary' => [
                'total_teachers' => User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))->count(),
                'total_headteachers' => User::whereHas('roles', fn($q) => $q->where('name', 'headteacher'))->count(),
                'total_managers' => User::whereHas('roles', fn($q) => $q->whereIn('name', ['aem', 'aet', 'aek']))->count(),
            ],
            'teachersByStatus' => [
                'active' => User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))
                    ->where('status', 'active')->count(),
                'inactive' => User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))
                    ->where('status', 'inactive')->count(),
            ],
        ];
    }

    private function getStudentsEnrollment(): array
    {
        return [
            'id' => 'students-enrollment',
            'title' => 'Student Enrollment',
            'type' => 'Students',
            'description' => 'Student numbers and enrollment trends',
            'summary' => [
                'total_students' => User::whereHas('roles', fn($q) => $q->where('name', 'student'))->count(),
                'active_students' => User::whereHas('roles', fn($q) => $q->where('name', 'student'))
                    ->where('status', 'active')->count(),
                'pending_students' => User::whereHas('roles', fn($q) => $q->where('name', 'student'))
                    ->where('status', 'pending')->count(),
            ],
        ];
    }

    private function getGeographicDistribution(): array
    {
        return [
            'id' => 'geographic-distribution',
            'title' => 'Geographic Distribution',
            'type' => 'Geography',
            'description' => 'Resources distribution by region and district',
            'regions' => Region::withCount('schools', 'districts')
                ->with([
                    'districts' => fn($q) => $q->withCount('schools')
                ])
                ->get(),
        ];
    }
}
