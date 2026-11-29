<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kuis', function (Blueprint $table) {
            if (!Schema::hasColumn('kuis', 'kelas_id')) {
                $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            }
            if (!Schema::hasColumn('kuis', 'created_by')) {
                $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('kuis', 'judul')) {
                $table->string('judul', 200);
            }
            if (!Schema::hasColumn('kuis', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }
            if (!Schema::hasColumn('kuis', 'durasi_menit')) {
                $table->integer('durasi_menit')->default(30);
            }
            if (!Schema::hasColumn('kuis', 'waktu_mulai')) {
                $table->dateTime('waktu_mulai')->nullable();
            }
            if (!Schema::hasColumn('kuis', 'waktu_selesai')) {
                $table->dateTime('waktu_selesai')->nullable();
            }
            if (!Schema::hasColumn('kuis', 'poin_max')) {
                $table->integer('poin_max')->default(100);
            }
        });
    }

    public function down(): void
    {
        Schema::table('kuis', function (Blueprint $table) {
            $table->dropColumn(['kelas_id', 'created_by', 'judul', 'deskripsi', 'durasi_menit', 'waktu_mulai', 'waktu_selesai', 'poin_max']);
        });
    }
};