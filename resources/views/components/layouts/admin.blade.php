@props(['title' => null, 'breadcrumbs' => []])

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | ' : '' }}{{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full lg:flex">
    <a href="#main" class="sr-only rounded-md bg-ink px-4 py-3 text-white focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50">Lompat ke konten</a>

    {{-- Desktop sidebar --}}
    <aside class="hidden w-64 shrink-0 border-r border-line bg-surface lg:flex lg:min-h-screen lg:flex-col">
        <div class="px-4 py-3"><x-ui.logo /></div>
        <nav aria-label="Menu panel" class="flex-1 overflow-y-auto px-3 py-4">
            <x-layouts.admin-nav />
        </nav>
        <div class="space-y-1 border-t border-line p-3">
            <p class="truncate px-3 text-sm font-medium text-ink">{{ auth()->user()->name }}</p>
            <p class="truncate px-3 pb-2 text-xs text-muted">{{ auth()->user()->role->label() }}</p>
            <x-ui.nav-link :href="route('home')"><x-ui.icon name="external" class="size-5" />Lihat situs</x-ui.nav-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex min-h-11 w-full cursor-pointer items-center gap-2 rounded-md px-3 text-sm font-medium text-muted hover:bg-line/60 hover:text-ink">
                    <x-ui.icon name="log-out" class="size-5" />Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="min-w-0 flex-1">
        {{-- Mobile top bar --}}
        <header class="border-b border-line bg-surface lg:hidden">
            <div class="flex items-center justify-between gap-4 px-4 py-2">
                <x-ui.logo />
                <details class="relative">
                    <summary class="flex size-11 cursor-pointer items-center justify-center rounded-md border border-line-strong text-ink" aria-label="Buka menu">
                        <x-ui.icon name="menu" />
                    </summary>
                    <div class="absolute right-0 z-40 mt-2 w-64 rounded-lg border border-line bg-surface p-3 shadow-dialog">
                        <nav aria-label="Menu panel (ponsel)">
                            <x-layouts.admin-nav />
                        </nav>
                        <div class="mt-4 space-y-1 border-t border-line pt-3">
                            <p class="truncate px-3 text-sm font-medium text-ink">{{ auth()->user()->name }}</p>
                            <x-ui.nav-link :href="route('home')"><x-ui.icon name="external" class="size-5" />Lihat situs</x-ui.nav-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex min-h-11 w-full cursor-pointer items-center gap-2 rounded-md px-3 text-sm font-medium text-muted hover:bg-line/60 hover:text-ink">
                                    <x-ui.icon name="log-out" class="size-5" />Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </details>
            </div>
        </header>

        <main id="main" class="mx-auto w-full max-w-5xl px-4 py-8 sm:px-6 lg:py-10">
            @if ($breadcrumbs)
                <x-ui.breadcrumb :items="$breadcrumbs" />
            @endif
            <x-ui.flash class="my-4" />
            <div class="space-y-8 @if (! $breadcrumbs) mt-0 @else mt-5 @endif">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
