<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Invoice;
use App\Services\CartService;
use App\Models\InvoiceDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class CartController extends Controller
{

    public function index()
    {
        $cartService = new CartService();

        $cart = $cartService->get();
        $total = $cartService->getTotal();

        return view('cart', compact('cart', 'total'));
    }


    public function add(Book $book)
    {
        $cartService = new CartService();

        $cart = $cartService->get();

        if (isset($cart[$book->id])) {

            $cart[$book->id]['quantity']++;

        } else {

            $cart[$book->id] = [
                'title' => $book->title,
                'price' => $book->price,
                'image_cover' => $book->image_cover,
                'quantity' => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', '¡Libro añadido al carrito!');
    }


    public function increaseCart($id)
    {
        $cartService = new CartService();
        $cartService->increaseCart($id);

        return redirect()->back();
    }

    public function decreaseCart($id)
    {
        $cartService = new CartService();
        $cartService->decreaseCart($id);

        return redirect()->back();
    }

    public function remove($id)
    {
        $cartService = new CartService();
        $cart = $cartService->get();

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Libro eliminado del carrito');
    }


    public function clear()
    {
        $cartService = new CartService();
        $cartService->clear();

        return redirect()->back()->with('success', 'El carrito ha sido vaciado por completo.');
    }


    public function checkout()
    {
        $cartService = new CartService();
        $cart = $cartService->get();

        foreach ($cart as $id => $item) {       //compruebo que cada libro que tengo al validar el carrito su cantidad no supera la del stok de la bd
            $book = Book::find($id);


            if ($item['quantity'] > $book->stock) {
                return redirect()->route('cart.index')->with('error', 'No hay suficiente stock para "' . $book->title . '". Solo quedan ' . $book->stock . ' unidades disponibles.');
            }
        }

        $total = $cartService->getTotal();

        return view('checkout', compact('cart', 'total'));
    }

    public function processOrder(Request $request)
    {
        $cartService = new CartService();
        $cart = $cartService->get();;

        $total = $cartService->getTotal();

        $user = Auth::user();


        $invoice = Invoice::create([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_dni' => $user->dni,
            'user_email' => $user->email,
            'user_phone' => $request->phone_number,
            'user_address' => $request->address . ' (' . $request->zip_code . ')',
            'total_price' => $total,
            'payment_method' => $request->payment_method,
        ]);

        foreach ($cart as $id => $item) {
            InvoiceDetail::create([
                'invoice_id' => $invoice->id,
                'book_id' => $id,
                'book_title' => $item['title'],
                'book_price' => $item['price'],
                'quantity' => $item['quantity'],
            ]);

            $book = Book::find($id);            //actualizo el stock del carrito en la bd
            if ($book) {

                $book->stock = $book->stock - $item['quantity'];
                $book->save();
            }
        }

        $cartService->clear();      //vacio el carrito

        return redirect()->route('books.index')->with('success', '¡Pago aceptado! Tu factura se ha generado correctamente.');
    }



    public function myPurchases()       //mostramos las facturas del usuario de la mas reciente a la mas antigua.
    {

        $invoices = Invoice::where('user_id', Auth::id())
            ->with('details')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('purchases', compact('invoices'));
    }

    public function showInvoice($id)
    {

        $invoice = Invoice::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('details')
            ->firstOrFail();

        return view('invoice', compact('invoice'));
    }

}
