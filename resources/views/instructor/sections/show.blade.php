<div class="md:flex md:items-center">
    <h1 class="md:flex-1 truncate flex flex-col md:flex-row space-x-1 handle cursor-move">
        <span>Seccion {{ $index + 1 }}:</span>
        <span class="font-semibold">{{ $section->name }}</span>
    </h1>
    <div class="md:shrink-0 space-x-3 md:ml-4">
        <button wire:click="edit({{ $section->id }})">
            <i class="fas fa-edit hover:text-indigo-600 transition-colors"></i>
        </button>
        <button x-on:click="destroySection({{ $section->id }})">
            <i class="far fa-trash-alt hover:text-red-600 transition-colors"></i>
        </button>
    </div>
</div>
