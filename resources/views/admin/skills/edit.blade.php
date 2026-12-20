<x-layouts.admin title="Ubah skill" :breadcrumbs="[['label' => 'Skill', 'href' => route('admin.skills.index')], ['label' => $skill->name]]">
    <x-ui.page-header title="Ubah skill" />

    <form method="POST" action="{{ route('admin.skills.update', $skill) }}" class="max-w-xl space-y-6">
        @csrf
        @method('PUT')
        <x-ui.form-errors />
        <x-ui.card>
            <x-ui.field name="name" label="Nama">
                <x-ui.input name="name" :value="$skill->name" required />
            </x-ui.field>
        </x-ui.card>
        <div class="flex gap-3">
            <x-ui.button type="submit" data-loading-text="Menyimpan...">Simpan</x-ui.button>
            <x-ui.button :href="route('admin.skills.index')" variant="secondary">Batal</x-ui.button>
        </div>
    </form>
</x-layouts.admin>
