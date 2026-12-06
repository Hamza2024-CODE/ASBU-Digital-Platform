<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Settings\Services\GlobalSettingsService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function __construct(
        private readonly GlobalSettingsService $settings,
    ) {}

    public function siteSettings(): Response
    {
        return Inertia::render('admin/Site/Settings', [
            'settingsByGroup' => $this->settings->allByGroup(),
            'mode' => 'site',
        ]);
    }

    public function systemSettings(): Response
    {
        return Inertia::render('admin/Site/Settings', [
            'settingsByGroup' => $this->settings->allByGroup(),
            'mode' => 'system',
        ]);
    }

    public function updateGroup(Request $request, string $group): RedirectResponse
    {
        $defaults = GlobalSettingsService::defaultsByGroup();
        abort_unless(isset($defaults[$group]), 404);

        $values = $request->validate([
            'values' => ['required', 'array'],
        ])['values'];

        $this->settings->updateGroup($group, $values, $request->user());

        return back()->with('success', "Settings group [{$group}] updated.");
    }
}
