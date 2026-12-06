<?php

namespace App\Domain\Chatbot\Services;

use App\Domain\Chatbot\Models\ChatbotConversation;
use App\Domain\Chatbot\Models\ChatbotMessage;
use App\Domain\Chatbot\Models\ChatbotQaItem;
use App\Domain\Events\Models\Event;
use App\Domain\News\Models\Article;
use App\Domain\Publications\Models\Publication;
use App\Domain\Settings\Models\AdminNotification;
use App\Domain\Settings\Services\GlobalSettingsService;
use App\Domain\Shared\Support\LocaleRegistry;

final class ChatbotEngineService
{
    public function __construct(
        private readonly GlobalSettingsService $settings,
    ) {}

    /**
     * Public configuration and active quick-prompts sent to the front widget.
     *
     * @return array<string, mixed>
     */
    public function publicConfig(string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);
        $snapshot = $this->settings->publicSnapshot();
        $cfg = $snapshot['chatbot'] ?? [];

        $pick = static function (string $prefix) use ($cfg, $l): string {
            return (string) ($cfg["{$prefix}_{$l}"] ?? $cfg["{$prefix}_ar"] ?? $cfg["{$prefix}_en"] ?? '');
        };

        $quickPrompts = [];
        try {
            $quickPrompts = ChatbotQaItem::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->limit(6)
                ->get()
                ->map(fn (ChatbotQaItem $qa): array => [
                    'id' => $qa->id,
                    'category' => $qa->category,
                    'question' => $qa->localizedQuestion($l),
                    'actionLabel' => $qa->localizedActionLabel($l),
                    'actionUrl' => $this->localizeUrl($l, $qa->action_url),
                ])
                ->all();
        } catch (\Throwable) {
            $quickPrompts = [];
        }

        return [
            'enabled' => (bool) ($cfg['enabled'] ?? true),
            'allowEscalation' => (bool) ($cfg['allow_visitor_escalation'] ?? true),
            'showQuickPrompts' => (bool) ($cfg['show_quick_prompts'] ?? true),
            'accentTone' => (string) ($cfg['accent_tone'] ?? 'navy_gold'),
            'botName' => $pick('bot_name'),
            'welcome' => $pick('welcome'),
            'offline' => $pick('offline'),
            'quickPrompts' => $quickPrompts,
        ];
    }

    /**
     * Process an incoming visitor chat prompt and generate an institutional reply.
     *
     * @return array<string, mixed>
     */
    public function respond(string $locale, string $sessionToken, string $text, ?int $qaId = null, ?string $ipAddress = null): array
    {
        $l = LocaleRegistry::normalize($locale);
        $config = $this->publicConfig($l);

        $conversation = ChatbotConversation::query()->firstOrCreate(
            ['session_token' => $sessionToken],
            [
                'locale' => $l,
                'status' => ChatbotConversation::STATUS_BOT_ACTIVE,
                'unread_by_admin' => false,
                'last_message_at' => now(),
                'ip_address' => $ipAddress,
            ],
        );

        $conversation->update([
            'locale' => $l,
            'last_message_at' => now(),
            'ip_address' => $ipAddress ?: $conversation->ip_address,
            'status' => $conversation->status === ChatbotConversation::STATUS_CLOSED
                ? ChatbotConversation::STATUS_BOT_ACTIVE
                : $conversation->status,
        ]);

        $cleanText = trim($text);
        ChatbotMessage::query()->create([
            'conversation_id' => $conversation->id,
            'sender_type' => ChatbotMessage::SENDER_VISITOR,
            'body' => $cleanText,
        ]);

        $reply = $this->resolveReply($l, $cleanText, $qaId, $conversation, $config);

        ChatbotMessage::query()->create([
            'conversation_id' => $conversation->id,
            'sender_type' => ChatbotMessage::SENDER_BOT,
            'body' => $reply['body'],
            'matched_qa_id' => $reply['matchedQaId'] ?? null,
            'metadata' => $reply['metadata'] ?? null,
        ]);

        return $this->serializeConversation($conversation->fresh('messages'), $l);
    }

    /**
     * Escalate a visitor conversation directly to the ASBU Admin Dashboard inbox.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function escalate(string $locale, string $sessionToken, array $payload, ?string $ipAddress = null): array
    {
        $l = LocaleRegistry::normalize($locale);

        $conversation = ChatbotConversation::query()->firstOrCreate(
            ['session_token' => $sessionToken],
            [
                'locale' => $l,
                'status' => ChatbotConversation::STATUS_NEEDS_ADMIN,
                'unread_by_admin' => true,
                'last_message_at' => now(),
                'ip_address' => $ipAddress,
            ],
        );

        $name = trim((string) ($payload['visitor_name'] ?? ''));
        $email = trim((string) ($payload['visitor_email'] ?? ''));
        $org = trim((string) ($payload['visitor_organization'] ?? ''));
        $note = trim((string) ($payload['message'] ?? ''));

        $conversation->update([
            'locale' => $l,
            'visitor_name' => $name !== '' ? $name : $conversation->visitor_name,
            'visitor_email' => $email !== '' ? $email : $conversation->visitor_email,
            'visitor_organization' => $org !== '' ? $org : $conversation->visitor_organization,
            'status' => ChatbotConversation::STATUS_NEEDS_ADMIN,
            'unread_by_admin' => true,
            'last_message_at' => now(),
            'ip_address' => $ipAddress ?: $conversation->ip_address,
        ]);

        if ($note !== '') {
            ChatbotMessage::query()->create([
                'conversation_id' => $conversation->id,
                'sender_type' => ChatbotMessage::SENDER_VISITOR,
                'body' => $note,
                'metadata' => ['escalated' => true],
            ]);
        }

        $confirmation = match ($l) {
            'en' => 'Your request has been forwarded to the ASBU Admin Desk. An administrator can reply directly here in chat or reach out via your email.',
            'fr' => 'Votre demande a été transmise à l’administration de l’ASBU. Un administrateur peut vous répondre directement ici ou par e-mail.',
            default => 'تم تحويل رسالتك مباشرة إلى لوحة تحكم الإدارة. يمكنك متابعة الرد هنا في نافذة المحادثة أو عبر بريدك الإلكتروني.',
        };

        ChatbotMessage::query()->create([
            'conversation_id' => $conversation->id,
            'sender_type' => ChatbotMessage::SENDER_BOT,
            'body' => $confirmation,
            'metadata' => ['escalated' => true],
        ]);

        $senderDisplay = $name !== '' ? $name : 'زائر البوابة / Portal Visitor';
        AdminNotification::query()->create([
            'sender_id' => null,
            'recipient_scope' => 'all_admins',
            'recipient_target' => null,
            'channel' => 'internal',
            'severity' => 'warning',
            'subject' => "[Chatbot] طلب دعم من: {$senderDisplay}",
            'body' => "المرسل: {$senderDisplay}".($org !== '' ? " ({$org})" : '').($email !== '' ? " — {$email}" : '')."\n\n".($note !== '' ? $note : 'تم طلب التدخل المباشر من الشات بوت.'),
            'read_by_ids' => [],
        ]);

        return $this->serializeConversation($conversation->fresh('messages'), $l);
    }

    /**
     * Fetch serialized conversation history so visitors see live admin replies.
     *
     * @return array<string, mixed>
     */
    public function history(string $sessionToken, string $locale): array
    {
        $l = LocaleRegistry::normalize($locale);
        $conversation = ChatbotConversation::query()
            ->where('session_token', $sessionToken)
            ->with('messages')
            ->first();

        if ($conversation === null) {
            return [
                'status' => 'new',
                'messages' => [],
            ];
        }

        return $this->serializeConversation($conversation, $l);
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeConversation(ChatbotConversation $conversation, string $locale): array
    {
        return [
            'id' => $conversation->id,
            'status' => $conversation->status,
            'visitorName' => $conversation->visitor_name,
            'visitorEmail' => $conversation->visitor_email,
            'messages' => $conversation->messages->map(fn (ChatbotMessage $m): array => [
                'id' => $m->id,
                'sender' => $m->sender_type,
                'body' => $m->body,
                'action' => $m->metadata['action'] ?? null,
                'escalated' => (bool) ($m->metadata['escalated'] ?? false),
                'createdAt' => $m->created_at?->format('H:i'),
            ])->values()->all(),
        ];
    }

    /**
     * @param  array<string, mixed>  $config
     * @return array{body: string, matchedQaId?: int, metadata?: array<string, mixed>}
     */
    private function resolveReply(
        string $locale,
        string $text,
        ?int $qaId,
        ChatbotConversation $conversation,
        array $config,
    ): array {
        // 1. Direct quick-prompt click by ID
        if ($qaId !== null) {
            $directQa = ChatbotQaItem::query()->where('is_active', true)->find($qaId);
            if ($directQa !== null) {
                $directQa->increment('hit_count');

                return $this->formatQaReply($directQa, $locale);
            }
        }

        $normalized = $this->normalizeText($text);

        // 2. Check explicit human / admin handoff request
        $handoffHints = ['موظف', 'إدارة', 'ادارة', 'بشري', 'مسؤول', 'تحدث مع', 'human', 'admin', 'support team', 'agent', 'administrateur', 'parler'];
        foreach ($handoffHints as $hint) {
            if (str_contains($normalized, $this->normalizeText($hint))) {
                $conversation->update([
                    'status' => ChatbotConversation::STATUS_NEEDS_ADMIN,
                    'unread_by_admin' => true,
                ]);

                $body = match ($locale) {
                    'en' => 'I have flagged this conversation for the ASBU Admin Desk. Please use the "Message Admin" button below to leave your name or email so our team can respond promptly.',
                    'fr' => 'J’ai signalé cette conversation à l’équipe administrative de l’ASBU. Vous pouvez laisser votre nom ou e-mail via le bouton ci-dessous pour une réponse rapide.',
                    default => 'تم تمييز هذه المحادثة لفريق الإدارة. يمكنك الضغط على زر "مراسلة الإدارة" بالأسفل لإدخال اسمك أو بريدك حتى يصلك الرد مباشرة من لوحة التحكم.',
                };

                return [
                    'body' => $body,
                    'metadata' => ['escalated' => true],
                ];
            }
        }

        // 3. Score curated Knowledge Base entries
        $bestQa = null;
        $bestScore = 0;

        $items = ChatbotQaItem::query()->where('is_active', true)->get();
        foreach ($items as $item) {
            $score = $this->scoreQaItem($item, $normalized, $locale);
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestQa = $item;
            }
        }

        if ($bestQa !== null && $bestScore >= 12) {
            $bestQa->increment('hit_count');

            return $this->formatQaReply($bestQa, $locale);
        }

        // 4. Search live published ASBU content (News, Events, Publications)
        $liveMatch = $this->searchLivePortal($locale, $text);
        if ($liveMatch !== null) {
            return $liveMatch;
        }

        // 5. Greeting or thank-you small talk
        $greetings = ['مرحبا', 'أهلا', 'السلام', 'صباح', 'مساء', 'hello', 'hi', 'hey', 'bonjour', 'salut'];
        foreach ($greetings as $g) {
            if (str_contains($normalized, $this->normalizeText($g))) {
                return [
                    'body' => (string) ($config['welcome'] ?? ''),
                ];
            }
        }

        $thanks = ['شكرا', 'شكراً', 'ممتاز', 'thank', 'merci'];
        foreach ($thanks as $th) {
            if (str_contains($normalized, $this->normalizeText($th))) {
                return [
                    'body' => match ($locale) {
                        'en' => 'You are very welcome! Let me know if you need any details about ASBU systems, news, or cooperation.',
                        'fr' => 'Avec grand plaisir ! N’hésitez pas si vous avez d’autres questions sur nos systèmes ou nos activités.',
                        default => 'على الرحب والسعة! يسعدني دائماً مساعدتك في كل ما يخص خدمات ومنظومات المركز.',
                    },
                ];
            }
        }

        // 6. Fallback configurable from Admin
        return [
            'body' => (string) ($config['offline'] ?? ''),
            'metadata' => [
                'action' => [
                    'label' => match ($locale) {
                        'en' => 'Browse Contact Page',
                        'fr' => 'Page Contact',
                        default => 'صفحة الاتصال والمراسلة',
                    },
                    'url' => "/{$locale}/contact",
                ],
            ],
        ];
    }

    /**
     * @return array{body: string, matchedQaId: int, metadata: array<string, mixed>}
     */
    private function formatQaReply(ChatbotQaItem $qa, string $locale): array
    {
        $actionLabel = $qa->localizedActionLabel($locale);
        $actionUrl = $this->localizeUrl($locale, $qa->action_url);

        $metadata = [];
        if ($actionLabel !== null && $actionUrl !== null) {
            $metadata['action'] = [
                'label' => $actionLabel,
                'url' => $actionUrl,
            ];
        }

        return [
            'body' => $qa->localizedAnswer($locale),
            'matchedQaId' => $qa->id,
            'metadata' => $metadata,
        ];
    }

    private function scoreQaItem(ChatbotQaItem $item, string $normalizedQuery, string $locale): int
    {
        if ($normalizedQuery === '') {
            return 0;
        }

        $score = 0;

        $keywordBuckets = array_filter([
            $item->localizedKeywords($locale),
            $item->keywords_en,
            $item->keywords_ar,
            $item->keywords_fr,
        ]);

        foreach ($keywordBuckets as $bucket) {
            foreach (explode(',', (string) $bucket) as $rawKw) {
                $kw = $this->normalizeText($rawKw);
                if ($kw !== '' && mb_strlen($kw) >= 2 && str_contains($normalizedQuery, $kw)) {
                    $score += 20;
                }
            }
        }

        $questionTokens = preg_split('/\s+/u', $this->normalizeText($item->localizedQuestion($locale))) ?: [];
        foreach ($questionTokens as $tok) {
            if (mb_strlen($tok) >= 3 && str_contains($normalizedQuery, $tok)) {
                $score += 8;
            }
        }

        return $score;
    }

    /**
     * @return array{body: string, metadata: array<string, mixed>}|null
     */
    private function searchLivePortal(string $locale, string $rawText): ?array
    {
        $tokens = array_values(array_filter(
            preg_split('/\s+/u', $this->normalizeText($rawText)) ?: [],
            static fn (string $t): bool => mb_strlen($t) >= 3,
        ));

        if ($tokens === []) {
            return null;
        }

        $term = $tokens[0];

        $article = Article::query()
            ->where('status', Article::STATUS_PUBLISHED)
            ->whereHas('translations', function ($q) use ($locale, $term): void {
                $q->where('locale', $locale)
                    ->where(function ($sub) use ($term): void {
                        $sub->where('title', 'like', "%{$term}%")
                            ->orWhere('excerpt', 'like', "%{$term}%");
                    });
            })
            ->with(['translations' => fn ($q) => $q->where('locale', $locale)])
            ->orderByDesc('published_at')
            ->first();

        if ($article !== null) {
            $tr = $article->translations->first();
            if ($tr !== null) {
                $prefix = match ($locale) {
                    'en' => "Here is the latest matching news article from ASBU:\n• {$tr->title}",
                    'fr' => "Voici l’actualité correspondante sur le portail ASBU :\n• {$tr->title}",
                    default => "إليك أحدث خبر مطابق من أرشيف المركز:\n• {$tr->title}",
                };
                if ($tr->excerpt) {
                    $prefix .= "\n\n".$tr->excerpt;
                }

                return [
                    'body' => $prefix,
                    'metadata' => [
                        'action' => [
                            'label' => match ($locale) {
                                'en' => 'Read Full Article',
                                'fr' => 'Lire l’article',
                                default => 'قراءة الخبر كاملاً',
                            },
                            'url' => "/{$locale}/news/{$tr->slug}",
                        ],
                    ],
                ];
            }
        }

        $event = Event::query()
            ->whereHas('translations', function ($q) use ($locale, $term): void {
                $q->where('locale', $locale)->where('title', 'like', "%{$term}%");
            })
            ->with(['translations' => fn ($q) => $q->where('locale', $locale)])
            ->orderByDesc('starts_at')
            ->first();

        if ($event !== null) {
            $tr = $event->translations->first();
            if ($tr !== null) {
                $body = match ($locale) {
                    'en' => "Matching ASBU Event:\n• {$tr->title}\n".($tr->location ? "Location: {$tr->location}" : ''),
                    'fr' => "Événement ASBU correspondant :\n• {$tr->title}\n".($tr->location ? "Lieu : {$tr->location}" : ''),
                    default => "فعالية مطابقة في رزنامة المركز:\n• {$tr->title}\n".($tr->location ? "الموقع: {$tr->location}" : ''),
                };

                return [
                    'body' => trim($body),
                    'metadata' => [
                        'action' => [
                            'label' => match ($locale) {
                                'en' => 'Open Events Calendar',
                                'fr' => 'Voir les événements',
                                default => 'عرض الرزنامة والفعاليات',
                            },
                            'url' => "/{$locale}/events",
                        ],
                    ],
                ];
            }
        }

        $pub = Publication::query()
            ->where('is_published', true)
            ->where('rights_status', 'cleared_public')
            ->whereHas('translations', function ($q) use ($locale, $term): void {
                $q->where('locale', $locale)->where('title', 'like', "%{$term}%");
            })
            ->with(['translations' => fn ($q) => $q->where('locale', $locale)])
            ->first();

        if ($pub !== null) {
            $tr = $pub->translations->first();
            if ($tr !== null) {
                $body = match ($locale) {
                    'en' => "Found cleared publication:\n• {$tr->title} ({$pub->published_year})\n{$tr->summary}",
                    'fr' => "Publication officielle trouvée :\n• {$tr->title} ({$pub->published_year})\n{$tr->summary}",
                    default => "تقرير/منشور رسمي مطابق:\n• {$tr->title} ({$pub->published_year})\n{$tr->summary}",
                };

                return [
                    'body' => trim($body),
                    'metadata' => [
                        'action' => [
                            'label' => match ($locale) {
                                'en' => 'Browse Publications',
                                'fr' => 'Voir les publications',
                                default => 'فتح أرشيف المنشورات',
                            },
                            'url' => "/{$locale}/publications",
                        ],
                    ],
                ];
            }
        }

        return null;
    }

    private function localizeUrl(string $locale, ?string $rawUrl): ?string
    {
        if ($rawUrl === null || trim($rawUrl) === '') {
            return null;
        }
        $trimmed = trim($rawUrl);
        if (preg_match('#^https?://#i', $trimmed)) {
            return $trimmed;
        }
        $clean = ltrim($trimmed, '/');
        if (preg_match('#^(ar|en|fr)(/|$)#', $clean)) {
            return "/{$clean}";
        }

        return $clean === '' ? "/{$locale}" : "/{$locale}/{$clean}";
    }

    private function normalizeText(string $input): string
    {
        $lower = mb_strtolower(trim($input));
        $stripped = preg_replace('/[\p{Mn}\p{P}]+/u', ' ', $lower) ?? $lower;

        return trim(preg_replace('/\s+/u', ' ', $stripped) ?? $stripped);
    }
}
