<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanSiswa extends Model
{
    public function soal()
{
    return $this->belongsTo(Soal::class);
}
    protected $fillable = [
        'siswa_id',
        'kuis_id',
        'soal_id',
        'jawaban',
        'nilai',
        'poin_diperoleh',
        'submitted_at',
    ];
}