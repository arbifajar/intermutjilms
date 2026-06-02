<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Content extends Model
{
    use SoftDeletes;
    protected $fillable = ["title", "description", "text", "modules_id"];

    public function modules()
    {
        return $this->belongsTo(Module::class);
    }
}
