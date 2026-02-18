<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attempt extends Model
{
    protected $fillable = [
        'user_id',
        'case_study_id',
        'submitted_answer',
        'score',
        'is_correct',
        'ip',
        'user_agent',
    ];
}
