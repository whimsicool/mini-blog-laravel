<x-app-layout>
    

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-between items-center mb-4">
                <h1 class="text-2xl font-bold">all posts</h1>
                @auth
                    <a href="{{ route('posts.create') }}"
                       class="bg-kittyPurple text-white px-4 py-2 rounded transform transition-transform duration-300 hover:scale-110"
>

                        + new post
                    </a>
                @endauth
            </div>

            @foreach ($posts as $post)
                <div class="bg-white shadow rounded mb-4 overflow-hidden transform transition-transform duration-300 hover:scale-105">
                    @if ($post->cover_image)
                        <img src="{{ asset('storage/'.$post->cover_image) }}" class="w-full max-h-80 object-cover">
                    @endif

                    <div class="p-4">
                        <h2 class="text-xl font-semibold mb-1">
                            <a href="{{ route('posts.show', $post) }}" class="hover:underline">
                                {{ $post->title }}
                            </a>
                        </h2>
                        <p class="text-gray-600 mb-2">
                            {{ Str::limit($post->body, 150) }}
                        </p>
                        <p class="text-xs text-gray-500">
                            by {{ $post->user->name }} · {{ $post->created_at->diffForHumans() }}
                        </p>

                        <div class="flex items-center gap-2 mt-3">
                            @auth
                                <button
                                    class="btn-like text-sm border px-2 py-1 rounded flex items-center gap-1"
                                    data-id="{{ $post->id }}">
                                    ❤︎
                                    <span class="like-count">{{ $post->likes_count }}</span>
                                </button>

                                @can('update', $post)
                                    <a href="{{ route('posts.edit', $post) }}"
                                       class="text-xs bg-purple-500 text-white px-2 py-1 rounded">
                                        edit
                                    </a>
                                @endcan

                                @can('delete', $post)
                                    <form action="{{ route('posts.destroy', $post) }}"
                                          method="POST"
                                          onsubmit="return confirm('are you sure you want to delete this?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-xs bg-purple-500 text-white px-2 py-1 rounded">
                                            delete
                                        </button>
                                    </form>
                                @endcan
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.btn-like').forEach(btn => {
            btn.addEventListener('click', async () => {
                const postId = btn.dataset.id;

                const res = await fetch(`/posts/${postId}/like`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                });

                if (!res.ok) return;

                const data = await res.json();
                if (data.success) {
                    btn.querySelector('.like-count').textContent = data.likes_count;
                }
            });
        });
    });
    </script>
</x-app-layout>
