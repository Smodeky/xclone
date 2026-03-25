<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">
        <div class="bg-white shadow rounded-xl p-6">
            <h1 class="text-2xl font-bold mb-6">Explore Users</h1>

            <div class="space-y-4">
                @forelse ($users as $user)
                    <div class="flex items-center justify-between border rounded-lg p-4">
                        <div class="flex items-center gap-4">
                            <x-avatar :user="$user" size="48" />

                            <div>
                                <a href="{{ route('profiles.show', $user) }}" class="font-semibold hover:underline text-zinc-900">
                                    {{ $user->name }}
                                </a>
                                <div class="text-sm text-zinc-500">{{ '@' . $user->username }}</div>
                            </div>
                        </div>

                        @auth
                            @if (! auth()->user()->is($user))
                                @include('components.follow-button', ['user' => $user])
                            @endif
                        @endauth
                    </div>
                @empty
                    <p class="text-gray-600">No users found.</p>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>