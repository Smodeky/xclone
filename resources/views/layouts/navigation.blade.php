<nav class="border-b border-zinc-800 bg-zinc-950/90 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
        <a href="{{ auth()->check() ? route('tweets.index') : route('home') }}" class="flex items-center gap-3">
            <span class="text-xl">🐦</span>
            <span class="text-2xl font-bold tracking-tight text-white">Pulse</span>
        </a>

        @auth
            <div class="flex items-center gap-4">
                <a href="{{ route('notifications.index') }}"
                   class="relative text-sm font-medium text-zinc-300 hover:text-white">
                    Notifications

                    @if (auth()->user()->unreadNotifications()->count() > 0)
                        <span class="ml-2 inline-flex min-w-[20px] items-center justify-center rounded-full bg-rose-600 px-2 py-0.5 text-xs font-semibold text-white">
                            {{ auth()->user()->unreadNotifications()->count() }}
                        </span>
                    @endif
                </a>
            </div>
        @endauth
    </div>
</nav>