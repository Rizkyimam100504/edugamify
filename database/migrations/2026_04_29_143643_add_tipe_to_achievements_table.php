<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('achievements', function (Blueprint $table) {
            if (!Schema::hasColumn('achievements', 'tipe')) {
                $table->enum('tipe', ['excellent', 'rajin', 'aktif', 'sempurna'])->default('rajin');
            }
            // Tambahkan kolom lain jika perlu
            if (!Schema::hasColumn('achievements', 'nama')) {
                $table->string('nama', 100);
            }
            if (!Schema::hasColumn('achievements', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }
            if (!Schema::hasColumn('achievements', 'icon')) {
                $table->string('icon', 50)->nullable();
            }
            if (!Schema::hasColumn('achievements', 'poin_dibutuhkan')) {
                $table->integer('poin_dibutuhkan')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('achievements', function (Blueprint $table) {
            $table->dropColumn(['tipe', 'nama', 'deskripsi', 'icon', 'poin_dibutuhkan']);
        });
    }
};