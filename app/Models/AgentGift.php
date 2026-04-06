<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentGift extends Model
{
    protected $fillable = [
        'agent_id',
        'amount',
        'note',
    ];


    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
