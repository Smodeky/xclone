@props(['user', 'size' => 40])

<img
    src="{{ $user->avatar_url }}"
    alt="{{ $user->name }}"
    width="{{ $size }}"
    height="{{ $size }}"
    class="rounded-full object-cover border border-zinc-200"
>