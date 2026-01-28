<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $table = 'users';
    protected $fillable = [
        'slug',
        'title',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'sex',
        'email',
        'password',
        'campus_id',
        'college_id',
        'user_role',
        'profile_photo',
        'email_verified_at',
        'is_user_verified',
        'user_verified_by',
        'user_verified_at',
        'active',
    ];

    protected static function booted()
    {
        static::creating(function ($user) {
            $slug = Str::random(12);

            while (static::where('slug', $slug)->exists()) {
                $slug = Str::random(12);
            }

            $user->slug = $slug;
        });
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'user_verified_at' => 'datetime',
            'is_user_verified' => 'boolean',
            'password' => 'hashed',
        ];
    }
    
    public function campus()
    {
        return $this->belongsTo(Campuses::class, 'campus_id');
    }

    public function college()
    {
        return $this->belongsTo(Colleges::class, 'college_id');
    }

    public function research()
    {
        return $this->hasMany(Research::class);
    }

    public function researchProponents()
    {
        return $this->hasMany(ResearchProponent::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'user_verified_by');
    }

    public function panelist()
    {
        return $this->hasMany(Panelists::class);
    }
    
    // Notifications received (use receiver_id)
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'receiver_id')->orderBy('datetime', 'desc');
    }

    // Notifications the user sent
    public function sentNotifications()
    {
        return $this->hasMany(Notification::class, 'sender_id')->orderBy('datetime', 'desc');
    }

}
