<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Models\AuditLog;
use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Cooperation\Models\Partner;
use App\Domain\Events\Models\Event;
use App\Domain\Indicators\Models\Indicator;
use App\Domain\Publications\Models\Publication;
use App\Domain\Settings\Models\ContactInquiry;
use App\Domain\Users\Models\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CmsModulesController extends Controller
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function indicators(): Response
    {
        $items = Indicator::query()->with('translations')->orderBy('sort_order')->get()->map(fn (Indicator $ind) => [
            'id' => $ind->id,
            'code' => $ind->code,
            'displayValue' => $ind->display_value,
            'isVerified' => $ind->is_verified,
            'labelAr' => $ind->translations->firstWhere('locale', 'ar')?->label ?? '',
            'labelEn' => $ind->translations->firstWhere('locale', 'en')?->label ?? '',
            'labelFr' => $ind->translations->firstWhere('locale', 'fr')?->label ?? '',
        ]);

        return Inertia::render('admin/Modules/Indicators', ['indicators' => $items]);
    }

    public function updateIndicator(Request $request, Indicator $indicator): RedirectResponse
    {
        $data = $request->validate([
            'display_value' => ['required', 'string', 'max:60'],
            'is_verified' => ['required', 'boolean'],
            'label_ar' => ['required', 'string', 'max:220'],
            'label_en' => ['required', 'string', 'max:220'],
            'label_fr' => ['required', 'string', 'max:220'],
        ]);

        $old = ['display_value' => $indicator->display_value, 'is_verified' => $indicator->is_verified];
        $indicator->update([
            'display_value' => $data['display_value'],
            'is_verified' => $data['is_verified'],
        ]);

        foreach (['ar', 'en', 'fr'] as $locale) {
            $indicator->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'label' => $data["label_{$locale}"],
                    'unit_label' => $data['is_verified'] ? null : match ($locale) {
                        'ar' => 'مؤشر تجريبي',
                        'fr' => 'Indicateur modèle',
                        default => 'Sample KPI',
                    },
                ],
            );
        }

        $this->audit->log('indicator.updated', $request->user(), $indicator, $old, [
            'display_value' => $data['display_value'],
            'is_verified' => $data['is_verified'],
        ], $request);

        return back()->with('success', 'Indicator updated.');
    }

    public function partners(): Response
    {
        $partners = Partner::query()->with('translations')->orderBy('sort_order')->get()->map(fn (Partner $p) => [
            'id' => $p->id,
            'code' => $p->code,
            'region' => $p->region,
            'partnerType' => $p->partner_type,
            'isActive' => $p->is_active,
            'nameAr' => $p->translations->firstWhere('locale', 'ar')?->name ?? '',
            'nameEn' => $p->translations->firstWhere('locale', 'en')?->name ?? '',
            'roleEn' => $p->translations->firstWhere('locale', 'en')?->role_label ?? '',
        ]);

        return Inertia::render('admin/Modules/Partners', ['partners' => $partners]);
    }

    public function storePartner(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'region' => ['required', Rule::in(['arab', 'international'])],
            'partner_type' => ['required', Rule::in(['arab_member', 'international_union', 'technical_partner'])],
            'name_ar' => ['required', 'string', 'max:200'],
            'name_en' => ['required', 'string', 'max:200'],
            'name_fr' => ['required', 'string', 'max:200'],
            'role_ar' => ['required', 'string', 'max:200'],
            'role_en' => ['required', 'string', 'max:200'],
            'role_fr' => ['required', 'string', 'max:200'],
            'map_x' => ['required', 'numeric', 'min:5', 'max:95'],
            'map_y' => ['required', 'numeric', 'min:5', 'max:68'],
        ]);

        $partner = Partner::query()->create([
            'code' => Str::slug($data['name_en']).'-'.Str::random(4),
            'partner_type' => $data['partner_type'],
            'region' => $data['region'],
            'map_x' => $data['map_x'],
            'map_y' => $data['map_y'],
            'is_featured_on_map' => true,
            'is_active' => true,
        ]);

        foreach (['ar', 'en', 'fr'] as $l) {
            $partner->translations()->create([
                'locale' => $l,
                'name' => $data["name_{$l}"],
                'role_label' => $data["role_{$l}"],
            ]);
        }

        $this->audit->log('partner.created', $request->user(), $partner, null, ['code' => $partner->code], $request);

        return back()->with('success', 'Partner added to Cooperation Map.');
    }

    public function eventsAndPublications(): Response
    {
        return Inertia::render('admin/Modules/EventsPublications', [
            'events' => Event::query()->with('translations')->orderByDesc('starts_at')->get()->map(fn (Event $e) => [
                'id' => $e->id,
                'date' => $e->starts_at?->format('Y-m-d'),
                'status' => $e->status,
                'title' => $e->translation('ar')?->title ?? $e->slug,
                'location' => $e->translation('ar')?->location ?? '',
            ]),
            'publications' => Publication::query()->with('translations')->orderByDesc('id')->get()->map(fn (Publication $p) => [
                'id' => $p->id,
                'year' => $p->published_year,
                'type' => $p->publication_type,
                'rightsStatus' => $p->rights_status,
                'title' => $p->translation('ar')?->title ?? $p->uuid,
            ]),
            'inquiries' => ContactInquiry::query()->orderByDesc('id')->limit(20)->get(),
        ]);
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'starts_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['upcoming', 'past'])],
            'title_ar' => ['required', 'string', 'max:220'],
            'title_en' => ['required', 'string', 'max:220'],
            'title_fr' => ['required', 'string', 'max:220'],
            'location' => ['required', 'string', 'max:180'],
            'event_type' => ['required', 'string', 'max:80'],
        ]);

        $event = Event::query()->create([
            'slug' => Str::slug($data['title_en']).'-'.Str::random(4),
            'starts_at' => $data['starts_at'],
            'status' => $data['status'],
            'is_sample' => false,
            'is_published' => true,
        ]);

        foreach (['ar', 'en', 'fr'] as $l) {
            $event->translations()->create([
                'locale' => $l,
                'title' => $data["title_{$l}"],
                'event_type' => $data['event_type'],
                'location' => $data['location'],
            ]);
        }

        $this->audit->log('event.created', $request->user(), $event, null, ['slug' => $event->slug], $request);

        return back()->with('success', 'Event created.');
    }

    public function users(): Response
    {
        return Inertia::render('admin/Modules/Users', [
            'users' => User::query()->with('roles')->orderBy('id')->get()->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'isActive' => $u->is_active,
                'mfaEnabled' => $u->mfa_enabled,
                'lastLoginAt' => $u->last_login_at?->toDateTimeString(),
                'roles' => $u->roles->pluck('slug')->all(),
            ]),
            'roles' => Role::query()->orderBy('id')->get(['id', 'slug', 'name_ar', 'name_en']),
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12'],
            'role_slug' => ['required', 'exists:roles,slug'],
        ]);

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => Str::lower($data['email']),
            'password' => Hash::make($data['password']),
            'is_active' => true,
            'email_verified_at' => now(),
            'password_changed_at' => now(),
        ]);

        $role = Role::query()->where('slug', $data['role_slug'])->firstOrFail();
        $user->roles()->sync([$role->id]);

        $this->audit->log('user.created', $request->user(), $user, null, ['role' => $role->slug], $request);

        return back()->with('success', 'User account created.');
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role_slug' => ['required', 'exists:roles,slug'],
            'is_active' => ['required', 'boolean'],
        ]);

        $old = ['roles' => $user->roles()->pluck('slug')->all(), 'is_active' => $user->is_active];
        $role = Role::query()->where('slug', $data['role_slug'])->firstOrFail();
        $user->roles()->sync([$role->id]);
        $user->update(['is_active' => $data['is_active']]);

        $this->audit->log('user.updated', $request->user(), $user, $old, [
            'role' => $role->slug,
            'is_active' => $data['is_active'],
        ], $request);

        return back()->with('success', 'User role & status updated.');
    }

    public function auditLogs(): Response
    {
        $logs = AuditLog::query()
            ->with('actor:id,name,email')
            ->orderByDesc('created_at')
            ->paginate(25)
            ->through(fn (AuditLog $log) => [
                'id' => $log->id,
                'action' => $log->action,
                'actorName' => $log->actor?->name ?? 'System / Anonymous',
                'roles' => $log->actor_role_snapshot,
                'subject' => $log->auditable_type ? class_basename($log->auditable_type)." #{$log->auditable_id}" : '—',
                'ip' => $log->ip_address,
                'newValues' => $log->new_values,
                'createdAt' => $log->created_at?->toDateTimeString(),
            ]);

        return Inertia::render('admin/Modules/AuditLogs', ['logs' => $logs]);
    }
}
