<x-layouts.admin title="Pengalaman">
    <x-ui.page-header title="Pengalaman" description="Tampil di halaman tentang, terbaru di atas.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.experiences.create')"><x-ui.icon name="plus" class="size-4" />Tambah</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($experiences->isEmpty())
        <x-ui.empty-state icon="briefcase" title="Belum ada pengalaman">
            <x-ui.button :href="route('admin.experiences.create')">Tambah pengalaman</x-ui.button>
        </x-ui.empty-state>
    @else
        <x-ui.table>
            <x-slot:head>
                <th scope="col">Posisi</th>
                <th scope="col">Organisasi</th>
                <th scope="col">Periode</th>
                <th scope="col"><span class="sr-only">Aksi</span></th>
            </x-slot:head>
            @foreach ($experiences as $experience)
                <tr>
                    <td class="font-medium text-ink"><a href="{{ route('admin.experiences.edit', $experience) }}" class="underline-offset-4 hover:underline">{{ $experience->position }}</a></td>
                    <td class="text-muted">{{ $experience->company }}</td>
                    <td class="whitespace-nowrap text-muted">
                        {{ $experience->start_date->translatedFormat('M Y') }} - {{ $experience->end_date?->translatedFormat('M Y') ?? 'sekarang' }}
                    </td>
                    <td>
                        <div class="flex justify-end gap-1">
                            <x-ui.button :href="route('admin.experiences.edit', $experience)" variant="ghost"><x-ui.icon name="pencil" class="size-4" />Ubah</x-ui.button>
                            <x-ui.confirm-delete :action="route('admin.experiences.destroy', $experience)" title="Hapus pengalaman ini?" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-ui.table>
    @endif
</x-layouts.admin>
