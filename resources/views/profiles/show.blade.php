<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">
        <div class="bg-white shadow rounded-xl p-6 mb-6">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <x-avatar :user="$user" size="72" />

                    <div>
                        <h1 class="text-2xl font-bold text-zinc-900">{{ $user->name }}</h1>
                        <p class="text-zinc-500">{{ '@' . $user->username }}</p>
                        <p class="text-zinc-500 mt-1">{{ $user->email }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        @if (auth()->user()->is($user))
                            <a
                                href="{{ route('profiles.edit', $user) }}"
                                class="px-4 py-2 rounded-lg border text-sm"
                            >
                                Edit Profile
                            </a>
                        @else
                            @include('components.follow-button', ['user' => $user])
                        @endif
                    @endauth
                </div>
            </div>
        </div>

        <div class="space-y-4">
            @forelse ($tweets as $tweet)
                @include('tweets._tweet', ['tweet' => $tweet])
            @empty
                <div class="bg-white shadow rounded-xl p-6 text-gray-600">
                    This user has no tweets yet.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $tweets->links() }}
        </div>
    </div>
</x-app-layout>