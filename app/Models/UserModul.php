<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserModul extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public function users() 
    {
        return $this->belongsTo(User::class);
    }

    public function module() 
    {
        return $this->belongsTo(Module::class);
    }
}
