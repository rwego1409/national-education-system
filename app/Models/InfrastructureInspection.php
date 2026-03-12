<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfrastructureInspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'infrastructure_item_id','inspector_user_id','inspection_date',
        'condition_at_inspection','comments','photos','recommendations'
    ];

    protected $casts = [
        'inspection_date' => 'date',
        'photos' => 'json',
    ];

    public function infrastructureItem()
    {
        return $this->belongsTo(InfrastructureItem::class);
    }
}
