<?php

namespace App\Jobs;

use App\Models\Comment;
use App\Models\Tweet;
use App\Models\User;
use App\Support\AiBotResponder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateAiBotReply implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $tweetId,
        public ?int $commentId,
        public int $actorId,
        public string $contextType
    ) {}

    public function handle(AiBotResponder $responder): void
    {
        $tweet = Tweet::find($this->tweetId);
        $actor = User::find($this->actorId);

        if (! $tweet || ! $actor) {
            return;
        }

        if ($this->contextType === 'tweet') {
            $responder->replyToTweetMention($tweet, $actor);
            return;
        }

        $comment = $this->commentId ? Comment::find($this->commentId) : null;

        if (! $comment) {
            return;
        }

        $responder->replyToCommentMention($tweet, $comment, $actor);
    }
}