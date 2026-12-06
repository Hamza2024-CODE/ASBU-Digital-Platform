<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Settings\Models\TranslationEntry;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class TranslationsController extends Controller
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function index(): Response
    {
        return Inertia::render('admin/Site/Translations', [
            'entries' => TranslationEntry::query()->orderBy('group')->orderBy('key')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'group' => ['required', 'string', 'max:64'],
            'key' => ['required', 'string', 'max:140'],
            'value_ar' => ['required', 'string'],
            'value_en' => ['required', 'string'],
            'value_fr' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'in_review', 'published'])],
        ]);

        $entry = TranslationEntry::query()->updateOrCreate(
            ['group' => trim($data['group']), 'key' => trim($data['key'])],
            [
                'value_ar' => $data['value_ar'],
                'value_en' => $data['value_en'],
                'value_fr' => $data['value_fr'],
                'status' => $data['status'],
                'updated_by' => $request->user()?->id,
            ],
        );

        $this->audit->log('translation.saved', $request->user(), $entry, null, ['key' => "{$entry->group}.{$entry->key}", 'status' => $entry->status], $request);

        return back()->with('success', 'Translation entry saved.');
    }

    public function update(Request $request, TranslationEntry $entry): RedirectResponse
    {
        $data = $request->validate([
            'value_ar' => ['required', 'string'],
            'value_en' => ['required', 'string'],
            'value_fr' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'in_review', 'published'])],
        ]);

        $entry->update([
            ...$data,
            'updated_by' => $request->user()?->id,
        ]);

        $this->audit->log('translation.updated', $request->user(), $entry, null, ['status' => $entry->status], $request);

        return back()->with('success', 'Translation updated.');
    }

    public function destroy(Request $request, TranslationEntry $entry): RedirectResponse
    {
        $key = "{$entry->group}.{$entry->key}";
        $entry->delete();

        $this->audit->log('translation.deleted', $request->user(), null, ['key' => $key], null, $request);

        return back()->with('success', 'Translation removed.');
    }
}
