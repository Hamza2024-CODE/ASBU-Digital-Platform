<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Models\AuditLog;
use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Cooperation\Models\Partner;
use App\Domain\Events\Models\Event;
use App\Domain\Indicators\Models\Indicator;
use App\Domain\Indicators\Models\IndicatorSnapshot;
use App\Domain\Media\Models\Media;
use App\Domain\Media\Services\SecureMediaUploadService;
use App\Domain\Publications\Models\Publication;
use App\Domain\Settings\Models\AdminNotification;
use App\Domain\Settings\Models\ContactInquiry;
use App\Domain\Users\Models\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CmsModulesController extends Controller
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly SecureMediaUploadService $uploader,
    ) {}

    public function indicators(): Response
    {
        $items = Indicator::query()->with(['translations', 'snapshots'])->orderBy('sort_order')->get()->map(fn (Indicator $ind) => [
            'id' => $ind->id,
            'code' => $ind->code,
            'category' => $ind->category,
            'displayValue' => $ind->display_value,
            'isVerified' => $ind->is_verified,
            'isFeaturedHome' => $ind->is_featured_home,
            'labelAr' => $ind->translations->firstWhere('locale', 'ar')?->label ?? '',
            'labelEn' => $ind->translations->firstWhere('locale', 'en')?->label ?? '',
            'labelFr' => $ind->translations->firstWhere('locale', 'fr')?->label ?? '',
            'unitAr' => $ind->translations->firstWhere('locale', 'ar')?->unit_label ?? '',
            'unitEn' => $ind->translations->firstWhere('locale', 'en')?->unit_label ?? '',
            'unitFr' => $ind->translations->firstWhere('locale', 'fr')?->unit_label ?? '',
            'trendSeries' => $ind->snapshots->pluck('numeric_value')->map(fn ($v) => (float) $v)->implode(','),
        ]);

        return Inertia::render('admin/Modules/Indicators', ['indicators' => $items]);
    }

    public function storeIndicator(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'display_value' => ['required', 'string', 'max:60'],
            'category' => ['nullable', 'string', 'max:40'],
            'is_verified' => ['required', 'boolean'],
            'is_featured_home' => ['boolean'],
            'label_ar' => ['required', 'string', 'max:220'],
            'label_en' => ['required', 'string', 'max:220'],
            'label_fr' => ['required', 'string', 'max:220'],
            'unit_ar' => ['nullable', 'string', 'max:80'],
            'unit_en' => ['nullable', 'string', 'max:80'],
            'unit_fr' => ['nullable', 'string', 'max:80'],
            'trend_series' => ['nullable', 'string', 'max:180'],
        ]);

        $indicator = Indicator::query()->create([
            'code' => Str::slug($data['label_en']).'-'.Str::lower(Str::random(4)),
            'category' => $data['category'] ?? 'institutional',
            'display_value' => $data['display_value'],
            'is_verified' => $data['is_verified'],
            'is_featured_home' => $data['is_featured_home'] ?? true,
            'sort_order' => ((int) Indicator::query()->max('sort_order')) + 1,
        ]);

        $this->syncIndicatorTranslations($indicator, $data);
        $this->syncIndicatorSnapshots($indicator, $data['trend_series'] ?? '', $request->user()?->id);

        $this->audit->log('indicator.created', $request->user(), $indicator, null, ['code' => $indicator->code], $request);

        return back()->with('success', 'Statistical indicator created.');
    }

    public function updateIndicator(Request $request, Indicator $indicator): RedirectResponse
    {
        $data = $request->validate([
            'display_value' => ['required', 'string', 'max:60'],
            'is_verified' => ['required', 'boolean'],
            'is_featured_home' => ['nullable', 'boolean'],
            'label_ar' => ['required', 'string', 'max:220'],
            'label_en' => ['required', 'string', 'max:220'],
            'label_fr' => ['required', 'string', 'max:220'],
            'unit_ar' => ['nullable', 'string', 'max:80'],
            'unit_en' => ['nullable', 'string', 'max:80'],
            'unit_fr' => ['nullable', 'string', 'max:80'],
            'trend_series' => ['nullable', 'string', 'max:180'],
        ]);

        $old = ['display_value' => $indicator->display_value, 'is_verified' => $indicator->is_verified];
        $indicator->update([
            'display_value' => $data['display_value'],
            'is_verified' => $data['is_verified'],
            'is_featured_home' => $data['is_featured_home'] ?? $indicator->is_featured_home,
        ]);

        $this->syncIndicatorTranslations($indicator, $data);
        if (array_key_exists('trend_series', $data) && trim((string) $data['trend_series']) !== '') {
            $this->syncIndicatorSnapshots($indicator, (string) $data['trend_series'], $request->user()?->id);
        }

        $this->audit->log('indicator.updated', $request->user(), $indicator, $old, [
            'display_value' => $data['display_value'],
            'is_verified' => $data['is_verified'],
        ], $request);

        return back()->with('success', 'Indicator updated.');
    }

    public function destroyIndicator(Request $request, Indicator $indicator): RedirectResponse
    {
        $code = $indicator->code;
        $indicator->delete();
        $this->audit->log('indicator.deleted', $request->user(), null, ['code' => $code], null, $request);

        return back()->with('success', 'Indicator removed.');
    }

    public function partners(): Response
    {
        $partners = Partner::query()->with(['translations', 'logoMedia'])->orderBy('sort_order')->get()->map(fn (Partner $p) => [
            'id' => $p->id,
            'code' => $p->code,
            'region' => $p->region,
            'partnerType' => $p->partner_type,
            'websiteUrl' => $p->website_url ?? '',
            'logoMediaId' => $p->logo_media_id,
            'logoUrl' => $p->logoMedia?->publicUrl(),
            'mapX' => $p->map_x,
            'mapY' => $p->map_y,
            'isActive' => $p->is_active,
            'nameAr' => $p->translations->firstWhere('locale', 'ar')?->name ?? '',
            'nameEn' => $p->translations->firstWhere('locale', 'en')?->name ?? '',
            'nameFr' => $p->translations->firstWhere('locale', 'fr')?->name ?? '',
            'roleAr' => $p->translations->firstWhere('locale', 'ar')?->role_label ?? '',
            'roleEn' => $p->translations->firstWhere('locale', 'en')?->role_label ?? '',
            'roleFr' => $p->translations->firstWhere('locale', 'fr')?->role_label ?? '',
        ]);

        $clearedLogos = Media::query()->publiclyCleared()->where('media_type', 'image')->with('translations')->orderByDesc('id')->limit(60)->get()->map(fn (Media $m) => [
            'id' => $m->id,
            'title' => $m->translation('ar')?->title ?? $m->original_filename,
            'url' => $m->publicUrl(),
        ]);

        return Inertia::render('admin/Modules/Partners', [
            'partners' => $partners,
            'clearedLogos' => $clearedLogos,
        ]);
    }

    public function storePartner(Request $request): RedirectResponse
    {
        $data = $this->validatePartner($request);
        $logoMediaId = $this->resolveUploadedImageMediaId(
            $request,
            isset($data['logo_media_id']) ? (int) $data['logo_media_id'] : null,
            $data['name_ar'],
            $data['name_en'],
            $data['name_fr'],
            'logo_file',
        );

        $partner = Partner::query()->create([
            'code' => Str::slug($data['name_en']).'-'.Str::lower(Str::random(4)),
            'partner_type' => $data['partner_type'],
            'region' => $data['region'],
            'website_url' => $data['website_url'] ?? null,
            'logo_media_id' => $logoMediaId,
            'map_x' => $data['map_x'],
            'map_y' => $data['map_y'],
            'is_featured_on_map' => true,
            'is_active' => true,
            'sort_order' => ((int) Partner::query()->max('sort_order')) + 1,
        ]);

        foreach (['ar', 'en', 'fr'] as $l) {
            $partner->translations()->create([
                'locale' => $l,
                'name' => $data["name_{$l}"],
                'role_label' => $data["role_{$l}"],
            ]);
        }

        $this->audit->log('partner.created', $request->user(), $partner, null, ['code' => $partner->code], $request);

        return back()->with('success', 'تمت إضافة الشريك وربط شعاره بخريطة التعاون بنجاح.');
    }

    public function updatePartner(Request $request, Partner $partner): RedirectResponse
    {
        $data = $this->validatePartner($request);
        $logoMediaId = $this->resolveUploadedImageMediaId(
            $request,
            isset($data['logo_media_id']) ? (int) $data['logo_media_id'] : null,
            $data['name_ar'],
            $data['name_en'],
            $data['name_fr'],
            'logo_file',
        );

        $partner->update([
            'partner_type' => $data['partner_type'],
            'region' => $data['region'],
            'website_url' => $data['website_url'] ?? null,
            'logo_media_id' => $logoMediaId,
            'map_x' => $data['map_x'],
            'map_y' => $data['map_y'],
            'is_active' => $data['is_active'] ?? $partner->is_active,
        ]);

        foreach (['ar', 'en', 'fr'] as $l) {
            $partner->translations()->updateOrCreate(
                ['locale' => $l],
                [
                    'name' => $data["name_{$l}"],
                    'role_label' => $data["role_{$l}"],
                ],
            );
        }

        $this->audit->log('partner.updated', $request->user(), $partner, null, ['code' => $partner->code], $request);

        return back()->with('success', 'تم تحديث بيانات الشريك والشعار بنجاح.');
    }

    public function destroyPartner(Request $request, Partner $partner): RedirectResponse
    {
        $code = $partner->code;
        $partner->delete();
        $this->audit->log('partner.deleted', $request->user(), null, ['code' => $code], null, $request);

        return back()->with('success', 'Partner deleted.');
    }

    public function eventsAndPublications(): Response
    {
        $clearedDocs = Media::query()->publiclyCleared()->where('media_type', 'document')->with('translations')->orderByDesc('id')->limit(30)->get()->map(fn (Media $m) => [
            'id' => $m->id,
            'title' => $m->translation('ar')?->title ?? $m->original_filename,
        ]);

        $clearedImages = Media::query()->publiclyCleared()->where('media_type', 'image')->with('translations')->orderByDesc('id')->limit(60)->get()->map(fn (Media $m) => [
            'id' => $m->id,
            'title' => $m->translation('ar')?->title ?? $m->original_filename,
            'url' => $m->publicUrl(),
        ]);

        return Inertia::render('admin/Modules/EventsPublications', [
            'events' => Event::query()->with(['translations', 'featuredMedia'])->orderByDesc('starts_at')->get()->map(fn (Event $e) => [
                'id' => $e->id,
                'date' => $e->starts_at?->format('Y-m-d'),
                'status' => $e->status,
                'featuredMediaId' => $e->featured_media_id,
                'imageUrl' => $e->featuredMedia?->publicUrl(),
                'title' => $e->translation('ar')?->title ?? $e->slug,
                'titleAr' => $e->translations->firstWhere('locale', 'ar')?->title ?? '',
                'titleEn' => $e->translations->firstWhere('locale', 'en')?->title ?? '',
                'titleFr' => $e->translations->firstWhere('locale', 'fr')?->title ?? '',
                'location' => $e->translation('ar')?->location ?? '',
                'eventType' => $e->translation('ar')?->event_type ?? 'Coordination Meeting',
            ]),
            'publications' => Publication::query()->with(['translations', 'fileMedia', 'coverMedia'])->orderByDesc('id')->get()->map(fn (Publication $p) => [
                'id' => $p->id,
                'year' => $p->published_year,
                'type' => $p->publication_type,
                'rightsStatus' => $p->rights_status,
                'isPublished' => $p->is_published,
                'fileMediaId' => $p->file_media_id,
                'coverMediaId' => $p->cover_media_id,
                'coverUrl' => $p->coverUrl(),
                'downloadUrl' => $p->downloadUrl(),
                'title' => $p->translation('ar')?->title ?? $p->uuid,
                'titleAr' => $p->translations->firstWhere('locale', 'ar')?->title ?? '',
                'titleEn' => $p->translations->firstWhere('locale', 'en')?->title ?? '',
                'titleFr' => $p->translations->firstWhere('locale', 'fr')?->title ?? '',
                'summaryAr' => $p->translations->firstWhere('locale', 'ar')?->summary ?? '',
                'summaryEn' => $p->translations->firstWhere('locale', 'en')?->summary ?? '',
                'summaryFr' => $p->translations->firstWhere('locale', 'fr')?->summary ?? '',
            ]),
            'clearedDocs' => $clearedDocs,
            'clearedImages' => $clearedImages,
            'inquiries' => ContactInquiry::query()->orderByDesc('id')->limit(30)->get(),
        ]);
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        $data = $this->validateEvent($request);

        try {
            $featuredMediaId = $this->resolveUploadedImageMediaId(
                $request,
                isset($data['featured_media_id']) ? (int) $data['featured_media_id'] : null,
                $data['title_ar'],
                $data['title_en'],
                $data['title_fr'],
            );
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['image_file' => $e->getMessage()]);
        }

        $event = Event::query()->create([
            'slug' => Str::slug($data['title_en']).'-'.Str::lower(Str::random(4)),
            'starts_at' => $data['starts_at'],
            'status' => $data['status'],
            'is_sample' => false,
            'is_published' => true,
            'featured_media_id' => $featuredMediaId,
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

    public function updateEvent(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validateEvent($request);

        try {
            $featuredMediaId = $this->resolveUploadedImageMediaId(
                $request,
                array_key_exists('featured_media_id', $data) ? ($data['featured_media_id'] ? (int) $data['featured_media_id'] : null) : $event->featured_media_id,
                $data['title_ar'],
                $data['title_en'],
                $data['title_fr'],
            );
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['image_file' => $e->getMessage()]);
        }

        $event->update([
            'starts_at' => $data['starts_at'],
            'status' => $data['status'],
            'featured_media_id' => $featuredMediaId,
        ]);

        foreach (['ar', 'en', 'fr'] as $l) {
            $event->translations()->updateOrCreate(
                ['locale' => $l],
                [
                    'title' => $data["title_{$l}"],
                    'event_type' => $data['event_type'],
                    'location' => $data['location'],
                ],
            );
        }

        $this->audit->log('event.updated', $request->user(), $event, null, ['slug' => $event->slug], $request);

        return back()->with('success', 'Event updated.');
    }

    public function destroyEvent(Request $request, Event $event): RedirectResponse
    {
        $slug = $event->slug;
        $event->delete();
        $this->audit->log('event.deleted', $request->user(), null, ['slug' => $slug], null, $request);

        return back()->with('success', 'Event deleted.');
    }

    public function storePublication(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'publication_type' => ['required', 'string', 'max:32'],
            'published_year' => ['required', 'integer', 'min:1980', 'max:2100'],
            'file_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'cover_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'image_file' => ['nullable', 'image', 'max:10240'],
            'title_ar' => ['required', 'string', 'max:240'],
            'title_en' => ['required', 'string', 'max:240'],
            'title_fr' => ['required', 'string', 'max:240'],
            'summary_ar' => ['nullable', 'string'],
            'summary_en' => ['nullable', 'string'],
            'summary_fr' => ['nullable', 'string'],
        ]);

        try {
            $coverMediaId = $this->resolveUploadedImageMediaId(
                $request,
                isset($data['cover_media_id']) ? (int) $data['cover_media_id'] : null,
                $data['title_ar'],
                $data['title_en'],
                $data['title_fr'],
            );
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['image_file' => $e->getMessage()]);
        }

        $pub = Publication::query()->create([
            'uuid' => (string) Str::uuid(),
            'publication_type' => $data['publication_type'],
            'published_year' => $data['published_year'],
            'rights_status' => Media::RIGHTS_CLEARED_PUBLIC,
            'public_clearance_confirmed' => true,
            'is_sample' => false,
            'is_published' => true,
            'file_media_id' => $data['file_media_id'] ?? null,
            'cover_media_id' => $coverMediaId,
        ]);

        foreach (['ar', 'en', 'fr'] as $l) {
            $pub->translations()->create([
                'locale' => $l,
                'title' => $data["title_{$l}"],
                'summary' => $data["summary_{$l}"] ?? '',
            ]);
        }

        $this->audit->log('publication.created', $request->user(), $pub, null, ['year' => $pub->published_year], $request);

        return back()->with('success', 'Report / Publication created.');
    }

    public function updatePublication(Request $request, Publication $publication): RedirectResponse
    {
        $data = $request->validate([
            'publication_type' => ['required', 'string', 'max:32'],
            'published_year' => ['required', 'integer', 'min:1980', 'max:2100'],
            'file_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'cover_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'image_file' => ['nullable', 'image', 'max:10240'],
            'is_published' => ['boolean'],
            'title_ar' => ['required', 'string', 'max:240'],
            'title_en' => ['required', 'string', 'max:240'],
            'title_fr' => ['required', 'string', 'max:240'],
            'summary_ar' => ['nullable', 'string'],
            'summary_en' => ['nullable', 'string'],
            'summary_fr' => ['nullable', 'string'],
        ]);

        try {
            $coverMediaId = $this->resolveUploadedImageMediaId(
                $request,
                array_key_exists('cover_media_id', $data) ? ($data['cover_media_id'] ? (int) $data['cover_media_id'] : null) : $publication->cover_media_id,
                $data['title_ar'],
                $data['title_en'],
                $data['title_fr'],
            );
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['image_file' => $e->getMessage()]);
        }

        $publication->update([
            'publication_type' => $data['publication_type'],
            'published_year' => $data['published_year'],
            'file_media_id' => $data['file_media_id'] ?? null,
            'cover_media_id' => $coverMediaId,
            'is_published' => $data['is_published'] ?? $publication->is_published,
        ]);

        foreach (['ar', 'en', 'fr'] as $l) {
            $publication->translations()->updateOrCreate(
                ['locale' => $l],
                [
                    'title' => $data["title_{$l}"],
                    'summary' => $data["summary_{$l}"] ?? '',
                ],
            );
        }

        $this->audit->log('publication.updated', $request->user(), $publication, null, ['year' => $publication->published_year], $request);

        return back()->with('success', 'Publication updated.');
    }

    public function destroyPublication(Request $request, Publication $publication): RedirectResponse
    {
        $uuid = $publication->uuid;
        $publication->delete();
        $this->audit->log('publication.deleted', $request->user(), null, ['uuid' => $uuid], null, $request);

        return back()->with('success', 'Publication deleted.');
    }

    public function updateInquiryStatus(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'in_progress', 'resolved'])],
        ]);

        $inquiry->update(['status' => $data['status']]);
        $this->audit->log('inquiry.updated', $request->user(), $inquiry, null, ['status' => $data['status']], $request);

        return back()->with('success', 'Inquiry status updated.');
    }

    public function destroyInquiry(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $subject = $inquiry->subject;
        $inquiry->delete();
        $this->audit->log('inquiry.deleted', $request->user(), null, ['subject' => $subject], null, $request);

        return back()->with('success', 'Inquiry removed.');
    }

    public function replyInquiry(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'reply_message' => ['required', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['in_progress', 'resolved'])],
        ]);

        $emailedAt = null;
        try {
            Mail::raw($data['reply_message'], function ($message) use ($inquiry): void {
                $message->to($inquiry->email)->subject('[ASBU Center] Re: '.$inquiry->subject);
            });
            $emailedAt = now();
        } catch (\Throwable $e) {
            Log::warning('Inquiry reply fallback log: '.$e->getMessage());
        }

        $inquiry->update(['status' => $data['status']]);

        AdminNotification::query()->create([
            'sender_id' => $request->user()?->id,
            'recipient_scope' => 'external_email',
            'recipient_target' => $inquiry->email,
            'channel' => 'both',
            'severity' => 'success',
            'subject' => 'رد على استفسار: '.$inquiry->subject,
            'body' => $data['reply_message'],
            'read_by_ids' => $request->user() ? [$request->user()->id] : [],
            'emailed_at' => $emailedAt,
        ]);

        $this->audit->log('inquiry.replied', $request->user(), $inquiry, null, [
            'email' => $inquiry->email,
            'status' => $data['status'],
        ], $request);

        return back()->with('success', 'تم إرسال الرد البريدي وتوثيق الإشعار بنجاح.');
    }

    public function users(): Response
    {
        return Inertia::render('admin/Modules/Users', [
            'users' => User::query()->with('roles')->orderBy('id')->get()->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'jobTitleAr' => $u->job_title_ar ?? '',
                'jobTitleEn' => $u->job_title_en ?? '',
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

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return back()->with('error', 'You cannot delete your own active session account.');
        }

        $email = $user->email;
        $user->delete();
        $this->audit->log('user.deleted', $request->user(), null, ['email' => $email], null, $request);

        return back()->with('success', 'Staff account archived.');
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

    /**
     * @param  array<string, mixed>  $data
     */
    private function syncIndicatorTranslations(Indicator $indicator, array $data): void
    {
        foreach (['ar', 'en', 'fr'] as $locale) {
            $customUnit = trim((string) ($data["unit_{$locale}"] ?? ''));
            $indicator->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'label' => $data["label_{$locale}"],
                    'unit_label' => $customUnit !== ''
                        ? $customUnit
                        : ($data['is_verified'] ? null : match ($locale) {
                            'ar' => 'مؤشر تجريبي',
                            'fr' => 'Indicateur modèle',
                            default => 'Sample KPI',
                        }),
                ],
            );
        }
    }

    private function syncIndicatorSnapshots(Indicator $indicator, string $csv, ?int $userId): void
    {
        $parts = array_values(array_filter(array_map('trim', explode(',', $csv)), fn (string $v) => is_numeric($v)));
        if ($parts === []) {
            return;
        }

        $indicator->snapshots()->delete();
        foreach ($parts as $idx => $val) {
            IndicatorSnapshot::query()->create([
                'indicator_id' => $indicator->id,
                'period_label' => 'P'.($idx + 1),
                'numeric_value' => (float) $val,
                'verified_by' => $userId,
                'recorded_at' => now(),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePartner(Request $request): array
    {
        return $request->validate([
            'region' => ['required', Rule::in(['arab', 'international'])],
            'partner_type' => ['required', Rule::in(['arab_member', 'international_union', 'technical_partner'])],
            'website_url' => ['nullable', 'url', 'max:255'],
            'logo_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'logo_file' => ['nullable', 'image', 'max:10240'],
            'is_active' => ['nullable', 'boolean'],
            'name_ar' => ['required', 'string', 'max:200'],
            'name_en' => ['required', 'string', 'max:200'],
            'name_fr' => ['required', 'string', 'max:200'],
            'role_ar' => ['required', 'string', 'max:200'],
            'role_en' => ['required', 'string', 'max:200'],
            'role_fr' => ['required', 'string', 'max:200'],
            'map_x' => ['required', 'numeric', 'min:5', 'max:95'],
            'map_y' => ['required', 'numeric', 'min:5', 'max:68'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'starts_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['upcoming', 'past'])],
            'featured_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'image_file' => ['nullable', 'image', 'max:10240'],
            'title_ar' => ['required', 'string', 'max:220'],
            'title_en' => ['required', 'string', 'max:220'],
            'title_fr' => ['required', 'string', 'max:220'],
            'location' => ['required', 'string', 'max:180'],
            'event_type' => ['required', 'string', 'max:80'],
        ]);
    }

    private function resolveUploadedImageMediaId(
        Request $request,
        ?int $fallbackId,
        string $titleAr,
        string $titleEn,
        string $titleFr,
        string $fileField = 'image_file',
    ): ?int {
        if (! $request->hasFile($fileField)) {
            return $fallbackId;
        }

        $uploaded = $this->uploader->upload($request->file($fileField), $request->user(), [
            'rights_status' => Media::RIGHTS_CLEARED_PUBLIC,
            'rights_holder' => 'ASBU Exchange Center',
            'title_ar' => $titleAr,
            'title_en' => $titleEn,
            'title_fr' => $titleFr,
        ]);

        return $uploaded->id;
    }
}
