<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            // Tambahkan kolom hanya jika belum ada
            if (!Schema::hasColumn('kelas', 'nama_kelas')) {
                $table->string('nama_kelas', 100)->after('kode_kelas');
            }
            if (!Schema::hasColumn('kelas', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('nama_kelas');
            }
            if (!Schema::hasColumn('kelas', 'guru_id')) {
                $table->foreignId('guru_id')->constrained('users')->onDelete('cascade')->after('deskripsi');
            }
            if (!Schema::hasColumn('kelas', 'tahun_ajaran')) {
                $table->string('tahun_ajaran', 20)->after('guru_id');
            }
            if (!Schema::hasColumn('kelas', 'status')) {
                $table->enum('status', ['aktif', 'arsip'])->default('aktif')->after('tahun_ajaran');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropColumn(['nama_kelas', 'deskripsi', 'guru_id', 'tahun_ajaran', 'status']);
        });
    }
};