<x-guest-layout>
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">

        <h1 class="text-2xl font-bold text-gray-900 mb-2 text-center">
            welcome back ⸜(｡˃ ᵕ ˂ )⸝♡
        </h1>
        <p class="text-gray-500 text-center mb-6">
            login to continue
        </p>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-600 text-xs" />
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-600 text-xs" />
            </div>

            <!-- Remember Me -->
            <label class="flex items-center mb-4 text-sm text-gray-600">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    name="remember"
                >
                <span class="ml-2">remember me</span>
            </label>

            <div class="flex items-center justify-between mb-6">
                @if (Route::has('password.request'))
                    <a class="text-sm text-gray-500 hover:text-gray-800"
                       href="{{ route('password.request') }}">
                        forgot password?
                    </a>
                @endif
            </div>

            <button
                class="w-full bg-kittyPurple text-white py-2.5 rounded-lg font-semibold transition">
                log in
            </button>

            <div class="text-center mt-4">
    <span class="text-sm text-gray-600">don’t have an account?</span>
    <a href="{{ route('register') }}"
       class="text-sm font-semibold text-kittyPink ml-1">
        create one
    </a>
</div>

        </form>

    </div>
</x-guest-layout>
