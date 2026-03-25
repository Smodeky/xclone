<?php

namespace App\Models\Concerns;

use App\Models\Like;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

trait Likable
{
    public function scopeWithLikes(Builder $query): void
    {
        $query->leftJoinSub(
            'select tweet_id,
                sum(case when liked = 1 then 1 else 0 end) as likes_count,
                sum(case when liked = 0 then 1 else 0 end) as dislikes_count
            from likes
            group by tweet_id',
            'likes_summary',
            'likes_summary.tweet_id',
            '=',
            'tweets.id'
        )->select('tweets.*')
        ->selectRaw('coalesce(likes_summary.likes_count, 0) as likes_count')
        ->selectRaw('coalesce(likes_summary.dislikes_count, 0) as dislikes_count');
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function react(?User $user = null, bool $liked = true): void
    {
        $user ??= auth()->user();

        if (! $user) {
            return;
        }

        $existingReaction = $this->likes()
            ->where('user_id', $user->id)
            ->first();

        if ($existingReaction && $existingReaction->liked === $liked) {
            $existingReaction->delete();
            return;
        }

        $this->likes()->updateOrCreate(
            ['user_id' => $user->id],
            ['liked' => $liked]
        );
    }

    public function like(?User $user = null): void
    {
        $this->react($user, true);
    }

    public function dislike(?User $user = null): void
    {
        $this->react($user, false);
    }

    public function isLikedBy(User $user): bool
    {
        return $this->likes()
            ->where('user_id', $user->id)
            ->where('liked', true)
            ->exists();
    }

    public function isDislikedBy(User $user): bool
    {
        return $this->likes()
            ->where('user_id', $user->id)
            ->where('liked', false)
            ->exists();
    }
}