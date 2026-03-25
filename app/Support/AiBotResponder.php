<?php

namespace App\Support;

use App\Models\Comment;
use App\Models\Tweet;
use App\Models\User;

class AiBotResponder
{
    public function replyToTweetMention(Tweet $tweet, User $actor): ?Comment
    {
        $bot = User::where('username', config('app.ai_bot_username', env('AI_BOT_USERNAME', 'ai_bot')))->first();

        if (! $bot || $actor->is($bot)) {
            return null;
        }

        $prompt = $this->buildPrompt(
            actorName: $actor->name,
            actorUsername: $actor->username,
            sourceText: $tweet->body,
            contextType: 'post'
        );

        $reply = $this->cleanReply(
            app(GeminiClient::class)->reply($prompt)
        );

        return $tweet->comments()->create([
            'user_id' => $bot->id,
            'body' => '@' . $actor->username . ' ' . $reply,
        ]);
    }

    public function replyToCommentMention(Tweet $tweet, Comment $comment, User $actor): ?Comment
    {
        $bot = User::where('username', config('app.ai_bot_username', env('AI_BOT_USERNAME', 'ai_bot')))->first();

        if (! $bot || $actor->is($bot)) {
            return null;
        }

        $prompt = $this->buildPrompt(
            actorName: $actor->name,
            actorUsername: $actor->username,
            sourceText: $comment->body,
            contextType: 'comment'
        );

        $reply = app(GeminiClient::class)->reply($prompt);

        return $tweet->comments()->create([
            'user_id' => $bot->id,
            'body' => '@' . $actor->username . ' ' . $reply,
        ]);
    }

    protected function buildPrompt(
        string $actorName,
        string $actorUsername,
        string $sourceText,
        string $contextType
    ): string {
        return <<<PROMPT
    You are AI Bot for a small social website.

    Rules:
    - Reply briefly, naturally, and helpfully.
    - Reply in the same language as the user's message.
    - Do not use markdown.
    - Do not mention being an AI unless directly asked.
    - Keep the reply under 300 characters.
    - Write one complete finished reply.
    - Do not end mid-sentence.
    - Do not add extra usernames except the user who mentioned you.
    - Do not add hashtags.
    - Output only the reply text.

    The user who mentioned you:
    Name: {$actorName}
    Username: @{$actorUsername}

    Context type: {$contextType}
    Text:
    {$sourceText}
    PROMPT;
    }

    protected function cleanReply(string $reply): string
    {
        $reply = trim($reply);

        $reply = preg_replace('/[@#,\s]+$/u', '', $reply);

        if ($reply === '') {
            return 'I am here.';
        }

        return $reply;
    }
}