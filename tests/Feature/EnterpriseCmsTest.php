<?php

namespace Tests\Feature;

use App\Domain\Indicators\Models\Indicator;
use App\Domain\Media\Models\Media;
use App\Domain\Pages\Models\Page;
use App\Domain\Settings\Models\AdminNotification;
use App\Domain\Settings\Models\ContactInquiry;
use App\Domain\Settings\Models\SiteBackup;
use App\Domain\Settings\Models\ThemePreset;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EnterpriseCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_page_builder_full_lifecycle_sections_and_revisions(): void
    {
        $admin = User::query()->where('email', 'admin@asbucenter.local')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/pages')
            ->assertOk();

        $this->actingAs($admin)
            ->post('/admin/pages', [
                'code' => 'innovation-lab',
                'status' => 'published',
                'template_key' => 'landing',
                'translations' => [
                    'ar' => ['title' => 'مختبر الابتكار الرقمي', 'slug' => 'innovation-lab-ar', 'summary' => 'ملخص عربي'],
                    'en' => ['title' => 'Digital Innovation Lab', 'slug' => 'innovation-lab-en', 'summary' => 'English summary'],
                    'fr' => ['title' => 'Laboratoire numérique', 'slug' => 'innovation-lab-fr', 'summary' => 'Résumé français'],
                ],
                'sections' => [
                    [
                        'id' => 'sec-1',
                        'type' => 'cta_banner',
                        'title_ar' => 'قسم تجريبي',
                        'title_en' => 'Sample Section',
                        'title_fr' => 'Section',
                        'visible' => true,
                    ],
                ],
            ])
            ->assertRedirect();

        $page = Page::query()->where('code', 'like', 'innovation-lab%')->firstOrFail();
        $this->assertSame('published', $page->status);
        $this->assertGreaterThanOrEqual(3, $page->revisions()->count());

        $this->get('/ar/p/innovation-lab-ar')->assertOk();

        // Duplicate, trash, and restore cleanly
        $this->actingAs($admin)->post("/admin/pages/{$page->id}/duplicate")->assertRedirect();
        $this->actingAs($admin)->delete("/admin/pages/{$page->id}")->assertRedirect();
        $this->assertSoftDeleted('pages', ['id' => $page->id]);

        $this->actingAs($admin)->post("/admin/pages/{$page->id}/restore")->assertRedirect();
        $this->assertDatabaseHas('pages', ['id' => $page->id, 'deleted_at' => null]);
    }

    public function test_theme_manager_draft_publish_presets_and_official_reset(): void
    {
        $admin = User::query()->where('email', 'admin@asbucenter.local')->firstOrFail();

        $this->actingAs($admin)->get('/admin/theme')->assertOk();

        $payload = [
            'primaryColor' => '#102A43',
            'secondaryColor' => '#243B53',
            'goldColor' => '#C4A462',
            'accentCyan' => '#06B6D4',
            'bgLight' => '#EEF2F7',
            'bgDark' => '#0A1320',
            'surfaceLight' => '#FFFFFF',
            'surfaceDark' => '#111C2F',
            'textLight' => '#0F172A',
            'textDark' => '#F1F5F9',
            'fontAr' => 'Cairo',
            'fontEn' => 'Plus Jakarta Sans',
            'fontFr' => 'Plus Jakarta Sans',
            'logoAr' => '/images/brand/asbu-logo-ar.png',
            'logoEn' => '/images/brand/asbu-logo-en.png',
            'emblem' => '/images/brand/asbu-emblem.png',
            'favicon' => '/images/brand/asbu-emblem.png',
            'pwaIcon' => '/icons/apple-touch-icon.png',
            'heroBgImage' => '/images/editorial/hero-broadcast-hub.webp',
            'footerBgImage' => '/images/official/asbu-center-hq.webp',
            'buttonRadius' => 'rounded-2xl',
            'cardRadius' => 'rounded-3xl',
            'borderStyle' => 'glass',
            'defaultColorMode' => 'system',
            'headerStyle' => 'glass',
            'footerStyle' => 'wave-photo',
        ];

        $this->actingAs($admin)->post('/admin/theme/publish', $payload)->assertRedirect();
        $this->actingAs($admin)->post('/admin/theme/presets', [
            'name_ar' => 'قالب مخصص',
            'name_en' => 'Custom Night',
            'name_fr' => 'Nuit personnalisée',
            ...$payload,
        ])->assertRedirect();

        $this->assertDatabaseHas('theme_presets', ['name_en' => 'Custom Night']);

        $official = ThemePreset::query()->where('is_official_asbu', true)->firstOrFail();
        $this->actingAs($admin)->post('/admin/theme/reset')->assertRedirect();
        $this->assertTrue($official->fresh()?->is_active);
    }

    public function test_menus_settings_translations_backups_and_dam_delete_protection(): void
    {
        Storage::fake('local');
        Storage::fake('public_media');
        Storage::fake('private_media');

        $admin = User::query()->where('email', 'admin@asbucenter.local')->firstOrFail();

        $this->actingAs($admin)->get('/admin/menus')->assertOk();
        $this->actingAs($admin)->get('/admin/settings')->assertOk();
        $this->actingAs($admin)->get('/admin/system')->assertOk();
        $this->actingAs($admin)->get('/admin/translations')->assertOk();
        $this->actingAs($admin)->get('/admin/backups')->assertOk();

        // Global settings update
        $this->actingAs($admin)
            ->put('/admin/settings/site', [
                'values' => [
                    'site_name_ar' => 'مركز التبادل المحدّث',
                    'site_name_en' => 'Updated ASBU Exchange Center',
                ],
            ])
            ->assertRedirect();

        // Translation CRUD
        $this->actingAs($admin)
            ->post('/admin/translations', [
                'group' => 'ui',
                'key' => 'customTag',
                'value_ar' => 'وسم مخصص',
                'value_en' => 'Custom Tag',
                'value_fr' => 'Étiquette',
                'status' => 'published',
            ])
            ->assertRedirect();
        $this->assertDatabaseHas('translation_entries', ['group' => 'ui', 'key' => 'customTag']);

        // Backup create & restore
        $this->actingAs($admin)->post('/admin/backups')->assertRedirect();
        $backup = SiteBackup::query()->latest('id')->firstOrFail();
        $this->actingAs($admin)->post("/admin/backups/{$backup->id}/restore")->assertRedirect();

        // DAM folder + delete protection when referenced by a Page
        $this->actingAs($admin)->post('/admin/media/folders', ['name' => 'Campaigns', 'color' => '#1B365D'])->assertRedirect();
        $upload = UploadedFile::fake()->image('asset.png', 32, 32);

        $this->actingAs($admin)->post('/admin/media', [
            'files' => [$upload],
            'rights_status' => 'cleared_public',
            'title_ar' => 'صورة مرتبطة',
        ])->assertRedirect()->assertSessionHas('success');

        $media = Media::query()->latest('id')->firstOrFail();
        $home = Page::query()->where('code', 'home')->firstOrFail();
        $home->update(['hero_media_id' => $media->id]);

        $this->actingAs($admin)->delete("/admin/media/{$media->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('media', ['id' => $media->id, 'deleted_at' => null]);

        // Unlink and verify clean deletion + Indicator CRUD
        $home->update(['hero_media_id' => null]);
        $this->actingAs($admin)->delete("/admin/media/{$media->id}")->assertSessionHas('success');

        $this->actingAs($admin)->post('/admin/indicators', [
            'display_value' => '99%',
            'is_verified' => true,
            'label_ar' => 'معدل التوافر',
            'label_en' => 'Availability Rate',
            'label_fr' => 'Taux de disponibilité',
            'trend_series' => '95,97,99',
        ])->assertRedirect();

        $ind = Indicator::query()->latest('id')->firstOrFail();
        $this->actingAs($admin)->delete("/admin/indicators/{$ind->id}")->assertRedirect();
    }

    public function test_notifications_center_inquiry_reply_and_trusted_proxy_https(): void
    {
        $admin = User::query()->where('email', 'admin@asbucenter.local')->firstOrFail();

        $this->actingAs($admin)->get('/admin/notifications')->assertOk();
        $this->actingAs($admin)->get('/admin/events')->assertOk();

        $this->actingAs($admin)
            ->post('/admin/notifications', [
                'recipient_scope' => 'all_admins',
                'channel' => 'both',
                'severity' => 'success',
                'subject' => 'إشعار تجريبي مباشر',
                'body' => 'محتوى الرسالة والإشعار التجريبي.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $notif = AdminNotification::query()->latest('id')->firstOrFail();
        $this->actingAs($admin)->post("/admin/notifications/{$notif->id}/read")->assertRedirect();
        $this->actingAs($admin)->post('/admin/notifications/read-all')->assertRedirect();

        $inquiry = ContactInquiry::query()->create([
            'name' => 'Visitor Test',
            'email' => 'visitor@example.org',
            'organization' => 'Partner TV',
            'subject' => 'Broadcast Exchange Request',
            'message' => 'Requesting schedule details.',
            'status' => 'new',
            'locale' => 'ar',
        ]);

        $this->actingAs($admin)
            ->post("/admin/inquiries/{$inquiry->id}/reply", [
                'reply_message' => 'Thank you, schedule details sent.',
                'status' => 'resolved',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('resolved', $inquiry->fresh()?->status);

        // Verify Cloudflare Tunnel forwarded HTTPS protocol generates https:// asset URLs
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'released-threats-horse-gregory.trycloudflare.com',
            'X-Forwarded-Port' => '443',
        ])->get('/ar');

        $response->assertOk();
        $response->assertSee('https://released-threats-horse-gregory.trycloudflare.com/', false);

        // Upload cover photos directly for Events & Publications from Admin
        Storage::fake('public_media');
        $eventCover = UploadedFile::fake()->image('event-cover.png', 64, 64);
        $pubCover = UploadedFile::fake()->image('pub-cover.png', 64, 64);

        $this->actingAs($admin)->post('/admin/events', [
            'starts_at' => '2027-04-12',
            'status' => 'upcoming',
            'location' => 'Algiers',
            'event_type' => 'Summit',
            'title_ar' => 'فعالية بصورة مباشرة',
            'title_en' => 'Event With Uploaded Cover',
            'title_fr' => 'Événement avec image',
            'image_file' => $eventCover,
        ])->assertRedirect()->assertSessionHas('success');

        $this->actingAs($admin)->post('/admin/publications', [
            'publication_type' => 'report',
            'published_year' => 2027,
            'title_ar' => 'تقرير بصورة غلاف',
            'title_en' => 'Publication With Cover Photo',
            'title_fr' => 'Publication avec couverture',
            'image_file' => $pubCover,
        ])->assertRedirect()->assertSessionHas('success');

        // Upload & update partner logo directly from Admin Partners module
        $partnerLogo = UploadedFile::fake()->image('partner-logo.png', 120, 60);
        $this->actingAs($admin)->post('/admin/partners', [
            'region' => 'international',
            'partner_type' => 'international_union',
            'website_url' => 'https://example.org',
            'map_x' => 50,
            'map_y' => 40,
            'name_ar' => 'شريك بشعار مباشر',
            'name_en' => 'Partner With Uploaded Logo',
            'name_fr' => 'Partenaire avec logo',
            'role_ar' => 'شريك اختباري',
            'role_en' => 'Test Partner Role',
            'role_fr' => 'Rôle test',
            'logo_file' => $partnerLogo,
        ])->assertRedirect()->assertSessionHas('success');
    }
}
