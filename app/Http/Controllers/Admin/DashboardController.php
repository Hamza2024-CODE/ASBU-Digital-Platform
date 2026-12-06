<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Models\AuditLog;
use App\Domain\Audit\Models\LoginAttempt;
use App\Domain\Chatbot\Models\ChatbotConversation;
use App\Domain\Chatbot\Models\ChatbotQaItem;
use App\Domain\Editorial\Models\EditorialWorkflow;
use App\Domain\Media\Models\Media;
use App\Domain\News\Models\Article;
use App\Domain\Settings\Models\ContactInquiry;
use App\Domain\Settings\Models\VisitMetricDaily;
use App\Domain\Settings\Services\GlobalSettingsService;
use App\Domain\Shared\Support\LocaleRegistry;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $articleStats = [
            'published' => Article::query()->where('status', Article::STATUS_PUBLISHED)->count(),
            'draft' => Article::query()->where('status', Article::STATUS_DRAFT)->count(),
            'inReview' => Article::query()->where('status', Article::STATUS_IN_REVIEW)->count(),
            'scheduled' => Article::query()->where('status', Article::STATUS_SCHEDULED)->count(),
        ];

        $mediaStats = [
            'total' => Media::query()->count(),
            'clearedPublic' => Media::query()->where('rights_status', Media::RIGHTS_CLEARED_PUBLIC)->where('public_clearance_confirmed', true)->count(),
            'restricted' => Media::query()->where('rights_status', '!=', Media::RIGHTS_CLEARED_PUBLIC)->count(),
        ];

        $locale = LocaleRegistry::normalize(app()->getLocale());

        $recentWorkflows = EditorialWorkflow::query()
            ->with(['actor:id,name', 'article.translations'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get()
            ->map(fn (EditorialWorkflow $wf) => [
                'id' => $wf->id,
                'articleTitle' => $wf->article?->translation($locale)?->title
                    ?? $wf->article?->translation('ar')?->title
                    ?? $wf->article?->translation('en')?->title
                    ?? 'Untitled',
                'fromStatus' => $wf->from_status,
                'toStatus' => $wf->to_status,
                'actorName' => $wf->actor?->name,
                'createdAt' => $wf->created_at?->diffForHumans(),
            ]);

        $recentLogins = LoginAttempt::query()
            ->orderByDesc('attempted_at')
            ->limit(5)
            ->get()
            ->map(fn (LoginAttempt $la) => [
                'email' => $la->email,
                'ip' => $la->ip_address,
                'succeeded' => $la->succeeded,
                'attemptedAt' => $la->attempted_at?->toDateTimeString(),
            ]);

        return Inertia::render('admin/Dashboard', [
            'stats' => [
                'articles' => $articleStats,
                'media' => $mediaStats,
                'openInquiries' => ContactInquiry::query()->where('status', 'new')->count(),
                'totalPageViews' => (int) VisitMetricDaily::query()->sum('views_count'),
                'auditLogsCount' => AuditLog::query()->count(),
                'chatbotNeedsAdmin' => ChatbotConversation::query()
                    ->where(function ($q): void {
                        $q->where('unread_by_admin', true)
                            ->orWhere('status', ChatbotConversation::STATUS_NEEDS_ADMIN);
                    })
                    ->count(),
                'chatbotActiveQa' => ChatbotQaItem::query()->where('is_active', true)->count(),
                'chatbotConversationsCount' => ChatbotConversation::query()->count(),
                'chatbotEnabled' => (bool) (app(GlobalSettingsService::class)->allByGroup()['chatbot']['enabled'] ?? true),
            ],
            'recentWorkflows' => $recentWorkflows,
            'recentLogins' => $recentLogins,
        ]);
    }
}
