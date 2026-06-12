<div>
    @if ($course->price->value == 0)
        <button class="btn btn-green w-full uppercase" wire:key="enrolled" wire:click="enrolled">
            Inscribete ahora
        </button>
    @else
        @if (Cart::instance('shopping')->content()->where('id', $course->id)->first())
            <button class="btn btn-red w-full mb-2 uppercase" wire:key="removeCart" wire:click="removeCart">
                Eliminar del carrito
            </button>
        @else
            <button class="btn btn-blue w-full mb-2 uppercase" wire:key="addCart" wire:click="addCart">
                Agregar al carrito
            </button>
        @endif

        <button class="btn btn-green w-full uppercase" wire:key="buyNow" wire:click="buyNow">
            Comprar ahora
        </button>
    @endif


</div>
