{{-- Pass column headings in the "head" slot as <th scope="col"> cells and rows in the default slot. --}}
<div class="relative overflow-x-auto rounded-lg border border-line bg-surface">
    <table {{ $attributes->class('w-full min-w-[36rem] text-left text-sm') }}>
        <thead class="border-b border-line bg-canvas text-xs font-medium uppercase tracking-wide text-muted">
            <tr class="[&>th]:px-4 [&>th]:py-3">{{ $head }}</tr>
        </thead>
        <tbody class="divide-y divide-line [&_td]:px-4 [&_td]:py-3">
            {{ $slot }}
        </tbody>
    </table>
</div>
