<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class School extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = ["name", "address", "city", "phone", "email"];

    public function students()
    {
        return $this->hasMany(Profile::class);
    }

    public function enrollments()
    {
        // Parameter 2 (Optional): Nama foreign key di tabel enrollments
        // Default Laravel mencari 'subject_id'. 
        // Jika di database Anda 'subjects_id', ubah menjadi:
        // return $this->hasMany(Enrollment::class, 'subjects_id');
        
        return $this->hasMany(Enrollment::class, 'school_id');
    }
}
