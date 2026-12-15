<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Module extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = ["title", "description", "content", "order_id", "subjects_id"];

    public function subjects()
    {
        return $this->belongsTo(Subject::class);
    }

    public function subject() { return $this->belongsTo(Subject::class, 'subjects_id'); }

    public function contents()
    {
        return $this->hasMany(Content::class, 'modules_id');
    }

    public function videos()
    {
        return $this->hasMany(Video::class, 'modules_id');
    }
    
    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }
    
    
    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
    
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function pretests()
    {
        return $this->hasMany(Pretest::class);
    }
    
    public function posttests()
    {
        return $this->hasMany(Posttest::class);
    }

    // Relasi ke User (Siswa yang sudah menyelesaikan modul ini)
    public function completedByUsers()
    {
        return $this->belongsToMany(User::class, 'user_moduls', 'module_id', 'user_id')->wherePivotNull('deleted_at')->wherePivotNotNull('completed_at');
    }
}
