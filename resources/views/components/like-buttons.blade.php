@php
    $userReaction = auth()->user()?->likes()
        ->where('tweet_id', $tweet->id)
        ->first();

    $liked = $userReaction?->liked === true;
    $disliked = $userReaction?->liked === false;
@endphp

<div class="flex items-center gap-3">
    <form method="POST" action="{{ route('tweets.like', $tweet) }}" data-async-form data-tweet-id="{{ $tweet->id }}">
        @csrf

        <button
            type="submit"
            class="inline-flex items-center rounded-xl border px-3 py-2 text-sm font-medium transition
            {{ $liked
                ? 'border-indigo-500 bg-indigo-600 text-white'
                : 'border-zinc-300 bg-white text-zinc-800 hover:bg-zinc-100' }}"
        >
            👍 Like ({{ $tweet->likes_count ?? 0 }})
        </button>
    </form>

    <form method="POST" action="{{ route('tweets.dislike', $tweet) }}" data-async-form data-tweet-id="{{ $tweet->id }}">
        @csrf

        <button
            type="submit"
            class="inline-flex items-center rounded-xl border px-3 py-2 text-sm font-medium transition
            {{ $disliked
                ? 'border-rose-500 bg-rose-600 text-white'
                : 'border-zinc-300 bg-white text-zinc-800 hover:bg-zinc-100' }}"
        >
            👎 Dislike ({{ $tweet->dislikes_count ?? 0 }})
        </button>
    </form>
</div>