<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Config extends Model
{
    use SoftDeletes;
    protected $fillable = ["name", "value"];

    public function getConfig($name)
    {
        return $this->where("name", $name)->first();
    }
}
