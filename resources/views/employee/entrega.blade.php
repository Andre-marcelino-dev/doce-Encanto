@extends('layouts.admin')
@section('title', 'Entrega')
@section('content')
<div class="p-8">
    <div class="mb-8">
        <h1 class="font-display text-4xl font-light text-gray-800">🚚 Entrega</h1>
        <p class="text-gray-500 mt-1">Pedidos prontos para entrega</p>
    </div>

    <div class="space-y-4">
        @forelse($orders as $order)
        <div class="bg-white rounded-2xl border border-blush p-6 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <span class="font-bold text-xl font-display text-mauve-dark">#{{ $order->code }}</span>
                        <span class="text-sm px-3 py-1 rounded-full status-{{ $order->status }}">{{ $order->status_label }}</span>
                    </div>

                    <div class="text-sm text-gray-700 space-y-1">
                        <div><strong>Cliente:</strong> {{ $order->user->name }} — {{ $order->user->phone }}</div>
                        @if($order->address)
                        <div><strong>Endereço:</strong> {{ $order->address->full_address }}</div>
                        <div><strong>CEP:</strong> {{ $order->address->cep }}</div>
                        @endif
                        <div><strong>Data de entrega:</strong> {{ $order->delivery_date->format('d/m/Y') }}</div>
                        <div class="mt-2">
                            <strong>Itens:</strong>
                            @foreach($order->items as $item) {{ $item->quantity }}x {{ $item->product_name }}{{ !$loop->last ? ', ' : '' }} @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    @if($order->status === 'ready')
                    <form action="{{ route('employee.dispatch', $order) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="w-full bg-indigo-500 hover:bg-indigo-600 text-white px-6 py-2 rounded-full text-sm font-medium transition-colors">
                            🚚 Despachar
                        </button>
                    </form>
                    @elseif($order->status === 'out_for_delivery')
                    <form action="{{ route('employee.deliver', $order) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="w-full bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-full text-sm font-medium transition-colors">
                            ✅ Confirmar Entrega
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl p-16 text-center text-gray-400 border border-blush">
            <div class="text-5xl mb-4">🎉</div>
            <p class="text-lg font-display">Nenhuma entrega pendente!</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
