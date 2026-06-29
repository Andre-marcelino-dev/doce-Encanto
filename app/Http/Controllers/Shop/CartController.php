<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        return view('pages.cart', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $cart = session('cart', []);
        $key = $product->id . '_' . md5(json_encode($request->customizations ?? []));

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $request->quantity;
        } else {
            $cart[$key] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->current_price,
                'image' => $product->image,
                'quantity' => $request->quantity,
                'customizations' => $request->customizations ?? [],
                'notes' => $request->notes,
            ];
        }
        $cart[$key]['subtotal'] = $cart[$key]['price'] * $cart[$key]['quantity'];

        session(['cart' => $cart]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Produto adicionado ao carrinho!',
                'cart_count' => collect($cart)->sum('quantity'),
            ]);
        }

        return back()->with('success', 'Produto adicionado ao carrinho!');
    }

    public function update(Request $request, string $key)
    {
        $cart = session('cart', []);
        if (isset($cart[$key])) {
            if ($request->quantity <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['quantity'] = $request->quantity;
                $cart[$key]['subtotal'] = $cart[$key]['price'] * $cart[$key]['quantity'];
            }
        }
        session(['cart' => $cart]);
        return response()->json(['success' => true, 'cart_count' => collect($cart)->sum('quantity')]);
    }

    public function remove(string $key)
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);
        return back()->with('success', 'Item removido do carrinho.');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Carrinho esvaziado.');
    }

    public function count()
    {
        $cart = session('cart', []);
        return response()->json(['count' => collect($cart)->sum('quantity')]);
    }
}
