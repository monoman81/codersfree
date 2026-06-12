<x-admin-layout :breadcrumb="[
        [
            'name' => 'Dashboard',
            'url' => route('admin.dashboard'),
        ],
        [
            'name' => 'Usuarios'
        ],
    ]"
>
    <x-slot name="action">
        <a href="{{ route("admin.users.create") }}" class="btn btn-blue text-xs">
            Nuevo
        </a>
    </x-slot>
    @livewire("user-table")
</x-admin-layout>
