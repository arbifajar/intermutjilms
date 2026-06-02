<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Answer extends Model
{
    use SoftDeletes;
    protected $fillable = ["user_answers", "user_points", "questions_id", "users_id"];

    public function question() {
        return $this->belongsTo(Question::class, 'questions_id');
    }

    public function users() 
    {
        return $this->belongsTo(User::class);
    }
}
