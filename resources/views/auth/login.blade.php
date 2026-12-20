<x-layouts.auth title="Masuk" heading="Masuk" description="Masuk untuk mengelola proyek.">
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <x-ui.form-errors />

        <x-ui.field name="email" label="Email">
            <x-ui.input name="email" type="email" autocomplete="email" required autofocus />
        </x-ui.field>

        <x-ui.field name="password" label="Password">
            <x-ui.input name="password" type="password" autocomplete="current-password" required />
        </x-ui.field>

        <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-ink">
            <input type="checkbox" name="remember" value="1" class="size-5 rounded-sm accent-accent">
            Ingat saya di perangkat ini
        </label>

        <x-ui.button type="submit" class="w-full" data-loading-text="Memproses...">Masuk</x-ui.button>
    </form>

    <x-slot:footer>
        Belum punya akun? <a href="{{ route('register') }}" class="font-medium text-accent underline-offset-4 hover:underline">Daftar</a>
    </x-slot:footer>
</x-layouts.auth>
