<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            if (!Schema::hasColumn('tugas', 'kelas_id')) {
                $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            }
            if (!Schema::hasColumn('tugas', 'created_by')) {
                $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('tugas', 'judul')) {
                $table->string('judul', 200);
            }
            if (!Schema::hasColumn('tugas', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }
            if (!Schema::hasColumn('tugas', 'deadline')) {
                $table->dateTime('deadline')->nullable();
            }
            if (!Schema::hasColumn('tugas', 'poin_max')) {
                $table->integer('poin_max')->default(100);
            }
            if (!Schema::hasColumn('tugas', 'file_path')) {
                $table->string('file_path', 255)->nullable();
            }
            if (!Schema::hasColumn('tugas', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('tugas', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            $table->dropColumn([
                'kelas_id',
                'created_by',
                'judul',
                'deskripsi',
                'deadline',
                'poin_max',
                'file_path',
                'created_at',
                'updated_at',
            ]);
        });
    }
};