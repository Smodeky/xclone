<div class="mt-4 space-y-3">
    @foreach ($tweet->comments as $comment)
        <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-4">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-start gap-3">
                    <x-avatar :user="$comment->user" size="36" />

                    <div>
                        <div class="text-sm font-semibold text-zinc-900">
                            {{ $comment->user->name }}
                        </div>
                        <div class="text-xs text-zinc-500">
                            {{ '@' . $comment->user->username }} · {{ $comment->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>

                @can('delete', $comment)
                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" data-async-form data-tweet-id="{{ $tweet->id }}">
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

            <div class="mt-3 text-sm text-zinc-800 whitespace-pre-line break-words overflow-hidden">
                {!! \App\Support\MentionParser::linkify($comment->body) !!}
            </div>
        </div>
    @endforeach
</div>