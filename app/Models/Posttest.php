<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Posttest extends Model
{
    use SoftDeletes;

    public function questions() {
        return $this->hasMany(Question::class, 'posttest_id', 'id');
    }

    public function module() {
        return $this->belongsTo(Module::class, 'module_id', 'id');
    }
}
