<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('pesans', function (Blueprint $table) {
            // Tambahkan kolom status hanya jika belum ada
            if (!Schema::hasColumn('pesans', 'status')) {
                $table->enum('status', ['unread', 'read'])->default('unread');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('pesans', function (Blueprint $table) {
            // Hapus kolom status saat rollback
            if (Schema::hasColumn('pesans', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
