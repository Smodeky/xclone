<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 px-4">
        <div class="bg-white shadow rounded-xl p-6">
            <h1 class="text-2xl font-bold mb-6">Edit Profile</h1>

            <form method="POST" action="{{ route('profiles.update', $user) }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border-gray-300">
                        @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" class="w-full rounded-lg border-gray-300">
                        @error('username') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-lg border-gray-300">
                        @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Avatar</label>
                        <input type="file" name="avatar" class="w-full">
                        @error('avatar') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">New password</label>
                        <input type="password" name="password" class="w-full rounded-lg border-gray-300">
                        @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm password</label>
                        <input type="password" name="password_confirmation" class="w-full rounded-lg border-gray-300">
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white">
                            Save
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>