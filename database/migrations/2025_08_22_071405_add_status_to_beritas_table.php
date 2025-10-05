<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('beritas', function (Blueprint $table) {
            // tambahkan kolom status baru, jangan pakai ->change()
            $table->enum('status', ['draft', 'published', 'highlight'])
                  ->default('draft');
        });
    }

    public function down(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            // hapus kolom status saat rollback
            $table->dropColumn('status');
        });
    }
};
