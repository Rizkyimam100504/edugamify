<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    protected $fillable = ['user_id', 'role', 'aksi', 'deskripsi'];

    // Helper: catat log
    public static function catat($user, $aksi, $deskripsi = null)
    {
        self::create([
            'user_id'   => $user->id,
            'role'      => $user->role,
            'aksi'      => $aksi,
            'deskripsi' => $deskripsi,
        ]);
    }
    public function user()
{
    return $this->belongsTo(User::class);
}
}