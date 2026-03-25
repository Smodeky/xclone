@if (auth()->user()->isFollowing($user))
    <form method="POST" action="{{ route('profiles.unfollow', $user) }}">
        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="inline-flex items-center rounded-xl border border-zinc-300 bg-white px-4 py-2 text-sm font-medium text-zinc-800 transition hover:bg-zinc-100"
        >
            Unfollow
        </button>
    </form>
@else
    <form method="POST" action="{{ route('profiles.follow', $user) }}">
        @csrf

        <button
            type="submit"
            class="inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-500"
        >
            Follow
        </button>
    </form>
@endif