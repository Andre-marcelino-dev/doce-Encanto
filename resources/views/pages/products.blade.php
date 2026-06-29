@extends('layouts.app')
@section('title', 'Produtos')

@section('content')
<div class="bg-cream min-h-screen">
    <!-- Header -->
    <div class="bg-gradient-to-r from-mauve to-mauve-dark py-16">
        <div class="max-w-7xl mx-auto px-4 text-center text-white">
            <div class="font-script text-4xl mb-2">Nossos Produtos</div>
            <h1 class="font-display text-5xl font-light">Feitos com amor, para você</h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col lg:flex-row gap-10">
            <!-- Sidebar filters -->
            <aside class="lg:w-56 flex-shrink-0">
                <div class="bg-white rounded-2xl border border-blush p-5 sticky top-28">
                    <h3 class="font-display text-xl text-gray-800 mb-4">Categorias</h3>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('products') }}"
                               class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm {{ !request('category') ? 'bg-blush text-mauve-dark font-medium' : 'text-gray-600 hover:bg-cream' }} transition-colors">
                                Todos os produtos
                            </a>
                        </li>
                        @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('category', $cat->slug) }}"
                               class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm text-gray-600 hover:bg-blush hover:text-mauve-dark transition-colors">
                                <span>{{ $cat->icon }}</span> {{ $cat->name }}
                                <span class="ml-auto text-xs text-gray-400">{{ $cat->activeProducts->count() }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

            <!-- Products Grid -->
            <div class="flex-1">
                <div class="flex items-center justify-between mb-6">
                    <p class="text-sm text-gray-500">{{ $products->total() }} produtos encontrados</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @forelse($products as $product)
                    <div class="product-card group">
                        <a href="{{ route('product', $product->slug) }}">
                            <div class="relative overflow-hidden bg-blush" style="height: 200px">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <span class="text-6xl opacity-30">{{ $product->category->icon }}</span>
                                    </div>
                                @endif
                                @if($product->promotional_price)
                                <span class="absolute top-3 left-3 bg-rose-500 text-white text-xs px-2 py-1 rounded-full font-bold">Oferta!</span>
                                @endif
                            </div>

                            <div class="p-5">
                                <div class="text-xs text-mauve font-medium tracking-wide mb-1">{{ $product->category->name }}</div>
                                <h3 class="font-display text-lg font-medium text-gray-800 mb-2">{{ $product->name }}</h3>
                                <p class="text-sm text-gray-400 line-clamp-2 mb-4 font-light">{{ $product->description }}</p>

                                <div class="flex items-center justify-between">
                                    <div>
                                        @if($product->promotional_price)
                                            <div class="text-xs text-gray-400 line-through">R$ {{ number_format($product->price, 2, ',', '.') }}</div>
                                            <div class="font-semibold text-mauve-dark">R$ {{ number_format($product->promotional_price, 2, ',', '.') }}</div>
                                        @else
                                            <div class="font-semibold text-gray-800">R$ {{ number_format($product->price, 2, ',', '.') }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                        <div class="px-5 pb-5">
                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-primary w-full py-2.5 rounded-full text-sm font-medium">
                                    + Adicionar ao Carrinho
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-3 text-center py-20 text-gray-400">
                        <div class="text-5xl mb-4">🎂</div>
                        <p>Nenhum produto encontrado</p>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .product-card { background: white; border-radius: 16px; overflow: hidden; border: 1px solid #F9E4E8; transition: all 0.3s ease; }
    .product-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(196,160,168,0.18); }
    .product-card img { transition: transform 0.5s; }
    .product-card:hover img { transform: scale(1.05); }
    .btn-primary { background: linear-gradient(135deg, #C4A0A8, #A07880); color: white; border: none; cursor: pointer; transition: all 0.3s; }
    .btn-primary:hover { opacity: 0.9; }
</style>
@endsection
