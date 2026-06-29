<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart')->with('error', 'Seu carrinho está vazio.');

        $addresses = auth()->user()->addresses;
        $total = collect($cart)->sum('subtotal');
        return view('pages.checkout', compact('cart', 'total', 'addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'delivery_type' => 'required|in:delivery,pickup',
            'delivery_date' => 'required|date|after:today',
            'payment_method' => 'required|in:pix,credit_card,debit_card,boleto',
            'address_id' => 'required_if:delivery_type,delivery',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart')->with('error', 'Carrinho vazio.');

        DB::beginTransaction();
        try {
            $subtotal = collect($cart)->sum('subtotal');
            $deliveryFee = $request->delivery_type === 'delivery' ? 15.00 : 0;
            $total = $subtotal + $deliveryFee;

            $order = Order::create([
                'user_id' => auth()->id(),
                'address_id' => $request->address_id,
                'status' => 'pending',
                'delivery_type' => $request->delivery_type,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'discount' => 0,
                'total' => $total,
                'delivery_date' => $request->delivery_date,
                'delivery_time' => $request->delivery_time,
                'notes' => $request->notes,
            ]);

            foreach ($cart as $item) {
                $order->items()->create([
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                    'customizations' => $item['customizations'] ?? [],
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'method' => $request->payment_method,
                'amount' => $total,
                'status' => 'pending',
            ]);

            DB::commit();
            session()->forget('cart');

            return redirect()->route('orders.show', $order)
                ->with('success', "Pedido #{$order->code} realizado com sucesso!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao processar pedido. Tente novamente.');
        }
    }

    public function index()
    {
        $orders = auth()->user()->orders()->with(['items', 'payment'])->latest()->paginate(10);
        return view('pages.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()->isAdmin(), 403);
        $order->load(['items.product', 'address', 'payment']);
        return view('pages.order-detail', compact('order'));
    }
}
