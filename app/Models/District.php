<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HierarchicalScope;
use App\Traits\BelongsToTenant;

class District extends Model
{
    use HasFactory, HierarchicalScope, BelongsToTenant;

    protected $fillable = ['code','name','description','region_id','aeo_user_id','prem_node'];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function wards()
    {
        return $this->hasMany(Ward::class);
    }

    public function schools()
    {
        return $this->hasMany(School::class);
    }
}
