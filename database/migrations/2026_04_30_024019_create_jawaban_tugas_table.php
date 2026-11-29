<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('jawaban_tugas')) {
            Schema::create('jawaban_tugas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
                $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
                $table->string('file_path', 255);
                $table->enum('status', ['terkumpul', 'terlambat', 'dinilai'])->default('terkumpul');
                $table->integer('nilai')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_tugas');
    }
};