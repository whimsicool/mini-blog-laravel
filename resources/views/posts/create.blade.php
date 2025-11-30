<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            create new post
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-6 rounded shadow">
                @csrf

                <div>
                    <label class="block text-sm font-semibold mb-1">title</label>
                    <input type="text" name="title"
                           value="{{ old('title') }}"bocchi
                           class="w-full border px-3 py-2 rounded">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">body</label>
                    <textarea name="body" rows="6"
                              class="w-full border px-3 py-2 rounded">{{ old('body') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">cover image (optional)</label>
                    <input type="file" name="cover_image" class="block w-full">
                </div>

                <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    save
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
