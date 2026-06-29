@extends('layouts.admin')

@section('title', 'Atendimento')

@section('content')
<div class="p-8">
    <div class="mb-8">
        <h1 class="font-display text-4xl font-light text-gray-800">🎀 Atendimento</h1>
        <p class="text-gray-500 mt-1">Pedidos pendentes de confirmação</p>
    </div>

    <div class="bg-white rounded-2xl border border-blush shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex items-center justify-between">
            <h2 class="font-semibold text-gray-800">Pedidos para Confirmar ({{ $orders->count() }})</h2>
        </div>

        @forelse($orders as $order)
        <div class="p-6 border-b border-gray-50 last:border-0 hover:bg-cream transition-colors">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="font-bold text-mauve-dark text-lg">#{{ $order->code }}</span>
                        <span class="text-xs px-2 py-1 rounded-full status-{{ $order->status }}">{{ $order->status_label }}</span>
                    </div>
                    <div class="text-sm text-gray-600 mb-1">
                        <strong>Cliente:</strong> {{ $order->user->name }} — {{ $order->user->phone }}
                    </div>
                    <div class="text-sm text-gray-600 mb-1">
                        <strong>Entrega:</strong> {{ $order->delivery_date->format('d/m/Y') }}
                        ({{ $order->delivery_type === 'delivery' ? '🚚 Entrega' : '🏪 Retirada' }})
                    </div>
                    <div class="text-sm text-gray-600 mb-2">
                        <strong>Itens:</strong>
                        @foreach($order->items as $item)
                            {{ $item->quantity }}x {{ $item->product_name }}{{ !$loop->last ? ', ' : '' }}
                        @endforeach
                    </div>
                    @if($order->notes)
                    <div class="text-sm bg-yellow-50 border border-yellow-100 rounded-lg p-2 text-yellow-800">
                        📝 {{ $order->notes }}
                    </div>
                    @endif
                </div>

                <div class="flex flex-col items-end gap-3">
                    <div class="text-2xl font-display font-semibold text-gray-800">
                        R$ {{ number_format($order->total, 2, ',', '.') }}
                    </div>
                    @if($order->status === 'pending')
                    <form action="{{ route('employee.confirm', $order) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-full text-sm font-medium transition-colors">
                            ✓ Confirmar Pedido
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="p-16 text-center text-gray-400">
            <div class="text-5xl mb-4">🎉</div>
            <p class="text-lg font-display">Nenhum pedido pendente!</p>
            <p class="text-sm mt-1">Todos os pedidos estão confirmados.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
