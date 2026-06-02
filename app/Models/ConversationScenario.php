<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversationScenario extends Model
{
    protected $guarded = ['id'];

    // Relasi ke sesi siswa
    public function sessions()
    {
        return $this->hasMany(ConversationSession::class, 'scenario_id');
    }

    public function avatar()
    {
        return $this->belongsTo(Avatar::class);
    }
    
    // Helper untuk menggabungkan prompt & constraint
    public function getFullSystemPromptAttribute()
    {
        return "ROLE: {$this->ai_system_prompt}\n" .
               "CONSTRAINTS: {$this->topic_constraints}\n" .
               "Keep responses concise suitable for spoken conversation.";
    }
}
