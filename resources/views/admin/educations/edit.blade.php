<x-layouts.admin title="Ubah pendidikan" :breadcrumbs="[['label' => 'Pendidikan', 'href' => route('admin.educations.index')], ['label' => $education->institution]]">
    <x-ui.page-header title="Ubah pendidikan" />
    @include('admin.educations._form', ['action' => route('admin.educations.update', $education)])
</x-layouts.admin>
