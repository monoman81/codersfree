<div>
    @if($requirements && count($requirements) > 0)
        <ul class="mb-4 space-y-4" id="requirements">
            @foreach($requirements as $index => $requirement)
                <li wire:key="requirement-{{ $requirement['id'] }}" data-id="{{ $requirement['id'] }}">
                    <div class="flex justify-between ">
                        <x-input wire:model="requirements.{{ $index }}.name" class="flex-1 rounded-r-none" />
                        <div class="border border-gray-300 rounded-r flex items-center">
                            <button onclick="destroyRequirement({{ $requirement['id'] }})" class="px-2 cursor-pointer hover:text-red-500 transition-colors">
                                <i class="far fa-trash-alt"></i>
                            </button>
                            <div class="px-2 cursor-move handle">
                                <i class="fas fa-bars"></i>
                            </div>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif

    <div class="flex justify-end mb-8">
        <x-button wire:click="update">Actualizar</x-button>
    </div>
    <form wire:submit="store">
        <div class="bg-gray-100 rounded-lg shadow-lg p-6">
            <x-label>Nuevo Requerimiento</x-label>
            <x-input class="w-full" placeholder="Ingrese el requerimiento" wire:model="name" />
            <x-input-error for="name" />
            <div class="flex justify-end mt-4">
                <x-button>Agregar Requerimiento</x-button>
            </div>
        </div>
    </form>
    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.7/Sortable.min.js"></script>
        <script>

            const requirements = document.getElementById('requirements');
            new Sortable(requirements, {
                animation: 150,
                handle: '.handle',
                ghostClass: 'blue-background-class',
                store: {
                    set: sortable => {
                        @this.call('sortRequirements', sortable.toArray())
                    }
                }
            });

            const destroyRequirement = id => {
                Swal.fire({
                    title: "Estas seguro?",
                    text: "No podras revertir!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Si, eliminalo!",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        @this.call('destroy', id);
                        Swal.fire({
                            title: "Bien Hecho",
                            text: "La meta fue eliminada correctamente.",
                            icon: "success"
                        });
                    }
                });
            }
        </script>
    @endpush
</div>
