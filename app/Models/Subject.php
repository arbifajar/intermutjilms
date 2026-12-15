<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subject extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = ["name", "description"];

    // public function modules()
    // {
    //     return $this->hasMany(Module::class, 'subjects_id', 'id');
    // }

    // public function exams()
    // {
    //     return $this->hasMany(Exam::class);
    // }

    public function enrollment()
    {
        return $this->hasOne(Enrollment::class);
    }

    public function enrollments()
    {
        // Parameter 2 (Optional): Nama foreign key di tabel enrollments
        // Default Laravel mencari 'subject_id'. 
        // Jika di database Anda 'subjects_id', ubah menjadi:
        // return $this->hasMany(Enrollment::class, 'subjects_id');
        
        return $this->hasMany(Enrollment::class, 'subject_id');
    }

    public function modules()
    {
        // Kita langsung urutkan berdasarkan order_number agar saat dipanggil sudah rapi
        return $this->hasMany(Module::class, 'subjects_id')->orderBy('order_id', 'asc')->orderBy('id');
    }

    // Relasi: Satu Subject punya SATU Exam (sesuai deskripsi Anda)
    public function exam()
    {
        return $this->hasOne(Exam::class);
    }
}
