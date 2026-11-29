<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'icon',
        'tipe',
        'poin_dibutuhkan',
    ];
}