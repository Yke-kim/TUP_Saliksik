<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SystemManagement extends Model
{
    protected $table = 'system_management';
    protected $fillable = [
        'slug',
        'campus_id',
        'purpose',
        'file_path',
        'content',
        'active',
    ];

    protected static function booted()
    {
        static::creating(function ($item) {
            $slug = Str::random(12);
            while (static::where('slug', $slug)->exists()) {
                $slug = Str::random(12);
            }
            $item->slug = $slug;
        });
    }

    public function campus()
    {
        return $this->belongsTo(Campuses::class, 'campus_id');
    }
}
