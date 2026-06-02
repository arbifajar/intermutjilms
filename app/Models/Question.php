<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Question extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = ["number", "pretests_id", "posttsests_id", "exams_id", "questions", "attachments", "audios", "videos", "option_a", "option_b", "option_c", "option_d", "option_e", "point_a", "point_b", "point_c", "point_d", "point_e"];

    public function pretests()
    {
        return $this->belongsTo(Pretest::class);
    }
    
    public function posttests()
    {
        return $this->belongsTo(Posttest::class);
    }
    
    public function exams()
    {
        return $this->belongsTo(Exam::class);
    }

    public function pretest()
    {
        return $this->belongsTo(Pretest::class);
    }
    
    public function posttest()
    {
        return $this->belongsTo(Posttest::class);
    }
    
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
