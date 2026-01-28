<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Remarks extends Model
{
    protected $table = 'remarks';
    protected $fillable = [
        'research_id',
        'remark',
    ];

    public function research()
    {
        return $this->belongsTo(Research::class, 'research_id');   
    }
}
