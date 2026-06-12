<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartContoller extends Controller
{
    //
    public function index()
    {
        return view('cart.index');
    }

}
