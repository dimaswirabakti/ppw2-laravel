@props(['title' => null])

@php
    $links = [
        ['home', 'Beranda', 'home'],
        ['projects.index', 'Proyek', 'projects.*'],
        ['about', 'Tentang', 'about'],
        ['contact.create', 'Kontak', 'contact.*'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | ' : '' }}{{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col">
    <a href="#main" class="sr-only rounded-md bg-ink px-4 py-3 text-white focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50">Lompat ke konten</a>

    <header class="border-b border-line bg-surface">
        <div class="mx-auto flex w-full max-w-5xl items-center justify-between gap-4 px-4 py-2 sm:px-6">
            <x-ui.logo />

            <nav aria-label="Menu utama" class="hidden items-center gap-1 md:flex">
                @foreach ($links as [$route, $label, $pattern])
                    <x-ui.nav-link :href="route($route)" :active="request()->routeIs($pattern)">{{ $label }}</x-ui.nav-link>
                @endforeach
            </nav>

            <div class="hidden items-center gap-2 md:flex">
                @auth
                    <x-ui.button :href="route('panel.dashboard')" variant="secondary">Panel</x-ui.button>
                @else
                    <x-ui.button :href="route('login')" variant="secondary">Masuk</x-ui.button>
                @endauth
            </div>

            <details class="relative md:hidden">
                <summary class="flex size-11 cursor-pointer items-center justify-center rounded-md border border-line-strong text-ink" aria-label="Buka menu">
                    <x-ui.icon name="menu" />
                </summary>
                <nav aria-label="Menu utama (ponsel)" class="absolute right-0 z-40 mt-2 w-56 space-y-1 rounded-lg border border-line bg-surface p-2 shadow-dialog">
                    @foreach ($links as [$route, $label, $pattern])
                        <x-ui.nav-link :href="route($route)" :active="request()->routeIs($pattern)">{{ $label }}</x-ui.nav-link>
                    @endforeach
                    @auth
                        <x-ui.nav-link :href="route('panel.dashboard')">Panel</x-ui.nav-link>
                    @else
                        <x-ui.nav-link :href="route('login')">Masuk</x-ui.nav-link>
                    @endauth
                </nav>
            </details>
        </div>
    </header>

    <main id="main" class="mx-auto w-full max-w-5xl flex-1 px-4 py-10 sm:px-6 sm:py-14">
        <x-ui.flash class="mb-6" />
        {{ $slot }}
    </main>

    <footer class="border-t border-line bg-surface">
        <div class="mx-auto flex w-full max-w-5xl flex-wrap items-center justify-between gap-2 px-4 py-6 text-sm text-muted sm:px-6">
            <p>&copy; {{ date('Y') }} dwb</p>
            <p>Mahasiswa D4 Teknik Rekayasa Perangkat Lunak, UGM</p>
        </div>
    </footer>
</body>
</html>
