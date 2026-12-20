<x-mail::message>
# Pesan baru dari formulir kontak

**Nama:** {{ $contact->name }}
**Email:** {{ $contact->email }}
**Subjek:** {{ $contact->subject ?: '-' }}

{{ $contact->message }}

<x-mail::button :url="route('admin.messages.show', $contact)">
Buka di panel
</x-mail::button>
</x-mail::message>
