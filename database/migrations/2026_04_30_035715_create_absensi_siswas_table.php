<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('absensi_siswa')) {
            Schema::create('absensi_siswa', function (Blueprint $table) {
                $table->id();
                $table->foreignId('absensi_id')->constrained('absensis')->onDelete('cascade');
                $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
                $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha'])->default('alpha');
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->timestamp('waktu_absensi')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_siswa');
    }
};