<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jawaban_tugas', function (Blueprint $table) {
            if (!Schema::hasColumn('jawaban_tugas', 'tugas_id')) {
                $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
            }
            if (!Schema::hasColumn('jawaban_tugas', 'siswa_id')) {
                $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('jawaban_tugas', 'file_path')) {
                $table->string('file_path', 255);
            }
            if (!Schema::hasColumn('jawaban_tugas', 'status')) {
                $table->enum('status', ['terkumpul', 'terlambat', 'dinilai'])->default('terkumpul');
            }
            if (!Schema::hasColumn('jawaban_tugas', 'nilai')) {
                $table->integer('nilai')->nullable();
            }
            if (!Schema::hasColumn('jawaban_tugas', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable();
            }
            if (!Schema::hasColumn('jawaban_tugas', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('jawaban_tugas', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('jawaban_tugas', function (Blueprint $table) {
            $table->dropColumn([
                'tugas_id',
                'siswa_id',
                'file_path',
                'status',
                'nilai',
                'submitted_at',
                'created_at',
                'updated_at',
            ]);
        });
    }
};