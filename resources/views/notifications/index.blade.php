<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-zinc-900">Notifications</h1>

            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center rounded-xl border border-zinc-300 bg-white px-4 py-2 text-sm font-medium text-zinc-800 transition hover:bg-zinc-100"
                >
                    Mark all as read
                </button>
            </form>
        </div>

        <div class="space-y-4">
            @forelse ($notifications as $notification)
                <div class="rounded-xl border p-4 {{ $notification->isUnread() ? 'border-indigo-300 bg-indigo-50' : 'border-zinc-200 bg-white' }}">
                    <div class="text-sm text-zinc-800">
                        @php
                            $actorName = $notification->actor?->name ?? 'Someone';
                            $actorUsername = $notification->actor?->username ?? 'unknown';
                        @endphp

                        @if ($notification->type === 'tweet_liked')
                            <span class="font-semibold">{{ $actorName }}</span>
                            <span class="text-zinc-500">{{ '@' . $actorUsername }}</span>
                            liked your post.
                        @elseif ($notification->type === 'tweet_disliked')
                            <span class="font-semibold">{{ $actorName }}</span>
                            <span class="text-zinc-500">{{ '@' . $actorUsername }}</span>
                            disliked your post.
                        @elseif ($notification->type === 'mentioned_in_tweet')
                            <span class="font-semibold">{{ $actorName }}</span>
                            <span class="text-zinc-500">{{ '@' . $actorUsername }}</span>
                            mentioned you in a post.
                        @elseif ($notification->type === 'mentioned_in_comment')
                            <span class="font-semibold">{{ $actorName }}</span>
                            <span class="text-zinc-500">{{ '@' . $actorUsername }}</span>
                            mentioned you in a comment.
                        @endif
                    </div>

                    @if ($notification->tweet)
                        <div class="mt-2 text-sm text-zinc-500">
                            <a href="{{ route('profiles.show', $notification->tweet->user) }}" class="text-indigo-600 hover:underline">
                                View related post
                            </a>
                        </div>
                    @endif

                    <div class="mt-2 text-xs text-zinc-400">
                        {{ $notification->created_at->diffForHumans() }}
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-zinc-200 bg-white p-6 text-zinc-600">
                    No notifications yet.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    </div>
</x-app-layout>