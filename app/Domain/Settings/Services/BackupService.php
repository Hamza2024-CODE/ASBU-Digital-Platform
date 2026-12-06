<?php

namespace App\Domain\Settings\Services;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Settings\Models\SiteBackup;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

final class BackupService
{
    /** @var array<int, string> */
    private const BACKUP_TABLES = [
        'settings',
        'theme_presets',
        'translation_entries',
        'pages',
        'page_translations',
        'page_revisions',
        'menus',
        'menu_items',
        'menu_item_translations',
        'media_folders',
        'media',
        'media_translations',
        'categories',
        'category_translations',
        'articles',
        'article_translations',
        'partners',
        'partner_translations',
        'indicators',
        'indicator_translations',
        'events',
        'event_translations',
        'publications',
        'publication_translations',
    ];

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function createSnapshot(?User $actor = null): SiteBackup
    {
        $tablesData = [];
        $summary = [];

        foreach (self::BACKUP_TABLES as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            $rows = DB::table($table)->get()->map(fn ($row) => (array) $row)->all();
            $tablesData[$table] = $rows;
            $summary[$table] = count($rows);
        }

        $payload = [
            'version' => '1.0',
            'app' => config('app.name'),
            'created_at' => now()->toIso8601String(),
            'tables' => $tablesData,
        ];

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}';
        $filename = 'asbu-cms-backup-'.now()->format('Ymd-His').'.json';
        $relativePath = "backups/{$filename}";

        Storage::disk('local')->put($relativePath, $json);

        $backup = SiteBackup::query()->create([
            'filename' => $filename,
            'disk' => 'local',
            'size_bytes' => strlen($json),
            'tables_count' => count($tablesData),
            'summary_json' => $summary,
            'created_by' => $actor?->id,
            'created_at' => now(),
        ]);

        $this->audit->log('system.backup_created', $actor, $backup, null, ['filename' => $filename, 'tables' => count($tablesData)]);

        return $backup;
    }

    public function restoreSnapshot(SiteBackup $backup, ?User $actor = null): int
    {
        $path = "backups/{$backup->filename}";
        if (! Storage::disk($backup->disk)->exists($path)) {
            return 0;
        }

        $raw = Storage::disk($backup->disk)->get($path);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        $tables = is_array($decoded['tables'] ?? null) ? $decoded['tables'] : [];

        $restoredRows = 0;

        DB::transaction(function () use ($tables, &$restoredRows): void {
            Schema::disableForeignKeyConstraints();

            try {
                foreach (self::BACKUP_TABLES as $table) {
                    if (! isset($tables[$table]) || ! Schema::hasTable($table) || ! is_array($tables[$table])) {
                        continue;
                    }
                    DB::table($table)->delete();
                    $chunks = array_chunk($tables[$table], 200);
                    foreach ($chunks as $chunk) {
                        if ($chunk !== []) {
                            DB::table($table)->insert($chunk);
                            $restoredRows += count($chunk);
                        }
                    }
                }
            } finally {
                Schema::enableForeignKeyConstraints();
            }
        });

        Cache::forget(ThemeService::CACHE_KEY_ACTIVE);
        Cache::forget(GlobalSettingsService::CACHE_KEY_PUBLIC);
        $this->audit->log('system.backup_restored', $actor, $backup, null, ['filename' => $backup->filename, 'rows' => $restoredRows]);

        return $restoredRows;
    }
}
