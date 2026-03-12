<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use App\Traits\HierarchicalScope;
use App\Traits\BelongsToTenant;
use App\Models\School;
use App\Models\Ward;
use App\Models\District;
use App\Models\Region;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasRoles, HierarchicalScope, BelongsToTenant;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name','email','password','status','status_changed_at','status_change_reason',
        'appointment_date','expected_retirement_date','is_pensionable','graduation_date',
        'expected_graduation_date','role','tsc_number','check_number','nida_number','dob',
        'gender','phone','disability_type','current_school_id','region_id','district_id',
        'ward_id','posting_history','employment_type','specialization'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status_changed_at' => 'datetime',
            'appointment_date' => 'date',
            'expected_retirement_date' => 'date',
            'graduation_date' => 'date',
            'expected_graduation_date' => 'date',
            'dob' => 'date',
            'is_pensionable' => 'boolean',
            'posting_history' => 'json',
            'specialization' => 'json',
        ];
    }

    public function scope()
    {
        return $this->hasOne(UserScope::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'current_school_id');
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class, 'ward_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    /**
     * Get user's region ID from UserScope (ignores user table column)
     */
    public function getScopeRegionId()
    {
        return $this->scope?->region_id;
    }

    /**
     * Get user's district ID from UserScope (ignores user table column)
     */
    public function getScopeDistrictId()
    {
        return $this->scope?->district_id;
    }

    /**
     * Get user's ward ID from UserScope (ignores user table column)
     */
    public function getScopeWardId()
    {
        return $this->scope?->ward_id;
    }

    /**
     * Get user's school ID from UserScope (ignores user table column)
     */
    public function getScopeSchoolId()
    {
        return $this->scope?->school_id;
    }

    /**
     * Check if user can access a resource based on hierarchy
     * Returns true if user is super_admin or has access to the resource's locality
     */
    /**
     * Scope to filter active users
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to filter by role name
     */
    public function scopeWithRole($query, string $roleName)
    {
        return $query->whereHas('roles', fn($q) => $q->where('name', $roleName));
    }

    /**
     * Scope to filter teachers
     */
    public function scopeTeachers($query)
    {
        return $query->withRole('teacher');
    }

    /**
     * Scope to filter students
     */
    public function scopeStudents($query)
    {
        return $query->withRole('student');
    }

    /**
     * Scope to filter by school via user_scopes
     */
    public function scopeInSchool($query, int $schoolId)
    {
        return $query->whereHas('scope', fn($q) => $q->where('school_id', $schoolId));
    }

    /**
     * Scope to filter by ward
     */
    public function scopeInWard($query, int $wardId)
    {
        return $query->where('ward_id', $wardId);
    }

    /**
     * Scope to filter by district
     */
    public function scopeInDistrict($query, int $districtId)
    {
        return $query->where('district_id', $districtId);
    }

    /**
     * Scope to filter by region
     */
    public function scopeInRegion($query, int $regionId)
    {
        return $query->where('region_id', $regionId);
    }

    public function canAccessResource($resourceRegionId = null, $resourceDistrictId = null, $resourceWardId = null, $resourceSchoolId = null)
    {
        // Super admin can access everything
        if ($this->hasRole('super_admin')) {
            return true;
        }

        $userScope = $this->scope;
        if (!$userScope) {
            return false;
        }

        // Normalize resource hierarchy
        $school = $resourceSchoolId ? School::with('ward.district')->find($resourceSchoolId) : null;
        $ward   = $resourceWardId ? Ward::with('district')->find($resourceWardId) : ($school?->ward);
        $district = $resourceDistrictId ? District::find($resourceDistrictId) : ($ward?->district ?? $school?->ward?->district);
        $regionId = $resourceRegionId
            ?? ($district?->region_id)
            ?? ($ward?->district?->region_id)
            ?? ($school?->ward?->district?->region_id);
        $wardId = $resourceWardId ?? $school?->ward_id;
        $districtId = $resourceDistrictId ?? $ward?->district_id ?? $school?->ward?->district_id;
        $schoolId = $resourceSchoolId ?? $school?->id;

        // School-scoped user
        if ($userScope->school_id) {
            return $schoolId ? $userScope->school_id == $schoolId
                             : ($wardId ? $userScope->ward_id == $wardId
                                        : ($districtId ? $userScope->district_id == $districtId
                                                       : $userScope->region_id == $regionId));
        }

        // Ward-scoped user
        if ($userScope->ward_id) {
            return ($schoolId && $school?->ward_id == $userScope->ward_id)
                || ($wardId && $wardId == $userScope->ward_id)
                || ($districtId && $districtId == $userScope->district_id)
                || ($regionId && $regionId == $userScope->region_id);
        }

        // District-scoped user
        if ($userScope->district_id) {
            return ($schoolId && $school?->ward?->district_id == $userScope->district_id)
                || ($wardId && $ward?->district_id == $userScope->district_id)
                || ($districtId && $districtId == $userScope->district_id)
                || ($regionId && $regionId == $userScope->region_id);
        }

        // Region-scoped user
        if ($userScope->region_id) {
            return ($schoolId && $school?->ward?->district?->region_id == $userScope->region_id)
                || ($wardId && $ward?->district?->region_id == $userScope->region_id)
                || ($districtId && $district?->region_id == $userScope->region_id)
                || ($regionId && $regionId == $userScope->region_id);
        }

        return false;
    }
}
