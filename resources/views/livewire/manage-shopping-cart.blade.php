<div>
    <h1 class="text-xl font-semibold mb-2">Carrito de Compras</h1>
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-12">
        <div class="order-2 lg:order-1 col-span-1 lg:col-span-3">
            <div class="bg-white rounded-lg shadow-lg p-6 mb-4">
                <ul class="space-y-4">
                    @forelse (Cart::instance('shopping')->content() as $item)
                        <li class="flex">
                            <figure class="w-full lg:w-40 lg:shrink-0">
                                <img src="{{ $item->options->image }}" alt="{{ $item->name }}"
                                    class="w-full aspect-video object-cover rounded-lg"
                                >
                            </figure>
                            <div class="lg:flex-1 lg:ml-4 overflow-hidden">
                                <h2 class="truncate font-semibold">
                                    <a href="#">
                                        {{ $item->name }}
                                    </a>
                                </h2>
                                <p class="text-gray-500">{{ $item->options->teacher }}</p>
                                <p class="font-semibold">{{ number_format($item->price, 2) }} USD</p>
                            </div>
                            <div class="ml-6">
                                <button
                                    class="text-sm text-red-600 font-bold cursor-pointer"
                                    wire:click="remove('{{ $item->rowId }}')"
                                >
                                    Eliminar
                                </button>
                            </div>
                        </li>
                    @empty
                        <li>
                            <p class="text-gray-500">
                                No hay productos en el carrito.
                                <a href="{{ route("courses.index") }}" class="text-blue-500 hover:text-blue-400 transition-colors">
                                    Ver todos los cursos
                                </a>
                            </p>
                        </li>
                    @endforelse
                </ul>
            </div>
            @if (Cart::instance('shopping')->count())
                <button class="font-semibold text-red-500 text-sm cursor-pointer"
                        wire:click="destroy"
                >
                    <i class="fas fa-trash-alt mr-2"></i>
                    Vaciar el carrito de cmpras
                </button>
            @endif

        </div>
        <div class="col-span-1 order-1 lg:order-2 lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-semibold mb-2">Resumen</h2>
                <div class="flex justify-between items-center">
                    <p class="text-2xl">Total:</p>
                    <p class="text-lg">{{ number_format(Cart::instance('shopping')->subtotal(), 2) }} USD</p>
                </div>
                <div class="mt-4">
                    @if (Cart::instance('shopping')->count())
                        <a href="{{ route('checkout.index') }}" class="btn btn-green block w-full text-center">
                            Proceder con el pago
                        </a>
                    @else
                        <button disabled class="btn btn-green block w-full text-center cursor-pointer disabled:opacity-50">
                            Proceder con el pago
                        </button>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
