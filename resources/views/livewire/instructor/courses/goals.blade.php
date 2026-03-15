<div>
    @if($goals && count($goals) > 0)
        <ul class="mb-4 space-y-4" id="goals">
            @foreach($goals as $index => $goal)
                <li wire:key="goal-{{ $goal['id'] }}" data-id="{{ $goal['id'] }}">
                    <div class="flex justify-between ">
                        <x-input wire:model="goals.{{ $index }}.name" class="flex-1 rounded-r-none" />
                        <div class="border border-gray-300 rounded-r flex items-center">
                            <button onclick="destroyGoal({{ $goal['id'] }})" class="px-2 cursor-pointer hover:text-red-500 transition-colors">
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
            <x-label>Nueva Meta</x-label>
            <x-input class="w-full" placeholder="Ingrese el nombre de la meta" wire:model="name" />
            <x-input-error for="name" />
            <div class="flex justify-end mt-4">
                <x-button>Agregar Meta</x-button>
            </div>
        </div>
    </form>
    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.7/Sortable.min.js"></script>
        <script>

            const goals = document.getElementById('goals');
            new Sortable(goals, {
                animation: 150,
                handle: '.handle',
                ghostClass: 'blue-background-class',
                store: {
                    set: sortable => {
                        @this.call('sortGoals', sortable.toArray())
                    }
                }
            });

            const destroyGoal = id => {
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
