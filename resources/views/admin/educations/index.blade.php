<x-layouts.admin title="Pendidikan">
    <x-ui.page-header title="Pendidikan" description="Tampil di halaman tentang, terbaru di atas.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.educations.create')"><x-ui.icon name="plus" class="size-4" />Tambah</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($educations->isEmpty())
        <x-ui.empty-state icon="graduation" title="Belum ada data pendidikan">
            <x-ui.button :href="route('admin.educations.create')">Tambah pendidikan</x-ui.button>
        </x-ui.empty-state>
    @else
        <x-ui.table>
            <x-slot:head>
                <th scope="col">Institusi</th>
                <th scope="col">Jenjang</th>
                <th scope="col">Tahun</th>
                <th scope="col"><span class="sr-only">Aksi</span></th>
            </x-slot:head>
            @foreach ($educations as $education)
                <tr>
                    <td class="font-medium text-ink"><a href="{{ route('admin.educations.edit', $education) }}" class="underline-offset-4 hover:underline">{{ $education->institution }}</a></td>
                    <td class="text-muted">{{ $education->degree }}{{ $education->major ? ', '.$education->major : '' }}</td>
                    <td class="whitespace-nowrap text-muted">{{ $education->start_year }} - {{ $education->end_year ?? 'sekarang' }}</td>
                    <td>
                        <div class="flex justify-end gap-1">
                            <x-ui.button :href="route('admin.educations.edit', $education)" variant="ghost"><x-ui.icon name="pencil" class="size-4" />Ubah</x-ui.button>
                            <x-ui.confirm-delete :action="route('admin.educations.destroy', $education)" title="Hapus data pendidikan ini?" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-ui.table>
    @endif
</x-layouts.admin>
