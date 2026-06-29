@extends('layouts.app')
@section('title', 'Carrinho')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-16">
    <h1 class="font-display text-4xl font-light text-gray-800 mb-10">Meu Carrinho</h1>

    @if(empty($cart))
    <div class="text-center py-20">
        <div class="text-7xl mb-6">🛒</div>
        <h2 class="font-display text-3xl text-gray-600 mb-4">Seu carrinho está vazio</h2>
        <p class="text-gray-500 mb-8">Que tal explorar nossos produtos deliciosos?</p>
        <a href="{{ route('products') }}" class="btn-primary px-10 py-4 rounded-full inline-block text-sm font-medium">
            Ver Produtos
        </a>
    </div>
    @else
    <div class="grid lg:grid-cols-3 gap-10">
        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($cart as $key => $item)
            <div class="bg-white rounded-2xl border border-blush p-5 flex gap-4">
                <div class="w-20 h-20 rounded-xl bg-blush flex items-center justify-center flex-shrink-0">
                    @if($item['image'])
                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover rounded-xl">
                    @else
                        <span class="text-3xl">🎂</span>
                    @endif
                </div>

                <div class="flex-1">
                    <h3 class="font-display text-lg text-gray-800 mb-1">{{ $item['name'] }}</h3>
                    @if(!empty($item['customizations']))
                        @foreach($item['customizations'] as $k => $v)
                        <span class="text-xs bg-blush text-mauve-dark px-2 py-0.5 rounded-full mr-1">{{ $v }}</span>
                        @endforeach
                    @endif
                    <div class="flex items-center justify-between mt-3">
                        <div class="flex items-center gap-3">
                            <button onclick="updateCart('{{ $key }}', {{ $item['quantity'] - 1 }})"
                                    class="w-8 h-8 rounded-full border border-mauve text-mauve hover:bg-blush transition-colors flex items-center justify-center font-bold">
                                −
                            </button>
                            <span class="font-semibold text-gray-800 w-6 text-center">{{ $item['quantity'] }}</span>
                            <button onclick="updateCart('{{ $key }}', {{ $item['quantity'] + 1 }})"
                                    class="w-8 h-8 rounded-full border border-mauve text-mauve hover:bg-blush transition-colors flex items-center justify-center font-bold">
                                +
                            </button>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-400">R$ {{ number_format($item['price'], 2, ',', '.') }} cada</div>
                            <div class="font-semibold text-gray-800">R$ {{ number_format($item['subtotal'], 2, ',', '.') }}</div>
                        </div>
                    </div>
                </div>

                <form action="{{ route('cart.remove', $key) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="text-gray-300 hover:text-red-400 transition-colors p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </form>
            </div>
            @endforeach
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-2xl border border-blush p-6 h-fit sticky top-28">
            <h2 class="font-display text-2xl text-gray-800 mb-6">Resumo</h2>

            <div class="space-y-3 mb-6">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal ({{ collect($cart)->sum('quantity') }} itens)</span>
                    <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Frete</span>
                    <span class="text-green-600">A calcular</span>
                </div>
                <div class="border-t border-blush pt-3 flex justify-between font-semibold text-gray-800">
                    <span>Total estimado</span>
                    <span class="text-mauve-dark text-lg">R$ {{ number_format($total, 2, ',', '.') }}</span>
                </div>
            </div>

            @auth
            <a href="{{ route('orders.checkout') }}"
               class="btn-primary w-full py-4 rounded-full text-center text-sm font-medium block tracking-wide">
                Finalizar Compra →
            </a>
            @else
            <a href="{{ route('login') }}"
               class="btn-primary w-full py-4 rounded-full text-center text-sm font-medium block tracking-wide">
                Entrar para Comprar
            </a>
            @endauth

            <a href="{{ route('products') }}" class="block text-center text-sm text-mauve hover:text-mauve-dark mt-4 transition-colors">
                ← Continuar Comprando
            </a>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function updateCart(key, qty) {
    fetch(`/carrinho/atualizar/${key}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ quantity: qty })
    }).then(() => window.location.reload());
}
</script>
@endpush
