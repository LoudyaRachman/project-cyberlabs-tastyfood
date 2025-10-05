<?php

// database/migrations/2025_08_07_105228_create_beritas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
{
    Schema::create('beritas', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->text('isi');
        $table->string('gambar')->nullable();
        $table->timestamps();
    });
}


    public function down(): void {
        Schema::dropIfExists('beritas');
    }
};
