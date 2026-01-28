<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campuses extends Model
{
    protected $table = 'campuses';
    protected $fillable = [
        'campus_name',
        'active',
    ];

    
    public function user()
    {
        return $this->hasMany(User::class);
    }

    public function panelist()
    {
        return $this->hasMany(Panelists::class);
    }

    public function thematicArea()
    {
        return $this->hasMany(ThematicArea::class);
    }

    public function college()
    {
        return $this->hasMany(Colleges::class);
    }

    public function callForProposals()
    {
        return $this->hasMany(CallForProposals::class);
    }

    public function announcementImages()
    {
        return $this->hasMany(AnnouncementImages::class);
    }

    public function systemManagement()
    {
        return $this->hasMany(SystemManagement::class);
    }

    public function criterias()
    {
        return $this->hasMany(Criterias::class);
    }

    public function interpretations()
    {
        return $this->hasMany(Interpretations::class);
    }

    public function ratingLegend()
    {
        return $this->hasMany(RatingLegend::class);
    }
}
