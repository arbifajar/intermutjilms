<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Conversation extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = ["title", "description", "conversations", "chats", "modules_id"];

    public function modules()
    {
        return $this->belongsTo(Module::class);
    }

    public function conversation_responses()
    {
        return $this->hasMany(ConversationResponse::class);
    }
}
