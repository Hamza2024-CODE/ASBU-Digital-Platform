<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Navigation\Models\Menu;
use App\Domain\Navigation\Models\MenuItem;
use App\Domain\Pages\Models\Page;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class MenuController extends Controller
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function index(): Response
    {
        $menus = Menu::query()
            ->with(['items.translations'])
            ->orderBy('id')
            ->get()
            ->map(fn (Menu $menu) => [
                'id' => $menu->id,
                'location' => $menu->location,
                'name' => $menu->name,
                'items' => $menu->items->map(fn (MenuItem $item) => [
                    'id' => $item->id,
                    'routeKey' => $item->route_key,
                    'urlPath' => $item->url_path,
                    'sortOrder' => $item->sort_order,
                    'isActive' => $item->is_active,
                    'labelAr' => $item->translations->firstWhere('locale', 'ar')?->label ?? '',
                    'labelEn' => $item->translations->firstWhere('locale', 'en')?->label ?? '',
                    'labelFr' => $item->translations->firstWhere('locale', 'fr')?->label ?? '',
                ])->values()->all(),
            ])
            ->values()
            ->all();

        $pages = Page::query()->with('translations')->orderBy('sort_order')->get()->map(fn (Page $p) => [
            'id' => $p->id,
            'code' => $p->code,
            'titleAr' => $p->translation('ar')?->title ?? $p->code,
            'slugAr' => $p->translation('ar')?->slug ?? $p->code,
        ]);

        return Inertia::render('admin/Site/Menus', [
            'menus' => $menus,
            'pages' => $pages,
        ]);
    }

    public function storeItem(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'menu_id' => ['required', 'exists:menus,id'],
            'url_path' => ['nullable', 'string', 'max:255'],
            'label_ar' => ['required', 'string', 'max:120'],
            'label_en' => ['required', 'string', 'max:120'],
            'label_fr' => ['required', 'string', 'max:120'],
            'is_active' => ['boolean'],
        ]);

        $maxOrder = (int) MenuItem::query()->where('menu_id', $data['menu_id'])->max('sort_order');

        $item = MenuItem::query()->create([
            'menu_id' => $data['menu_id'],
            'route_key' => Str::slug($data['label_en']).'-'.Str::lower(Str::random(3)),
            'url_path' => trim((string) ($data['url_path'] ?? ''), '/'),
            'sort_order' => $maxOrder + 1,
            'is_active' => $data['is_active'] ?? true,
        ]);

        foreach (['ar', 'en', 'fr'] as $loc) {
            $item->translations()->create(['locale' => $loc, 'label' => $data["label_{$loc}"]]);
        }

        $this->audit->log('menu.item_created', $request->user(), $item, null, ['url_path' => $item->url_path], $request);

        return back()->with('success', 'Navigation menu item created.');
    }

    public function updateItem(Request $request, MenuItem $item): RedirectResponse
    {
        $data = $request->validate([
            'url_path' => ['nullable', 'string', 'max:255'],
            'label_ar' => ['required', 'string', 'max:120'],
            'label_en' => ['required', 'string', 'max:120'],
            'label_fr' => ['required', 'string', 'max:120'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $path = (string) ($data['url_path'] ?? '');
        $normalizedPath = preg_match('#^https?://#i', $path) ? $path : trim($path, '/');

        $item->update([
            'url_path' => $normalizedPath,
            'is_active' => $data['is_active'],
            'sort_order' => $data['sort_order'],
        ]);

        foreach (['ar', 'en', 'fr'] as $loc) {
            $item->translations()->updateOrCreate(
                ['locale' => $loc],
                ['label' => $data["label_{$loc}"]],
            );
        }

        $this->audit->log('menu.item_updated', $request->user(), $item, null, ['url_path' => $item->url_path], $request);

        return back()->with('success', 'Navigation item updated.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['integer', 'exists:menu_items,id'],
        ]);

        foreach ($data['ordered_ids'] as $idx => $id) {
            MenuItem::query()->whereKey($id)->update(['sort_order' => $idx + 1]);
        }

        $this->audit->log('menu.reordered', $request->user(), null, null, ['count' => count($data['ordered_ids'])], $request);

        return back()->with('success', 'Menu order saved.');
    }

    public function destroyItem(Request $request, MenuItem $item): RedirectResponse
    {
        $label = $item->translation('en')?->label ?? $item->route_key;
        $item->delete();

        $this->audit->log('menu.item_deleted', $request->user(), null, ['label' => $label], null, $request);

        return back()->with('success', 'Menu item deleted.');
    }
}
