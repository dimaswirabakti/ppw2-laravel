<x-layouts.admin title="Pesan masuk">
    <x-ui.page-header title="Pesan masuk" description="Pesan dari formulir kontak." />

    <x-ui.search-filter-bar :action="route('admin.messages.index')" :search="request('search', '')" placeholder="Nama, email, atau subjek" :active="$hasFilter">
        <div class="min-w-40">
            <label for="status" class="mb-1.5 block text-sm font-medium text-ink">Status</label>
            <x-ui.select name="status">
                <option value="">Semua</option>
                <option value="unread" @selected(request('status') === 'unread')>Belum dibaca</option>
            </x-ui.select>
        </div>
    </x-ui.search-filter-bar>

    @if ($messages->isEmpty())
        <x-ui.empty-state icon="inbox" :title="$hasFilter ? 'Tidak ada hasil' : 'Belum ada pesan'" :description="$hasFilter ? 'Coba kata kunci lain atau hapus filter.' : 'Pesan dari pengunjung akan muncul di sini.'" />
    @else
        <x-ui.table>
            <x-slot:head>
                <th scope="col">Pengirim</th>
                <th scope="col">Subjek</th>
                <th scope="col">Diterima</th>
                <th scope="col"><span class="sr-only">Aksi</span></th>
            </x-slot:head>
            @foreach ($messages as $message)
                <tr>
                    <td>
                        <p class="{{ $message->is_read ? 'text-ink' : 'font-semibold text-ink' }}"><a href="{{ route('admin.messages.show', $message) }}" class="underline-offset-4 hover:underline">{{ $message->name }}</a></p>
                        <p class="text-xs text-muted">{{ $message->email }}</p>
                    </td>
                    <td class="text-muted">
                        @unless ($message->is_read)
                            <x-ui.badge tone="accent" class="mr-1">Baru</x-ui.badge>
                        @endunless
                        {{ $message->subject ?: 'Tanpa subjek' }}
                    </td>
                    <td class="whitespace-nowrap text-muted">{{ $message->created_at->translatedFormat('j M Y') }}</td>
                    <td>
                        <div class="flex justify-end gap-1">
                            <x-ui.button :href="route('admin.messages.show', $message)" variant="ghost">Baca</x-ui.button>
                            <x-ui.confirm-delete :action="route('admin.messages.destroy', $message)" title="Hapus pesan ini?" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-ui.table>

        {{ $messages->links() }}
    @endif
</x-layouts.admin>
