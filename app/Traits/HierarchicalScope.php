<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/**
 * Trait for implementing hierarchical scoping based on user role and locality
 * 
 * Hierarchy: Region -> District -> Ward -> School
 */
trait HierarchicalScope
{
    /**
     * Scope to filter records based on authenticated user's role and locality
     * 
     * Roles:
     * - super_admin: sees all
     * - aem: Regional Educational Manager (sees Region)
     * - aet: District Educational Manager (sees District)
     * - aek: Ward Educational Manager (sees Ward)
     * - headteacher: sees own School
     * - teacher: sees own School
     * - student: sees own School
     */
    public function scopeByUserHierarchy(Builder $query)
    {
        $user = Auth::user();

        if (!$user) {
            return $query->whereRaw('1=0'); // No access
        }

        // Super admin sees everything
        if ($user->hasRole('super_admin')) {
            return $query;
        }

        // Get user's scope
        $userScope = $user->scope;

        if (!$userScope) {
            return $query->whereRaw('1=0'); // No scope assigned
        }

        // Get the model class being queried
        $modelClass = get_class($query->getModel());

        // Regional manager (aem) - sees Region
        if ($user->hasRole('aem')) {
            // If querying Region model itself, filter by id instead of region_id
            if ($modelClass === 'App\Models\Region') {
                return $query->where('id', $userScope->region_id);
            }
            return $query->where('region_id', $userScope->region_id);
        }

        // District manager (aet) - sees District
        if ($user->hasRole('aet')) {
            // If querying District model itself, filter by id instead of district_id
            if ($modelClass === 'App\Models\District') {
                return $query->where('id', $userScope->district_id);
            }
            return $query->where('district_id', $userScope->district_id);
        }

        // Ward manager (aek) - sees Ward
        if ($user->hasRole('aek')) {
            // If querying Ward model itself, filter by id instead of ward_id
            if ($modelClass === 'App\Models\Ward') {
                return $query->where('id', $userScope->ward_id);
            }
            return $query->where('ward_id', $userScope->ward_id);
        }

        // Headteacher, Teacher, Student - sees School
        if ($user->hasRole(['headteacher', 'teacher', 'student'])) {
            // If querying School model itself, filter by id instead of school_id
            if ($modelClass === 'App\Models\School') {
                return $query->where('id', $userScope->school_id);
            }
            return $query->where('school_id', $userScope->school_id);
        }

        return $query->whereRaw('1=0'); // Default deny
    }

    /**
     * Get the user's current scope based on their role
     */
    public static function getCurrentUserScope()
    {
        $user = Auth::user();

        if (!$user) {
            return null;
        }

        if ($user->hasRole('super_admin')) {
            return ['type' => 'global', 'id' => null];
        }

        $userScope = $user->scope;

        if (!$userScope) {
            return null;
        }

        if ($user->hasRole('aem')) {
            return ['type' => 'region', 'id' => $userScope->region_id];
        }

        if ($user->hasRole('aet')) {
            return ['type' => 'district', 'id' => $userScope->district_id];
        }

        if ($user->hasRole('aek')) {
            return ['type' => 'ward', 'id' => $userScope->ward_id];
        }

        if ($user->hasRole(['headteacher', 'teacher', 'student'])) {
            return ['type' => 'school', 'id' => $userScope->school_id];
        }

        return null;
    }

    /**
     * Get the user's full hierarchy as a tree
     * Returns array of locality IDs accessible to user
     */
    public static function getUserHierarchyTree()
    {
        $user = Auth::user();

        if (!$user) {
            return [];
        }

        // Super admin sees everything
        if ($user->hasRole('super_admin')) {
            return [
                'regions' => \App\Models\Region::pluck('id')->toArray(),
            ];
        }

        $userScope = $user->scope;

        if (!$userScope) {
            return [];
        }

        // Regional manager - sees all districts in their region
        if ($user->hasRole('aem')) {
            return [
                'region_id' => $userScope->region_id,
                'districts' => \App\Models\District::where('region_id', $userScope->region_id)->pluck('id')->toArray(),
            ];
        }

        // District manager - sees all wards in their district
        if ($user->hasRole('aet')) {
            $district = \App\Models\District::find($userScope->district_id);
            return [
                'district_id' => $userScope->district_id,
                'region_id' => $district?->region_id,
                'wards' => \App\Models\Ward::where('district_id', $userScope->district_id)->pluck('id')->toArray(),
            ];
        }

        // Ward manager - sees all schools in their ward
        if ($user->hasRole('aek')) {
            $ward = \App\Models\Ward::find($userScope->ward_id);
            $district = $ward?->district;
            return [
                'ward_id' => $userScope->ward_id,
                'district_id' => $district?->id,
                'region_id' => $district?->region_id,
                'schools' => \App\Models\School::where('ward_id', $userScope->ward_id)->pluck('id')->toArray(),
            ];
        }

        // School-based roles
        if ($user->hasRole(['headteacher', 'teacher', 'student'])) {
            $school = \App\Models\School::find($userScope->school_id);
            $ward = $school?->ward;
            $district = $ward?->district;
            return [
                'school_id' => $userScope->school_id,
                'ward_id' => $ward?->id,
                'district_id' => $district?->id,
                'region_id' => $district?->region_id,
            ];
        }

        return [];
    }

    /**
     * Get hierarchical location filters (regions, districts, wards) based on user scope
     * Use this for dropdown filters instead of calling byUserHierarchy() on location models
     */
    public static function getLocationFilters()
    {
        $user = Auth::user();
        
        if (!$user || !$user->scope) {
            return [
                'regions' => collect(),
                'districts' => collect(),
                'wards' => collect(),
            ];
        }

        $userScope = $user->scope;

        // Super admin sees everything
        if ($user->hasRole('super_admin')) {
            return [
                'regions' => \App\Models\Region::orderBy('name')->get(),
                'districts' => \App\Models\District::orderBy('name')->get(),
                'wards' => \App\Models\Ward::orderBy('name')->get(),
            ];
        }

        // Regional manager (aem) - sees their region and its districts/wards
        if ($user->hasRole('aem')) {
            $districts = \App\Models\District::where('region_id', $userScope->region_id)->orderBy('name')->get();
            return [
                'regions' => \App\Models\Region::where('id', $userScope->region_id)->orderBy('name')->get(),
                'districts' => $districts,
                'wards' => \App\Models\Ward::whereIn('district_id', $districts->pluck('id'))->orderBy('name')->get(),
            ];
        }

        // District manager (aet) - sees their district and its wards
        if ($user->hasRole('aet')) {
            $district = \App\Models\District::find($userScope->district_id);
            return [
                'regions' => \App\Models\Region::where('id', $district?->region_id)->orderBy('name')->get(),
                'districts' => \App\Models\District::where('id', $userScope->district_id)->orderBy('name')->get(),
                'wards' => \App\Models\Ward::where('district_id', $userScope->district_id)->orderBy('name')->get(),
            ];
        }

        // Ward manager (aek) - sees their ward
        if ($user->hasRole('aek')) {
            $ward = \App\Models\Ward::find($userScope->ward_id);
            $district = $ward?->district;
            return [
                'regions' => \App\Models\Region::where('id', $district?->region_id)->orderBy('name')->get(),
                'districts' => \App\Models\District::where('id', $ward?->district_id)->orderBy('name')->get(),
                'wards' => \App\Models\Ward::where('id', $userScope->ward_id)->orderBy('name')->get(),
            ];
        }

        // School-based roles (headteacher, teacher, student)
        if ($user->hasRole(['headteacher', 'teacher', 'student'])) {
            $school = \App\Models\School::find($userScope->school_id);
            $ward = $school?->ward;
            $district = $ward?->district;
            return [
                'regions' => \App\Models\Region::where('id', $district?->region_id)->orderBy('name')->get(),
                'districts' => \App\Models\District::where('id', $district?->id)->orderBy('name')->get(),
                'wards' => \App\Models\Ward::where('id', $ward?->id)->orderBy('name')->get(),
            ];
        }

        return [
            'regions' => collect(),
            'districts' => collect(),
            'wards' => collect(),
        ];
    }
}
