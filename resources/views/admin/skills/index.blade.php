<x-layouts.admin title="Skill">
    <x-ui.page-header title="Skill" description="Daftar skill tampil di beranda dan halaman tentang. Nama bisa diubah." />

    <x-ui.table>
        <x-slot:head>
            <th scope="col">Nama</th>
            <th scope="col"><span class="sr-only">Aksi</span></th>
        </x-slot:head>
        @foreach ($skills as $skill)
            <tr>
                <td class="font-medium text-ink"><a href="{{ route('admin.skills.edit', $skill) }}" class="underline-offset-4 hover:underline">{{ $skill->name }}</a></td>
                <td class="text-right">
                    <x-ui.button :href="route('admin.skills.edit', $skill)" variant="ghost"><x-ui.icon name="pencil" class="size-4" />Ubah</x-ui.button>
                </td>
            </tr>
        @endforeach
    </x-ui.table>
</x-layouts.admin>
