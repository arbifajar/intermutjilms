<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Video extends Model
{
    use SoftDeletes;
    protected $fillable = ["title", "description", "link", "modules_id"];

    public function modules()
    {
        return $this->belongsTo(Module::class);
    }
}
