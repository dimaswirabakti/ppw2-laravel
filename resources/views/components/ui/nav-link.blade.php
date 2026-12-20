@props(['href', 'active' => false])

<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'flex min-h-11 items-center gap-2 rounded-md px-3 text-sm font-medium transition-colors',
        'bg-accent-soft text-accent' => $active,
        'text-muted hover:bg-line/60 hover:text-ink' => ! $active,
    ]) }}
>{{ $slot }}</a>
