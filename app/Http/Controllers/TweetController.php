<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTweetRequest;
use App\Jobs\GenerateAiBotReply;
use App\Models\Tweet;
use App\Support\MentionParser;
use App\Support\NotificationHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TweetController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $user = auth()->user();

        $tweets = $user->timeline();
        $following = $user->follows()->take(10)->get();

        return view('tweets.index', [
            'tweets' => $tweets,
            'following' => $following,
        ]);
    }

    public function store(StoreTweetRequest $request): RedirectResponse
    {
        $tweet = $request->user()->tweets()->create([
            'body' => $request->validated('body'),
        ]);

        $mentionedUsers = MentionParser::usersFromText($tweet->body);

        foreach ($mentionedUsers as $mentionedUser) {
            NotificationHelper::create(
                recipient: $mentionedUser,
                actor: $request->user(),
                type: 'mentioned_in_tweet',
                tweet: $tweet,
            );
        }

        $botUsername = config('app.ai_bot_username', 'ai_bot');
        $mentionedUsernames = MentionParser::usernamesFromText($tweet->body);

        if (in_array($botUsername, $mentionedUsernames, true)) {
            GenerateAiBotReply::dispatch(
                tweetId: $tweet->id,
                commentId: null,
                actorId: $request->user()->id,
                contextType: 'tweet'
            );
        }

        return redirect()->route('tweets.index')->withFragment('tweet-' . $tweet->id);
    }

    public function destroy(Tweet $tweet): RedirectResponse
    {
        $this->authorize('delete', $tweet);

        $tweet->delete();

        return back();
    }

    public function card(Tweet $tweet)
    {
        $tweet = Tweet::query()
            ->whereKey($tweet->id)
            ->with(['user', 'comments.user'])
            ->withLikes()
            ->firstOrFail();

        return response()->json([
            'html' => view('tweets._tweet', ['tweet' => $tweet])->render(),
        ]);
    }
}