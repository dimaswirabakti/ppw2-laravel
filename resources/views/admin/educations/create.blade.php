<x-layouts.admin title="Tambah pendidikan" :breadcrumbs="[['label' => 'Pendidikan', 'href' => route('admin.educations.index')], ['label' => 'Tambah']]">
    <x-ui.page-header title="Tambah pendidikan" />
    @include('admin.educations._form', ['action' => route('admin.educations.store')])
</x-layouts.admin>
