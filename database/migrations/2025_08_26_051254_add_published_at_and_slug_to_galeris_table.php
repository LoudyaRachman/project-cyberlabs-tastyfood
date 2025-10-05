<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('galeris', function (Blueprint $table) {
            if (!Schema::hasColumn('galeris', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('galeris', 'slug')) {
                $table->string('slug')->nullable()->after('published_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('galeris', function (Blueprint $table) {
            if (Schema::hasColumn('galeris', 'published_at')) {
                $table->dropColumn('published_at');
            }
            if (Schema::hasColumn('galeris', 'slug')) {
                $table->dropColumn('slug');
            }
        });
    }
};
