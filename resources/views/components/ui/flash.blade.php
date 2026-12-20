{{-- The wrapper is always rendered so screen readers announce messages that appear after a redirect. --}}
<div aria-live="polite" class="space-y-3">
    @if (session('success'))
        <x-ui.alert type="success">{{ session('success') }}</x-ui.alert>
    @endif
    @if (session('error'))
        <x-ui.alert type="danger">{{ session('error') }}</x-ui.alert>
    @endif
</div>
