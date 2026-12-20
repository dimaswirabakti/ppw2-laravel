<x-layouts.admin title="Tambah pengalaman" :breadcrumbs="[['label' => 'Pengalaman', 'href' => route('admin.experiences.index')], ['label' => 'Tambah']]">
    <x-ui.page-header title="Tambah pengalaman" />
    @include('admin.experiences._form', ['action' => route('admin.experiences.store')])
</x-layouts.admin>
