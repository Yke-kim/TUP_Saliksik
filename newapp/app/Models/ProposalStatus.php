<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProposalStatus extends Model
{
    protected $table = 'proposal_status';
    protected $fillable = [
        'status_name',
    ];

    
    public function research()
    {
        return $this->hasMany(Research::class);
    }
}
