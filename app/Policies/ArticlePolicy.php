<?php

namespace App\Policies;

use App\Domain\News\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('articles.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('articles.create');
    }

    public function update(User $user, Article $article): bool
    {
        if ($user->hasPermission('articles.edit_any')) {
            return true;
        }

        return $user->hasPermission('articles.edit_own')
            && $article->author_id === $user->id
            && in_array($article->status, [Article::STATUS_DRAFT, Article::STATUS_CHANGES_REQUESTED], true);
    }

    public function submitForReview(User $user, Article $article): bool
    {
        return $this->update($user, $article)
            && in_array($article->status, [Article::STATUS_DRAFT, Article::STATUS_CHANGES_REQUESTED], true);
    }

    public function review(User $user, Article $article): bool
    {
        return $user->hasPermission('articles.review')
            && $article->status === Article::STATUS_IN_REVIEW;
    }

    public function approve(User $user, Article $article): bool
    {
        return $user->hasPermission('articles.approve')
            && in_array($article->status, [Article::STATUS_IN_REVIEW, Article::STATUS_DRAFT], true);
    }

    public function publish(User $user, Article $article): bool
    {
        if (! $user->hasPermission('articles.publish')) {
            return false;
        }

        if ($article->content_scope === 'member_restricted' || ! $article->public_clearance_confirmed) {
            return false;
        }

        return in_array($article->status, [Article::STATUS_APPROVED, Article::STATUS_SCHEDULED], true);
    }

    public function archive(User $user, Article $article): bool
    {
        return $user->hasPermission('articles.archive');
    }
}
