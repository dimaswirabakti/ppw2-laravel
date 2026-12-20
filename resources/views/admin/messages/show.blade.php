<x-layouts.admin title="Pesan" :breadcrumbs="[['label' => 'Pesan masuk', 'href' => route('admin.messages.index')], ['label' => $message->subject ?: 'Tanpa subjek']]">
    <x-ui.page-header :title="$message->subject ?: 'Tanpa subjek'" />

    <x-ui.card class="max-w-2xl space-y-5">
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-muted">Dari</dt>
                <dd class="mt-0.5 font-medium text-ink">{{ $message->name }}</dd>
            </div>
            <div>
                <dt class="text-muted">Email</dt>
                <dd class="mt-0.5 font-medium text-ink"><a href="mailto:{{ $message->email }}" class="underline underline-offset-4">{{ $message->email }}</a></dd>
            </div>
            <div>
                <dt class="text-muted">Diterima</dt>
                <dd class="mt-0.5 text-ink">{{ $message->created_at->translatedFormat('j F Y, H:i') }}</dd>
            </div>
        </dl>
        <div class="whitespace-pre-line border-t border-line pt-5 text-base text-ink">{{ $message->message }}</div>
    </x-ui.card>

    <div class="flex flex-wrap gap-3">
        <x-ui.button :href="route('admin.messages.index')" variant="secondary">Kembali</x-ui.button>
        <x-ui.confirm-delete :action="route('admin.messages.destroy', $message)" title="Hapus pesan ini?" />
    </div>
</x-layouts.admin>
