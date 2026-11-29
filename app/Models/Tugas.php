<?php

namespace App\Models;
use App\Models\Kelas;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    //
    protected $fillable = [
    'kelas_id',
    'created_by',
    'judul',
    'deskripsi',
    'deadline',
    'poin_max',
    'file_path',
];
public function jawabanTugas()
{
    return $this->hasMany(JawabanTugas::class, 'tugas_id');
}
public function kelas()
{
    return $this->belongsTo(Kelas::class, 'kelas_id');
}
}
