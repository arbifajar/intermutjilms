<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConversationResponse extends Model
{
    use SoftDeletes;
    protected $fillable = ["text_responses", "responses_results", "users_id", "conversations_id"];

    public function users()
    {
        return $this->belongsTo(User::class);
    }

    public function conversations()
    {
        return $this->belongsTo(Conversation::class);
    }
}
