<x-app-layout>
    <div class="min-h-screen bg-zinc-950 text-zinc-100">
        <div class="mx-auto grid max-w-7xl grid-cols-12 gap-8 px-6 py-8">
            <aside class="col-span-12 lg:col-span-3">
                <div class="sticky top-24">
                    <div class="pulse-card p-4">
                        <nav class="space-y-2">
                            <a href="{{ route('tweets.index') }}"
                               class="flex items-center rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('tweets.*') ? 'border border-emerald-800 bg-emerald-950 text-emerald-300' : 'text-zinc-300 hover:bg-zinc-800 hover:text-white' }}">
                                <span class="mr-3">🏠</span>
                                Home
                            </a>

                            <a href="{{ route('explore.index') }}"
                               class="flex items-center rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('explore.*') ? 'border border-emerald-800 bg-emerald-950 text-emerald-300' : 'text-zinc-300 hover:bg-zinc-800 hover:text-white' }}">
                                <span class="mr-3">🔎</span>
                                Explore
                            </a>

                            <a href="{{ route('profiles.show', auth()->user()) }}"
                               class="flex items-center rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('profiles.*') ? 'border border-emerald-800 bg-emerald-950 text-emerald-300' : 'text-zinc-300 hover:bg-zinc-800 hover:text-white' }}">
                                <span class="mr-3">👤</span>
                                Profile
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="pt-2">
                                @csrf
                                <button
                                    type="submit"
                                    class="flex w-full items-center rounded-2xl px-4 py-3 text-sm font-medium text-rose-400 transition hover:bg-zinc-800 hover:text-rose-300"
                                >
                                    <span class="mr-3">↪</span>
                                    Logout
                                </button>
                            </form>
                        </nav>
                    </div>
                </div>
            </aside>

            <main class="col-span-12 lg:col-span-6">
                <div class="space-y-6">
                    <div class="pulse-card p-6">
                        <form method="POST" action="{{ route('tweets.store') }}">
                            @csrf

                            <div class="flex items-start gap-4">
                                <x-avatar :user="auth()->user()" size="52" />

                                <div class="flex-1">
                                    <textarea
                                        id="body"
                                        name="body"
                                        rows="4"
                                        class="pulse-input"
                                        placeholder="What's happening?"
                                    >{{ old('body') }}</textarea>

                                    @error('body')
                                        <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
                                    @enderror

                                    <div class="mt-4 flex items-center justify-between">
                                        <div class="text-xs text-zinc-500">
                                            Share something with your timeline
                                        </div>

                                        <button type="submit" class="pulse-button">
                                            Publish
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="pulse-card overflow-hidden">
                        @forelse ($tweets as $tweet)
                            <div class="{{ ! $loop->last ? 'border-b border-zinc-800' : '' }}">
                                @include('tweets._tweet', ['tweet' => $tweet])
                            </div>
                        @empty
                            <div class="p-6 text-zinc-400">
                                No posts yet.
                            </div>
                        @endforelse

                        <div class="border-t border-zinc-800 px-6 py-5">
                            {{ $tweets->links() }}
                        </div>
                    </div>
                </div>
            </main>

            <aside class="col-span-12 lg:col-span-3">
                <div class="sticky top-24">
                    <div class="pulse-card overflow-hidden">
                        <div class="border-b border-zinc-800 px-5 py-4">
                            <h2 class="text-lg font-semibold text-white">Following</h2>
                        </div>

                        <div>
                            @forelse ($following as $followedUser)
                                <a href="{{ route('profiles.show', $followedUser) }}"
                                   class="flex items-center gap-4 border-b border-zinc-800 px-5 py-4 transition hover:bg-zinc-800/70 last:border-b-0">
                                    <x-avatar :user="$followedUser" size="44" />

                                    <div class="min-w-0">
                                        <div class="truncate text-sm font-medium text-white">
                                            {{ $followedUser->name }}
                                        </div>
                                        <div class="truncate text-sm text-zinc-400">
                                            {{ '@' . $followedUser->username }}
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="px-5 py-6 text-sm text-zinc-500">
                                    You are not following anyone yet.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>