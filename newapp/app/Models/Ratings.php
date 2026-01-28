<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ratings extends Model
{
    protected $table = 'ratings';
    protected $fillable = [
        'slug',
        'panelist_id',
        'research_id',
        'average_rating',
        'interpretation_id',
        'comments',
        'version',
    ];

    protected static function booted()
    {
        static::creating(function ($rating) {
            $slug = Str::random(12);
            while (static::where('slug', $slug)->exists()) {
                $slug = Str::random(12);
            }
            $rating->slug = $slug;
        });
    }

    public function research()
    {
        return $this->belongsTo(Research::class, 'research_id');
    }

    public function panelists()
    {
        return $this->belongsTo(Panelists::class, 'panelist_id');
    }

    public function interpretations()
    {
        return $this->belongsTo(Interpretations::class, 'interpretation_id');
    }

    public function criteriaScores()
    {
        return $this->hasMany(CriteriaScores::class, 'rating_id');
    }

}
