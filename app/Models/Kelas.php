<?php

namespace App\Models;
use App\Models\Materi;
use App\Models\Kuis;
use App\Models\Tugas;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    
    protected $fillable = [
        'nama_kelas',
        'guru_id',
        'tahun_ajaran',
        'deskripsi',
        'kode_kelas',
    ];

    public function guru()
    {
        
        return $this->belongsTo(User::class, 'guru_id');
    }

    public static function generateKodeKelas()
    {
        do {
            $kode = strtoupper(substr(md5(uniqid()), 0, 8));
        } while (self::where('kode_kelas', $kode)->exists());
        return $kode;
    }
    public function siswa()
{
    return $this->belongsToMany(User::class, 'siswa_kelas', 'kelas_id', 'siswa_id');
}
public function materi()
{
    return $this->hasMany(Materi::class, 'kelas_id');
}
public function kuis()
{
    return $this->hasMany(Kuis::class, 'kelas_id');
}
public function tugas()
{
    return $this->hasMany(Tugas::class, 'kelas_id');
}
}