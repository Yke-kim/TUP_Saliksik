<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interpretations extends Model
{
    protected $table = 'interpretations';
    protected $fillable = [
        'campus_id',
        'start_range',
        'end_range',
        'final_interpretation',
        'active',
    ];

    public function ratings()
    {
        return $this->hasMany(Ratings::class);
    }
    
    public function campus()
    {
        return $this->belongsTo(Campuses::class, 'campus_id');
    }
}
