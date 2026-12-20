{{-- Standalone layout for error pages: it never touches the session or the database. --}}
@props(['code', 'title', 'message'])

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col items-center justify-center px-4 py-10 text-center">
    <main id="main" class="w-full max-w-md">
        <x-ui.logo />
        <p class="mt-10 text-sm font-medium text-accent">Kode {{ $code }}</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-ink">{{ $title }}</h1>
        <p class="mt-3 text-base text-muted">{{ $message }}</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <x-ui.button :href="url('/')">Ke beranda</x-ui.button>
            {{ $slot }}
        </div>
    </main>
</body>
</html>
