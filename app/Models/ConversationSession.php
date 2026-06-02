<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversationSession extends Model
{
    protected $guarded = ['id'];

    public function scenario()
    {
        return $this->belongsTo(ConversationScenario::class, 'scenario_id');
    }

    public function messages()
    {
        return $this->hasMany(ConversationMessage::class, 'session_id');
    }
}
