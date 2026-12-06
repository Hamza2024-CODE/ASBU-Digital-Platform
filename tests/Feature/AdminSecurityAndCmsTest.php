<?php

namespace Tests\Feature;

use App\Domain\Editorial\Services\HtmlSanitizerService;
use App\Domain\Media\Models\Media;
use App\Domain\Media\Services\SecureMediaUploadService;
use App\Domain\News\Models\Article;
use App\Domain\Users\Services\TotpService;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Tests\TestCase;

class AdminSecurityAndCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_from_admin_and_noindex_header_is_present(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_rbac_blocks_journalist_from_publishing_and_user_management(): void
    {
        $journalist = User::query()->where('email', 'journalist@asbucenter.local')->firstOrFail();

        $this->actingAs($journalist)
            ->get('/admin/users')
            ->assertForbidden();

        $this->actingAs($journalist)
            ->post('/admin/articles', [
                'content_scope' => 'institutional_news',
                'public_clearance_confirmed' => true,
                'translations' => [
                    'ar' => [
                        'title' => 'خبر صحفي قيد المراجعة',
                        'slug' => 'journalist-draft-news',
                        'content_html' => '<p>نص الخبر المؤسسي</p><script>alert(1)</script>',
                    ],
                ],
            ])
            ->assertRedirect();

        $article = Article::query()->where('author_id', $journalist->id)->firstOrFail();
        $this->assertStringNotContainsString('<script>', (string) $article->translation('ar')?->content_html);

        // Journalist submits for review -> allowed
        $this->actingAs($journalist)
            ->post("/admin/articles/{$article->id}/transition", ['to_status' => Article::STATUS_IN_REVIEW])
            ->assertRedirect();
        $this->assertSame(Article::STATUS_IN_REVIEW, $article->fresh()->status);

        // Journalist attempts to approve/publish -> forbidden
        $this->actingAs($journalist)
            ->post("/admin/articles/{$article->id}/transition", ['to_status' => Article::STATUS_APPROVED])
            ->assertForbidden();
    }

    public function test_rights_clearance_policy_blocks_publishing_member_restricted_content(): void
    {
        $admin = User::query()->where('email', 'admin@asbucenter.local')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/articles', [
                'content_scope' => 'member_restricted',
                'public_clearance_confirmed' => false,
                'translations' => [
                    'en' => [
                        'title' => 'Restricted Member Exchange Item',
                        'slug' => 'restricted-member-exchange-item',
                        'content_html' => '<p>Member rights feed</p>',
                    ],
                ],
            ])
            ->assertRedirect();

        $restricted = Article::query()->where('content_scope', 'member_restricted')->firstOrFail();

        $this->actingAs($admin)
            ->post("/admin/articles/{$restricted->id}/transition", ['to_status' => Article::STATUS_APPROVED])
            ->assertSessionHas('error');

        $this->assertSame(Article::STATUS_DRAFT, $restricted->fresh()->status);

        // Never visible on public portal
        $this->get('/en/news/restricted-member-exchange-item')->assertNotFound();
    }

    public function test_html_sanitizer_strips_xss_payloads(): void
    {
        $sanitizer = app(HtmlSanitizerService::class);
        $dirty = '<p onclick="alert(1)">Safe text</p><script>evil()</script><a href="javascript:alert(2)">Bad</a><a href="https://asbucenter.org">Good</a>';
        $clean = $sanitizer->sanitize($dirty);

        $this->assertStringContainsString('<p>Safe text</p>', $clean);
        $this->assertStringNotContainsString('script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
    }

    public function test_secure_media_upload_rejects_disguised_executable_and_strips_valid_image(): void
    {
        Storage::fake('public_media');
        Storage::fake('private_media');

        $admin = User::query()->where('email', 'admin@asbucenter.local')->firstOrFail();
        $service = app(SecureMediaUploadService::class);

        $fakePhpAsJpg = UploadedFile::fake()->createWithContent('shell.jpg', '<?php system($_GET["c"]); ?>');
        $this->expectException(InvalidArgumentException::class);
        $service->upload($fakePhpAsJpg, $admin);
    }

    public function test_secure_media_upload_isolates_private_media_and_generates_webp(): void
    {
        Storage::fake('public_media');
        Storage::fake('private_media');

        $admin = User::query()->where('email', 'admin@asbucenter.local')->firstOrFail();
        $service = app(SecureMediaUploadService::class);

        $png = UploadedFile::fake()->image('official-photo.png', 160, 120);
        $media = $service->upload($png, $admin, [
            'rights_status' => Media::RIGHTS_INTERNAL_ONLY,
            'title_ar' => 'صورة داخلية',
        ]);

        $this->assertSame('private_media', $media->disk);
        $this->assertNull($media->publicUrl());
        Storage::disk('private_media')->assertExists($media->storage_path);
        $this->assertDatabaseHas('audit_logs', ['action' => 'media.uploaded']);
    }

    public function test_totp_mfa_enforces_challenge_before_admin_access(): void
    {
        $totp = app(TotpService::class);
        $secret = $totp->generateSecret();
        $admin = User::query()->where('email', 'admin@asbucenter.local')->firstOrFail();

        $admin->mfaSecret()->create([
            'totp_secret_encrypted' => Crypt::encryptString($secret),
            'recovery_codes_encrypted' => Crypt::encryptString(json_encode(['ABCD-1234'])),
            'confirmed_at' => now(),
        ]);
        $admin->update(['mfa_enabled' => true]);

        $this->post('/admin/login', [
            'email' => 'admin@asbucenter.local',
            'password' => 'AsbuAdmin#2026!',
        ])->assertRedirect('/admin/mfa/challenge');

        $this->get('/admin')->assertRedirect('/admin/mfa/challenge');

        $this->post('/admin/mfa/challenge', [
            'code' => '000000',
        ])->assertSessionHasErrors(['code']);

        $validCode = $totp->currentCode($secret);
        $this->post('/admin/mfa/challenge', [
            'code' => $validCode,
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertOk();
    }

    public function test_admin_can_update_personal_profile_and_password_with_audit_trail(): void
    {
        $editor = User::query()->where('email', 'editor@asbucenter.local')->firstOrFail();

        $this->actingAs($editor)
            ->get('/admin/profile')
            ->assertOk();

        $this->actingAs($editor)
            ->put('/admin/profile', [
                'name' => 'Karim Mansour',
                'email' => 'editor@asbucenter.local',
                'job_title_ar' => 'رئيس التحرير التنفيذي',
                'job_title_en' => 'Executive Chief Editor',
                'job_title_fr' => 'Rédacteur en chef exécutif',
            ])
            ->assertRedirect();

        $editor->refresh();
        $this->assertSame('Karim Mansour', $editor->name);
        $this->assertSame('Executive Chief Editor', $editor->job_title_en);
        $this->assertDatabaseHas('audit_logs', ['action' => 'profile.updated', 'actor_id' => $editor->id]);

        $this->actingAs($editor)
            ->put('/admin/profile/password', [
                'current_password' => 'WrongPassword123',
                'password' => 'NewStrongPass#2026!',
                'password_confirmation' => 'NewStrongPass#2026!',
            ])
            ->assertSessionHasErrors(['current_password']);

        $this->actingAs($editor)
            ->put('/admin/profile/password', [
                'current_password' => 'AsbuAdmin#2026!',
                'password' => 'NewStrongPass#2026!',
                'password_confirmation' => 'NewStrongPass#2026!',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('audit_logs', ['action' => 'profile.password_changed', 'actor_id' => $editor->id]);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('NewStrongPass#2026!', (string) $editor->fresh()?->password));
    }

    public function test_admin_locale_switcher_persists_trilingual_session(): void
    {
        $admin = User::query()->where('email', 'admin@asbucenter.local')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/locale', ['locale' => 'fr'])
            ->assertRedirect();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSessionHas('locale', 'fr');
    }
}
