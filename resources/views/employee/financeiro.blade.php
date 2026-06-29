@extends('layouts.admin')
@section('title', 'Financeiro')
@section('content')
<div class="p-8">
    <div class="mb-8">
        <h1 class="font-display text-4xl font-light text-gray-800">💰 Financeiro</h1>
        <p class="text-gray-500 mt-1">Gestão de pagamentos</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-3 gap-6 mb-8">
        <div class="bg-green-50 border border-green-100 rounded-2xl p-6">
            <div class="text-3xl mb-2">✅</div>
            <div class="font-display text-2xl font-semibold text-green-800">R$ {{ number_format($summary['approved'], 2, ',', '.') }}</div>
            <div class="text-sm text-green-600 mt-1">Aprovado este mês</div>
        </div>
        <div class="bg-yellow-50 border border-yellow-100 rounded-2xl p-6">
            <div class="text-3xl mb-2">⏳</div>
            <div class="font-display text-2xl font-semibold text-yellow-800">R$ {{ number_format($summary['pending'], 2, ',', '.') }}</div>
            <div class="text-sm text-yellow-600 mt-1">Aguardando aprovação</div>
        </div>
        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-6">
            <div class="text-3xl mb-2">📊</div>
            <div class="font-display text-2xl font-semibold text-blue-800">{{ $summary['count'] }}</div>
            <div class="text-sm text-blue-600 mt-1">Transações aprovadas</div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="bg-white rounded-2xl border border-blush shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-50">
            <h2 class="font-semibold text-gray-800">Todos os Pagamentos</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-cream">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Pedido</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Cliente</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Método</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Valor</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($payments as $payment)
                    <tr class="hover:bg-cream transition-colors">
                        <td class="px-6 py-4 font-medium text-mauve-dark">#{{ $payment->order->code }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $payment->order->user->name }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs">
                                {{ \App\Models\Payment::$methods[$payment->method] ?? $payment->method }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-800">R$ {{ number_format($payment->amount, 2, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @if($payment->status === 'approved')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">✅ Aprovado</span>
                            @elseif($payment->status === 'pending')
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-medium">⏳ Pendente</span>
                            @else
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-medium">❌ {{ $payment->status }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($payment->status === 'pending')
                            <form action="{{ route('employee.approve-payment', $payment) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-1.5 rounded-full text-xs font-medium transition-colors">
                                    Aprovar
                                </button>
                            </form>
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4">{{ $payments->links() }}</div>
    </div>
</div>
@endsection
