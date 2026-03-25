<?php

namespace App\Models\Concerns;

use App\Models\User;

trait Followable
{
    public function follows()
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'user_id',
            'following_user_id'
        )->withTimestamps();
    }

    public function followers()
    {
        return $this->belongsToMany(
            User::class,
            'follows',
            'following_user_id',
            'user_id'
        )->withTimestamps();
    }

    public function follow(User $user): void
    {
        if ($this->is($user)) {
            return;
        }

        $this->follows()->syncWithoutDetaching([$user->id]);
    }

    public function unfollow(User $user): void
    {
        $this->follows()->detach($user->id);
    }

    public function isFollowing(User $user): bool
    {
        return $this->follows()->where('users.id', $user->id)->exists();
    }

    public function toggleFollow(User $user): void
    {
        if ($this->isFollowing($user)) {
            $this->unfollow($user);
            return;
        }

        $this->follow($user);
    }
}