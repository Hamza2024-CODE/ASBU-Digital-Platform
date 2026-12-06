<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Media\Models\Media;
use App\Domain\Media\Services\SecureMediaUploadService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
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

    public function index(): Response
    {
        Gate::authorize('viewAny', Media::class);

        $items = Media::query()
            ->with(['translations', 'uploader:id,name'])
            ->orderByDesc('id')
            ->paginate(24)
            ->through(fn (Media $m) => [
                'id' => $m->id,
                'uuid' => $m->uuid,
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
            ]);

        return Inertia::render('admin/Media/Index', [
            'mediaItems' => $items,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('upload', Media::class);

        $data = $request->validate([
            'file' => ['required', 'file', 'max:102400'],
            'rights_status' => ['required', Rule::in([Media::RIGHTS_CLEARED_PUBLIC, Media::RIGHTS_INTERNAL_ONLY, Media::RIGHTS_MEMBER_RESTRICTED])],
            'rights_holder' => ['nullable', 'string', 'max:180'],
            'title_ar' => ['nullable', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'title_fr' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->uploader->upload($request->file('file'), $request->user(), $data);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        return back()->with('success', 'Media validated, sanitized, and stored securely.');
    }

    public function updateClearance(Request $request, Media $media): RedirectResponse
    {
        Gate::authorize('clearRights', $media);

        $data = $request->validate([
            'rights_status' => ['required', Rule::in([Media::RIGHTS_CLEARED_PUBLIC, Media::RIGHTS_INTERNAL_ONLY, Media::RIGHTS_MEMBER_RESTRICTED])],
            'rights_holder' => ['nullable', 'string', 'max:180'],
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

        $media->delete();
        $this->audit->log('media.deleted', $request->user(), $media, null, null, $request);

        return back()->with('success', 'Media moved to archive.');
    }
}
