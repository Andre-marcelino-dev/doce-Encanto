<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function dashboard()
    {
        $stats = [
            'orders_today' => Order::whereDate('created_at', today())->count(),
            'revenue_month' => Payment::where('status', 'approved')
                ->whereMonth('paid_at', now()->month)->sum('amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'products_count' => Product::active()->count(),
            'in_production' => Order::where('status', 'in_production')->count(),
        ];

        $recent_orders = Order::with(['user', 'items'])->latest()->take(10)->get();
        $revenue_data = $this->getRevenueChartData();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'revenue_data'));
    }

    public function orders()
    {
        $orders = Order::with(['user', 'items', 'payment'])->latest()->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Order $order, string $status)
    {
        $order->update(['status' => $status]);

        if ($status === 'confirmed') $order->update(['confirmed_at' => now()]);
        if ($status === 'in_production') $order->update(['produced_at' => now()]);
        if ($status === 'delivered') $order->update(['delivered_at' => now()]);

        return back()->with('success', "Status atualizado para: {$order->status_label}");
    }

    public function products()
    {
        $products = Product::with('category')->latest()->paginate(20);
        $categories = Category::all();
        return view('admin.products', compact('products', 'categories'));
    }

    public function customers()
    {
        $customers = User::where('role', 'customer')->latest()->paginate(20);
        return view('admin.customers', compact('customers'));
    }

    public function financial()
    {
        $payments = Payment::with('order.user')->latest()->paginate(20);
        $summary = [
            'approved' => Payment::where('status', 'approved')->sum('amount'),
            'pending' => Payment::where('status', 'pending')->sum('amount'),
            'month' => Payment::where('status', 'approved')->whereMonth('paid_at', now()->month)->sum('amount'),
        ];
        return view('admin.financial', compact('payments', 'summary'));
    }

    private function getRevenueChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $data[] = [
                'date' => $date->format('d/m'),
                'revenue' => Payment::where('status', 'approved')
                    ->whereDate('paid_at', $date)->sum('amount'),
            ];
        }
        return $data;
    }
}
