<div id="tweet-{{ $tweet->id }}" class="bg-white shadow rounded-xl p-6">
    <div class="flex items-start justify-between gap-4">
        <div class="flex items-start gap-4">
            <x-avatar :user="$tweet->user" size="48" />

            <div>
                <a href="{{ route('profiles.show', $tweet->user) }}" class="font-semibold text-zinc-900 hover:underline">
                    {{ $tweet->user->name }}
                </a>

                <div class="text-sm text-zinc-500">
                    {{ '@' . $tweet->user->username }}
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="text-xs text-zinc-400">
                {{ $tweet->created_at->diffForHumans() }}
            </div>

            @can('delete', $tweet)
                <form method="POST" action="{{ route('tweets.destroy', $tweet) }}" data-async-delete-tweet data-tweet-id="{{ $tweet->id }}">
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="text-xs font-medium text-red-600 hover:text-red-500"
                    >
                        Delete
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <div class="mt-4 text-zinc-800 whitespace-pre-line break-words [overflow-wrap:anywhere]">
        {!! \App\Support\MentionParser::linkify($tweet->body) !!}
    </div>

    @auth
        <div class="mt-4">
            @include('components.like-buttons', ['tweet' => $tweet])
        </div>

        <details class="mt-4 rounded-xl border border-zinc-200 bg-zinc-50 js-comments-details" data-tweet-id="{{ $tweet->id }}">
            <summary class="cursor-pointer list-none px-4 py-3 text-sm font-medium text-zinc-700">
                <span class="js-comments-count">Comments ({{ $tweet->comments->count() }})</span>
            </summary>

            <div class="border-t border-zinc-200 px-4 py-4">
                @include('components.comment-form', ['tweet' => $tweet])

                <div class="js-comments-list">
                    @include('components.comment-list', ['tweet' => $tweet])
                </div>
            </div>
        </details>
    @endauth
</div>