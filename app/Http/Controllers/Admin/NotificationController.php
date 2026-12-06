<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Settings\Models\AdminNotification;
use App\Domain\Settings\Models\ContactInquiry;
use App\Domain\Users\Models\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class NotificationController extends Controller
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function index(Request $request): Response
    {
        $user = $request->user();

        $notifications = AdminNotification::query()
            ->with('sender:id,name,email')
            ->orderByDesc('id')
            ->limit(60)
            ->get()
            ->map(fn (AdminNotification $n) => [
                'id' => $n->id,
                'senderName' => $n->sender?->name ?? 'System',
                'recipientScope' => $n->recipient_scope,
                'recipientTarget' => $n->recipient_target,
                'channel' => $n->channel,
                'severity' => $n->severity,
                'subject' => $n->subject,
                'body' => $n->body,
                'isRead' => $n->isReadBy($user),
                'emailedAt' => $n->emailed_at?->toDateTimeString(),
                'createdAt' => $n->created_at?->toDateTimeString(),
            ]);

        $inquiries = ContactInquiry::query()
            ->orderByDesc('id')
            ->limit(30)
            ->get()
            ->map(fn (ContactInquiry $i) => [
                'id' => $i->id,
                'name' => $i->name,
                'email' => $i->email,
                'organization' => $i->organization,
                'subject' => $i->subject,
                'message' => $i->message,
                'status' => $i->status,
                'createdAt' => $i->created_at?->toDateTimeString(),
            ]);

        return Inertia::render('admin/Notifications/Index', [
            'notifications' => $notifications,
            'inquiries' => $inquiries,
            'staffUsers' => User::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'email']),
            'roles' => Role::query()->orderBy('id')->get(['id', 'slug', 'name_ar', 'name_en']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'recipient_scope' => ['required', Rule::in(['all_admins', 'role', 'user', 'external_email'])],
            'recipient_target' => ['nullable', 'string', 'max:190'],
            'channel' => ['required', Rule::in(['internal', 'email', 'both'])],
            'severity' => ['required', Rule::in(['info', 'success', 'warning', 'urgent'])],
            'subject' => ['required', 'string', 'max:220'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        if (in_array($data['recipient_scope'], ['role', 'user', 'external_email'], true) && blank($data['recipient_target'])) {
            return back()->withErrors(['recipient_target' => 'يرجى تحديد المستلم أو البريد المستهدف.']);
        }

        $emailedAt = null;
        if (in_array($data['channel'], ['email', 'both'], true)) {
            $emails = $this->resolveTargetEmails($data['recipient_scope'], $data['recipient_target'] ?? null);
            if ($emails !== []) {
                try {
                    Mail::raw($data['body'], function ($message) use ($emails, $data): void {
                        $message->to($emails)->subject('[ASBU CMS] '.$data['subject']);
                    });
                    $emailedAt = now();
                } catch (\Throwable $e) {
                    Log::warning('Admin notification email fallback log: '.$e->getMessage());
                }
            }
        }

        $notification = AdminNotification::query()->create([
            'sender_id' => $request->user()?->id,
            'recipient_scope' => $data['recipient_scope'],
            'recipient_target' => ! empty($data['recipient_target']) ? $data['recipient_target'] : null,
            'channel' => $data['channel'],
            'severity' => $data['severity'],
            'subject' => $data['subject'],
            'body' => $data['body'],
            'read_by_ids' => $request->user() ? [$request->user()->id] : [],
            'emailed_at' => $emailedAt,
        ]);

        $this->audit->log('notification.sent', $request->user(), $notification, null, [
            'scope' => $notification->recipient_scope,
            'channel' => $notification->channel,
            'severity' => $notification->severity,
        ], $request);

        return back()->with('success', 'تم إرسال الرسالة والإشعار بنجاح وتوثيقه في سجل المراسلات.');
    }

    public function markRead(Request $request, AdminNotification $notification): RedirectResponse
    {
        $userId = $request->user()?->id;
        if ($userId !== null) {
            $ids = is_array($notification->read_by_ids) ? $notification->read_by_ids : [];
            if (! in_array($userId, $ids, true)) {
                $ids[] = $userId;
                $notification->update(['read_by_ids' => array_values($ids)]);
            }
        }

        return back();
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $userId = $request->user()?->id;
        if ($userId !== null) {
            AdminNotification::query()->chunkById(50, function ($chunk) use ($userId): void {
                foreach ($chunk as $item) {
                    $ids = is_array($item->read_by_ids) ? $item->read_by_ids : [];
                    if (! in_array($userId, $ids, true)) {
                        $ids[] = $userId;
                        $item->update(['read_by_ids' => array_values($ids)]);
                    }
                }
            });
        }

        return back()->with('success', 'تم تحديد جميع الإشعارات كمقروءة.');
    }

    public function destroy(Request $request, AdminNotification $notification): RedirectResponse
    {
        $subject = $notification->subject;
        $notification->delete();
        $this->audit->log('notification.deleted', $request->user(), null, ['subject' => $subject], null, $request);

        return back()->with('success', 'تم حذف الإشعار بنجاح.');
    }

    /**
     * @return array<int, string>
     */
    private function resolveTargetEmails(string $scope, ?string $target): array
    {
        if ($scope === 'external_email' && is_string($target) && filter_var($target, FILTER_VALIDATE_EMAIL)) {
            return [$target];
        }

        if ($scope === 'user' && is_string($target)) {
            $user = User::query()->where('email', $target)->orWhere('id', is_numeric($target) ? (int) $target : 0)->first();

            return $user ? [$user->email] : [];
        }

        if ($scope === 'role' && is_string($target)) {
            return User::query()
                ->where('is_active', true)
                ->whereHas('roles', fn ($q) => $q->where('slug', $target))
                ->pluck('email')
                ->all();
        }

        return User::query()->where('is_active', true)->pluck('email')->all();
    }
}
