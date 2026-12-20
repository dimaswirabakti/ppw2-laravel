<x-layouts.auth title="Daftar" heading="Buat akun" description="Akun baru bisa membuat project sendiri.">
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <x-ui.form-errors />

        <x-ui.field name="name" label="Nama">
            <x-ui.input name="name" autocomplete="name" required autofocus />
        </x-ui.field>

        <x-ui.field name="email" label="Email">
            <x-ui.input name="email" type="email" autocomplete="email" required />
        </x-ui.field>

        <x-ui.field name="password" label="Password" hint="Minimal 8 karakter, berisi huruf dan angka.">
            <x-ui.input name="password" type="password" autocomplete="new-password" required />
        </x-ui.field>

        <x-ui.field name="password_confirmation" label="Ulangi password">
            <x-ui.input name="password_confirmation" type="password" autocomplete="new-password" required />
        </x-ui.field>

        <x-ui.button type="submit" class="w-full" data-loading-text="Memproses...">Daftar</x-ui.button>
    </form>

    <x-slot:footer>
        Sudah punya akun? <a href="{{ route('login') }}" class="font-medium text-accent underline-offset-4 hover:underline">Masuk</a>
    </x-slot:footer>
</x-layouts.auth>
