@php
    use Illuminate\Support\Facades\Auth;
@endphp

<nav class="bg-kittyPink text-white shadow backdrop-blur-md">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 text-white">

            <div class="flex items-center space-x-6">
                <a href="{{ route('posts.index') }}" class="font-bold text-lg tracking-tight">
                    mini blog
                </a>

            </div>

            <div class="flex items-center space-x-4 text-sm">
                @auth
                    <span class="font-medium">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="px-3 py-1 rounded-full border border-white/40 hover:bg-white/20 transition">
                            logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3 py-1 rounded-full border border-white/40 hover:bg-white/20 transition">
                        login
                    </a>
                @endauth
            </div>

        </div>
    </div>
</nav>
