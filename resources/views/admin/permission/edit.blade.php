<x-admin-layout :breadcrumb="[
        [
            'name' => 'Dashboard',
            'url' => route('admin.dashboard'),
        ],
        [
            'name' => 'Permisos',
            'url' => route('admin.permissions.index')
        ],
        [
            'name' => 'Editar'
        ]
    ]"
>
    <div class="card">
        <form action="{{ route("admin.permissions.update", $permission) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="mb-4">
                    <x-label class="mb-1">Nombre</x-label>
                    <x-input name="name" value="{{ old('name', $permission->name) }}" class="w-full" />
                </div>
                <div class="flex justify-end space-x-2">
                    <x-button>Actualizar</x-button>
                    <x-danger-button onclick="confirmDelete()">Eliminar</x-danger-button>
                </div>
            </div>
        </form>
    </div>
    <form action="{{ route("admin.permissions.destroy", $permission) }}" method="POST" id="deleteForm">
        @csrf
        @method('DELETE')
    </form>
    @push ("js")
        <script>
            function confirmDelete() {
                Swal.fire({
                    title: "Estas seguro?",
                    text: "Esta accion no se podra revertir!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Si, eliminalo!",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById("deleteForm").submit();
                        // Swal.fire({
                        //     title: "Eliminado!",
                        //     text: "Usuaio eliminado correctamente.",
                        //     icon: "success"
                        // });
                    }
                });
            }
        </script>
    @endpush
</x-admin-layout>
