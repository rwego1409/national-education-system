<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserScope extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'region_id',
        'district_id',
        'ward_id',
        'school_id',
        'extra'
    ];

    protected $casts = [
        'extra' => 'json',
    ];

    /**
     * Get the user that owns this scope.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the region for this scope.
     */
    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * Get the district for this scope.
     */
    public function district()
    {
        return $this->belongsTo(District::class);
    }

    /**
     * Get the ward for this scope.
     */
    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    /**
     * Get the school for this scope.
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }
}

