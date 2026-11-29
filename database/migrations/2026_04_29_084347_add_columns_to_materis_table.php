<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materis', function (Blueprint $table) {
            if (!Schema::hasColumn('materis', 'kelas_id')) {
                $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            }
            if (!Schema::hasColumn('materis', 'created_by')) {
                $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('materis', 'judul')) {
                $table->string('judul', 200);
            }
            if (!Schema::hasColumn('materis', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }
            if (!Schema::hasColumn('materis', 'tipe_file')) {
                $table->enum('tipe_file', ['pdf', 'image', 'doc', 'video', 'link']);
            }
            if (!Schema::hasColumn('materis', 'file_path')) {
                $table->string('file_path', 255);
            }
        });
    }

    public function down(): void
    {
        Schema::table('materis', function (Blueprint $table) {
            $table->dropColumn(['kelas_id', 'created_by', 'judul', 'deskripsi', 'tipe_file', 'file_path']);
        });
    }
};