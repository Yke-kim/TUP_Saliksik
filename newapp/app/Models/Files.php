<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Files extends Model
{
    use HasFactory;
    protected $table = 'files';
    protected $fillable = [
        'research_id',
        'slug',
        'purpose',
        'original_name',
        'path',
    ];

    protected static function booted()
    {
        static::creating(function ($file) {
            $slug = Str::random(12);
            
            while (static::where('slug', $slug)->exists()) {
                $slug = Str::random(12);
            }

            $file->slug = $slug;
        });
    }

    public function research()
    {
        return $this->belongsTo(Research::class, 'research_id');
    }
}
