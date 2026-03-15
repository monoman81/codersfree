<form wire:submit="update">
    <div class="flex items-center space-x-2">
        <x-label>
            Seccion {{ $index + 1 }}:
        </x-label>
        <x-input wire:model="sectionEdit.name" class="flex-1"></x-input>
    </div>
    <div class="flex justify-end mt-4 space-x-2">
        <x-button>Actualizar</x-button>
        <x-danger-button wire:click="$set('sectionEdit.id', null)">Cancelar</x-danger-button>
    </div>
</form>
