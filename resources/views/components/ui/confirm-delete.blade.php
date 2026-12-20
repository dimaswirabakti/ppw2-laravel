{{-- A trigger button plus a confirmation dialog that submits a DELETE request. --}}
@props(['action', 'title' => 'Hapus data ini?', 'message' => 'Tindakan ini tidak bisa dibatalkan.', 'label' => 'Hapus'])

@php($dialogId = 'confirm-'.\Illuminate\Support\Str::random(8))

<x-ui.button type="button" variant="ghost" :data-dialog-open="$dialogId" {{ $attributes }}>
    <x-ui.icon name="trash" class="size-4" />
    {{ $label }}
</x-ui.button>

<x-ui.modal :id="$dialogId" :title="$title">
    {{ $message }}
    <x-slot:footer>
        <x-ui.button variant="secondary" data-dialog-close>Batal</x-ui.button>
        <form method="POST" action="{{ $action }}">
            @csrf
            @method('DELETE')
            <x-ui.button type="submit" variant="danger" data-loading-text="Menghapus...">Ya, hapus</x-ui.button>
        </form>
    </x-slot:footer>
</x-ui.modal>
