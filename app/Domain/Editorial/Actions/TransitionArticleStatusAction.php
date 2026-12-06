<?php

namespace App\Domain\Editorial\Actions;

use App\Domain\Audit\Services\AuditLogger;
use App\Domain\Editorial\Models\EditorialWorkflow;
use App\Domain\Media\Models\Media;
use App\Domain\News\Models\Article;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

final class TransitionArticleStatusAction
{
    /** @var array<string, array<int, string>> */
    private const ALLOWED_TRANSITIONS = [
        Article::STATUS_DRAFT => [Article::STATUS_IN_REVIEW, Article::STATUS_APPROVED, Article::STATUS_ARCHIVED],
        Article::STATUS_IN_REVIEW => [Article::STATUS_CHANGES_REQUESTED, Article::STATUS_APPROVED, Article::STATUS_ARCHIVED],
        Article::STATUS_CHANGES_REQUESTED => [Article::STATUS_IN_REVIEW, Article::STATUS_ARCHIVED],
        Article::STATUS_APPROVED => [Article::STATUS_SCHEDULED, Article::STATUS_PUBLISHED, Article::STATUS_ARCHIVED],
        Article::STATUS_SCHEDULED => [Article::STATUS_PUBLISHED, Article::STATUS_APPROVED, Article::STATUS_ARCHIVED],
        Article::STATUS_PUBLISHED => [Article::STATUS_ARCHIVED],
        Article::STATUS_ARCHIVED => [Article::STATUS_DRAFT],
    ];

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function execute(
        Article $article,
        string $toStatus,
        User $actor,
        ?string $note = null,
        ?CarbonInterface $scheduledAt = null,
    ): Article {
        $fromStatus = $article->status;
        $allowed = self::ALLOWED_TRANSITIONS[$fromStatus] ?? [];

        if (! in_array($toStatus, $allowed, true)) {
            throw new InvalidArgumentException("Invalid editorial transition from '{$fromStatus}' to '{$toStatus}'.");
        }

        if (in_array($toStatus, [Article::STATUS_APPROVED, Article::STATUS_SCHEDULED, Article::STATUS_PUBLISHED], true)) {
            if ($article->content_scope === 'member_restricted' || ! $article->public_clearance_confirmed) {
                throw new InvalidArgumentException('Public rights clearance must be confirmed before approval or publication.');
            }

            if ($article->featuredMedia && $article->featuredMedia->rights_status !== Media::RIGHTS_CLEARED_PUBLIC) {
                throw new InvalidArgumentException('Featured media is not cleared for public distribution.');
            }
        }

        if ($toStatus === Article::STATUS_SCHEDULED && $scheduledAt === null) {
            throw new InvalidArgumentException('Scheduled publication requires a target date and time.');
        }

        return DB::transaction(function () use ($article, $fromStatus, $toStatus, $actor, $note, $scheduledAt): Article {
            $updates = ['status' => $toStatus];

            if ($toStatus === Article::STATUS_APPROVED) {
                $updates['reviewer_id'] = $actor->id;
            }
            if ($toStatus === Article::STATUS_SCHEDULED) {
                $updates['approver_id'] = $actor->id;
                $updates['scheduled_at'] = $scheduledAt;
            }
            if ($toStatus === Article::STATUS_PUBLISHED) {
                $updates['approver_id'] = $actor->id;
                $updates['published_at'] = $article->published_at ?? now();
                $updates['scheduled_at'] = null;
            }
            if ($toStatus === Article::STATUS_ARCHIVED) {
                $updates['archived_at'] = now();
            }

            $article->update($updates);

            EditorialWorkflow::query()->create([
                'article_id' => $article->id,
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'actor_id' => $actor->id,
                'note' => $note,
                'created_at' => now(),
            ]);

            $this->audit->log("article.{$toStatus}", $actor, $article, ['status' => $fromStatus], ['status' => $toStatus, 'note' => $note]);

            return $article->fresh();
        });
    }
}
