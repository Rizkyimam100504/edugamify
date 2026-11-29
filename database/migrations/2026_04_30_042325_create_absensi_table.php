<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('absensi')) {
            Schema::create('absensi', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
                $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
                $table->string('token_absensi', 32)->unique();
                $table->dateTime('tanggal_absensi');
                $table->dateTime('jam_mulai');
                $table->dateTime('jam_selesai');
                $table->enum('status', ['dibuka', 'ditutup'])->default('dibuka');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};