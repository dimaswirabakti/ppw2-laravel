@props(['href' => null])

<a href="{{ $href ?? route('home') }}" {{ $attributes->class('inline-flex min-h-11 items-center rounded-sm text-lg font-semibold tracking-tight text-ink') }}>
    dwb<span class="text-accent">.portfolio</span>
</a>
