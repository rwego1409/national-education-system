<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfrastructureMaintenanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'infrastructure_item_id','type','reported_by','reported_at','details','cost',
        'status','approved_by','approved_at','completed_at','evidence'
    ];

    protected $casts = [
        'reported_at' => 'datetime',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
        'evidence' => 'json',
        'cost' => 'decimal:2',
    ];

    public function infrastructureItem()
    {
        return $this->belongsTo(InfrastructureItem::class);
    }
}
