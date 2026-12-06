<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortalRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_official_sections_render_across_arabic_english_and_french(): void
    {
        $segments = [
            '',
            '/about',
            '/news-exchange',
            '/program-exchange',
            '/technical-services',
            '/cooperation',
            '/news',
            '/news/asbu-center-digital-portal-launch-roadmap',
            '/events',
            '/achievements',
            '/publications',
            '/contact',
            '/search',
            '/sitemap',
        ];

        foreach (['ar', 'en', 'fr'] as $locale) {
            foreach ($segments as $segment) {
                $response = $this->get("/{$locale}{$segment}");
                $response->assertStatus(200);
                $response->assertHeader('X-Content-Type-Options', 'nosniff');
                $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            }
        }
    }

    public function test_home_route_shares_expected_locale_direction_and_db_content(): void
    {
        $this->get('/ar')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('public/Home')
                ->where('locale.current', 'ar')
                ->where('locale.dir', 'rtl')
                ->has('articles', 3)
                ->has('indicators', 4)
                ->has('nodes', 6)
                ->has('gallery', 5)
            );

        $this->get('/fr')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('public/Home')
                ->where('locale.current', 'fr')
                ->where('locale.dir', 'ltr')
            );
    }

    public function test_unsupported_locale_returns_404(): void
    {
        $this->get('/de/about')->assertNotFound();
    }

    public function test_seo_and_pwa_endpoints_work_with_strict_admin_exclusion(): void
    {
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $this->assertStringContainsString('/ar/about', $sitemap->getContent());
        $this->assertStringContainsString('/en/cooperation', $sitemap->getContent());
        $this->assertStringContainsString('/fr/publications', $sitemap->getContent());

        $robots = $this->get('/robots.txt');
        $robots->assertOk();
        $this->assertStringContainsString('Disallow: /admin', $robots->getContent());

        $this->get('/offline')->assertOk();
        $this->get('/api/v1/health')->assertOk()->assertJsonPath('status', 'ok');

        $sw = file_get_contents(public_path('sw.js')) ?: '';
        $this->assertStringContainsString("'/admin'", $sw);
        $this->assertStringContainsString("'/mfa'", $sw);
    }

    public function test_contact_page_shares_all_six_official_asbu_departments(): void
    {
        $this->get('/ar/contact')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('public/Contact')
                ->has('profile.contact.departments', 6)
                ->where('profile.contact.departments.0.email', 'coord@asbucenter.dz')
                ->where('profile.contact.departments.1.email', 'bookings@asbucenter.dz')
                ->where('profile.contact.departments.2.email', 'support@asbumenos.net')
                ->where('profile.contact.departments.3.email', 'coord.radio@asbumenos.net')
                ->where('profile.contact.departments.4.email', 'dir@asbucenter.dz')
                ->where('profile.contact.departments.5.email', 'dir@asbucenter.dz')
            );
    }

    public function test_contact_form_validates_and_persists_inquiry(): void
    {
        $this->post('/ar/contact', [
            'name' => '',
            'email' => 'invalid-email',
            'subject' => 'Hi',
            'message' => 'short',
        ])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->from('/en/contact')
            ->post('/en/contact', [
                'name' => 'Dr. Amine Mansour',
                'organization' => 'Arab Member Broadcaster',
                'email' => 'contact@example.org',
                'subject' => 'Institutional Exchange Coordination',
                'message' => 'Inquiry regarding technical alignment on ASBU Cloud and MENOS workflows.',
            ])
            ->assertRedirect('/en/contact')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'contact@example.org',
            'subject' => 'Institutional Exchange Coordination',
        ]);
    }

    public function test_push_subscription_endpoint_stores_hashed_subscription(): void
    {
        $this->postJson('/api/v1/push/subscribe', [
            'endpoint' => 'https://push.example.org/subscriptions/abc123',
            'keys' => [
                'p256dh' => 'test-public-key',
                'auth' => 'test-auth-token',
            ],
            'locale' => 'ar',
        ])->assertCreated()->assertJsonPath('subscribed', true);

        $this->assertDatabaseHas('push_subscriptions', [
            'endpoint_hash' => hash('sha256', 'https://push.example.org/subscriptions/abc123'),
            'locale' => 'ar',
        ]);
    }
}
