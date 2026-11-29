<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Achievement;
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',       
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Guru mengajar banyak kelas
    public function kelasDiampu()
    {
        return $this->hasMany(Kelas::class, 'guru_id');
    }

    // Siswa mengikuti banyak kelas (many-to-many)
    public function kelasDiikuti()
{
    return $this->belongsToMany(Kelas::class, 'siswa_kelas', 'siswa_id', 'kelas_id');
}
public function achievements()
{
    return $this->belongsToMany(Achievement::class, 'siswa_achievements', 'siswa_id', 'achievement_id')
                ->withTimestamps();
}
public function jawabanKuis()
{
    return $this->hasMany(\App\Models\JawabanSiswa::class, 'siswa_id');
}
}