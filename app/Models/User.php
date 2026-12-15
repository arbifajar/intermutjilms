<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profile()
    {
        return $this->HasOne(Profile::class);
    }

    public function answers() {
        return $this->hasMany(Answer::class, 'user_id');
    }

    public function accesses()
    {
        return $this->belongsToMany(Access::class);
    }
    
    public function conversation_responses()
    {
        return $this->hasMany(ConversationResponse::class);
    }

    public function completed_modules()
    {
        // Parameter: (ModelTujuan, NamaTabelPivot, FK_ModelIni, FK_ModelTujuan)
        return $this->belongsToMany(Module::class, 'user_moduls', 'user_id', 'module_id')
                    ->wherePivotNull('deleted_at')->wherePivotNotNull('completed_at')
                    ->withTimestamps(); // Agar created_at di pivot terisi otomatis
    }

    /**
     * Relasi ke exam yang SUDAH dikerjakan siswa.
     * Menggunakan tabel pivot 'user_exams'.
     */
    public function completed_exams()
    {
        return $this->belongsToMany(Exam::class, 'user_exams', 'user_id', 'exam_id')
                    ->wherePivotNull('deleted_at')->wherePivotNotNull('completed_at')
                    ->withTimestamps();
    }
}
