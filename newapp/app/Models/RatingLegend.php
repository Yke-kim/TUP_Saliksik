<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RatingLegend extends Model
{
    protected $table = 'rating_legend';
    protected $fillable = [
        'campus_id',
        'score',
        'description',
        'active',
    ];

    public function campus()
    {
        return $this->belongsTo(Campuses::class, 'campus_id');
    }
}
