<x-layouts.admin title="Profil">
    <x-ui.page-header title="Profil" description="Ubah nama, email, atau password." />

    <form method="POST" action="{{ route('panel.profile.update') }}" class="max-w-xl space-y-6">
        @csrf
        @method('PUT')

        <x-ui.form-errors />

        <x-ui.card class="space-y-5">
            <x-ui.field name="name" label="Nama">
                <x-ui.input name="name" :value="$user->name" autocomplete="name" required />
            </x-ui.field>
            <x-ui.field name="email" label="Email">
                <x-ui.input name="email" type="email" :value="$user->email" autocomplete="email" required />
            </x-ui.field>
        </x-ui.card>

        <x-ui.card class="space-y-5">
            <p class="text-sm text-muted">Isi bagian ini hanya bila ingin mengganti password.</p>
            <x-ui.field name="current_password" label="Password saat ini" :optional="true">
                <x-ui.input name="current_password" type="password" autocomplete="current-password" />
            </x-ui.field>
            <x-ui.field name="password" label="Password baru" :optional="true" hint="Minimal 8 karakter, berisi huruf dan angka.">
                <x-ui.input name="password" type="password" autocomplete="new-password" />
            </x-ui.field>
            <x-ui.field name="password_confirmation" label="Ulangi password baru" :optional="true">
                <x-ui.input name="password_confirmation" type="password" autocomplete="new-password" />
            </x-ui.field>
        </x-ui.card>

        <x-ui.button type="submit" data-loading-text="Menyimpan...">Simpan</x-ui.button>
    </form>
</x-layouts.admin>
