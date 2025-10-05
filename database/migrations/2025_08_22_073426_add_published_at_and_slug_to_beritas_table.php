<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            if (! Schema::hasColumn('beritas', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('status');
            }
            if (! Schema::hasColumn('beritas', 'slug')) {
                $table->string('slug')->nullable()->after('published_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            if (Schema::hasColumn('beritas', 'published_at')) {
                $table->dropColumn('published_at');
            }
            if (Schema::hasColumn('beritas', 'slug')) {
                $table->dropColumn('slug');
            }
        });
    }
};
