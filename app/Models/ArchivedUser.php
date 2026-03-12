<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArchivedUser extends Model
{
    use SoftDeletes;

    protected $table = 'archived_users';

    protected $fillable = [
        'user_id',
        'nida_number',
        'email',
        'name',
        'status',
        'appointment_date',
        'expected_retirement_date',
        'graduation_date',
        'tsc_number',
        'role',
        'user_data',
        'archived_at',
        'retention_expires_at',
    ];

    protected $casts = [
        'user_data' => 'json',
        'archived_at' => 'datetime',
        'retention_expires_at' => 'datetime',
        'appointment_date' => 'date',
        'expected_retirement_date' => 'date',
        'graduation_date' => 'date',
    ];

    /**
     * Get the original user (if still exists)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope: Find expired retention records
     */
    public function scopeExpiredRetention($query)
    {
        return $query->where('retention_expires_at', '<=', now());
    }

    /**
     * Scope: By status (retired, deceased, terminated, graduated, dropped)
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Permanently delete the archived record
     */
    public function purge()
    {
        $this->forceDelete();
    }
}
