<x-layouts.admin title="Tambah project" :breadcrumbs="[['label' => 'Project saya', 'href' => route('panel.projects.index')], ['label' => 'Tambah project']]">
    <x-ui.page-header title="Tambah project" />
    @include('panel.projects._form', ['action' => route('panel.projects.store')])
</x-layouts.admin>
