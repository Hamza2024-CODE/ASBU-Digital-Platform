<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Editorial\Services\HtmlSanitizerService;
use App\Domain\Media\Models\Media;
use App\Domain\Pages\Models\Page;
use App\Domain\Pages\Models\PageRevision;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PageBuilderController extends Controller
{
    public function __construct(
        private readonly HtmlSanitizerService $sanitizer,
        private readonly AuditLogger $audit,
    ) {}

    public function index(Request $request): Response
    {
        $showTrashed = $request->boolean('trashed');

        $query = Page::query()->with(['translations', 'heroMedia.translations'])->withCount('revisions');
        if ($showTrashed) {
            $query->onlyTrashed();
        } else {
            $query->orderBy('sort_order')->orderBy('id');
        }

        $pages = $query->get()->map(fn (Page $p) => [
            'id' => $p->id,
            'code' => $p->code,
            'sectionKey' => $p->section_key,
            'status' => $p->status,
            'templateKey' => $p->template_key,
            'isPublished' => $p->is_published,
            'isHome' => $p->is_home,
            'sortOrder' => $p->sort_order,
            'revisionsCount' => $p->revisions_count,
            'deletedAt' => $p->deleted_at?->toDateTimeString(),
            'heroUrl' => $p->heroMedia?->publicUrl(),
            'translations' => [
                'ar' => ['title' => $p->translation('ar')?->title ?? $p->code, 'slug' => $p->translation('ar')?->slug ?? $p->code, 'sectionsCount' => count($p->translation('ar')?->sections_json ?? [])],
                'en' => ['title' => $p->translation('en')?->title ?? $p->code, 'slug' => $p->translation('en')?->slug ?? $p->code, 'sectionsCount' => count($p->translation('en')?->sections_json ?? [])],
                'fr' => ['title' => $p->translation('fr')?->title ?? $p->code, 'slug' => $p->translation('fr')?->slug ?? $p->code, 'sectionsCount' => count($p->translation('fr')?->sections_json ?? [])],
            ],
        ])->values()->all();

        return Inertia::render('admin/Site/Pages', [
            'pages' => $pages,
            'showingTrashed' => $showTrashed,
            'trashedCount' => Page::onlyTrashed()->count(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/Site/PageEditor', [
            'page' => null,
            'clearedImages' => $this->clearedImageOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePage($request);

        $page = DB::transaction(function () use ($data, $request): Page {
            $maxOrder = (int) Page::query()->max('sort_order');
            $code = Str::slug($data['code'] ?: $data['translations']['en']['title'] ?: 'page').'-'.Str::lower(Str::random(4));

            $page = Page::query()->create([
                'code' => $code,
                'section_key' => $data['section_key'] ?? 'custom',
                'status' => $data['status'],
                'template_key' => $data['template_key'],
                'is_published' => $data['status'] === Page::STATUS_PUBLISHED,
                'is_home' => false,
                'hero_media_id' => $data['hero_media_id'] ?? null,
                'sort_order' => $maxOrder + 1,
                'published_at' => $data['status'] === Page::STATUS_PUBLISHED ? now() : null,
            ]);

            $this->syncTranslationsAndRevisions($page, $data['translations'], $data['sections'], $data['status'], $request->user()?->id, 'Initial page creation');

            return $page;
        });

        $this->audit->log('page.created', $request->user(), $page, null, ['code' => $page->code], $request);

        return redirect("/admin/pages/{$page->id}/edit")->with('success', 'Page created successfully.');
    }

    public function edit(Page $page): Response
    {
        $page->load(['translations', 'revisions.editor:id,name']);

        $translations = [];
        $sections = [];
        foreach (['ar', 'en', 'fr'] as $loc) {
            $tr = $page->translation($loc);
            $translations[$loc] = [
                'title' => $tr?->title ?? '',
                'slug' => $tr?->slug ?? '',
                'summary' => $tr?->summary ?? '',
                'content_html' => $tr?->content_html ?? '',
            ];
            if ($sections === [] && is_array($tr?->sections_json) && $tr->sections_json !== []) {
                $sections = $tr->sections_json;
            }
        }

        return Inertia::render('admin/Site/PageEditor', [
            'page' => [
                'id' => $page->id,
                'code' => $page->code,
                'section_key' => $page->section_key,
                'status' => $page->status,
                'template_key' => $page->template_key,
                'is_published' => $page->is_published,
                'is_home' => $page->is_home,
                'hero_media_id' => $page->hero_media_id,
                'translations' => $translations,
                'sections' => $sections,
                'revisions' => $page->revisions->take(20)->map(fn (PageRevision $rev) => [
                    'id' => $rev->id,
                    'locale' => $rev->locale,
                    'version' => $rev->version_number,
                    'title' => $rev->title,
                    'status' => $rev->status,
                    'note' => $rev->note,
                    'editor' => $rev->editor?->name ?? 'System',
                    'createdAt' => $rev->created_at?->toDateTimeString(),
                ])->values()->all(),
            ],
            'clearedImages' => $this->clearedImageOptions(),
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $this->validatePage($request, $page->id);

        DB::transaction(function () use ($page, $data, $request): void {
            $page->update([
                'section_key' => $data['section_key'] ?? $page->section_key,
                'template_key' => $data['template_key'],
                'hero_media_id' => $data['hero_media_id'] ?? null,
                'status' => $data['status'],
                'is_published' => $data['status'] === Page::STATUS_PUBLISHED,
                'published_at' => $data['status'] === Page::STATUS_PUBLISHED ? ($page->published_at ?? now()) : $page->published_at,
            ]);

            $this->syncTranslationsAndRevisions($page, $data['translations'], $data['sections'], $data['status'], $request->user()?->id, 'Visual builder update');
        });

        $this->audit->log('page.updated', $request->user(), $page, null, ['code' => $page->code, 'status' => $data['status']], $request);

        return back()->with('success', 'Page content & visual blocks updated.');
    }

    public function transition(Request $request, Page $page): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([Page::STATUS_DRAFT, Page::STATUS_IN_REVIEW, Page::STATUS_APPROVED, Page::STATUS_PUBLISHED, Page::STATUS_ARCHIVED])],
        ]);

        $oldStatus = $page->status;
        $isPublished = $data['status'] === Page::STATUS_PUBLISHED;

        $page->update([
            'status' => $data['status'],
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : $page->published_at,
        ]);

        $this->audit->log('page.transitioned', $request->user(), $page, ['status' => $oldStatus], ['status' => $data['status']], $request);

        return back()->with('success', "Page status changed to {$data['status']}.");
    }

    public function duplicate(Request $request, Page $page): RedirectResponse
    {
        $page->load('translations');

        $copy = DB::transaction(function () use ($page, $request): Page {
            $suffix = Str::lower(Str::random(4));
            $clone = Page::query()->create([
                'code' => "{$page->code}-copy-{$suffix}",
                'section_key' => 'custom',
                'status' => Page::STATUS_DRAFT,
                'template_key' => $page->template_key,
                'is_published' => false,
                'is_home' => false,
                'hero_media_id' => $page->hero_media_id,
                'sort_order' => ((int) Page::query()->max('sort_order')) + 1,
            ]);

            foreach ($page->translations as $tr) {
                $clone->translations()->create([
                    'locale' => $tr->locale,
                    'title' => "{$tr->title} (Copy)",
                    'slug' => "{$tr->slug}-copy-{$suffix}",
                    'summary' => $tr->summary,
                    'content_html' => $tr->content_html,
                    'sections_json' => $tr->sections_json,
                ]);
            }

            return $clone;
        });

        $this->audit->log('page.duplicated', $request->user(), $copy, ['source' => $page->code], ['code' => $copy->code], $request);

        return redirect("/admin/pages/{$copy->id}/edit")->with('success', 'Page duplicated as draft.');
    }

    public function restoreRevision(Request $request, Page $page, PageRevision $revision): RedirectResponse
    {
        abort_unless($revision->page_id === $page->id, 404);

        $page->translations()->updateOrCreate(
            ['locale' => $revision->locale],
            [
                'title' => $revision->title,
                'slug' => $revision->slug,
                'summary' => $revision->summary,
                'content_html' => $revision->content_html,
                'sections_json' => $revision->sections_json,
            ],
        );

        $nextVersion = ((int) $page->revisions()->where('locale', $revision->locale)->max('version_number')) + 1;
        PageRevision::query()->create([
            'page_id' => $page->id,
            'editor_id' => $request->user()?->id,
            'locale' => $revision->locale,
            'version_number' => $nextVersion,
            'title' => $revision->title,
            'slug' => $revision->slug,
            'summary' => $revision->summary,
            'content_html' => $revision->content_html,
            'sections_json' => $revision->sections_json,
            'status' => $page->status,
            'note' => "Restored from v{$revision->version_number}",
            'created_at' => now(),
        ]);

        $this->audit->log('page.revision_restored', $request->user(), $page, null, ['restored_version' => $revision->version_number, 'locale' => $revision->locale], $request);

        return back()->with('success', "Restored revision v{$revision->version_number} ({$revision->locale}).");
    }

    public function destroy(Request $request, Page $page): RedirectResponse
    {
        abort_if($page->is_home, 422, 'The home page cannot be deleted.');
        $page->delete();
        $this->audit->log('page.trashed', $request->user(), $page, null, ['code' => $page->code], $request);

        return back()->with('success', 'Page moved to trash.');
    }

    public function restore(Request $request, int $id): RedirectResponse
    {
        $page = Page::onlyTrashed()->findOrFail($id);
        $page->restore();
        $this->audit->log('page.restored', $request->user(), $page, null, ['code' => $page->code], $request);

        return back()->with('success', 'Page restored from trash.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePage(Request $request, ?int $ignorePageId = null): array
    {
        return $request->validate([
            'code' => ['nullable', 'string', 'max:80'],
            'section_key' => ['nullable', 'string', 'max:64'],
            'status' => ['required', Rule::in([Page::STATUS_DRAFT, Page::STATUS_IN_REVIEW, Page::STATUS_APPROVED, Page::STATUS_PUBLISHED, Page::STATUS_ARCHIVED])],
            'template_key' => ['required', 'string', 'max:64'],
            'hero_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'translations' => ['required', 'array'],
            'translations.ar.title' => ['nullable', 'string', 'max:255'],
            'translations.ar.slug' => ['nullable', 'string', 'max:180'],
            'translations.ar.summary' => ['nullable', 'string'],
            'translations.ar.content_html' => ['nullable', 'string'],
            'translations.en.title' => ['nullable', 'string', 'max:255'],
            'translations.en.slug' => ['nullable', 'string', 'max:180'],
            'translations.en.summary' => ['nullable', 'string'],
            'translations.en.content_html' => ['nullable', 'string'],
            'translations.fr.title' => ['nullable', 'string', 'max:255'],
            'translations.fr.slug' => ['nullable', 'string', 'max:180'],
            'translations.fr.summary' => ['nullable', 'string'],
            'translations.fr.content_html' => ['nullable', 'string'],
            'sections' => ['nullable', 'array'],
        ]);
    }

    /**
     * @param  array<string, array<string, mixed>>  $translations
     * @param  array<int, array<string, mixed>>|null  $sections
     */
    private function syncTranslationsAndRevisions(
        Page $page,
        array $translations,
        ?array $sections,
        string $status,
        ?int $userId,
        string $note,
    ): void {
        $fallbackTitle = $translations['ar']['title'] ?: ($translations['en']['title'] ?: $page->code);
        $cleanSections = array_values($sections ?? []);

        foreach (['ar', 'en', 'fr'] as $locale) {
            $input = $translations[$locale] ?? [];
            $title = trim((string) ($input['title'] ?? '')) ?: $fallbackTitle;
            $baseSlug = Str::slug((string) ($input['slug'] ?? '')) ?: Str::slug($title) ?: "{$page->code}-{$locale}";
            $slug = $this->uniquePageSlug($baseSlug, $locale, $page->id);
            $sanitizedHtml = $this->sanitizer->sanitize((string) ($input['content_html'] ?? ''));

            $page->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'title' => $title,
                    'slug' => $slug,
                    'summary' => $input['summary'] ?? null,
                    'content_html' => $sanitizedHtml,
                    'sections_json' => $cleanSections,
                ],
            );

            $nextVersion = ((int) $page->revisions()->where('locale', $locale)->max('version_number')) + 1;
            PageRevision::query()->create([
                'page_id' => $page->id,
                'editor_id' => $userId,
                'locale' => $locale,
                'version_number' => $nextVersion,
                'title' => $title,
                'slug' => $slug,
                'summary' => $input['summary'] ?? null,
                'content_html' => $sanitizedHtml,
                'sections_json' => $cleanSections,
                'status' => $status,
                'note' => $note,
                'created_at' => now(),
            ]);
        }
    }

    private function uniquePageSlug(string $candidate, string $locale, int $pageId): string
    {
        $slug = $candidate;
        $counter = 1;
        while (
            DB::table('page_translations')
                ->where('locale', $locale)
                ->where('slug', $slug)
                ->where('page_id', '!=', $pageId)
                ->exists()
        ) {
            $slug = "{$candidate}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function clearedImageOptions(): array
    {
        return Media::query()->publiclyCleared()->where('media_type', 'image')->with('translations')->orderByDesc('id')->limit(30)->get()->map(fn (Media $m) => [
            'id' => $m->id,
            'title' => $m->translation('ar')?->title ?? $m->original_filename,
            'url' => $m->publicUrl(),
        ])->all();
    }
}
