<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArchivedInfrastructureItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'infrastructure_item_id',
        'school_id',
        'category',
        'name',
        'description',
        'condition_status',
        'item_status',
        'quantity',
        'unit_cost',
        'total_cost',
        'qr_code',
        'gps_latitude',
        'gps_longitude',
        'archived_at',
        'archived_reason',
        'retention_expires_at',
        'item_data',
    ];

    protected $casts = [
        'archived_at' => 'datetime',
        'retention_expires_at' => 'datetime',
        'item_data' => 'array',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
