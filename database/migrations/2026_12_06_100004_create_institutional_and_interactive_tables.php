<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 80)->unique();
            $table->string('section_key', 64)->index();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('page_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('title', 255);
            $table->string('slug', 180);
            $table->text('summary')->nullable();
            $table->longText('content_html')->nullable();
            $table->json('sections_json')->nullable();
            $table->timestamps();

            $table->unique(['page_id', 'locale']);
            $table->unique(['locale', 'slug']);
        });

        Schema::create('menus', function (Blueprint $table): void {
            $table->id();
            $table->string('location', 48)->unique();
            $table->string('name', 120);
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('menu_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $table->string('route_key', 80);
            $table->string('url_path', 255);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('menu_item_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('menu_item_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('label', 120);
            $table->unique(['menu_item_id', 'locale']);
        });

        Schema::create('partners', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 80)->unique();
            $table->string('partner_type', 32)->default('arab_member');
            $table->string('region', 24)->default('arab');
            $table->char('country_code', 2)->nullable();
            $table->decimal('map_x', 5, 2)->default(50.00);
            $table->decimal('map_y', 5, 2)->default(45.00);
            $table->boolean('is_headquarters')->default(false);
            $table->boolean('is_featured_on_map')->default(true);
            $table->foreignId('logo_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('website_url', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('partner_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('partner_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('name', 200);
            $table->string('role_label', 200);
            $table->text('description')->nullable();
            $table->unique(['partner_id', 'locale']);
        });

        Schema::create('cooperation_agreements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('partner_id')->constrained()->cascadeOnDelete();
            $table->date('signed_at')->nullable();
            $table->string('status', 24)->default('active');
            $table->timestamps();
        });

        Schema::create('cooperation_agreement_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cooperation_agreement_id');
            $table->foreign('cooperation_agreement_id', 'fk_coop_agr_trans_id')
                ->references('id')
                ->on('cooperation_agreements')
                ->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('title', 220);
            $table->text('summary')->nullable();
            $table->unique(['cooperation_agreement_id', 'locale'], 'coop_agr_locale_unique');
        });

        Schema::create('indicators', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 80)->unique();
            $table->string('category', 40)->default('institutional');
            $table->string('display_value', 60);
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_featured_home')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('indicator_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('indicator_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('label', 220);
            $table->string('unit_label', 80)->nullable();
            $table->unique(['indicator_id', 'locale']);
        });

        Schema::create('indicator_snapshots', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('indicator_id')->constrained()->cascadeOnDelete();
            $table->string('period_label', 40);
            $table->decimal('numeric_value', 14, 2);
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('recorded_at')->useCurrent();
        });

        Schema::create('innovation_projects', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('stage', 32)->default('research');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('innovation_project_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('innovation_project_id');
            $table->foreign('innovation_project_id', 'fk_innov_proj_trans_id')
                ->references('id')
                ->on('innovation_projects')
                ->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('status_badge', 80);
            $table->string('title', 220);
            $table->text('description');
            $table->unique(['innovation_project_id', 'locale'], 'innov_proj_locale_unique');
        });

        Schema::create('events', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 160)->unique();
            $table->date('starts_at');
            $table->date('ends_at')->nullable();
            $table->string('status', 24)->default('upcoming');
            $table->boolean('is_sample')->default(false);
            $table->boolean('is_published')->default(true);
            $table->foreignId('featured_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('registration_url', 255)->nullable();
            $table->timestamps();

            $table->index(['is_published', 'starts_at']);
        });

        Schema::create('event_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('title', 220);
            $table->string('event_type', 80);
            $table->string('location', 180);
            $table->text('description')->nullable();
            $table->unique(['event_id', 'locale']);
        });

        Schema::create('publications', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('publication_type', 32)->default('report');
            $table->unsignedSmallInteger('published_year');
            $table->string('rights_status', 32)->default('cleared_public');
            $table->boolean('public_clearance_confirmed')->default(false);
            $table->boolean('is_sample')->default(false);
            $table->boolean('is_published')->default(true);
            $table->foreignId('file_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->unsignedBigInteger('download_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('publication_translations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('publication_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 5);
            $table->string('title', 240);
            $table->text('summary')->nullable();
            $table->unique(['publication_id', 'locale']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE publication_translations ADD FULLTEXT INDEX idx_publication_fts (title, summary)');
        }

        Schema::create('seo_metadata', function (Blueprint $table): void {
            $table->id();
            $table->string('seoable_type', 160);
            $table->unsignedBigInteger('seoable_id');
            $table->string('locale', 5);
            $table->string('meta_title', 255)->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->string('canonical_url', 500)->nullable();
            $table->string('og_title', 255)->nullable();
            $table->string('og_description', 500)->nullable();
            $table->string('robots', 64)->default('index,follow');
            $table->string('schema_type', 64)->default('WebPage');
            $table->timestamps();

            $table->unique(['seoable_type', 'seoable_id', 'locale'], 'seo_morph_locale_unique');
        });

        Schema::create('push_subscriptions', function (Blueprint $table): void {
            $table->id();
            $table->string('endpoint_hash', 64)->unique();
            $table->text('endpoint');
            $table->string('public_key', 255)->nullable();
            $table->string('auth_token', 255)->nullable();
            $table->string('locale', 5)->default('ar');
            $table->json('topics')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table): void {
            $table->id();
            $table->string('email', 190)->unique();
            $table->string('locale', 5)->default('ar');
            $table->string('status', 24)->default('pending');
            $table->string('confirmation_token_hash', 64)->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_inquiries', function (Blueprint $table): void {
            $table->id();
            $table->string('locale', 5)->default('ar');
            $table->string('name', 120);
            $table->string('organization', 160)->nullable();
            $table->string('email', 160);
            $table->string('subject', 180);
            $table->text('message');
            $table->string('status', 24)->default('new');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('visit_metrics_daily', function (Blueprint $table): void {
            $table->id();
            $table->date('metric_date');
            $table->string('locale', 5);
            $table->string('path_group', 80);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unique(['metric_date', 'locale', 'path_group']);
        });

        Schema::create('settings', function (Blueprint $table): void {
            $table->id();
            $table->string('group', 64)->index();
            $table->string('key', 120)->unique();
            $table->text('value')->nullable();
            $table->boolean('is_public')->default(false);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('visit_metrics_daily');
        Schema::dropIfExists('contact_inquiries');
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('push_subscriptions');
        Schema::dropIfExists('seo_metadata');
        Schema::dropIfExists('publication_translations');
        Schema::dropIfExists('publications');
        Schema::dropIfExists('event_translations');
        Schema::dropIfExists('events');
        Schema::dropIfExists('innovation_project_translations');
        Schema::dropIfExists('innovation_projects');
        Schema::dropIfExists('indicator_snapshots');
        Schema::dropIfExists('indicator_translations');
        Schema::dropIfExists('indicators');
        Schema::dropIfExists('cooperation_agreement_translations');
        Schema::dropIfExists('cooperation_agreements');
        Schema::dropIfExists('partner_translations');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('menu_item_translations');
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('page_translations');
        Schema::dropIfExists('pages');
    }
};
