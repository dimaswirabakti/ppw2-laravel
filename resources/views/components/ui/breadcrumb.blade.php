{{-- items: list of ['label' => string, 'href' => ?string]; the last item is the current page. --}}
@props(['items'])

<nav aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-1.5 text-sm text-muted">
        @foreach ($items as $item)
            <li class="flex items-center gap-1.5">
                @if (! $loop->first)
                    <x-ui.icon name="chevron-right" class="size-4 text-subtle" />
                @endif
                @if ($loop->last || empty($item['href']))
                    <span @if ($loop->last) aria-current="page" @endif class="{{ $loop->last ? 'font-medium text-ink' : '' }}">{{ $item['label'] }}</span>
                @else
                    <a href="{{ $item['href'] }}" class="rounded-sm underline-offset-4 hover:text-ink hover:underline">{{ $item['label'] }}</a>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
