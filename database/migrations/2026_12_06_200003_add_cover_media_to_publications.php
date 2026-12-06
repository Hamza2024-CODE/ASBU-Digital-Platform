<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('publications') && ! Schema::hasColumn('publications', 'cover_media_id')) {
            Schema::table('publications', function (Blueprint $table): void {
                $table->foreignId('cover_media_id')->nullable()->after('file_media_id')->constrained('media')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('publications') && Schema::hasColumn('publications', 'cover_media_id')) {
            Schema::table('publications', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('cover_media_id');
            });
        }
    }
};
