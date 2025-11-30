<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            post detail
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded overflow-hidden">
                @if ($post->cover_image)
                    <img src="{{ asset('storage/'.$post->cover_image) }}" class="w-full max-h-96 object-cover">
                @endif

                <div class="p-4">
                    <h1 class="text-3xl font-bold mb-2">{{ $post->title }}</h1>
                    <p class="text-sm text-gray-500 mb-4">
                        by {{ $post->user->name }} · {{ $post->created_at->toDayDateTimeString() }}
                    </p>
                    <div class="prose max-w-none mb-4">
                        {!! nl2br(e($post->body)) !!}
                    </div>

                    <p class="text-sm text-gray-600">
                        ♡ {{ $post->likes_count }} likes
                    </p>

                    <a href="{{ route('posts.index') }}" class="inline-block mt-4 text-blue-500 hover:underline">
                        ← back to posts
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
