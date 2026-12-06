<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Settings\Models\SiteBackup;
use App\Domain\Settings\Services\BackupService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function __construct(
        private readonly BackupService $backups,
        private readonly AuditLogger $audit,
    ) {}

    public function index(): Response
    {
        return Inertia::render('admin/System/Backups', [
            'backups' => SiteBackup::query()->with('creator:id,name')->orderByDesc('created_at')->get()->map(fn (SiteBackup $b) => [
                'id' => $b->id,
                'filename' => $b->filename,
                'sizeBytes' => $b->size_bytes,
                'tablesCount' => $b->tables_count,
                'summary' => $b->summary_json ?? [],
                'creatorName' => $b->creator?->name ?? 'System',
                'createdAt' => $b->created_at?->toDateTimeString(),
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $backup = $this->backups->createSnapshot($request->user());

        return back()->with('success', "Backup created: {$backup->filename}");
    }

    public function download(SiteBackup $backup): StreamedResponse
    {
        $path = "backups/{$backup->filename}";
        abort_unless(Storage::disk($backup->disk)->exists($path), 404);

        return Storage::disk($backup->disk)->download($path, $backup->filename, [
            'Content-Type' => 'application/json',
        ]);
    }

    public function restore(Request $request, SiteBackup $backup): RedirectResponse
    {
        $rows = $this->backups->restoreSnapshot($backup, $request->user());

        return back()->with('success', "Restored {$rows} records from {$backup->filename}.");
    }

    public function destroy(Request $request, SiteBackup $backup): RedirectResponse
    {
        Storage::disk($backup->disk)->delete("backups/{$backup->filename}");
        $name = $backup->filename;
        $backup->delete();

        $this->audit->log('system.backup_deleted', $request->user(), null, ['filename' => $name], null, $request);

        return back()->with('success', 'Backup archive deleted.');
    }
}
