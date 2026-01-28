<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterias extends Model
{
    protected $table = 'criterias';
    protected $fillable = [
        'campus_id',
        'criteria',
        'active',
    ];

    public function criteriaScores()
    {
        return $this->hasMany(CriteriaScores::class);
    }
    
    public function campus()
    {
        return $this->belongsTo(Campuses::class, 'campus_id');
    }
}
