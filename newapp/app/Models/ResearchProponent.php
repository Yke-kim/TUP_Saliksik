<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchProponent extends Model
{
    use HasFactory;
    protected $table = 'research_proponents';
    protected $fillable = [
        'research_id',
        'users_id',
        'name',
        'sex',
        'researcher_category_id',
    ];

    public function research()
    {
        return $this->belongsTo(Research::class, 'research_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function category()
    {
        return $this->belongsTo(ResearcherCategories::class, 'researcher_category_id');
    }
}
