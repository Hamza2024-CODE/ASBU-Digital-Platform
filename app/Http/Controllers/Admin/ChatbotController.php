<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Chatbot\Models\ChatbotConversation;
use App\Domain\Chatbot\Models\ChatbotMessage;
use App\Domain\Chatbot\Models\ChatbotQaItem;
use App\Domain\Settings\Services\GlobalSettingsService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ChatbotController extends Controller
{
    public function __construct(
        private readonly GlobalSettingsService $settings,
        private readonly AuditLogger $audit,
    ) {}

    public function index(): Response
    {
        $allSettings = $this->settings->allByGroup();
        $qaItems = ChatbotQaItem::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $conversations = ChatbotConversation::query()
            ->with(['messages' => fn ($q) => $q->with('adminUser:id,name')->orderBy('id')])
            ->orderByDesc('unread_by_admin')
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->limit(60)
            ->get()
            ->map(fn (ChatbotConversation $conv): array => [
                'id' => $conv->id,
                'sessionToken' => $conv->session_token,
                'locale' => $conv->locale,
                'visitorName' => $conv->visitor_name,
                'visitorEmail' => $conv->visitor_email,
                'visitorOrganization' => $conv->visitor_organization,
                'status' => $conv->status,
                'unreadByAdmin' => $conv->unread_by_admin,
                'lastMessageAt' => $conv->last_message_at?->toDateTimeString(),
                'createdAt' => $conv->created_at?->toDateTimeString(),
                'messages' => $conv->messages->map(fn (ChatbotMessage $m): array => [
                    'id' => $m->id,
                    'senderType' => $m->sender_type,
                    'adminName' => $m->adminUser?->name,
                    'body' => $m->body,
                    'escalated' => (bool) ($m->metadata['escalated'] ?? false),
                    'createdAt' => $m->created_at?->toDateTimeString(),
                ])->values()->all(),
            ])
            ->all();

        $needsAdminCount = ChatbotConversation::query()
            ->where(function ($q): void {
                $q->where('unread_by_admin', true)
                    ->orWhere('status', ChatbotConversation::STATUS_NEEDS_ADMIN);
            })
            ->count();

        return Inertia::render('admin/Chatbot/Index', [
            'chatbotSettings' => $allSettings['chatbot'] ?? [],
            'qaItems' => $qaItems->map(fn (ChatbotQaItem $qa): array => [
                'id' => $qa->id,
                'category' => $qa->category,
                'keywords_ar' => $qa->keywords_ar ?? '',
                'keywords_en' => $qa->keywords_en ?? '',
                'keywords_fr' => $qa->keywords_fr ?? '',
                'question_ar' => $qa->question_ar,
                'question_en' => $qa->question_en,
                'question_fr' => $qa->question_fr,
                'answer_ar' => $qa->answer_ar,
                'answer_en' => $qa->answer_en,
                'answer_fr' => $qa->answer_fr,
                'action_label_ar' => $qa->action_label_ar ?? '',
                'action_label_en' => $qa->action_label_en ?? '',
                'action_label_fr' => $qa->action_label_fr ?? '',
                'action_url' => $qa->action_url ?? '',
                'sort_order' => $qa->sort_order,
                'is_active' => $qa->is_active,
                'hit_count' => $qa->hit_count,
            ])->all(),
            'conversations' => $conversations,
            'stats' => [
                'totalQa' => $qaItems->count(),
                'activeQa' => $qaItems->where('is_active', true)->count(),
                'totalHits' => (int) $qaItems->sum('hit_count'),
                'totalConversations' => ChatbotConversation::query()->count(),
                'needsAdminCount' => $needsAdminCount,
                'totalMessages' => ChatbotMessage::query()->count(),
            ],
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'allow_visitor_escalation' => ['required', 'boolean'],
            'show_quick_prompts' => ['required', 'boolean'],
            'accent_tone' => ['required', Rule::in(['navy_gold', 'teal_cyan', 'indigo_sky'])],
            'bot_name_ar' => ['required', 'string', 'max:120'],
            'bot_name_en' => ['required', 'string', 'max:120'],
            'bot_name_fr' => ['required', 'string', 'max:120'],
            'welcome_ar' => ['required', 'string', 'max:600'],
            'welcome_en' => ['required', 'string', 'max:600'],
            'welcome_fr' => ['required', 'string', 'max:600'],
            'offline_ar' => ['required', 'string', 'max:600'],
            'offline_en' => ['required', 'string', 'max:600'],
            'offline_fr' => ['required', 'string', 'max:600'],
        ]);

        $this->settings->updateGroup('chatbot', $data, $request->user());

        return back()->with('success', 'تم تحديث إعدادات وتفعيل الشات بوت بنجاح وتطبيقها فوراً على الموقع العام.');
    }

    public function storeQa(Request $request): RedirectResponse
    {
        $data = $this->validateQa($request);
        $qa = ChatbotQaItem::query()->create($data);
        $this->audit->log('chatbot.qa_created', $request->user(), $qa, null, ['question' => $qa->question_ar], $request);

        return back()->with('success', 'تمت إضافة السؤال والإجابة إلى قاعدة معرفة الشات بوت بنجاح.');
    }

    public function updateQa(Request $request, ChatbotQaItem $qa): RedirectResponse
    {
        $data = $this->validateQa($request);
        $qa->update($data);
        $this->audit->log('chatbot.qa_updated', $request->user(), $qa, null, ['question' => $qa->question_ar], $request);

        return back()->with('success', 'تم تحديث قاعدة الإجابة في الشات بوت بنجاح.');
    }

    public function destroyQa(Request $request, ChatbotQaItem $qa): RedirectResponse
    {
        $question = $qa->question_ar;
        $qa->delete();
        $this->audit->log('chatbot.qa_deleted', $request->user(), null, ['question' => $question], null, $request);

        return back()->with('success', 'تم حذف العنصر من قاعدة معرفة الشات بوت.');
    }

    public function replyConversation(Request $request, ChatbotConversation $conversation): RedirectResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:2000'],
            'status' => ['nullable', Rule::in([
                ChatbotConversation::STATUS_ADMIN_REPLIED,
                ChatbotConversation::STATUS_BOT_ACTIVE,
                ChatbotConversation::STATUS_CLOSED,
            ])],
        ]);

        ChatbotMessage::query()->create([
            'conversation_id' => $conversation->id,
            'sender_type' => ChatbotMessage::SENDER_ADMIN,
            'admin_user_id' => $request->user()?->id,
            'body' => trim($data['body']),
        ]);

        $conversation->update([
            'status' => $data['status'] ?? ChatbotConversation::STATUS_ADMIN_REPLIED,
            'unread_by_admin' => false,
            'last_message_at' => now(),
        ]);

        $this->audit->log('chatbot.conversation_replied', $request->user(), $conversation, null, [
            'conversation_id' => $conversation->id,
        ], $request);

        return back()->with('success', 'تم إرسال رد الإدارة إلى محادثة الزائر بنجاح.');
    }

    public function updateConversationStatus(Request $request, ChatbotConversation $conversation): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([
                ChatbotConversation::STATUS_BOT_ACTIVE,
                ChatbotConversation::STATUS_NEEDS_ADMIN,
                ChatbotConversation::STATUS_ADMIN_REPLIED,
                ChatbotConversation::STATUS_CLOSED,
            ])],
        ]);

        $conversation->update([
            'status' => $data['status'],
            'unread_by_admin' => false,
        ]);

        return back()->with('success', 'تم تحديث حالة المحادثة بنجاح.');
    }

    public function destroyConversation(Request $request, ChatbotConversation $conversation): RedirectResponse
    {
        $id = $conversation->id;
        $conversation->delete();
        $this->audit->log('chatbot.conversation_deleted', $request->user(), null, ['id' => $id], null, $request);

        return back()->with('success', 'تم حذف سجل المحادثة بنجاح.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateQa(Request $request): array
    {
        return $request->validate([
            'category' => ['required', Rule::in(['general', 'exchange', 'technical', 'events', 'publications'])],
            'keywords_ar' => ['nullable', 'string', 'max:500'],
            'keywords_en' => ['nullable', 'string', 'max:500'],
            'keywords_fr' => ['nullable', 'string', 'max:500'],
            'question_ar' => ['required', 'string', 'max:255'],
            'question_en' => ['required', 'string', 'max:255'],
            'question_fr' => ['required', 'string', 'max:255'],
            'answer_ar' => ['required', 'string', 'max:3000'],
            'answer_en' => ['required', 'string', 'max:3000'],
            'answer_fr' => ['required', 'string', 'max:3000'],
            'action_label_ar' => ['nullable', 'string', 'max:120'],
            'action_label_en' => ['nullable', 'string', 'max:120'],
            'action_label_fr' => ['nullable', 'string', 'max:120'],
            'action_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
