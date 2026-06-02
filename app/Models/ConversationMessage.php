<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversationMessage extends Model
{
    protected $guarded = ['id'];

    // Jika ingin akses URL audio secara langsung
    public function getAudioUrlAttribute()
    {
        return $this->audio_file_path ? asset('storage/' . $this->audio_file_path) : null;
    }
}
