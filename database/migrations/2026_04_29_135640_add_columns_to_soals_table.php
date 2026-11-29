<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('soals', function (Blueprint $table) {
            if (!Schema::hasColumn('soals', 'pertanyaan')) {
                $table->text('pertanyaan');
            }
            if (!Schema::hasColumn('soals', 'tipe_soal')) {
                $table->enum('tipe_soal', ['pilihan_ganda', 'essay', 'benar_salah']);
            }
            if (!Schema::hasColumn('soals', 'pilihan_a')) {
                $table->string('pilihan_a', 255)->nullable();
            }
            if (!Schema::hasColumn('soals', 'pilihan_b')) {
                $table->string('pilihan_b', 255)->nullable();
            }
            if (!Schema::hasColumn('soals', 'pilihan_c')) {
                $table->string('pilihan_c', 255)->nullable();
            }
            if (!Schema::hasColumn('soals', 'pilihan_d')) {
                $table->string('pilihan_d', 255)->nullable();
            }
            if (!Schema::hasColumn('soals', 'jawaban_benar')) {
                $table->string('jawaban_benar', 255);
            }
            if (!Schema::hasColumn('soals', 'poin')) {
                $table->integer('poin')->default(10);
            }
            if (!Schema::hasColumn('soals', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('soals', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('soals', function (Blueprint $table) {
            $table->dropColumn([
                'pertanyaan',
                'tipe_soal',
                'pilihan_a',
                'pilihan_b',
                'pilihan_c',
                'pilihan_d',
                'jawaban_benar',
                'poin',
                'created_at',
                'updated_at',
            ]);
        });
    }
};