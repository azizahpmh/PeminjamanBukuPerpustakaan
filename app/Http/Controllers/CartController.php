<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::where('user_id', Auth::id())
            ->with('book')
            ->get();

        return view('cart.index', compact('items'));
    }

    public function add(Request $request, Book $book)
    {
        if ($book->quantity <= 0) {
            return back()->with('error', 'Stok buku sedang kosong.');
        }

        $item = Cart::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'book_id' => $book->id,
            ],
            [
                'quantity' => 1,
            ]
        );

        if (!$item->wasRecentlyCreated) {
            $item->increment('quantity');
        }

        return back()->with('success', 'Buku masuk ke keranjang.');
    }

    public function remove($id)
    {
        Cart::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();

        return back()->with('success', 'Buku dihapus dari keranjang.');
    }
}
