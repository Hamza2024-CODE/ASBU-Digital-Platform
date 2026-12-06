<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_folders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('media_folders')->nullOnDelete();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('color', 32)->default('#1B365D');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('media', function (Blueprint $table): void {
            $table->foreignId('folder_id')->nullable()->after('uploader_id')->constrained('media_folders')->nullOnDelete();
        });

        Schema::table('pages', function (Blueprint $table): void {
            $table->string('status', 32)->default('published')->after('section_key');
            $table->string('template_key', 64)->default('default')->after('status');
            $table->boolean('is_home')->default(false)->after('is_published');
            $table->foreignId('hero_media_id')->nullable()->after('is_home')->constrained('media')->nullOnDelete();
            $table->timestamp('published_at')->nullable()->after('sort_order');
            $table->softDeletes();
        });

        Schema::create('page_revisions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('locale', 5);
            $table->unsignedInteger('version_number')->default(1);
            $table->string('title', 255);
            $table->string('slug', 180);
            $table->text('summary')->nullable();
            $table->longText('content_html')->nullable();
            $table->json('sections_json')->nullable();
            $table->string('status', 32)->default('draft');
            $table->string('note', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['page_id', 'locale', 'version_number']);
        });

        Schema::create('theme_presets', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name_ar', 120);
            $table->string('name_en', 120);
            $table->string('name_fr', 120);
            $table->boolean('is_official_asbu')->default(false);
            $table->boolean('is_active')->default(false);
            $table->json('config_json');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('translation_entries', function (Blueprint $table): void {
            $table->id();
            $table->string('group', 64)->default('ui')->index();
            $table->string('key', 140);
            $table->text('value_ar');
            $table->text('value_en');
            $table->text('value_fr');
            $table->string('status', 24)->default('published');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['group', 'key']);
        });

        Schema::create('site_backups', function (Blueprint $table): void {
            $table->id();
            $table->string('filename', 180)->unique();
            $table->string('disk', 32)->default('local');
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->unsignedInteger('tables_count')->default(0);
            $table->json('summary_json')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_backups');
        Schema::dropIfExists('translation_entries');
        Schema::dropIfExists('theme_presets');
        Schema::dropIfExists('page_revisions');

        Schema::table('pages', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropConstrainedForeignId('hero_media_id');
            $table->dropColumn(['status', 'template_key', 'is_home', 'published_at']);
        });

        Schema::table('media', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('folder_id');
        });

        Schema::dropIfExists('media_folders');
    }
};
