<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function get()           //obtengo el contenido del carrito
    {
        return Session::get('cart', []);
    }


    public function getTotal()      //calculo el precio total del carrito
    {
        $cart = $this->get();
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total;
    }

    public function increaseCart($id)
    {
        $cart = $this->get();

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
            Session::put('cart', $cart);
        }
    }


    public function decreaseCart($id)
    {
        $cart = $this->get();
        if (isset($cart[$id])) {
            $cart[$id]['quantity']--;
        }

        if ($cart[$id]['quantity'] <= 0) {
            unset($cart[$id]);
        }
        Session::put('cart', $cart);
    }


    public function clear()         //vacio el carrito
    {
        Session::forget('cart');
    }

}
