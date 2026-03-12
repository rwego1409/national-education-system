<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfrastructureAuditLog extends Model
{
    use HasFactory;

    protected $table = 'infrastructure_audit_logs';

    protected $fillable = [
        'infrastructure_item_id','actor_id','actor_role','event','changes','evidence_refs'
    ];

    protected $casts = [
        'changes' => 'json',
        'evidence_refs' => 'json',
    ];

    public function infrastructureItem()
    {
        return $this->belongsTo(InfrastructureItem::class);
    }
}
