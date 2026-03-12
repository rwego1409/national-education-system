<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use App\Models\InfrastructureItem;
use App\Models\Region;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfReportController extends Controller
{
    /**
     * Generate School Performance Report PDF
     */
    public function schoolReport(School $school)
    {
        // Verify access
        $user = Auth::user();
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $school->region_id,
            resourceDistrictId: $school->district_id,
            resourceWardId: $school->ward_id,
            resourceSchoolId: $school->id
        )) {
            abort(403);
        }

        // Get school data
        $school->load(['ward.district.region']);

        $stats = [
            'total_teachers' => User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))
                ->whereHas('scope', fn($q) => $q->where('school_id', $school->id))
                ->where('status', 'active')
                ->count(),
            'total_students' => User::whereHas('roles', fn($q) => $q->where('name', 'student'))
                ->whereHas('scope', fn($q) => $q->where('school_id', $school->id))
                ->where('status', 'active')
                ->count(),
            'male_teachers' => User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))
                ->whereHas('scope', fn($q) => $q->where('school_id', $school->id))
                ->where('gender', 'M')
                ->where('status', 'active')
                ->count(),
            'female_teachers' => User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))
                ->whereHas('scope', fn($q) => $q->where('school_id', $school->id))
                ->where('gender', 'F')
                ->where('status', 'active')
                ->count(),
            'male_students' => User::whereHas('roles', fn($q) => $q->where('name', 'student'))
                ->whereHas('scope', fn($q) => $q->where('school_id', $school->id))
                ->where('gender', 'M')
                ->where('status', 'active')
                ->count(),
            'female_students' => User::whereHas('roles', fn($q) => $q->where('name', 'student'))
                ->whereHas('scope', fn($q) => $q->where('school_id', $school->id))
                ->where('gender', 'F')
                ->where('status', 'active')
                ->count(),
        ];

        $infrastructure = InfrastructureItem::where('school_id', $school->id)
            ->orderBy('condition')
            ->get();

        $infraConditions = [
            'new' => InfrastructureItem::where('school_id', $school->id)->where('condition', 'new')->count(),
            'good' => InfrastructureItem::where('school_id', $school->id)->where('condition', 'good')->count(),
            'fair' => InfrastructureItem::where('school_id', $school->id)->where('condition', 'fair')->count(),
            'poor' => InfrastructureItem::where('school_id', $school->id)->where('condition', 'poor')->count(),
            'critical' => InfrastructureItem::where('school_id', $school->id)->where('condition', 'critical')->count(),
        ];

        $pdf = Pdf::loadView('reports.pdf.school-report', compact('school', 'stats', 'infrastructure', 'infraConditions'));
        
        return $pdf->download('school-report-' . $school->id . '-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Generate Infrastructure Report PDF
     */
    public function infrastructureReport(Request $request)
    {
        $user = Auth::user();
        
        // Build query with hierarchical filtering
        $query = InfrastructureItem::with(['school', 'ward', 'district', 'region'])
            ->byUserHierarchy();

        // Apply filters
        if ($request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $infrastructure = $query->orderBy('condition')->orderBy('school_id')->get();

        // Statistics
        $stats = [
            'total' => $infrastructure->count(),
            'by_condition' => [
                'new' => $infrastructure->where('condition', 'new')->count(),
                'good' => $infrastructure->where('condition', 'good')->count(),
                'fair' => $infrastructure->where('condition', 'fair')->count(),
                'poor' => $infrastructure->where('condition', 'poor')->count(),
                'critical' => $infrastructure->where('condition', 'critical')->count(),
            ],
            'by_category' => $infrastructure->groupBy('category')->map->count(),
        ];

        $pdf = Pdf::loadView('reports.pdf.infrastructure-report', compact('infrastructure', 'stats'));
        
        return $pdf->download('infrastructure-report-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Generate Staff Allocation Report PDF
     */
    public function staffReport(Request $request)
    {
        $user = Auth::user();
        
        // Build query with hierarchical filtering
        $query = User::with(['roles', 'scope.school', 'scope.ward', 'scope.district', 'scope.region'])
            ->whereHas('roles', fn($q) => $q->whereIn('name', ['teacher', 'headteacher']))
            ->where('status', 'active');

        // Apply hierarchical filtering
        if (!$user->hasRole('super_admin')) {
            $query->byUserHierarchy();
        }

        // Apply filters
        if ($request->filled('school_id')) {
            $query->whereHas('scope', fn($q) => $q->where('school_id', $request->school_id));
        }

        $staff = $query->orderBy('name')->get();

        // Group by school for better report structure
        $staffBySchool = $staff->groupBy(fn($s) => $s->scope?->school_id ?? 0)
            ->map(function($schoolStaff) {
                return [
                    'school' => $schoolStaff->first()->scope?->school ?? (object)['name' => 'Unassigned'],
                    'staff' => $schoolStaff
                ];
            })
            ->values();

        // Statistics
        $stats = [
            'total_staff' => $staff->count(),
            'male' => $staff->where('gender', 'M')->count(),
            'female' => $staff->where('gender', 'F')->count(),
            'by_role' => $staff->groupBy(fn($s) => $s->roles->first()?->name ?? 'No Role')->map->count(),
        ];

        $pdf = Pdf::loadView('reports.pdf.staff-report', compact('staff', 'staffBySchool', 'stats'));
        
        return $pdf->download('staff-report-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Generate Regional Summary Report PDF
     */
    public function regionalReport(Region $region)
    {
        $user = Auth::user();
        
        // Verify access
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(resourceRegionId: $region->id)) {
            abort(403);
        }

        $region->load(['districts.wards.schools']);

        $stats = [
            'total_districts' => $region->districts->count(),
            'total_wards' => $region->districts->sum(fn($d) => $d->wards->count()),
            'total_schools' => School::where('region_id', $region->id)->byUserHierarchy()->count(),
            'total_teachers' => User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))
                ->whereHas('scope', fn($q) => $q->where('region_id', $region->id))
                ->where('status', 'active')
                ->count(),
            'total_students' => User::whereHas('roles', fn($q) => $q->where('name', 'student'))
                ->whereHas('scope', fn($q) => $q->where('region_id', $region->id))
                ->where('status', 'active')
                ->count(),
            'total_infrastructure' => InfrastructureItem::where('region_id', $region->id)->byUserHierarchy()->count(),
            'infrastructure_critical' => InfrastructureItem::where('region_id', $region->id)
                ->where('condition', 'critical')
                ->byUserHierarchy()
                ->count(),
        ];

        $schools = School::where('region_id', $region->id)->byUserHierarchy()->with(['ward.district'])->get();

        $pdf = Pdf::loadView('reports.pdf.regional-report', compact('region', 'stats', 'schools'));
        
        return $pdf->download('regional-report-' . $region->name . '-' . date('Y-m-d') . '.pdf');
    }
}

