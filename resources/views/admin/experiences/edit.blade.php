<x-layouts.admin title="Ubah pengalaman" :breadcrumbs="[['label' => 'Pengalaman', 'href' => route('admin.experiences.index')], ['label' => $experience->position]]">
    <x-ui.page-header title="Ubah pengalaman" />
    @include('admin.experiences._form', ['action' => route('admin.experiences.update', $experience)])
</x-layouts.admin>
