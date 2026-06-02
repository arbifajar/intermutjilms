<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Avatar extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];
    
    // Helper untuk mengambil URL lengkap (jika pakai Storage Link)
    public function getIdleUrlAttribute() {
        return asset('storage/' . $this->path_idle);
    }
    
    public function getTalkingUrlAttribute() {
        return asset('storage/' . $this->path_talking);
    }
}
