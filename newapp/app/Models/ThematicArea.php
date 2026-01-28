<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThematicArea extends Model
{
    protected $table = 'thematic_area';
    protected $fillable = [
        'campus_id',
        'area',
        'active',
    ];

    public function campus()
    {
        return $this->belongsTo(Campuses::class, 'campus_id');
    }

    public function researches()
    {
        return $this->hasMany(Research::class);
    }

     public function panelists()
    {
        return $this->belongsToMany(Panelists::class, 'panelist_thematic_area', 'panelist_thematic_area_id', 'panelist_id');
    }
}
