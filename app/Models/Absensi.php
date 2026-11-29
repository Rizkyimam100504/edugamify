<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi'; // pastikan nama tabelnya 'absensi'
    
    protected $fillable = [
        'kelas_id',
        'created_by',
        'token_absensi',
        'tanggal_absensi',
        'jam_mulai',
        'jam_selesai',
        'status',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function absensiSiswa()
    {
        return $this->hasMany(AbsensiSiswa::class, 'absensi_id');
    }
    // Cek apakah absensi masih dibuka
public function isDibuka()
{
    if ($this->status === 'ditutup') return false;
    if (now()->greaterThan($this->jam_selesai)) {
        $this->update(['status' => 'ditutup']);
        return false;
    }
    return true;
}
}