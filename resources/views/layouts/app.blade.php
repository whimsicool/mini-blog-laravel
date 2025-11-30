<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50">
    {{-- wrapper utama, bg nya sekarang solid --}}
    <div class="min-h-screen bg-slate-50">
        {{-- navbar (gradientnya diatur di layouts/navigation.blade.php) --}}
        @include('layouts.navigation')

        @if (isset($header))
            <header class="bg-transparent">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-slate-900">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
