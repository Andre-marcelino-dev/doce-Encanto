@extends('layouts.app')
@section('title', 'Meus Pedidos')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-16">
    <h1 class="font-display text-4xl font-light text-gray-800 mb-10">Meus Pedidos</h1>

    @forelse($orders as $order)
    <div class="bg-white rounded-2xl border border-blush p-6 mb-4 hover:border-mauve-light transition-colors">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="font-bold text-lg text-mauve-dark">#{{ $order->code }}</span>
                    <span class="text-xs px-2.5 py-1 rounded-full font-medium
                        @if($order->status === 'delivered') bg-green-100 text-green-700
                        @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                        @elseif($order->status === 'in_production') bg-orange-100 text-orange-700
                        @elseif($order->status === 'out_for_delivery') bg-blue-100 text-blue-700
                        @else bg-yellow-100 text-yellow-700 @endif">
                        {{ $order->status_label }}
                    </span>
                </div>
                <div class="text-sm text-gray-500">
                    Pedido em {{ $order->created_at->format('d/m/Y \à\s H:i') }}
                </div>
                <div class="text-sm text-gray-500">
                    Entrega: {{ $order->delivery_date->format('d/m/Y') }} •
                    {{ $order->items->count() }} {{ Str::plural('item', $order->items->count()) }}
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-xl font-display font-semibold text-gray-800">
                    R$ {{ number_format($order->total, 2, ',', '.') }}
                </div>
                <a href="{{ route('orders.show', $order) }}"
                   class="btn-primary px-5 py-2 rounded-full text-sm font-medium" style="background: linear-gradient(135deg, #C4A0A8, #A07880); color: white; text-decoration: none;">
                    Ver Detalhes
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-20">
        <div class="text-7xl mb-6">📦</div>
        <h2 class="font-display text-3xl text-gray-600 mb-4">Nenhum pedido ainda</h2>
        <p class="text-gray-500 mb-8">Que tal fazer seu primeiro pedido?</p>
        <a href="{{ route('products') }}" class="btn-primary px-10 py-4 rounded-full inline-block text-sm font-medium"
           style="background: linear-gradient(135deg, #C4A0A8, #A07880); color: white; text-decoration: none;">
            Explorar Produtos
        </a>
    </div>
    @endforelse

    {{ $orders->links() }}
</div>
@endsection
