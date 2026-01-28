<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearcherCategories extends Model
{
    protected $table = 'researcher_categories';
    protected $fillable = [
        'category',
        'active',
    ];

    public function proponents()
    {
        return $this->hasMany(ResearchProponent::class);
    }
}
