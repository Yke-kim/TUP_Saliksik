<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnnouncementImages extends Model
{
    protected $table = 'announcement_images';
    protected $fillable = [
        'campus_id',
        'call_for_proposals_id', 
        'image_path',
        'link',
    ];

    public function proposal()
    {
        return $this->belongsTo(CallForProposals::class, 'call_for_proposal_id');
    }

    public function campus()
    {
        return $this->belongsTo(Campuses::class, 'campus_id');
    }
}