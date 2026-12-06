<?php

namespace App\Domain\Showcase\Services;

use App\Domain\Cooperation\Models\Partner;
use App\Domain\Editorial\Services\HtmlSanitizerService;
use App\Domain\Events\Models\Event;
use App\Domain\Indicators\Models\Indicator;
use App\Domain\Innovation\Models\InnovationProject;
use App\Domain\Media\Models\Media;
use App\Domain\Media\Models\MediaCollection;
use App\Domain\News\Models\Article;
use App\Domain\Publications\Models\Publication;
use App\Domain\Settings\Models\VisitMetricDaily;
use App\Domain\Shared\Support\LocaleRegistry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

final class PublicPortalQueryService
{
    public function __construct(
        private readonly InstitutionalShowcaseService $fallback,
        private readonly HtmlSanitizerService $sanitizer,
    ) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function articles(string $locale, ?string $categoryCode = null): array
    {
        $l = LocaleRegistry::normalize($locale);

        $query = Article::query()
            ->publiclyVisible()
            ->with(['translations', 'category.translations', 'tags.translations', 'featuredMedia'])
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at');

        if ($categoryCode !== null && $categoryCode !== '' && $categoryCode !== 'all') {
            $query->whereHas('category', fn (Builder $q) => $q->where('code', $categoryCode));
        }

        $rows = $query->get();

        return $rows->map(fn (Article $a) => $this->mapArticle($a, $l))->all();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findArticleBySlug(string $locale, string $slug): ?array
    {
        $l = LocaleRegistry::normalize($locale);

        $article = Article::query()
            ->publiclyVisible()
            ->whereHas('translations', fn (Builder $q) => $q->where('slug', $slug))
            ->with(['translations', 'category.translations', 'tags.translations', 'featuredMedia'])
            ->first();

        if ($article === null) {
            return null;
        }

        $article->increment('views_count');

        return $this->mapArticle($article, $l);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function cooperationNodes(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);
        $rows = Partner::query()
            ->where('is_active', true)
            ->where('is_featured_on_map', true)
            ->with(['translations', 'logoMedia'])
            ->orderBy('sort_order')
            ->get();

        if ($rows->isEmpty()) {
            return $this->fallback->cooperationNodes($l);
        }

        return $rows->map(function (Partner $p) use ($l): array {
            $tr = $p->translation($l);

            return [
                'id' => $p->code,
                'region' => $p->region,
                'x' => $p->map_x,
                'y' => $p->map_y,
                'isHeadquarters' => $p->is_headquarters,
                'name' => $tr?->name ?? $p->code,
                'role' => $tr?->role_label ?? '',
                'details' => $tr?->description ?? '',
                'logo' => $p->logoMedia?->publicUrl(),
                'websiteUrl' => $p->website_url,
            ];
        })->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function indicators(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);
        $rows = Indicator::query()->with(['translations', 'snapshots'])->orderBy('sort_order')->get();

        if ($rows->isEmpty()) {
            return $this->fallback->indicators($l);
        }

        return $rows->map(function (Indicator $ind) use ($l): array {
            $tr = $ind->translation($l);
            $trend = $ind->snapshots->pluck('numeric_value')->map(fn ($v) => (float) $v)->all();

            return [
                'code' => $ind->code,
                'value' => $ind->display_value,
                'unit' => $tr?->unit_label ?? '',
                'isSample' => ! $ind->is_verified,
                'label' => $tr?->label ?? $ind->code,
                'trend' => count($trend) > 0 ? $trend : [1, 2, 3],
            ];
        })->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function innovationProjects(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);
        $rows = InnovationProject::query()->where('is_published', true)->with('translations')->orderBy('sort_order')->get();

        if ($rows->isEmpty()) {
            return $this->fallback->innovationProjects($l);
        }

        return $rows->map(function (InnovationProject $p) use ($l): array {
            $tr = $p->translation($l);

            return [
                'slug' => $p->slug,
                'status' => $tr?->status_badge ?? $p->stage,
                'title' => $tr?->title ?? $p->slug,
                'description' => $tr?->description ?? '',
            ];
        })->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function events(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);
        $rows = Event::query()->where('is_published', true)->with(['translations', 'featuredMedia'])->orderByDesc('starts_at')->get();

        if ($rows->isEmpty()) {
            return $this->fallback->events($l);
        }

        $fallbackImages = [
            '/images/editorial/cooperation-summit.webp',
            '/images/editorial/tech-menos-cloud.webp',
            '/images/editorial/hero-broadcast-hub.webp',
            '/images/official/asbu-center-hq.webp',
        ];

        return $rows->values()->map(function (Event $ev, int $idx) use ($l, $fallbackImages): array {
            $tr = $ev->translation($l);

            return [
                'slug' => $ev->slug,
                'status' => $ev->status,
                'isSample' => $ev->is_sample,
                'date' => $ev->starts_at?->format('Y-m-d') ?? '',
                'location' => $tr?->location ?? '',
                'type' => $tr?->event_type ?? '',
                'title' => $tr?->title ?? $ev->slug,
                'image' => $ev->featuredMedia?->publicUrl() ?? $fallbackImages[$idx % count($fallbackImages)],
            ];
        })->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function gallery(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);
        $collection = MediaCollection::query()
            ->where('slug', 'institutional-identity-gallery')
            ->where('is_public', true)
            ->first();

        $collectionItems = $collection?->items()
            ->publiclyCleared()
            ->where('media_type', 'image')
            ->with('translations')
            ->get() ?? collect();

        $extraUploaded = Media::query()
            ->publiclyCleared()
            ->where('media_type', 'image')
            ->where('storage_path', 'not like', 'images/brand/%')
            ->where('storage_path', 'not like', 'images/partners/%')
            ->whereNotIn('storage_path', ['images/official/center-director.webp', 'images/official/asbu-union-hq.webp'])
            ->when($collectionItems->isNotEmpty(), fn (Builder $q) => $q->whereNotIn('id', $collectionItems->pluck('id')))
            ->with('translations')
            ->orderByDesc('id')
            ->limit(18)
            ->get();

        $rows = $collectionItems->concat($extraUploaded)->take(18);

        if ($rows->isEmpty()) {
            return $this->fallback->gallery($l);
        }

        return $rows->map(function (Media $m) use ($l): array {
            $tr = $m->translation($l);

            return [
                'id' => $m->id,
                'category' => $m->media_type,
                'rightsStatus' => $m->rights_status,
                'src' => $m->publicUrl() ?? '/images/brand/asbu-emblem.png',
                'title' => $tr?->title ?? $m->original_filename,
                'caption' => $tr?->caption ?? '',
            ];
        })->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function publications(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);
        $rows = Publication::query()
            ->publiclyCleared()
            ->with(['translations', 'fileMedia', 'coverMedia'])
            ->orderByRaw('case when file_media_id is null then 1 else 0 end')
            ->orderByDesc('published_year')
            ->orderBy('id')
            ->get();

        if ($rows->isEmpty()) {
            return $this->fallback->publications($l);
        }

        $fallbackCovers = [
            '/images/official/asbu-center-hq.webp',
            '/images/editorial/tech-menos-cloud.webp',
            '/images/editorial/cooperation-summit.webp',
            '/images/editorial/program-studio.webp',
            '/images/editorial/hero-broadcast-hub.webp',
        ];

        return $rows->values()->map(function (Publication $p, int $idx) use ($l, $fallbackCovers): array {
            $tr = $p->translation($l);

            return [
                'id' => $p->id,
                'type' => $p->publication_type,
                'year' => (string) $p->published_year,
                'isSample' => $p->is_sample,
                'rightsCleared' => $p->public_clearance_confirmed,
                'title' => $tr?->title ?? $p->uuid,
                'summary' => $tr?->summary ?? '',
                'downloadUrl' => $p->fileMedia?->publicUrl(),
                'image' => $p->coverMedia?->publicUrl() ?? $fallbackCovers[$idx % count($fallbackCovers)],
            ];
        })->all();
    }

    /**
     * @return array{articles: array<int, array<string, mixed>>, publications: array<int, array<string, mixed>>, events: array<int, array<string, mixed>>}
     */
    public function search(string $locale, string $term): array
    {
        $l = LocaleRegistry::normalize($locale);
        $q = trim($term);

        if ($q === '') {
            return [
                'articles' => $this->articles($l),
                'publications' => $this->publications($l),
                'events' => $this->events($l),
            ];
        }

        $isMysql = DB::getDriverName() === 'mysql';
        $like = '%'.$q.'%';

        $articles = Article::query()
            ->publiclyVisible()
            ->whereHas('translations', function (Builder $builder) use ($isMysql, $q, $like): void {
                if ($isMysql && mb_strlen($q) >= 3) {
                    $builder->whereRaw('MATCH(title, excerpt, body_plain) AGAINST(? IN NATURAL LANGUAGE MODE)', [$q])
                        ->orWhere('title', 'like', $like);
                } else {
                    $builder->where('title', 'like', $like)
                        ->orWhere('excerpt', 'like', $like)
                        ->orWhere('body_plain', 'like', $like);
                }
            })
            ->with(['translations', 'category.translations', 'tags.translations', 'featuredMedia'])
            ->get()
            ->map(fn (Article $a) => $this->mapArticle($a, $l))
            ->all();

        $publications = Publication::query()
            ->publiclyCleared()
            ->whereHas('translations', function (Builder $builder) use ($like): void {
                $builder->where('title', 'like', $like)->orWhere('summary', 'like', $like);
            })
            ->with('translations')
            ->get()
            ->map(function (Publication $p) use ($l): array {
                $tr = $p->translation($l);

                return [
                    'id' => $p->id,
                    'type' => $p->publication_type,
                    'year' => (string) $p->published_year,
                    'isSample' => $p->is_sample,
                    'rightsCleared' => $p->public_clearance_confirmed,
                    'title' => $tr?->title ?? $p->uuid,
                    'summary' => $tr?->summary ?? '',
                ];
            })
            ->all();

        $events = Event::query()
            ->where('is_published', true)
            ->whereHas('translations', function (Builder $builder) use ($like): void {
                $builder->where('title', 'like', $like)->orWhere('location', 'like', $like);
            })
            ->with('translations')
            ->get()
            ->map(function (Event $ev) use ($l): array {
                $tr = $ev->translation($l);

                return [
                    'slug' => $ev->slug,
                    'status' => $ev->status,
                    'isSample' => $ev->is_sample,
                    'date' => $ev->starts_at?->format('Y-m-d') ?? '',
                    'location' => $tr?->location ?? '',
                    'type' => $tr?->event_type ?? '',
                    'title' => $tr?->title ?? $ev->slug,
                ];
            })
            ->all();

        return [
            'articles' => $articles,
            'publications' => $publications,
            'events' => $events,
        ];
    }

    public function recordVisit(string $locale, string $pathGroup): void
    {
        $today = now()->toDateString();
        $row = VisitMetricDaily::query()->firstOrCreate(
            ['metric_date' => $today, 'locale' => $locale, 'path_group' => $pathGroup],
            ['views_count' => 0],
        );
        $row->increment('views_count');
    }

    /**
     * @return array<string, mixed>
     */
    private function mapArticle(Article $article, string $locale): array
    {
        $tr = $article->translation($locale);
        $catTr = $article->category?->translation($locale);
        $imageUrl = $article->featuredMedia?->publicUrl() ?? '/images/brand/asbu-emblem.png';

        $cleanHtml = $this->sanitizer->sanitize($tr?->content_html ?? '');
        $plainParagraphs = array_values(array_filter(array_map(
            'trim',
            explode("\n", strip_tags(str_replace(['</p>', '<br>', '<br/>'], "\n", $cleanHtml))),
        )));

        return [
            'id' => $article->id,
            'slug' => $tr?->slug ?? "article-{$article->id}",
            'categoryKey' => $article->category?->code ?? 'center-news',
            'category' => $catTr?->name ?? 'ASBU',
            'publishedAt' => ($article->published_at ?? $article->created_at)?->format('Y-m-d') ?? '',
            'readingMinutes' => $article->reading_time_minutes,
            'isFeatured' => $article->is_featured,
            'isSample' => false,
            'rightsCleared' => $article->public_clearance_confirmed,
            'title' => $tr?->title ?? 'ASBU News',
            'excerpt' => $tr?->excerpt ?? '',
            'body' => count($plainParagraphs) > 0 ? $plainParagraphs : [$tr?->excerpt ?? ''],
            'contentHtml' => $cleanHtml,
            'image' => $imageUrl,
            'tags' => $article->tags->map(fn ($t) => $t->translation($locale)?->name ?? $t->code)->all(),
        ];
    }
}
