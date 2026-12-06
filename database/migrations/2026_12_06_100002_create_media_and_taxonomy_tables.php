<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('uploader_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disk', 32)->default('public_media');
            $table->string('visibility', 16)->default('public');
            $table->string('media_type', 24)->default('image');
            $table->string('rights_status', 32)->default('internal_only');
            $table->string('rights_holder', 180)->nullable();
            $table->boolean('public_clearance_confirmed')->default(false);
            $table->foreignId('cleared_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cleared_at')->nullable();
            $table->string('original_filename', 255);
            $table->string('storage_path', 500);
            $table->string('mime_type', 120);
            $table->string('extension', 16);
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->string('sha256_hash', 64)->index();
            $table->json('variants')->nullable();
            $table->string('external_url', 500)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['media_type', 'visibility', 'rights_status']);
        });

        Schema::create('media_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('title', 255)->nullable();
            $table->string('alt_text', 255)->nullable();
            $table->text('caption')->nullable();
            $table->string('credit', 180)->nullable();
            $table->timestamps();

            $table->unique(['media_id', 'locale']);
        });

        Schema::create('media_collections', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('collection_type', 24)->default('photo_gallery');
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });

        Schema::create('media_collection_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('media_collection_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->unique(['media_collection_id', 'media_id']);
        });

        Schema::create('categories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('code', 80)->unique();
            $table->string('type', 24)->default('news');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('category_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('name', 160);
            $table->string('slug', 180);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['category_id', 'locale']);
            $table->unique(['locale', 'slug']);
        });

        Schema::create('tags', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 80)->unique();
            $table->timestamps();
        });

        Schema::create('tag_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('name', 120);
            $table->string('slug', 140);
            $table->timestamps();

            $table->unique(['tag_id', 'locale']);
            $table->unique(['locale', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tag_translations');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('category_translations');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('media_collection_items');
        Schema::dropIfExists('media_collections');
        Schema::dropIfExists('media_translations');
        Schema::dropIfExists('media');
    }
};
