<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jawaban_siswas', function (Blueprint $table) {
            if (!Schema::hasColumn('jawaban_siswas', 'kuis_id')) {
                $table->foreignId('kuis_id')->constrained('kuis')->onDelete('cascade');
            }
            if (!Schema::hasColumn('jawaban_siswas', 'soal_id')) {
                $table->foreignId('soal_id')->constrained('soals')->onDelete('cascade');
            }
            if (!Schema::hasColumn('jawaban_siswas', 'jawaban')) {
                $table->text('jawaban')->nullable();
            }
            if (!Schema::hasColumn('jawaban_siswas', 'nilai')) {
                $table->enum('nilai', ['kurang', 'cukup', 'bagus', 'memuaskan'])->nullable();
            }
            if (!Schema::hasColumn('jawaban_siswas', 'poin_diperoleh')) {
                $table->integer('poin_diperoleh')->default(0);
            }
            if (!Schema::hasColumn('jawaban_siswas', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('jawaban_siswas', function (Blueprint $table) {
            $table->dropColumn(['kuis_id', 'soal_id', 'jawaban', 'nilai', 'poin_diperoleh', 'submitted_at']);
        });
    }
};