<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use SoftDeletes;
    protected $fillable = ["title", "start_at", "end_at", "subjects_id"];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // Relasi ke User (Siswa yang sudah menyelesaikan ujian ini)
    public function completedByUsers()
    {
        return $this->belongsToMany(User::class, 'user_exams', 'exam_id', 'user_id');
    }

    public function questions() 
    {
        return $this->hasMany(Question::class);
    }

    public function status($user_id) {
        $userExam = UserExam::where('user_id', $user_id)->where('exam_id', $this->id)->first();
        if ($userExam) {
            return 1;
        } else {
            return 0;
        }
    }
}
