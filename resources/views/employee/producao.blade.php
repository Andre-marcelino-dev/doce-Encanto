@extends('layouts.admin')
@section('title', 'Produção')
@section('content')
<div class="p-8">
    <div class="mb-8">
        <h1 class="font-display text-4xl font-light text-gray-800">🏭 Produção</h1>
        <p class="text-gray-500 mt-1">Pedidos em fila de produção</p>
    </div>

    <div class="grid gap-6">
        @forelse($orders as $order)
        <div class="bg-white rounded-2xl border border-blush p-6 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <span class="font-bold text-2xl font-display text-mauve-dark">#{{ $order->code }}</span>
                        <span class="text-sm px-3 py-1 rounded-full status-{{ $order->status }}">{{ $order->status_label }}</span>
                        <span class="text-sm text-orange-600 font-medium">
                            🗓️ Entrega: {{ $order->delivery_date->format('d/m/Y') }}
                            @if($order->delivery_date->isToday()) <span class="text-red-600 font-bold">(HOJE!)</span>
                            @elseif($order->delivery_date->isTomorrow()) <span class="text-orange-600">(Amanhã)</span>
                            @endif
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($order->items as $item)
                        <div class="bg-cream rounded-xl p-3 border border-blush">
                            <div class="font-semibold text-sm text-gray-800">{{ $item->quantity }}x {{ $item->product_name }}</div>
                            @if($item->customizations)
                                @foreach($item->customizations as $key => $value)
                                <div class="text-xs text-gray-500">{{ ucfirst($key) }}: {{ $value }}</div>
                                @endforeach
                            @endif
                            @if($item->notes)
                            <div class="text-xs text-amber-700 mt-1">📝 {{ $item->notes }}</div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col gap-2 min-w-max">
                    @if($order->status === 'confirmed')
                    <form action="{{ route('employee.start-production', $order) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="w-full bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-full text-sm font-medium transition-colors">
                            🏭 Iniciar Produção
                        </button>
                    </form>
                    @elseif($order->status === 'in_production')
                    <form action="{{ route('employee.finish-production', $order) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="w-full bg-purple-500 hover:bg-purple-600 text-white px-6 py-2 rounded-full text-sm font-medium transition-colors">
                            ✅ Finalizar Produção
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl p-16 text-center text-gray-400 border border-blush">
            <div class="text-5xl mb-4">🎂</div>
            <p class="text-lg font-display">Nenhum pedido em produção</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
