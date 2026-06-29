<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'employee']);
    }

    public function dashboard()
    {
        $user = auth()->user();
        $department = $user->employee->department->slug ?? null;
        return view('employee.dashboard', compact('department'));
    }

    // ATENDIMENTO
    public function atendimento()
    {
        $orders = Order::with(['user', 'items'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->latest()->get();
        return view('employee.atendimento', compact('orders'));
    }

    public function confirmOrder(Order $order)
    {
        $order->update(['status' => 'confirmed', 'confirmed_at' => now()]);
        return back()->with('success', "Pedido #{$order->code} confirmado!");
    }

    // PRODUÇÃO
    public function producao()
    {
        $orders = Order::with(['user', 'items.product'])
            ->whereIn('status', ['confirmed', 'in_production'])
            ->orderBy('delivery_date')
            ->get();
        return view('employee.producao', compact('orders'));
    }

    public function startProduction(Order $order)
    {
        $order->update(['status' => 'in_production', 'produced_at' => now()]);
        return back()->with('success', "Produção iniciada para #{$order->code}!");
    }

    public function finishProduction(Order $order)
    {
        $order->update(['status' => 'ready']);
        return back()->with('success', "Pedido #{$order->code} pronto para entrega!");
    }

    // ENTREGA
    public function entrega()
    {
        $orders = Order::with(['user', 'address', 'items'])
            ->whereIn('status', ['ready', 'out_for_delivery'])
            ->where('delivery_type', 'delivery')
            ->orderBy('delivery_date')
            ->get();
        return view('employee.entrega', compact('orders'));
    }

    public function dispatchOrder(Order $order)
    {
        $order->update(['status' => 'out_for_delivery']);
        return back()->with('success', "Pedido #{$order->code} saiu para entrega!");
    }

    public function deliverOrder(Order $order)
    {
        $order->update(['status' => 'delivered', 'delivered_at' => now()]);
        return back()->with('success', "Pedido #{$order->code} entregue com sucesso!");
    }

    // FINANCEIRO
    public function financeiro()
    {
        $payments = Payment::with('order.user')->latest()->paginate(20);
        $summary = [
            'approved' => Payment::where('status', 'approved')->whereMonth('created_at', now()->month)->sum('amount'),
            'pending' => Payment::where('status', 'pending')->sum('amount'),
            'count' => Payment::where('status', 'approved')->whereMonth('created_at', now()->month)->count(),
        ];
        return view('employee.financeiro', compact('payments', 'summary'));
    }

    public function approvePayment(Payment $payment)
    {
        $payment->update(['status' => 'approved', 'paid_at' => now()]);
        return back()->with('success', 'Pagamento aprovado!');
    }
}
