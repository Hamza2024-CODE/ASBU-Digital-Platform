<?php

namespace App\Console\Commands;

use App\Domain\Editorial\Actions\TransitionArticleStatusAction;
use App\Domain\News\Models\Article;
use Illuminate\Console\Command;

class PublishScheduledArticlesCommand extends Command
{
    protected $signature = 'articles:publish-scheduled';

    protected $description = 'Publish scheduled ASBU articles whose scheduled_at timestamp has arrived';

    public function handle(TransitionArticleStatusAction $transition): int
    {
        $due = Article::query()
            ->where('status', Article::STATUS_SCHEDULED)
            ->where('public_clearance_confirmed', true)
            ->where('scheduled_at', '<=', now())
            ->with(['approver', 'author', 'featuredMedia'])
            ->get();

        $published = 0;
        foreach ($due as $article) {
            $actor = $article->approver ?? $article->author;
            $transition->execute($article, Article::STATUS_PUBLISHED, $actor, 'Published automatically by scheduler.');
            $published++;
        }

        $this->info("Published {$published} scheduled article(s).");

        return self::SUCCESS;
    }
}
