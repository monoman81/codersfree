<form wire:submit="store">
    <div class="bg-gray-100 rounded-lg shadow-lg p-6">
        <x-label>Nueva Seccion</x-label>
        <x-input wire:model="name" class="w-full" placeholder="Ingrese el nombre de la seccion" />
        <x-input-error for="name" />
        <div class="flex justify-end mt-4">
            <x-button>Agregar Seccion</x-button>
        </div>
    </div>
</form>
