<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use App\Support\NotificationHelper;
use Illuminate\Http\RedirectResponse;

class LikeController extends Controller
{
    public function like(Tweet $tweet): RedirectResponse
    {
        $user = auth()->user();

        $wasLiked = $tweet->isLikedBy($user);

        $tweet->like($user);

        if (! $wasLiked && $tweet->user_id !== $user->id) {
            NotificationHelper::create(
                recipient: $tweet->user,
                actor: $user,
                type: 'tweet_liked',
                tweet: $tweet,
            );
        }

        return redirect()->back()->withFragment('tweet-' . $tweet->id);
    }

    public function dislike(Tweet $tweet): RedirectResponse
    {
        $user = auth()->user();

        $wasDisliked = $tweet->isDislikedBy($user);

        $tweet->dislike($user);

        if (! $wasDisliked && $tweet->user_id !== $user->id) {
            NotificationHelper::create(
                recipient: $tweet->user,
                actor: $user,
                type: 'tweet_disliked',
                tweet: $tweet,
            );
        }

        return redirect()->back()->withFragment('tweet-' . $tweet->id);
    }
}