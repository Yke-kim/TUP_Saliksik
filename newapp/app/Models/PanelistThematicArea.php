<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PanelistThematicArea extends Model
{
    protected $table = 'panelist_thematic_area';

    protected $fillable = [
        'panelist_id',
        'panelist_thematic_area_id',
    ];

    public function panelist()
    {
        return $this->belongsTo(Panelists::class, 'panelist_id');
    }

    public function panelistThematicArea()
    {
        return $this->belongsTo(ThematicArea::class, 'panelist_thematic_area_id');
    }
}
