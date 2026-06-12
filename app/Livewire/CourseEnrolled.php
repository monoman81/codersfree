<?php

namespace App\Livewire;

use CodersFree\Shoppingcart\Facades\Cart;
use Livewire\Component;

class CourseEnrolled extends Component
{

    public $course;

    public function addCart(): void
    {
        Cart::instance('shopping');
        Cart::add([
            'id' => $this->course->id,
            'name' => $this->course->title,
            'price' => $this->course->price->value,
            'qty' => 1,
            'options' => [
                'slug' => $this->course->slug,
                'image' => $this->course->image,
                'teacher' => $this->course->teacher->name
            ]
        ]);
        if (auth()->check())
            Cart::store(auth()->id());
        $this->dispatch('cart-updated', Cart::count());
    }

    public function removeCart(): void
    {
        $cartItem = Cart::instance('shopping')->content()->where('id', $this->course->id)->first();
        if ($cartItem)
        {
            Cart::instance('shopping')->remove($cartItem->rowId);
            if (auth()->check())
                Cart::store(auth()->id());
        }
        $this->dispatch('cart-updated', Cart::count());
    }

    public function buyNow(): void
    {
        $cartItem = Cart::instance('shopping')->content()->where('id', $this->course->id)->first();
        if (!$cartItem)
            $this->addCart();
        $this->redirect(route('cart.index'));
        //return redirect()->route('cart.index');
    }

    public function enrolled(): void
    {
        if (auth()->check())
        {
            $this->course->students()->attach(auth()->id());
        }
        $this->redirect(route('courses.status', $this->course));
    }

    public function render(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\View\View
    {
        return view('livewire.course-enrolled');
    }
}
