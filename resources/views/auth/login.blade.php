<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white">Log in</h1>
        <p class="mt-2 text-sm text-zinc-400">Welcome back to Pulse.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-zinc-300">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="pulse-input">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-400" />
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-zinc-300">Password</label>
            <input id="password" name="password" type="password" required class="pulse-input">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-400" />
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-zinc-400">
                <input type="checkbox" name="remember" class="rounded border-zinc-700 bg-zinc-900 text-emerald-600">
                Remember me
            </label>

            @if (Route::has('password.request'))
                <a class="pulse-link text-sm" href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif
        </div>

        <button type="submit" class="pulse-button w-full">
            Log in
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-zinc-400">
        Don’t have an account?
        <a href="{{ route('register') }}" class="pulse-link">Create account</a>
    </div>
</x-guest-layout>