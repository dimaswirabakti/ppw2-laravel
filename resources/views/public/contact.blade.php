<x-layouts.app title="Kontak">
    <x-ui.page-header title="Kontak" description="Kirim pesan lewat formulir ini. Dibalas lewat email yang kamu isi." />

    <form method="POST" action="{{ route('contact.store') }}" class="mt-8 max-w-xl space-y-6">
        @csrf

        <x-ui.form-errors />

        <x-ui.card class="space-y-5">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.field name="name" label="Nama">
                    <x-ui.input name="name" autocomplete="name" required />
                </x-ui.field>
                <x-ui.field name="email" label="Email">
                    <x-ui.input name="email" type="email" autocomplete="email" required />
                </x-ui.field>
            </div>
            <x-ui.field name="subject" label="Subjek" :optional="true">
                <x-ui.input name="subject" />
            </x-ui.field>
            <x-ui.field name="message" label="Pesan" hint="Minimal 10 karakter.">
                <x-ui.textarea name="message" rows="6" required />
            </x-ui.field>
        </x-ui.card>

        <x-ui.button type="submit" data-loading-text="Mengirim...">
            <x-ui.icon name="mail" class="size-4" />Kirim pesan
        </x-ui.button>
    </form>
</x-layouts.app>
