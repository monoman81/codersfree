<?php

namespace App\Livewire;

use CodersFree\Shoppingcart\Facades\Cart;
use Livewire\Component;

class ManageShoppingCart extends Component
{

    public function remove($rowId): void
    {
        Cart::instance('shopping')->remove($rowId);
        if (auth()->check())
            Cart::instance('shopping')->store(auth()->id());
        $this->dispatch('cart-updated', Cart::instance('shopping')->count());
    }

    public function destroy(): void
    {
        Cart::instance('shopping')->destroy();
        if (auth()->check())
            Cart::instance('shopping')->store(auth()->id());
        $this->dispatch('cart-updated', Cart::instance('shopping')->count());
    }

    public function render(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\View\View
    {
        return view('livewire.manage-shopping-cart');
    }
}
