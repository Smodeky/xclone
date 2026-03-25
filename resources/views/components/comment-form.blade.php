<form method="POST" action="{{ route('comments.store', $tweet) }}" class="mt-4" data-async-form data-tweet-id="{{ $tweet->id }}">
    @csrf

    <div class="flex flex-col gap-3">
        <textarea
            name="body"
            rows="2"
            class="w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-800"
            placeholder="Write a comment..."
        >{{ old('body') }}</textarea>

        <p class="hidden text-sm text-red-600 js-form-error"></p>

        <div class="flex justify-end">
            <button
                type="submit"
                class="inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-500"
            >
                Comment
            </button>
        </div>
    </div>
</form>