<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = [
        'title', 'description', 'is_active',
    ];

    public function caseStudies()
    {
        return $this->hasMany(CaseStudy::class);
    }
}
