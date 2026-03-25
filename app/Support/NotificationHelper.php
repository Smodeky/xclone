<?php

namespace App\Support;

use App\Models\Comment;
use App\Models\Notification;
use App\Models\Tweet;
use App\Models\User;

class NotificationHelper
{
    public static function create(
        User $recipient,
        User $actor,
        string $type,
        ?Tweet $tweet = null,
        ?Comment $comment = null,
        ?array $data = null
    ): void {
        if ($recipient->is($actor)) {
            return;
        }

        Notification::create([
            'user_id' => $recipient->id,
            'actor_id' => $actor->id,
            'type' => $type,
            'tweet_id' => $tweet?->id,
            'comment_id' => $comment?->id,
            'data' => $data,
        ]);
    }
}