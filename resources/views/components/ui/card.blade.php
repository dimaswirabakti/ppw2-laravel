@props(['padded' => true])

<div {{ $attributes->class(['rounded-lg border border-line bg-surface', 'p-5 sm:p-6' => $padded]) }}>{{ $slot }}</div>
