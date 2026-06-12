<x-admin-layout :breadcrumb="[
        [
            'name' => 'Dashboard',
            'url' => route('admin.dashboard'),
        ],
        [
            'name' => 'Roles'
        ],
    ]"
>
    <x-slot name="action">
        <a href="{{ route("admin.roles.create") }}" class="btn btn-blue text-xs">
            Nuevo
        </a>
    </x-slot>
    @livewire("role-table")
</x-admin-layout>
