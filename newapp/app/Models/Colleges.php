<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colleges extends Model
{
    protected $table = 'colleges';
    protected $fillable = [
        'campus_id',
        'college_name',
        'active',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function campus()
    {
        return $this->belongsTo(Campuses::class, 'campus_id');
    }
}
