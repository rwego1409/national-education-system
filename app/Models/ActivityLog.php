<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_type','subject_id','causer_id','causer_role','event','changes','ip_address'
    ];

    protected $casts = [
        'changes' => 'json',
    ];
}
