<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateAiBotReply;
use App\Models\Comment;
use App\Models\Tweet;
use App\Support\MentionParser;
use App\Support\NotificationHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Tweet $tweet): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $comment = $tweet->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        $mentionedUsers = MentionParser::usersFromText($comment->body);

        foreach ($mentionedUsers as $mentionedUser) {
            NotificationHelper::create(
                recipient: $mentionedUser,
                actor: $request->user(),
                type: 'mentioned_in_comment',
                tweet: $tweet,
                comment: $comment,
            );
        }

        $botUsername = config('app.ai_bot_username', 'ai_bot');
        $mentionedUsernames = MentionParser::usernamesFromText($comment->body);

        if (in_array($botUsername, $mentionedUsernames, true)) {
            GenerateAiBotReply::dispatch(
                tweetId: $tweet->id,
                commentId: $comment->id,
                actorId: $request->user()->id,
                contextType: 'comment'
            );
        }

        return redirect()->back()->withFragment('tweet-' . $tweet->id);
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);

        $tweetId = $comment->tweet_id;

        $comment->delete();

        return redirect()->back()->withFragment('tweet-' . $tweetId);
    }

    public function list(Tweet $tweet)
    {
        $tweet->load(['comments.user']);

        return response()->json([
            'html' => view('components.comment-list', ['tweet' => $tweet])->render(),
            'count' => $tweet->comments->count(),
        ]);
    }
}