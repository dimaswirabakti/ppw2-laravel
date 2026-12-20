<x-layouts.admin title="Ubah kategori" :breadcrumbs="[['label' => 'Kategori', 'href' => route('admin.categories.index')], ['label' => $category->name]]">
    <x-ui.page-header title="Ubah kategori" />
    @include('admin.categories._form', ['action' => route('admin.categories.update', $category)])
</x-layouts.admin>
