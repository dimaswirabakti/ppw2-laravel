<form method="POST" action="{{ $action }}" class="max-w-2xl space-y-6">
    @csrf
    @if ($experience->exists)
        @method('PUT')
    @endif

    <x-ui.form-errors />

    <x-ui.card class="space-y-5">
        <x-ui.field name="position" label="Posisi">
            <x-ui.input name="position" :value="$experience->position" required />
        </x-ui.field>
        <x-ui.field name="company" label="Organisasi atau perusahaan">
            <x-ui.input name="company" :value="$experience->company" required />
        </x-ui.field>
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field name="start_date" label="Mulai">
                <x-ui.input name="start_date" type="date" :value="$experience->start_date?->format('Y-m-d')" required />
            </x-ui.field>
            <x-ui.field name="end_date" label="Selesai" :optional="true" hint="Kosongkan bila masih berjalan.">
                <x-ui.input name="end_date" type="date" :value="$experience->end_date?->format('Y-m-d')" />
            </x-ui.field>
        </div>
        <x-ui.field name="description" label="Deskripsi" :optional="true">
            <x-ui.textarea name="description" :value="$experience->description" rows="5" />
        </x-ui.field>
    </x-ui.card>

    <div class="flex gap-3">
        <x-ui.button type="submit" data-loading-text="Menyimpan...">Simpan</x-ui.button>
        <x-ui.button :href="route('admin.experiences.index')" variant="secondary">Batal</x-ui.button>
    </div>
</form>
