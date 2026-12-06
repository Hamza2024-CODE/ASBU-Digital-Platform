<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Media\Models\Media;
use App\Domain\Media\Models\MediaFolder;
use App\Domain\Media\Services\SecureMediaUploadService;
use App\Domain\Settings\Models\ThemePreset;
use App\Domain\Settings\Services\ThemeService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class ThemeController extends Controller
{
    public function __construct(
        private readonly ThemeService $themes,
        private readonly SecureMediaUploadService $uploader,
    ) {}

    public function index(): Response
    {
        $imageAssets = Media::query()
            ->publiclyCleared()
            ->where('media_type', 'image')
            ->with('translations')
            ->orderByDesc('id')
            ->limit(40)
            ->get()
            ->map(fn (Media $m) => [
                'id' => $m->id,
                'url' => $m->publicUrl(),
                'title' => $m->translation('ar')?->title ?? $m->original_filename,
            ])
            ->values()
            ->all();

        return Inertia::render('admin/Site/Theme', [
            'draft' => $this->themes->getDraftConfig(),
            'active' => $this->themes->getActiveConfig(),
            'officialDefault' => ThemeService::officialDefaultConfig(),
            'presets' => ThemePreset::query()->orderByDesc('is_official_asbu')->orderBy('id')->get(),
            'imageAssets' => $imageAssets,
        ]);
    }

    public function saveDraft(Request $request): RedirectResponse
    {
        $data = $this->validateThemeInput($request);
        $this->themes->saveDraft($data, $request->user());

        return back()->with('success', 'Theme draft saved. Preview before publishing.');
    }

    public function publish(Request $request): RedirectResponse
    {
        $data = $request->has('primaryColor') ? $this->validateThemeInput($request) : null;
        $this->themes->publish($request->user(), $data);

        return back()->with('success', 'Visual identity & theme published across the public portal.');
    }

    public function storePreset(Request $request): RedirectResponse
    {
        $meta = $request->validate([
            'name_ar' => ['required', 'string', 'max:120'],
            'name_en' => ['required', 'string', 'max:120'],
            'name_fr' => ['required', 'string', 'max:120'],
        ]);

        $config = $request->has('primaryColor')
            ? $this->validateThemeInput($request)
            : $this->themes->getDraftConfig();

        $this->themes->savePreset($meta, $config, $request->user());

        return back()->with('success', 'Theme preset snapshot saved.');
    }

    public function activatePreset(Request $request, ThemePreset $preset): RedirectResponse
    {
        $this->themes->activatePreset($preset, $request->user());

        return back()->with('success', "Activated preset: {$preset->name_en}");
    }

    public function resetOfficial(Request $request): RedirectResponse
    {
        $this->themes->resetToOfficial($request->user());

        return back()->with('success', 'Restored official ASBU visual identity defaults.');
    }

    public function uploadBrandAsset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'slot' => ['required', Rule::in(['logoAr', 'logoEn', 'emblem', 'favicon', 'pwaIcon', 'heroBgImage', 'footerBgImage'])],
            'file' => ['required', 'image', 'max:10240'],
        ]);

        try {
            $folder = MediaFolder::query()->where('slug', 'brand-assets')->first();
            $media = $this->uploader->upload($request->file('file'), $request->user(), [
                'rights_status' => Media::RIGHTS_CLEARED_PUBLIC,
                'rights_holder' => 'ASBU Exchange Center',
                'title_ar' => 'عنصر هوية بصرية: '.$validated['slot'],
                'title_en' => 'Brand asset: '.$validated['slot'],
                'title_fr' => 'Actif visuel: '.$validated['slot'],
            ]);

            if ($folder !== null) {
                $media->update(['folder_id' => $folder->id]);
            }

            $publicUrl = $media->publicUrl();
            if ($publicUrl !== null) {
                $this->themes->saveDraft([$validated['slot'] => $publicUrl], $request->user());
            }
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        return back()->with('success', 'Brand visual asset uploaded and applied to draft theme.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateThemeInput(Request $request): array
    {
        $hexRule = ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'];

        return $request->validate([
            'primaryColor' => $hexRule,
            'secondaryColor' => $hexRule,
            'goldColor' => $hexRule,
            'accentCyan' => $hexRule,
            'bgLight' => $hexRule,
            'bgDark' => $hexRule,
            'surfaceLight' => $hexRule,
            'surfaceDark' => $hexRule,
            'textLight' => $hexRule,
            'textDark' => $hexRule,
            'fontAr' => ['required', 'string', 'max:80'],
            'fontEn' => ['required', 'string', 'max:80'],
            'fontFr' => ['required', 'string', 'max:80'],
            'logoAr' => ['required', 'string', 'max:400'],
            'logoEn' => ['required', 'string', 'max:400'],
            'emblem' => ['required', 'string', 'max:400'],
            'favicon' => ['required', 'string', 'max:400'],
            'pwaIcon' => ['required', 'string', 'max:400'],
            'heroBgImage' => ['required', 'string', 'max:400'],
            'footerBgImage' => ['required', 'string', 'max:400'],
            'buttonRadius' => ['required', Rule::in(['rounded-lg', 'rounded-xl', 'rounded-2xl', 'rounded-full'])],
            'cardRadius' => ['required', Rule::in(['rounded-xl', 'rounded-2xl', 'rounded-3xl'])],
            'borderStyle' => ['required', Rule::in(['glass', 'solid', 'subtle'])],
            'defaultColorMode' => ['required', Rule::in(['system', 'light', 'dark'])],
            'headerStyle' => ['required', Rule::in(['glass', 'solid'])],
            'footerStyle' => ['required', Rule::in(['wave-photo', 'minimal-dark'])],
        ]);
    }
}
