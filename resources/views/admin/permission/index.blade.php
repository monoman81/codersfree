<x-admin-layout :breadcrumb="[
        [
            'name' => 'Dashboard',
            'url' => route('admin.dashboard'),
        ],
        [
            'name' => 'Permisos'
        ],
    ]"
>
    <x-slot name="action">
        <a href="{{ route("admin.permissions.create") }}" class="btn btn-blue text-xs">
            Nuevo
        </a>
    </x-slot>
    @livewire('permission-table')
</x-admin-layout>
