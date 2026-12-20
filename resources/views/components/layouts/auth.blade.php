@props(['title' => null, 'heading', 'description' => null])

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | ' : '' }}{{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col items-center justify-center px-4 py-10">
    <a href="#main" class="sr-only rounded-md bg-ink px-4 py-3 text-white focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50">Lompat ke konten</a>

    <div class="w-full max-w-sm">
        <div class="mb-8 text-center">
            <x-ui.logo />
        </div>

        <main id="main">
            <x-ui.card>
                <h1 class="text-xl font-semibold text-ink">{{ $heading }}</h1>
                @if ($description)
                    <p class="mt-1 text-sm text-muted">{{ $description }}</p>
                @endif

                <x-ui.flash class="mt-5" />

                <div class="mt-6">{{ $slot }}</div>
            </x-ui.card>
        </main>

        @isset($footer)
            <p class="mt-6 text-center text-sm text-muted">{{ $footer }}</p>
        @endisset
    </div>
</body>
</html>
