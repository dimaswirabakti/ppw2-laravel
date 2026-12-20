<x-layouts.admin title="Tambah kategori" :breadcrumbs="[['label' => 'Kategori', 'href' => route('admin.categories.index')], ['label' => 'Tambah']]">
    <x-ui.page-header title="Tambah kategori" />
    @include('admin.categories._form', ['action' => route('admin.categories.store')])
</x-layouts.admin>
