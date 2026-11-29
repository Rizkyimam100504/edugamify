<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Soal;
use App\Models\Kelas;

class Kuis extends Model
{
    //
    public function soal()
{
    return $this->hasMany(Soal::class, 'kuis_id');
}
public function kelas()
{
    return $this->belongsTo(Kelas::class, 'kelas_id');
}
}
