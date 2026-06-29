@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-16">
    <h1 class="font-display text-4xl font-light text-gray-800 mb-10">Finalizar Pedido</h1>

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <div class="grid lg:grid-cols-2 gap-10">
            <!-- Left: Details -->
            <div class="space-y-6">
                <!-- Delivery Type -->
                <div class="bg-white rounded-2xl border border-blush p-6">
                    <h2 class="font-display text-xl mb-4 text-gray-800">Como deseja receber?</h2>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="delivery_type" value="delivery" class="sr-only peer" checked>
                            <div class="peer-checked:border-mauve peer-checked:bg-blush border-2 border-gray-200 rounded-xl p-4 text-center transition-all">
                                <div class="text-2xl mb-1">🚚</div>
                                <div class="font-semibold text-sm">Entrega</div>
                                <div class="text-xs text-gray-500">Taxa R$ 15,00</div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="delivery_type" value="pickup" class="sr-only peer">
                            <div class="peer-checked:border-mauve peer-checked:bg-blush border-2 border-gray-200 rounded-xl p-4 text-center transition-all">
                                <div class="text-2xl mb-1">🏪</div>
                                <div class="font-semibold text-sm">Retirada</div>
                                <div class="text-xs text-gray-500">Grátis</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Address -->
                @if($addresses->isNotEmpty())
                <div class="bg-white rounded-2xl border border-blush p-6">
                    <h2 class="font-display text-xl mb-4 text-gray-800">Endereço de Entrega</h2>
                    @foreach($addresses as $address)
                    <label class="cursor-pointer block mb-3">
                        <input type="radio" name="address_id" value="{{ $address->id }}" class="sr-only peer" {{ $address->is_default ? 'checked' : '' }}>
                        <div class="peer-checked:border-mauve peer-checked:bg-blush border-2 border-gray-100 rounded-xl p-4 transition-all">
                            <div class="font-semibold text-sm text-gray-800">{{ $address->label }}</div>
                            <div class="text-sm text-gray-500">{{ $address->full_address }}</div>
                            <div class="text-sm text-gray-400">CEP {{ $address->cep }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
                @endif

                <!-- Date & Time -->
                <div class="bg-white rounded-2xl border border-blush p-6">
                    <h2 class="font-display text-xl mb-4 text-gray-800">Data de Entrega</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Data *</label>
                            <input type="date" name="delivery_date"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-mauve transition-colors"
                                   required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Período</label>
                            <select name="delivery_time" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-mauve transition-colors">
                                <option value="">Qualquer horário</option>
                                <option value="08:00">Manhã (8h–12h)</option>
                                <option value="14:00">Tarde (14h–18h)</option>
                                <option value="18:00">Noite (18h–20h)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Payment -->
                <div class="bg-white rounded-2xl border border-blush p-6">
                    <h2 class="font-display text-xl mb-4 text-gray-800">Forma de Pagamento</h2>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach(['pix' => ['💰', 'PIX', '5% desconto'], 'credit_card' => ['💳', 'Crédito', 'até 12x'], 'debit_card' => ['💳', 'Débito', 'à vista'], 'boleto' => ['📄', 'Boleto', '3 dias úteis']] as $method => [$icon, $label, $detail])
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="{{ $method }}" class="sr-only peer" {{ $method === 'pix' ? 'checked' : '' }}>
                            <div class="peer-checked:border-mauve peer-checked:bg-blush border-2 border-gray-100 rounded-xl p-3 text-center transition-all">
                                <div class="text-xl mb-1">{{ $icon }}</div>
                                <div class="font-semibold text-xs text-gray-800">{{ $label }}</div>
                                <div class="text-xs text-gray-500">{{ $detail }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Notes -->
                <div class="bg-white rounded-2xl border border-blush p-6">
                    <h2 class="font-display text-xl mb-4 text-gray-800">Observações</h2>
                    <textarea name="notes" rows="3"
                              placeholder="Mensagem para o bolo, alergia alimentar, horário especial..."
                              class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-mauve transition-colors resize-none"></textarea>
                </div>
            </div>

            <!-- Right: Summary -->
            <div>
                <div class="bg-white rounded-2xl border border-blush p-6 sticky top-28">
                    <h2 class="font-display text-2xl text-gray-800 mb-6">Resumo do Pedido</h2>

                    <div class="space-y-3 mb-6">
                        @foreach($cart as $item)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ $item['quantity'] }}x {{ $item['name'] }}</span>
                            <span class="font-medium text-gray-800">R$ {{ number_format($item['subtotal'], 2, ',', '.') }}</span>
                        </div>
                        @endforeach

                        <div class="border-t border-blush pt-3 space-y-2">
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>Subtotal</span>
                                <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>Entrega</span>
                                <span>R$ 15,00</span>
                            </div>
                        </div>

                        <div class="border-t border-blush pt-3 flex justify-between font-bold text-gray-800">
                            <span>Total</span>
                            <span class="text-xl font-display text-mauve-dark">R$ {{ number_format($total + 15, 2, ',', '.') }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary w-full py-4 rounded-full text-sm font-medium tracking-wide">
                        🎂 Confirmar Pedido
                    </button>

                    <p class="text-xs text-gray-400 text-center mt-4">
                        🔒 Pagamento seguro e protegido
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
