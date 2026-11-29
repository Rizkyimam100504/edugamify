<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswa_kelas', function (Blueprint $table) {
            if (!Schema::hasColumn('siswa_kelas', 'siswa_id')) {
                $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('siswa_kelas', 'kelas_id')) {
                $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            }
            if (!Schema::hasColumn('siswa_kelas', 'bergabung_pada')) {
                $table->timestamp('bergabung_pada')->useCurrent();
            }
        });
    }

    public function down(): void
    {
        Schema::table('siswa_kelas', function (Blueprint $table) {
            $table->dropColumn(['siswa_id', 'kelas_id', 'bergabung_pada']);
        });
    }
};