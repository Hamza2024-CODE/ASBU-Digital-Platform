<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Cooperation\Models\Partner;
use App\Domain\Events\Models\Event;
use App\Domain\Media\Models\Media;
use App\Domain\Media\Models\MediaFolder;
use App\Domain\Media\Services\SecureMediaUploadService;
use App\Domain\News\Models\Article;
use App\Domain\Pages\Models\Page;
use App\Domain\Publications\Models\Publication;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function __construct(
        private readonly SecureMediaUploadService $uploader,
        private readonly AuditLogger $audit,
    ) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Media::class);

        $folderId = $request->integer('folder_id');
        $type = $request->string('type')->trim()->toString();
        $rights = $request->string('rights')->trim()->toString();
        $q = $request->string('q')->trim()->toString();

        $query = Media::query()->with(['translations', 'uploader:id,name', 'folder:id,name,color']);

        if ($folderId > 0) {
            $query->where('folder_id', $folderId);
        }
        if ($type !== '' && $type !== 'all') {
            $query->where('media_type', $type);
        }
        if ($rights !== '' && $rights !== 'all') {
            $query->where('rights_status', $rights);
        }
        if ($q !== '') {
            $query->where(function ($sub) use ($q): void {
                $sub->where('original_filename', 'like', "%{$q}%")
                    ->orWhereHas('translations', fn ($tq) => $tq->where('title', 'like', "%{$q}%"));
            });
        }

        $items = $query
            ->orderByDesc('id')
            ->paginate(24)
            ->through(function (Media $m): array {
                $refs = $this->usageReferences($m);

                return [
                    'id' => $m->id,
                    'uuid' => $m->uuid,
                    'folderId' => $m->folder_id,
                    'folderName' => $m->folder?->name,
                    'mediaType' => $m->media_type,
                    'rightsStatus' => $m->rights_status,
                    'publicClearanceConfirmed' => $m->public_clearance_confirmed,
                    'rightsHolder' => $m->rights_holder,
                    'filename' => $m->original_filename,
                    'mimeType' => $m->mime_type,
                    'sizeBytes' => $m->size_bytes,
                    'width' => $m->width,
                    'height' => $m->height,
                    'url' => $m->publicUrl(),
                    'title' => $m->translation('ar')?->title ?? $m->original_filename,
                    'uploader' => $m->uploader?->name,
                    'usageCount' => count($refs),
                    'usageRefs' => $refs,
                    'createdAt' => $m->created_at?->toDateString(),
                ];
            });

        $folders = MediaFolder::query()->withCount('media')->orderBy('name')->get();

        return Inertia::render('admin/Media/Index', [
            'mediaItems' => $items,
            'folders' => $folders,
            'filters' => [
                'folder_id' => $folderId ?: null,
                'type' => $type ?: 'all',
                'rights' => $rights ?: 'all',
                'q' => $q,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('upload', Media::class);

        $data = $request->validate([
            'file' => ['nullable', 'file', 'max:102400'],
            'files' => ['nullable', 'array', 'max:10'],
            'files.*' => ['file', 'max:102400'],
            'folder_id' => ['nullable', 'integer', 'exists:media_folders,id'],
            'rights_status' => ['required', Rule::in([Media::RIGHTS_CLEARED_PUBLIC, Media::RIGHTS_INTERNAL_ONLY, Media::RIGHTS_MEMBER_RESTRICTED])],
            'rights_holder' => ['nullable', 'string', 'max:180'],
            'title_ar' => ['nullable', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'title_fr' => ['nullable', 'string', 'max:255'],
        ]);

        $uploadedFiles = [];
        if ($request->hasFile('files')) {
            $uploadedFiles = $request->file('files');
        } elseif ($request->hasFile('file')) {
            $uploadedFiles = [$request->file('file')];
        }

        if ($uploadedFiles === []) {
            return back()->withErrors(['file' => 'Please select at least one valid file to upload.']);
        }

        try {
            foreach ($uploadedFiles as $uploadedFile) {
                $media = $this->uploader->upload($uploadedFile, $request->user(), $data);
                if (! empty($data['folder_id'])) {
                    $media->update(['folder_id' => $data['folder_id']]);
                }
            }
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        return back()->with('success', count($uploadedFiles).' media asset(s) validated, sanitized, and stored securely.');
    }

    public function replaceFile(Request $request, Media $media): RedirectResponse
    {
        Gate::authorize('upload', Media::class);

        $request->validate([
            'file' => ['required', 'file', 'max:102400'],
        ]);

        try {
            $fresh = $this->uploader->upload($request->file('file'), $request->user(), [
                'rights_status' => $media->rights_status,
                'rights_holder' => $media->rights_holder,
                'title_ar' => $media->translation('ar')?->title,
                'title_en' => $media->translation('en')?->title,
                'title_fr' => $media->translation('fr')?->title,
            ]);

            if ($media->disk !== 'direct_public' && Storage::disk($media->disk)->exists($media->storage_path)) {
                Storage::disk($media->disk)->delete($media->storage_path);
            }

            $oldPath = $media->storage_path;
            $media->update([
                'disk' => $fresh->disk,
                'visibility' => $fresh->visibility,
                'media_type' => $fresh->media_type,
                'original_filename' => $fresh->original_filename,
                'storage_path' => $fresh->storage_path,
                'mime_type' => $fresh->mime_type,
                'extension' => $fresh->extension,
                'size_bytes' => $fresh->size_bytes,
                'width' => $fresh->width,
                'height' => $fresh->height,
                'sha256_hash' => $fresh->sha256_hash,
                'variants' => $fresh->variants,
            ]);

            // Remove helper duplicate row while keeping the newly stored physical bytes pointed at by original $media record.
            $fresh->forceDelete();

            $this->audit->log('media.replaced', $request->user(), $media, ['storage_path' => $oldPath], ['storage_path' => $media->storage_path], $request);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        return back()->with('success', 'Asset file replaced seamlessly while preserving all portal links.');
    }

    public function storeFolder(Request $request): RedirectResponse
    {
        Gate::authorize('upload', Media::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'color' => ['nullable', 'string', 'max:32'],
        ]);

        $folder = MediaFolder::query()->create([
            'name' => trim($data['name']),
            'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(4)),
            'color' => $data['color'] ?: '#1B365D',
            'created_by' => $request->user()?->id,
        ]);

        $this->audit->log('media.folder_created', $request->user(), $folder, null, ['name' => $folder->name], $request);

        return back()->with('success', 'Media folder created.');
    }

    public function updateClearance(Request $request, Media $media): RedirectResponse
    {
        Gate::authorize('clearRights', $media);

        $data = $request->validate([
            'rights_status' => ['required', Rule::in([Media::RIGHTS_CLEARED_PUBLIC, Media::RIGHTS_INTERNAL_ONLY, Media::RIGHTS_MEMBER_RESTRICTED])],
            'rights_holder' => ['nullable', 'string', 'max:180'],
            'folder_id' => ['nullable', 'integer', 'exists:media_folders,id'],
        ]);

        $isCleared = $data['rights_status'] === Media::RIGHTS_CLEARED_PUBLIC;
        $targetDisk = $media->disk === 'direct_public' ? 'direct_public' : ($isCleared ? 'public_media' : 'private_media');

        if ($media->disk !== 'direct_public' && $media->disk !== $targetDisk) {
            $contents = Storage::disk($media->disk)->get($media->storage_path);
            if ($contents !== null) {
                Storage::disk($targetDisk)->put($media->storage_path, $contents);
                Storage::disk($media->disk)->delete($media->storage_path);
            }
        }

        $old = ['rights_status' => $media->rights_status, 'disk' => $media->disk];

        $media->update([
            'disk' => $targetDisk,
            'visibility' => $isCleared ? 'public' : 'private',
            'rights_status' => $data['rights_status'],
            'rights_holder' => $data['rights_holder'] ?? $media->rights_holder,
            'folder_id' => array_key_exists('folder_id', $data) ? $data['folder_id'] : $media->folder_id,
            'public_clearance_confirmed' => $isCleared,
            'cleared_by' => $isCleared ? $request->user()->id : null,
            'cleared_at' => $isCleared ? now() : null,
        ]);

        $this->audit->log('media.clearance_updated', $request->user(), $media, $old, [
            'rights_status' => $data['rights_status'],
            'disk' => $targetDisk,
        ], $request);

        return back()->with('success', 'Media rights status updated.');
    }

    public function downloadPrivate(Media $media): StreamedResponse
    {
        Gate::authorize('viewPrivate', $media);

        if (! Storage::disk($media->disk)->exists($media->storage_path)) {
            abort(404);
        }

        return Storage::disk($media->disk)->download($media->storage_path, $media->original_filename);
    }

    public function destroy(Request $request, Media $media): RedirectResponse
    {
        Gate::authorize('delete', $media);

        $refs = $this->usageReferences($media);
        if ($refs !== []) {
            return back()->with('error', 'Cannot delete asset: currently referenced by '.count($refs).' item(s) ('.implode(', ', $refs).'). Replace or unlink references first.');
        }

        $media->delete();
        $this->audit->log('media.deleted', $request->user(), $media, null, null, $request);

        return back()->with('success', 'Media moved to archive.');
    }

    /**
     * Locate all editorial entities currently referencing this media asset.
     *
     * @return array<int, string>
     */
    private function usageReferences(Media $media): array
    {
        $refs = [];

        $articlesCount = Article::query()->where('featured_media_id', $media->id)->count();
        if ($articlesCount > 0) {
            $refs[] = "Articles ({$articlesCount})";
        }

        $pagesCount = Page::query()->where('hero_media_id', $media->id)->count();
        if ($pagesCount > 0) {
            $refs[] = "Pages ({$pagesCount})";
        }

        $partnersCount = Partner::query()->where('logo_media_id', $media->id)->count();
        if ($partnersCount > 0) {
            $refs[] = "Partners ({$partnersCount})";
        }

        $eventsCount = Event::query()->where('featured_media_id', $media->id)->count();
        if ($eventsCount > 0) {
            $refs[] = "Events ({$eventsCount})";
        }

        $pubsCount = Publication::query()
            ->where('file_media_id', $media->id)
            ->orWhere('cover_media_id', $media->id)
            ->count();
        if ($pubsCount > 0) {
            $refs[] = "Publications ({$pubsCount})";
        }

        return $refs;
    }
}
