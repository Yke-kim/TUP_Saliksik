<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Research extends Model
{
    use HasFactory, Auditable;

    protected $table = 'research';
    public $stop_audit = false;
    protected $fillable = [
        'users_id',
        'old_research_id',
        'slug',
        'title',
        'description',
        'thematic_area_id',
        'proposal_status_id',
        'date_submitted',
        'budget',
        'duration_months',
        'date_started',
        'date_completed',
        'contract_submitted',
        'active',
    ];

    protected static function booted()
    {
        static::creating(function ($research) {
            $slug = Str::random(12);

            while (static::where('slug', $slug)->exists()) {
                $slug = Str::random(12);
            }

            $research->slug = $slug;
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function proponents()
    {
        return $this->hasMany(ResearchProponent::class);
    }

    public function ratings()
    {
        return $this->hasMany(Ratings::class);
    }

    public function remarks()    
    {
        return $this->hasOne(Remarks::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function files()
    {
        return $this->hasMany(Files::class);
    }

    public function thematic_area()
    {
        return $this->belongsTo(ThematicArea::class, 'thematic_area_id');
    }

    public function proposal_status()
    {
        return $this->belongsTo(ProposalStatus::class, 'proposal_status_id');
    }

    public function previousProposal()
    {
        return $this->belongsTo(Research::class, 'old_research_id');
    }

    public function newerProposals()
    {
        return $this->hasMany(Research::class, 'old_research_id');
    }
}
