<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanTugas extends Model
{
    //
    protected $fillable = [
    'tugas_id',
    'siswa_id',
    'file_path',
    'status',
    'nilai',
    'submitted_at',
];
public function siswa()
{
    return $this->belongsTo(User::class, 'siswa_id');
}
}
