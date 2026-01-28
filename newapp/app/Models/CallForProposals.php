<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class CallForProposals extends Model
{
    use HasFactory;

    protected $table = 'call_for_proposals';
    protected $fillable = [
        'title',
        'campus_id',
        'start_date',
        'deadline',
    ];

    public function announcementImages()
    {
        return $this->hasMany(AnnouncementImages::class);
    }

    public function campus()
    {
        return $this->belongsTo(Campuses::class, 'campus_id');
    }
}
