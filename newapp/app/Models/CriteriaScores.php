<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CriteriaScores extends Model
{
    protected $table = 'criteria_scores';
    protected $fillable = [
        'rating_id',
        'criteria_id',
        'score',
    ];

    public function ratings()
    {
        return $this->belongsTo(Ratings::class, 'rating_id');
    }

    public function criterias()
    {
        return $this->belongsTo(Criterias::class, 'criteria_id');
    }
}
