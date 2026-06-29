@extends('layouts.app')

@section('title', 'Início')

@section('content')

<!-- HERO SECTION -->
<section class="relative min-h-screen flex items-center overflow-hidden bg-gradient-to-br from-cream to-blush">
    <!-- Decorative blobs -->
    <div class="hero-blob w-96 h-96 bg-mauve-light top-10 -right-20"></div>
    <div class="hero-blob w-64 h-64 bg-gold-light bottom-20 left-10"></div>
    <div class="hero-blob w-48 h-48 bg-blush-deeper top-40 left-1/3"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-16 items-center py-20">
        <!-- Text -->
        <div class="fade-up">
            <div class="inline-flex items-center gap-2 bg-white/70 border border-blush-dark px-4 py-2 rounded-full mb-8">
                <span class="text-sm">✨</span>
                <span class="text-sm text-mauve-dark font-medium tracking-wide">Artesanal com amor desde 2012</span>
            </div>

            <h1 class="font-display text-6xl lg:text-8xl font-light text-gray-800 leading-tight mb-6">
                Onde cada<br>
                <span class="italic text-mauve" style="font-weight: 300">detalhe é</span><br>
                <span class="font-script text-5xl lg:text-7xl text-mauve-dark">puro encanto</span>
            </h1>

            <p class="text-gray-600 text-lg leading-relaxed mb-10 max-w-lg font-body font-light">
                Criamos bolos, tortas e doces artesanais com ingredientes selecionados e muito carinho.
                Cada criação é única, pensada especialmente para o seu momento.
            </p>

            <div class="flex flex-wrap gap-4">
                <a href="{{ route('products') }}"
                   class="btn-primary px-8 py-4 rounded-full font-medium text-sm tracking-wide inline-flex items-center gap-2">
                    Explorar Produtos
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
                <a href="#destaques"
                   class="px-8 py-4 rounded-full border border-mauve text-mauve-dark font-medium text-sm tracking-wide hover:bg-blush transition-colors">
                    Ver Destaques
                </a>
            </div>

            <!-- Stats -->
            <div class="flex gap-10 mt-14 pt-10 border-t border-blush-dark">
                <div>
                    <div class="font-display text-3xl font-semibold text-gray-800">500+</div>
                    <div class="text-xs text-gray-500 mt-1 tracking-wide">Clientes felizes</div>
                </div>
                <div>
                    <div class="font-display text-3xl font-semibold text-gray-800">12+</div>
                    <div class="text-xs text-gray-500 mt-1 tracking-wide">Anos de experiência</div>
                </div>
                <div>
                    <div class="font-display text-3xl font-semibold text-gray-800">100%</div>
                    <div class="text-xs text-gray-500 mt-1 tracking-wide">Artesanal</div>
                </div>
            </div>
        </div>

        <!-- Hero Image -->
        <div class="relative flex justify-center items-center">
            <div class="float relative w-80 h-80 lg:w-[420px] lg:h-[420px]">
                <!-- Decorative circle -->
                <div class="absolute inset-0 rounded-full bg-gradient-to-br from-blush via-mauve-light/30 to-cream border-2 border-blush-dark"></div>
                <!-- Cake illustration -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        <!-- SVG Cake Illustration -->
                        <svg viewBox="0 0 280 280" class="w-64 h-64">
                            <!-- Cake stand -->
                            <ellipse cx="140" cy="240" rx="100" ry="12" fill="#E8D5B0" opacity="0.6"/>
                            <rect x="125" y="220" width="30" height="22" rx="4" fill="#C9A96E"/>
                            <ellipse cx="140" cy="242" rx="55" ry="8" fill="#C9A96E"/>

                            <!-- Cake layers -->
                            <!-- Bottom layer -->
                            <ellipse cx="140" cy="195" rx="75" ry="10" fill="#F2C9D0"/>
                            <rect x="65" y="165" width="150" height="32" rx="4" fill="#F9E4E8"/>
                            <ellipse cx="140" cy="165" rx="75" ry="10" fill="#F2C9D0"/>

                            <!-- Frosting drips bottom -->
                            <path d="M75 165 Q80 175 85 165 Q90 175 95 165 Q100 175 105 165 Q110 175 115 165 Q120 175 125 165 Q130 175 135 165 Q140 175 145 165 Q150 175 155 165 Q160 175 165 165 Q170 175 175 165 Q180 175 185 165 Q190 175 195 165 Q200 175 205 165" fill="white" stroke="white" stroke-width="0" opacity="0.8"/>

                            <!-- Middle layer -->
                            <ellipse cx="140" cy="148" rx="58" ry="8" fill="#F2C9D0"/>
                            <rect x="82" y="120" width="116" height="30" rx="4" fill="#FADADD"/>
                            <ellipse cx="140" cy="120" rx="58" ry="8" fill="#F9E4E8"/>

                            <!-- Top layer -->
                            <ellipse cx="140" cy="103" rx="42" ry="7" fill="#F2C9D0"/>
                            <rect x="98" y="78" width="84" height="27" rx="4" fill="#FFF0F3"/>
                            <ellipse cx="140" cy="78" rx="42" ry="7" fill="#FADADD"/>

                            <!-- Top frosting dome -->
                            <ellipse cx="140" cy="70" rx="38" ry="12" fill="white" opacity="0.9"/>

                            <!-- Flowers on top -->
                            <circle cx="120" cy="60" r="8" fill="#F9C5D0"/>
                            <circle cx="140" cy="55" r="10" fill="#F2A8B5"/>
                            <circle cx="160" cy="60" r="8" fill="#F9C5D0"/>
                            <circle cx="120" cy="60" r="4" fill="#E8A8B5"/>
                            <circle cx="140" cy="55" r="5" fill="#DFC5CA"/>
                            <circle cx="160" cy="60" r="4" fill="#E8A8B5"/>

                            <!-- Candles -->
                            <rect x="130" y="38" width="6" height="18" rx="2" fill="#C9A96E"/>
                            <rect x="144" y="32" width="6" height="20" rx="2" fill="#DFC5CA"/>
                            <rect x="158" y="38" width="6" height="18" rx="2" fill="#C9A96E"/>

                            <!-- Flames -->
                            <ellipse cx="133" cy="34" rx="3" ry="5" fill="#FBBF24" opacity="0.9"/>
                            <ellipse cx="147" cy="28" rx="3" ry="5" fill="#FBBF24" opacity="0.9"/>
                            <ellipse cx="161" cy="34" rx="3" ry="5" fill="#FBBF24" opacity="0.9"/>

                            <!-- Decorative dots -->
                            <circle cx="90" cy="180" r="3" fill="#C9A96E" opacity="0.7"/>
                            <circle cx="190" cy="175" r="3" fill="#C9A96E" opacity="0.7"/>
                            <circle cx="100" cy="135" r="2.5" fill="#F2C9D0"/>
                            <circle cx="180" cy="130" r="2.5" fill="#F2C9D0"/>
                        </svg>

                        <div class="font-script text-2xl text-mauve-dark mt-2">feito com amor 💕</div>
                    </div>
                </div>
            </div>

            <!-- Floating cards -->
            <div class="absolute -top-4 -left-4 bg-white rounded-2xl p-3 shadow-lg border border-blush fade-up" style="animation-delay: 0.3s">
                <div class="flex items-center gap-2">
                    <span class="text-2xl">⭐</span>
                    <div>
                        <div class="font-semibold text-xs text-gray-800">4.9/5.0</div>
                        <div class="text-xs text-gray-500">+2k avaliações</div>
                    </div>
                </div>
            </div>

            <div class="absolute -bottom-4 -right-4 bg-white rounded-2xl p-3 shadow-lg border border-blush fade-up" style="animation-delay: 0.6s">
                <div class="flex items-center gap-2">
                    <span class="text-2xl">🎂</span>
                    <div>
                        <div class="font-semibold text-xs text-gray-800">Pedido Confirmado!</div>
                        <div class="text-xs text-gray-500">Entrega em 2 dias</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-mauve opacity-60">
        <span class="text-xs tracking-widest uppercase">Deslize</span>
        <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </div>
</section>

<!-- CATEGORIES STRIP -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="divider-ornament mb-12">
            <span class="font-script text-3xl text-mauve-dark">Nossas Categorias</span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('category', $category->slug) }}"
               class="group text-center p-8 rounded-2xl bg-cream hover:bg-blush border border-transparent hover:border-blush-dark transition-all duration-300 card-hover">
                <div class="text-5xl mb-4 group-hover:scale-110 transition-transform duration-300">
                    {{ $category->icon ?? '🎂' }}
                </div>
                <div class="font-display text-xl font-medium text-gray-800">{{ $category->name }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ $category->activeProducts->count() }} produtos</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- FEATURED PRODUCTS -->
<section id="destaques" class="py-20 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="divider-ornament mb-6 justify-center">
                <span class="font-script text-3xl text-mauve-dark">Destaques da Casa</span>
            </div>
            <p class="text-gray-600 font-light text-lg max-w-xl mx-auto">
                Criações especiais que conquistaram o coração dos nossos clientes
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featured as $product)
            <a href="{{ route('product', $product->slug) }}" class="product-card group">
                <!-- Image -->
                <div class="relative overflow-hidden bg-blush" style="height: 220px">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <div class="text-7xl opacity-40">{{ $product->category->icon ?? '🎂' }}</div>
                        </div>
                    @endif

                    @if($product->promotional_price)
                    <div class="absolute top-3 left-3 bg-rose-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                        Oferta!
                    </div>
                    @endif

                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button class="w-9 h-9 bg-white rounded-full shadow-md flex items-center justify-center hover:bg-blush transition-colors">
                            <svg class="w-4 h-4 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Info -->
                <div class="p-5">
                    <div class="text-xs text-mauve font-medium tracking-wide mb-1">{{ $product->category->name }}</div>
                    <h3 class="font-display text-lg font-medium text-gray-800 mb-2 leading-tight">{{ $product->name }}</h3>
                    <p class="text-sm text-gray-500 line-clamp-2 mb-4 font-light">{{ $product->description }}</p>

                    <div class="flex items-center justify-between">
                        <div>
                            @if($product->promotional_price)
                                <div class="text-xs text-gray-400 line-through">R$ {{ number_format($product->price, 2, ',', '.') }}</div>
                                <div class="font-semibold text-mauve-dark">R$ {{ number_format($product->promotional_price, 2, ',', '.') }}</div>
                            @else
                                <div class="font-semibold text-gray-800">R$ {{ number_format($product->price, 2, ',', '.') }}</div>
                            @endif
                        </div>
                        <button class="btn-primary px-4 py-2 rounded-full text-xs font-medium"
                                onclick="event.preventDefault(); addToCart({{ $product->id }})">
                            Adicionar
                        </button>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('products') }}" class="btn-gold px-10 py-4 rounded-full font-medium text-sm tracking-wide inline-flex items-center gap-2">
                Ver Todos os Produtos
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="divider-ornament mb-6 justify-center">
                <span class="font-script text-3xl text-mauve-dark">Por que nos escolher?</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @foreach([
                ['🌸', 'Ingredientes Selecionados', 'Usamos apenas ingredientes de alta qualidade, frescos e naturais em todas as nossas criações.'],
                ['💕', 'Feito com Amor', 'Cada produto é preparado à mão por nossas confeiteiras com anos de experiência e paixão.'],
                ['🎁', 'Personalização Total', 'Criamos exatamente o que você imaginou. Seu sabor, seu tamanho, seu estilo especial.'],
            ] as [$icon, $title, $desc])
            <div class="text-center">
                <div class="w-20 h-20 bg-blush rounded-full flex items-center justify-center text-4xl mx-auto mb-6">
                    {{ $icon }}
                </div>
                <h3 class="font-display text-2xl font-medium text-gray-800 mb-3">{{ $title }}</h3>
                <p class="text-gray-500 font-light leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="py-20 bg-gradient-to-br from-cream to-blush">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="divider-ornament mb-6 justify-center">
                <span class="font-script text-3xl text-mauve-dark">O que dizem sobre nós</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['Ana Paula M.', 'O bolo do meu casamento foi perfeito! Lindíssimo e delicioso. Todas as convidadas pediram o contato da confeitaria!', '5'],
                ['Carla Souza', 'Os cupcakes para o aniversário da minha filha foram um sucesso absoluto. As crianças adoraram as decorações!', '5'],
                ['Fernanda Lima', 'Já faço meus pedidos mensalmente. Brigadeiros gourmet de outra qualidade. Super recomendo!', '5'],
            ] as [$name, $text, $stars])
            <div class="bg-white rounded-2xl p-8 border border-blush shadow-sm">
                <div class="flex text-gold mb-4">
                    @for($i = 0; $i < intval($stars); $i++) ⭐ @endfor
                </div>
                <p class="text-gray-600 italic font-light leading-relaxed mb-6">"{{ $text }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-mauve flex items-center justify-center">
                        <span class="text-white font-bold">{{ substr($name, 0, 1) }}</span>
                    </div>
                    <div class="font-semibold text-sm text-gray-800">{{ $name }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="py-20 bg-gradient-to-r from-mauve to-mauve-dark text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="font-script text-5xl mb-4 opacity-90">Pronta para encomendar?</div>
        <h2 class="font-display text-4xl font-light mb-6">Crie o seu momento doce perfeito</h2>
        <p class="text-mauve-light text-lg mb-10 font-light">
            Faça seu pedido com antecedência e receba em casa ou retire na loja.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('products') }}" class="bg-white text-mauve-dark px-10 py-4 rounded-full font-medium text-sm tracking-wide hover:bg-cream transition-colors">
                Fazer Pedido
            </a>
            <a href="https://wa.me/5511999990000" class="border border-white/50 text-white px-10 py-4 rounded-full font-medium text-sm tracking-wide hover:bg-white/10 transition-colors">
                💬 WhatsApp
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
function addToCart(productId) {
    fetch(`/carrinho/adicionar/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ quantity: 1 })
    })
    .then(r => r.json())
    .then(data => {
        // Update cart badge
        const badges = document.querySelectorAll('.badge');
        badges.forEach(b => b.textContent = data.cart_count);
        // Show toast
        showToast(data.message || 'Adicionado ao carrinho!');
    });
}

function showToast(msg) {
    const toast = document.createElement('div');
    toast.className = 'fixed top-24 right-4 z-50 max-w-sm bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-2xl shadow-lg fade-up flex items-center gap-3';
    toast.innerHTML = `<span class="text-xl">✅</span><span class="text-sm font-medium">${msg}</span>`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}
</script>
@endpush
