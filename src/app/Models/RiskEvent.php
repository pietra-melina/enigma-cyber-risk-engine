<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskEvent extends Model
{
    protected $fillable = [
        'user_id',
        'risk_score',
        'risk_level',
        'reason',
        'ip',
    ];
}
