<?php

namespace App\Http\Controllers\Public;

use App\Domain\Navigation\Services\NavigationService;
use App\Domain\Pages\Models\Page;
use App\Domain\Settings\Models\ContactInquiry;
use App\Domain\Shared\Support\LocaleRegistry;
use App\Domain\Showcase\Services\InstitutionalShowcaseService;
use App\Domain\Showcase\Services\PublicPortalQueryService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Public\ContactInquiryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;

class PortalController extends Controller
{
    public function __construct(
        private readonly InstitutionalShowcaseService $showcase,
        private readonly PublicPortalQueryService $portalQueries,
        private readonly NavigationService $navigation,
    ) {}

    public function home(string $locale): Response
    {
        $this->portalQueries->recordVisit($locale, 'home');
        $profile = $this->showcase->profile($locale);

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $profile['heroTitle'],
            'url' => url("/{$locale}"),
            'foundingDate' => '1980',
            'parentOrganization' => [
                '@type' => 'Organization',
                'name' => $profile['contact']['parentUnion'],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return Inertia::render('public/Home', [
            'profile' => $profile,
            'ticker' => $this->showcase->ticker($locale),
            'articles' => array_slice($this->portalQueries->articles($locale), 0, 3),
            'indicators' => $this->portalQueries->indicators($locale),
            'systems' => $this->showcase->technicalSystems($locale),
            'nodes' => $this->portalQueries->cooperationNodes($locale),
            'events' => $this->portalQueries->events($locale),
            'publications' => array_slice($this->portalQueries->publications($locale), 0, 4),
            'gallery' => $this->portalQueries->gallery($locale),
            'schemaJsonLd' => $schema,
        ]);
    }

    public function about(string $locale): Response
    {
        $this->portalQueries->recordVisit($locale, 'about');

        return Inertia::render('public/About', [
            'profile' => $this->showcase->profile($locale),
        ]);
    }

    public function newsExchange(string $locale): Response
    {
        $this->portalQueries->recordVisit($locale, 'news-exchange');

        return Inertia::render('public/NewsExchange', [
            'profile' => $this->showcase->profile($locale),
            'systems' => $this->showcase->technicalSystems($locale),
        ]);
    }

    public function programExchange(string $locale): Response
    {
        $this->portalQueries->recordVisit($locale, 'program-exchange');

        return Inertia::render('public/ProgramExchange', [
            'profile' => $this->showcase->profile($locale),
        ]);
    }

    public function technicalServices(string $locale): Response
    {
        $this->portalQueries->recordVisit($locale, 'technical-services');

        return Inertia::render('public/TechnicalServices', [
            'profile' => $this->showcase->profile($locale),
            'systems' => $this->showcase->technicalSystems($locale),
            'technicalApps' => $this->showcase->technicalApps($locale),
            'engineeringDivisions' => $this->showcase->engineeringDivisions($locale),
            'technicalDocs' => array_values(array_filter(
                $this->portalQueries->publications($locale),
                fn (array $doc): bool => ! empty($doc['downloadUrl']),
            )),
            'innovation' => $this->portalQueries->innovationProjects($locale),
        ]);
    }

    public function cooperation(string $locale): Response
    {
        $this->portalQueries->recordVisit($locale, 'cooperation');

        return Inertia::render('public/Cooperation', [
            'profile' => $this->showcase->profile($locale),
            'nodes' => $this->portalQueries->cooperationNodes($locale),
            'partnerProfiles' => $this->showcase->partnerProfiles($locale),
            'internationalCooperation' => $this->showcase->internationalCooperation($locale),
        ]);
    }

    public function news(Request $request, string $locale): Response
    {
        $this->portalQueries->recordVisit($locale, 'news');
        $category = $request->string('category')->toString();

        return Inertia::render('public/NewsIndex', [
            'profile' => $this->showcase->profile($locale),
            'articles' => $this->portalQueries->articles($locale, $category),
            'activeCategory' => $category === '' ? 'all' : $category,
        ]);
    }

    public function newsShow(string $locale, string $slug): Response
    {
        $article = $this->portalQueries->findArticleBySlug($locale, $slug);
        if ($article === null) {
            abort(404);
        }

        $this->portalQueries->recordVisit($locale, 'news-detail');
        $related = array_values(array_filter(
            $this->portalQueries->articles($locale),
            fn (array $item): bool => $item['slug'] !== $slug,
        ));

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $article['title'],
            'description' => $article['excerpt'],
            'datePublished' => $article['publishedAt'],
            'inLanguage' => $locale,
            'publisher' => [
                '@type' => 'Organization',
                'name' => LocaleRegistry::meta($locale)['fullTitle'],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return Inertia::render('public/NewsShow', [
            'profile' => $this->showcase->profile($locale),
            'article' => $article,
            'related' => $related,
            'schemaJsonLd' => $schema,
        ]);
    }

    public function events(string $locale): Response
    {
        $this->portalQueries->recordVisit($locale, 'events');

        return Inertia::render('public/Events', [
            'profile' => $this->showcase->profile($locale),
            'events' => $this->portalQueries->events($locale),
            'gallery' => $this->portalQueries->gallery($locale),
        ]);
    }

    public function achievements(string $locale): Response
    {
        $this->portalQueries->recordVisit($locale, 'achievements');

        return Inertia::render('public/Achievements', [
            'profile' => $this->showcase->profile($locale),
            'indicators' => $this->portalQueries->indicators($locale),
        ]);
    }

    public function publications(string $locale): Response
    {
        $this->portalQueries->recordVisit($locale, 'publications');

        return Inertia::render('public/Publications', [
            'profile' => $this->showcase->profile($locale),
            'publications' => $this->portalQueries->publications($locale),
        ]);
    }

    public function contact(string $locale): Response
    {
        $this->portalQueries->recordVisit($locale, 'contact');

        return Inertia::render('public/Contact', [
            'profile' => $this->showcase->profile($locale),
        ]);
    }

    public function submitContact(ContactInquiryRequest $request, string $locale): RedirectResponse
    {
        $validated = $request->validated();

        ContactInquiry::query()->create([
            'locale' => $locale,
            'name' => $validated['name'],
            'organization' => $validated['organization'] ?? null,
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        $messages = [
            'ar' => 'تم استلام رسالتك وحفظها في سجل المراسلات الرسمية للمركز بنجاح.',
            'en' => 'Your official inquiry has been received and recorded securely.',
            'fr' => 'Votre demande officielle a été reçue et enregistrée en toute sécurité.',
        ];

        return back()->with('success', $messages[$locale] ?? $messages['en']);
    }

    public function search(Request $request, string $locale): Response
    {
        $query = trim($request->string('q')->toString());
        $results = $this->portalQueries->search($locale, $query);

        return Inertia::render('public/Search', [
            'query' => $query,
            'articles' => $results['articles'],
            'publications' => $results['publications'],
            'events' => $results['events'],
        ]);
    }

    public function sitemapPage(Request $request, string $locale): Response
    {
        return Inertia::render('public/Sitemap', [
            'profile' => $this->showcase->profile($locale),
            'nav' => $this->navigation->forRequest($request, $locale),
        ]);
    }

    public function showPage(Request $request, string $locale, string $slug): Response
    {
        $l = LocaleRegistry::normalize($locale);
        $canPreview = $request->boolean('preview') && $request->user() !== null && $request->user()->hasPermission('pages.manage');

        $query = Page::query()
            ->with(['translations', 'heroMedia'])
            ->whereHas('translations', fn ($q) => $q->where('slug', $slug));

        if (! $canPreview) {
            $query->where('is_published', true)->where('status', Page::STATUS_PUBLISHED);
        }

        $page = $query->firstOrFail();
        $tr = $page->translation($l) ?? $page->translation('ar') ?? $page->translation('en');

        return Inertia::render('public/DynamicPage', [
            'pageData' => [
                'id' => $page->id,
                'code' => $page->code,
                'templateKey' => $page->template_key,
                'status' => $page->status,
                'isPreview' => $canPreview,
                'heroImage' => $page->heroMedia?->publicUrl() ?? '/images/editorial/hero-broadcast-hub.webp',
                'title' => $tr?->title ?? $page->code,
                'summary' => $tr?->summary ?? '',
                'contentHtml' => $tr?->content_html ?? '',
                'sections' => array_values(array_filter(
                    is_array($tr?->sections_json) ? $tr->sections_json : [],
                    fn (array $s): bool => (bool) ($s['visible'] ?? true),
                )),
            ],
            'indicators' => $this->portalQueries->indicators($l),
        ]);
    }

    public function offline(): Response
    {
        return Inertia::render('public/Offline');
    }

    public function sitemapXml(): HttpResponse
    {
        $urls = [];
        $segments = ['', 'about', 'news-exchange', 'program-exchange', 'technical-services', 'cooperation', 'news', 'events', 'achievements', 'publications', 'contact', 'sitemap'];

        foreach (LocaleRegistry::SUPPORTED as $locale) {
            foreach ($segments as $segment) {
                $path = $segment === '' ? "/{$locale}" : "/{$locale}/{$segment}";
                $urls[] = url($path);
            }
            foreach ($this->portalQueries->articles($locale) as $article) {
                $urls[] = url("/{$locale}/news/{$article['slug']}");
            }
            $customPages = Page::query()->where('is_published', true)->where('is_home', false)->with('translations')->get();
            foreach ($customPages as $p) {
                $pSlug = $p->translation($locale)?->slug;
                if ($pSlug) {
                    $urls[] = url("/{$locale}/p/{$pSlug}");
                }
            }
        }

        $xml = view('seo.sitemap', ['urls' => array_values(array_unique($urls))])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robotsTxt(): HttpResponse
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
