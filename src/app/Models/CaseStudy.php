<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    protected $fillable = [
        'module_id', 'title', 'scenario', 'answer_type', 'expected_answer', 'max_score',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
