<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HierarchicalScope;
use App\Traits\BelongsToTenant;

class Region extends Model
{
    use HasFactory, HierarchicalScope, BelongsToTenant;

    protected $fillable = ['code','name','description','aeo_user_id','prem_node'];

    public function districts()
    {
        return $this->hasMany(District::class);
    }

    public function schools()
    {
        return $this->hasMany(School::class);
    }
}
