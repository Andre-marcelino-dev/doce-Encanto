@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="p-8">
    <!-- Header -->
    <div class="mb-10">
        <h1 class="font-display text-4xl font-light text-gray-800">Painel Administrativo</h1>
        <p class="text-gray-500 mt-1">Bem-vinda, {{ auth()->user()->name }}! Aqui está o resumo do dia.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-10">
        @foreach([
            ['🛍️', 'Pedidos Hoje', $stats['orders_today'], 'bg-blue-50 border-blue-100'],
            ['💰', 'Receita do Mês', 'R$ ' . number_format($stats['revenue_month'], 2, ',', '.'), 'bg-green-50 border-green-100'],
            ['⏳', 'Pendentes', $stats['pending_orders'], 'bg-yellow-50 border-yellow-100'],
            ['👥', 'Clientes', $stats['total_customers'], 'bg-purple-50 border-purple-100'],
            ['🎂', 'Produtos', $stats['products_count'], 'bg-pink-50 border-pink-100'],
            ['🏭', 'Em Produção', $stats['in_production'], 'bg-orange-50 border-orange-100'],
        ] as [$icon, $label, $value, $bg])
        <div class="rounded-2xl border p-6 {{ $bg }} card-hover">
            <div class="text-3xl mb-3">{{ $icon }}</div>
            <div class="font-display text-2xl font-semibold text-gray-800">{{ $value }}</div>
            <div class="text-xs text-gray-600 mt-1 font-medium">{{ $label }}</div>
        </div>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-2 gap-8">
        <!-- Recent Orders -->
        <div class="bg-white rounded-2xl border border-blush p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-display text-2xl font-light text-gray-800">Pedidos Recentes</h2>
                <a href="{{ route('admin.orders') }}" class="text-sm text-mauve hover:text-mauve-dark transition-colors">Ver todos →</a>
            </div>

            <div class="space-y-4">
                @forelse($recent_orders as $order)
                <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blush flex items-center justify-center">
                            <span class="text-sm font-bold text-mauve-dark">{{ substr($order->user->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <div class="font-semibold text-sm text-gray-800">#{{ $order->code }}</div>
                            <div class="text-xs text-gray-500">{{ $order->user->name }}</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-semibold text-sm text-gray-800">R$ {{ number_format($order->total, 2, ',', '.') }}</div>
                        <span class="text-xs px-2 py-1 rounded-full status-{{ $order->status }}">{{ $order->status_label }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-10 text-gray-400">
                    <div class="text-4xl mb-3">📦</div>
                    <p class="text-sm">Nenhum pedido ainda</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Revenue Chart -->
        <div class="bg-white rounded-2xl border border-blush p-6 shadow-sm">
            <h2 class="font-display text-2xl font-light text-gray-800 mb-6">Receita — Últimos 7 dias</h2>
            <div class="h-48 flex items-end gap-2">
                @php $maxRevenue = collect($revenue_data)->max('revenue') ?: 1; @endphp
                @foreach($revenue_data as $day)
                @php $height = max(4, ($day['revenue'] / $maxRevenue) * 100); @endphp
                <div class="flex-1 flex flex-col items-center gap-1">
                    <div class="text-xs text-gray-500 mb-1">
                        @if($day['revenue'] > 0) R${{ number_format($day['revenue'], 0) }} @endif
                    </div>
                    <div class="w-full rounded-t-lg bg-gradient-to-t from-mauve to-mauve-light transition-all"
                         style="height: {{ $height }}%"></div>
                    <div class="text-xs text-gray-500">{{ $day['date'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-8 bg-gradient-to-r from-mauve to-mauve-dark rounded-2xl p-8 text-white">
        <h2 class="font-display text-2xl font-light mb-6">Ações Rápidas</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach([
                ['admin.products', '🎂', 'Gerenciar Produtos'],
                ['admin.orders', '📦', 'Ver Pedidos'],
                ['admin.customers', '👥', 'Clientes'],
                ['admin.financial', '💰', 'Financeiro'],
            ] as [$route, $icon, $label])
            <a href="{{ route($route) }}"
               class="bg-white/10 hover:bg-white/20 rounded-xl p-4 text-center transition-colors">
                <div class="text-3xl mb-2">{{ $icon }}</div>
                <div class="text-sm font-medium">{{ $label }}</div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
