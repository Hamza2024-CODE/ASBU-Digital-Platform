<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Editorial\Actions\TransitionArticleStatusAction;
use App\Domain\Editorial\Models\ArticleRevision;
use App\Domain\Editorial\Models\EditorialComment;
use App\Domain\Editorial\Services\HtmlSanitizerService;
use App\Domain\Media\Models\Media;
use App\Domain\News\Models\Article;
use App\Domain\News\Models\Category;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class ArticleController extends Controller
{
    public function __construct(
        private readonly HtmlSanitizerService $sanitizer,
        private readonly TransitionArticleStatusAction $transitionAction,
        private readonly AuditLogger $audit,
    ) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Article::class);

        $status = $request->string('status')->toString();
        $query = Article::query()
            ->with(['translations', 'category.translations', 'author:id,name'])
            ->orderByDesc('updated_at');

        if ($status !== '' && $status !== 'all') {
            $query->where('status', $status);
        }

        $articles = $query->paginate(15)->through(fn (Article $article) => [
            'id' => $article->id,
            'status' => $article->status,
            'contentScope' => $article->content_scope,
            'publicClearanceConfirmed' => $article->public_clearance_confirmed,
            'isFeatured' => $article->is_featured,
            'authorName' => $article->author?->name,
            'categoryName' => $article->category?->translation('ar')?->name ?? '—',
            'publishedAt' => $article->published_at?->toDateTimeString(),
            'translations' => [
                'ar' => ['title' => $article->translations->firstWhere('locale', 'ar')?->title, 'status' => $article->translations->firstWhere('locale', 'ar')?->translation_status ?? 'missing'],
                'en' => ['title' => $article->translations->firstWhere('locale', 'en')?->title, 'status' => $article->translations->firstWhere('locale', 'en')?->translation_status ?? 'missing'],
                'fr' => ['title' => $article->translations->firstWhere('locale', 'fr')?->title, 'status' => $article->translations->firstWhere('locale', 'fr')?->translation_status ?? 'missing'],
            ],
        ]);

        return Inertia::render('admin/Articles/Index', [
            'articles' => $articles,
            'activeStatus' => $status === '' ? 'all' : $status,
            'statuses' => Article::ALL_STATUSES,
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Article::class);

        return Inertia::render('admin/Articles/Editor', [
            'article' => null,
            'categories' => $this->categoryOptions(),
            'clearedMedia' => $this->clearedMediaOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Article::class);

        $validated = $this->validateArticle($request);

        $article = DB::transaction(function () use ($request, $validated): Article {
            $article = Article::query()->create([
                'uuid' => (string) Str::uuid(),
                'category_id' => $validated['category_id'] ?? null,
                'author_id' => $request->user()->id,
                'featured_media_id' => $validated['featured_media_id'] ?? null,
                'status' => Article::STATUS_DRAFT,
                'content_scope' => $validated['content_scope'],
                'is_featured' => (bool) ($validated['is_featured'] ?? false),
                'is_breaking' => (bool) ($validated['is_breaking'] ?? false),
                'public_clearance_confirmed' => (bool) ($validated['public_clearance_confirmed'] ?? false),
                'reading_time_minutes' => (int) ($validated['reading_time_minutes'] ?? 3),
            ]);

            $this->syncTranslationsAndRevisions($article, $validated['translations'], $request->user()->id);
            $this->audit->log('article.created', $request->user(), $article, null, ['status' => Article::STATUS_DRAFT], $request);

            return $article;
        });

        return redirect()->route('admin.articles.edit', $article)->with('success', 'Article draft saved.');
    }

    public function edit(Article $article): Response
    {
        Gate::authorize('update', $article);

        $article->load(['translations', 'workflows.actor:id,name', 'revisions.creator:id,name', 'comments.user:id,name']);

        $translations = [];
        foreach (['ar', 'en', 'fr'] as $locale) {
            $tr = $article->translations->firstWhere('locale', $locale);
            $translations[$locale] = [
                'title' => $tr?->title ?? '',
                'slug' => $tr?->slug ?? '',
                'excerpt' => $tr?->excerpt ?? '',
                'content_html' => $tr?->content_html ?? '',
                'translation_status' => $tr?->translation_status ?? 'draft',
            ];
        }

        return Inertia::render('admin/Articles/Editor', [
            'article' => [
                'id' => $article->id,
                'status' => $article->status,
                'category_id' => $article->category_id,
                'featured_media_id' => $article->featured_media_id,
                'content_scope' => $article->content_scope,
                'is_featured' => $article->is_featured,
                'is_breaking' => $article->is_breaking,
                'public_clearance_confirmed' => $article->public_clearance_confirmed,
                'reading_time_minutes' => $article->reading_time_minutes,
                'scheduled_at' => $article->scheduled_at?->format('Y-m-d\TH:i'),
                'translations' => $translations,
                'workflows' => $article->workflows->map(fn ($w) => [
                    'id' => $w->id,
                    'from' => $w->from_status,
                    'to' => $w->to_status,
                    'actor' => $w->actor?->name,
                    'note' => $w->note,
                    'at' => $w->created_at?->toDateTimeString(),
                ]),
                'revisionsCount' => $article->revisions->count(),
                'comments' => $article->comments->map(fn ($c) => [
                    'id' => $c->id,
                    'author' => $c->user?->name,
                    'comment' => $c->comment,
                    'at' => $c->created_at?->toDateTimeString(),
                ]),
            ],
            'categories' => $this->categoryOptions(),
            'clearedMedia' => $this->clearedMediaOptions(),
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        Gate::authorize('update', $article);

        $validated = $this->validateArticle($request, $article->id);

        DB::transaction(function () use ($request, $article, $validated): void {
            $oldStatus = $article->status;
            $article->update([
                'category_id' => $validated['category_id'] ?? null,
                'featured_media_id' => $validated['featured_media_id'] ?? null,
                'content_scope' => $validated['content_scope'],
                'is_featured' => (bool) ($validated['is_featured'] ?? false),
                'is_breaking' => (bool) ($validated['is_breaking'] ?? false),
                'public_clearance_confirmed' => (bool) ($validated['public_clearance_confirmed'] ?? false),
                'reading_time_minutes' => (int) ($validated['reading_time_minutes'] ?? 3),
            ]);

            $this->syncTranslationsAndRevisions($article, $validated['translations'], $request->user()->id);
            $this->audit->log('article.updated', $request->user(), $article, ['status' => $oldStatus], null, $request);
        });

        return back()->with('success', 'Article translations & metadata updated.');
    }

    public function transition(Request $request, Article $article): RedirectResponse
    {
        $data = $request->validate([
            'to_status' => ['required', Rule::in(Article::ALL_STATUSES)],
            'note' => ['nullable', 'string', 'max:1000'],
            'scheduled_at' => ['nullable', 'date'],
        ]);

        $target = $data['to_status'];
        $ability = match ($target) {
            Article::STATUS_IN_REVIEW => 'submitForReview',
            Article::STATUS_CHANGES_REQUESTED => 'review',
            Article::STATUS_APPROVED => 'approve',
            Article::STATUS_SCHEDULED, Article::STATUS_PUBLISHED => 'publish',
            Article::STATUS_ARCHIVED => 'archive',
            default => 'update',
        };

        if ($ability === 'publish' && $article->status === Article::STATUS_IN_REVIEW) {
            Gate::authorize('approve', $article);
        }
        Gate::authorize($ability, $article);

        try {
            $scheduledAt = isset($data['scheduled_at']) ? Carbon::parse($data['scheduled_at']) : null;
            $this->transitionAction->execute($article, $target, $request->user(), $data['note'] ?? null, $scheduledAt);
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Article transitioned to '{$target}'.");
    }

    public function comment(Request $request, Article $article): RedirectResponse
    {
        Gate::authorize('viewAny', Article::class);

        $data = $request->validate([
            'comment' => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        EditorialComment::query()->create([
            'article_id' => $article->id,
            'user_id' => $request->user()->id,
            'comment' => $data['comment'],
            'created_at' => now(),
        ]);

        return back()->with('success', 'Editorial note added.');
    }

    public function destroy(Request $request, Article $article): RedirectResponse
    {
        Gate::authorize('update', $article);

        $article->delete();
        $this->audit->log('article.deleted', $request->user(), $article, null, ['id' => $article->id], $request);

        return redirect('/admin/articles')->with('success', 'Article moved to archive.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateArticle(Request $request, ?int $ignoreArticleId = null): array
    {
        $rules = [
            'category_id' => ['nullable', 'exists:categories,id'],
            'featured_media_id' => ['nullable', 'exists:media,id'],
            'content_scope' => ['required', Rule::in(['institutional_news', 'service_info', 'activity_coverage', 'cleared_report', 'member_restricted'])],
            'is_featured' => ['boolean'],
            'is_breaking' => ['boolean'],
            'public_clearance_confirmed' => ['boolean'],
            'reading_time_minutes' => ['integer', 'min:1', 'max:60'],
            'translations' => ['required', 'array'],
        ];

        foreach (['ar', 'en', 'fr'] as $locale) {
            $slugRule = Rule::unique('article_translations', 'slug')->where('locale', $locale);
            if ($ignoreArticleId !== null) {
                $slugRule->ignore($ignoreArticleId, 'article_id');
            }

            $rules["translations.{$locale}.title"] = ['nullable', 'string', 'max:255'];
            $rules["translations.{$locale}.slug"] = ['nullable', 'string', 'max:220', $slugRule];
            $rules["translations.{$locale}.excerpt"] = ['nullable', 'string', 'max:1500'];
            $rules["translations.{$locale}.content_html"] = ['nullable', 'string'];
            $rules["translations.{$locale}.translation_status"] = ['nullable', Rule::in(['missing', 'draft', 'ready', 'verified'])];
        }

        $validated = $request->validate($rules);

        $hasTitle = collect(['ar', 'en', 'fr'])->contains(
            fn (string $l): bool => trim((string) ($validated['translations'][$l]['title'] ?? '')) !== '',
        );
        if (! $hasTitle) {
            $request->validate(['translations.ar.title' => ['required', 'string']]);
        }

        return $validated;
    }

    /**
     * @param  array<string, array<string, mixed>>  $translations
     */
    private function syncTranslationsAndRevisions(Article $article, array $translations, int $userId): void
    {
        foreach (['ar', 'en', 'fr'] as $locale) {
            $input = $translations[$locale] ?? [];
            $title = trim((string) ($input['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $slug = trim((string) ($input['slug'] ?? ''));
            if ($slug === '') {
                $slug = Str::slug($title) ?: "article-{$article->id}-{$locale}-".Str::random(4);
            }

            $sanitizedHtml = $this->sanitizer->sanitize($input['content_html'] ?? '');
            $plainText = $this->sanitizer->toPlainText($sanitizedHtml);

            $article->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'title' => $title,
                    'slug' => $slug,
                    'excerpt' => $input['excerpt'] ?? Str::limit($plainText, 240),
                    'content_html' => $sanitizedHtml,
                    'body_plain' => $plainText,
                    'translation_status' => $input['translation_status'] ?? 'draft',
                ],
            );

            $nextVersion = ((int) $article->revisions()->where('locale', $locale)->max('version_number')) + 1;
            ArticleRevision::query()->create([
                'article_id' => $article->id,
                'locale' => $locale,
                'version_number' => $nextVersion,
                'title' => $title,
                'content_html' => $sanitizedHtml,
                'created_by' => $userId,
                'created_at' => now(),
            ]);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function categoryOptions(): array
    {
        return Category::query()->with('translations')->orderBy('sort_order')->get()->map(fn (Category $c) => [
            'id' => $c->id,
            'name' => $c->translation('ar')?->name ?? $c->code,
        ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function clearedMediaOptions(): array
    {
        return Media::query()->publiclyCleared()->with('translations')->orderByDesc('id')->limit(30)->get()->map(fn (Media $m) => [
            'id' => $m->id,
            'title' => $m->translation('ar')?->title ?? $m->original_filename,
            'url' => $m->publicUrl(),
        ])->all();
    }
}
