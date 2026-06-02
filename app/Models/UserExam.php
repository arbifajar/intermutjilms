<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserExam extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public function users() 
    {
        return $this->belongsTo(User::class);
    }

    public function exam() 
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
}
