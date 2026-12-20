<form method="POST" action="{{ $action }}" class="max-w-2xl space-y-6">
    @csrf
    @if ($education->exists)
        @method('PUT')
    @endif

    <x-ui.form-errors />

    <x-ui.card class="space-y-5">
        <x-ui.field name="institution" label="Institusi">
            <x-ui.input name="institution" :value="$education->institution" required />
        </x-ui.field>
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field name="degree" label="Jenjang" hint="Contoh: D4, S1, SMA.">
                <x-ui.input name="degree" :value="$education->degree" required />
            </x-ui.field>
            <x-ui.field name="major" label="Jurusan" :optional="true">
                <x-ui.input name="major" :value="$education->major" />
            </x-ui.field>
            <x-ui.field name="start_year" label="Tahun masuk">
                <x-ui.input name="start_year" type="number" inputmode="numeric" :value="$education->start_year" required />
            </x-ui.field>
            <x-ui.field name="end_year" label="Tahun lulus" :optional="true" hint="Kosongkan bila belum lulus.">
                <x-ui.input name="end_year" type="number" inputmode="numeric" :value="$education->end_year" />
            </x-ui.field>
        </div>
    </x-ui.card>

    <div class="flex gap-3">
        <x-ui.button type="submit" data-loading-text="Menyimpan...">Simpan</x-ui.button>
        <x-ui.button :href="route('admin.educations.index')" variant="secondary">Batal</x-ui.button>
    </div>
</form>
