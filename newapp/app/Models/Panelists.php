<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class Panelists extends Authenticatable
{
    protected $table = 'panelists';

    protected $fillable = [
        'slug',
        'first_name',
        'middle_name',
        'last_name',
        'username',
        'password',
        'encrypted_password',
        'active',
        'campus_id',
        'created_by',
    ];

    protected $hidden = [
        'password',
        'encrypted_password',
    ];

    protected static function booted()
    {
        static::creating(function ($panelist) {
            $slug = Str::random(12);
            
            while (static::where('slug', $slug)->exists()) {
                $slug = Str::random(12);
            }

            $panelist->slug = $slug;
        });
    }

    // Mutator to handle both hash + encryption
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);                 // for login
        $this->attributes['encrypted_password'] = Crypt::encryptString($value); // for admin viewing
    }

    public function campus()
    {
        return $this->belongsTo(Campuses::class, 'campus_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function panelistThematicAreas()
    {
        return $this->belongsToMany(ThematicArea::class, 'panelist_thematic_area', 'panelist_id', 'panelist_thematic_area_id');
    }

    public function ratings()
    {
        return $this->hasMany(Ratings::class, 'panelist_id');
    }

    public function getAuthIdentifierName()
    {
        return 'id';
    }
}
