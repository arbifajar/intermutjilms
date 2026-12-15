<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use SoftDeletes;
    protected $fillable = ["title", "start_at", "end_at", "subject_id"];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // Relasi ke User (Siswa yang sudah menyelesaikan ujian ini)
    public function completedByUsers()
    {
        return $this->belongsToMany(User::class, 'user_exams', 'exam_id', 'user_id')->wherePivotNull('deleted_at')->wherePivotNotNull('completed_at');
    }

    public function questions() 
    {
        return $this->hasMany(Question::class);
    }

    public function status($user_id) {
        $userExam = UserExam::where('user_id', $user_id)->where('exam_id', $this->id)->first();
        if ($userExam?->completed_at) {
            return 1;
        } else {
            return 0;
        }
    }
}
