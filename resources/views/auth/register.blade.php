<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white">Create account</h1>
        <p class="mt-2 text-sm text-zinc-400">Join Pulse and start posting.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="mb-2 block text-sm font-medium text-zinc-300">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="pulse-input">
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-rose-400" />
        </div>

        <div>
            <label for="username" class="mb-2 block text-sm font-medium text-zinc-300">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" required class="pulse-input">
            <x-input-error :messages="$errors->get('username')" class="mt-2 text-sm text-rose-400" />
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-zinc-300">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="pulse-input">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-400" />
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-zinc-300">Password</label>
            <input id="password" name="password" type="password" required class="pulse-input">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-400" />
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-medium text-zinc-300">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="pulse-input">
        </div>

        <button type="submit" class="pulse-button w-full">
            Create account
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-zinc-400">
        Already have an account?
        <a href="{{ route('login') }}" class="pulse-link">Log in</a>
    </div>
</x-guest-layout>