{{-- Sidebar/menu items shared by the desktop sidebar and the mobile menu. --}}
@php
    $panel = collect([
        ['panel.dashboard', 'Dasbor', 'dashboard', 'panel.dashboard'],
        ['panel.projects.index', 'Project saya', 'folder', 'panel.projects.*'],
        ['panel.profile.edit', 'Profil', 'user', 'panel.profile.*'],
    ]);

    $admin = collect([
        ['admin.categories.index', 'Kategori', 'grid', 'admin.categories.*'],
        ['admin.skills.index', 'Skill', 'tag', 'admin.skills.*'],
        ['admin.experiences.index', 'Pengalaman', 'briefcase', 'admin.experiences.*'],
        ['admin.educations.index', 'Pendidikan', 'graduation', 'admin.educations.*'],
        ['admin.messages.index', 'Pesan masuk', 'inbox', 'admin.messages.*'],
    ]);
@endphp

<ul class="space-y-1">
    @foreach ($panel as [$route, $label, $icon, $pattern])
        <li>
            <x-ui.nav-link :href="route($route)" :active="request()->routeIs($pattern)">
                <x-ui.icon :name="$icon" class="size-5" />{{ $label }}
            </x-ui.nav-link>
        </li>
    @endforeach
</ul>

@can('access-admin')
    <p class="mb-2 mt-6 px-3 text-xs font-medium uppercase tracking-wide text-subtle">Konten situs</p>
    <ul class="space-y-1">
        @foreach ($admin as [$route, $label, $icon, $pattern])
            <li>
                <x-ui.nav-link :href="route($route)" :active="request()->routeIs($pattern)">
                    <x-ui.icon :name="$icon" class="size-5" />{{ $label }}
                </x-ui.nav-link>
            </li>
        @endforeach
    </ul>
@endcan
