<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    //
    public function kelas()
{
    return $this->belongsTo(Kelas::class, 'kelas_id');
}
}
