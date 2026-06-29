<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Doce Encanto') — Confeitaria Artesanal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Nunito:wght@300;400;500;600&family=Dancing+Script:wght@400;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS via CDN for standalone delivery -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        rose: {
                            50: '#fff1f2', 100: '#ffe4e6', 200: '#fecdd3',
                            300: '#fda4af', 400: '#fb7185', 500: '#f43f5e',
                            600: '#e11d48', 700: '#be123c', 800: '#9f1239', 900: '#881337',
                        },
                        blush: { DEFAULT: '#F9E4E8', dark: '#F2C9D0', deeper: '#E8A8B5' },
                        cream: { DEFAULT: '#FDF6F0', dark: '#F5E8DA' },
                        mauve: { DEFAULT: '#C4A0A8', dark: '#A07880', light: '#DFC5CA' },
                        gold: { DEFAULT: '#C9A96E', light: '#E8D5B0', dark: '#9E7B45' },
                    },
                    fontFamily: {
                        display: ['"Cormorant Garamond"', 'serif'],
                        script: ['"Dancing Script"', 'cursive'],
                        body: ['Nunito', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #FDF6F0; color: #3D2B2E; }
        .font-display { font-family: 'Cormorant Garamond', serif; }
        .font-script { font-family: 'Dancing Script', cursive; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #FDF6F0; }
        ::-webkit-scrollbar-thumb { background: #DFC5CA; border-radius: 3px; }

        /* Animations */
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        @keyframes shimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }

        .fade-up { animation: fadeUp 0.6s ease-out forwards; }
        .float { animation: float 4s ease-in-out infinite; }

        .btn-primary {
            background: linear-gradient(135deg, #C4A0A8 0%, #A07880 100%);
            color: white; border: none; cursor: pointer;
            transition: all 0.3s ease; letter-spacing: 0.05em;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #A07880 0%, #7D5C63 100%);
            transform: translateY(-1px); box-shadow: 0 8px 25px rgba(160, 120, 128, 0.35);
        }

        .btn-gold {
            background: linear-gradient(135deg, #C9A96E 0%, #9E7B45 100%);
            color: white; border: none; cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-gold:hover {
            transform: translateY(-1px); box-shadow: 0 8px 25px rgba(201, 169, 110, 0.4);
        }

        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(196, 160, 168, 0.2);
        }

        .glass {
            background: rgba(253, 246, 240, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .divider-ornament {
            display: flex; align-items: center; gap: 1rem;
        }
        .divider-ornament::before,
        .divider-ornament::after {
            content: ''; flex: 1; height: 1px;
            background: linear-gradient(90deg, transparent, #DFC5CA, transparent);
        }

        .product-card {
            background: white; border-radius: 16px; overflow: hidden;
            border: 1px solid #F9E4E8;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 48px rgba(196, 160, 168, 0.18);
            border-color: #DFC5CA;
        }
        .product-card img {
            transition: transform 0.5s ease;
        }
        .product-card:hover img {
            transform: scale(1.05);
        }

        /* Nav */
        .nav-link {
            position: relative; font-weight: 500; letter-spacing: 0.04em;
            transition: color 0.2s;
        }
        .nav-link::after {
            content: ''; position: absolute; bottom: -2px; left: 0;
            width: 0; height: 1px; background: #C4A0A8;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; }

        /* Badge */
        .badge { animation: pulse 2s ease-in-out infinite; }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Status badges */
        .status-pending { background: #FEF9C3; color: #854D0E; }
        .status-confirmed { background: #DBEAFE; color: #1E40AF; }
        .status-in_production { background: #FFEDD5; color: #9A3412; }
        .status-ready { background: #F3E8FF; color: #6B21A8; }
        .status-out_for_delivery { background: #E0E7FF; color: #3730A3; }
        .status-delivered { background: #DCFCE7; color: #166534; }
        .status-cancelled { background: #FEE2E2; color: #991B1B; }

        /* Hero decorative elements */
        .hero-blob {
            position: absolute; border-radius: 50%;
            filter: blur(60px); opacity: 0.4;
        }

        @media (max-width: 768px) {
            .hide-mobile { display: none; }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- NAVIGATION -->
<nav class="glass sticky top-0 z-50 border-b border-blush">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-mauve to-mauve-dark flex items-center justify-center">
                    <span class="text-white text-lg">🎂</span>
                </div>
                <div>
                    <div class="font-script text-2xl text-mauve-dark leading-none">Doce Encanto</div>
                    <div class="text-xs text-mauve tracking-widest uppercase font-body">Confeitaria Artesanal</div>
                </div>
            </a>

            <!-- Nav Links -->
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="nav-link text-sm text-gray-600 hover:text-mauve-dark">Início</a>
                <a href="{{ route('products') }}" class="nav-link text-sm text-gray-600 hover:text-mauve-dark">Produtos</a>
                <a href="{{ route('category', 'bolos') }}" class="nav-link text-sm text-gray-600 hover:text-mauve-dark">Bolos</a>
                <a href="{{ route('category', 'tortas') }}" class="nav-link text-sm text-gray-600 hover:text-mauve-dark">Tortas</a>
                <a href="{{ route('category', 'cupcakes') }}" class="nav-link text-sm text-gray-600 hover:text-mauve-dark">Cupcakes</a>
                <a href="{{ route('category', 'doces') }}" class="nav-link text-sm text-gray-600 hover:text-mauve-dark">Doces</a>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-4">
                <!-- Cart -->
                <a href="{{ route('cart') }}" class="relative p-2 rounded-full hover:bg-blush transition-colors">
                    <svg class="w-6 h-6 text-mauve-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    @php $cartCount = collect(session('cart', []))->sum('quantity') @endphp
                    @if($cartCount > 0)
                    <span class="badge absolute -top-1 -right-1 w-5 h-5 bg-mauve text-white text-xs rounded-full flex items-center justify-center font-bold">
                        {{ $cartCount }}
                    </span>
                    @endif
                </a>

                @auth
                    <!-- User Menu -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2 p-2 rounded-full hover:bg-blush transition-colors">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-mauve to-mauve-dark flex items-center justify-center">
                                <span class="text-white text-sm font-semibold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                        </button>
                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-blush py-2 z-50">
                            <div class="px-4 py-2 border-b border-blush">
                                <p class="font-semibold text-sm text-gray-800">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                            </div>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-blush transition-colors">
                                <span>⚙️</span> Painel Admin
                            </a>
                            @endif
                            @if(auth()->user()->isEmployee())
                            <a href="{{ route('employee.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-blush transition-colors">
                                <span>👩‍🍳</span> Área Funcionário
                            </a>
                            @endif
                            <a href="{{ route('orders.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-blush transition-colors">
                                <span>📦</span> Meus Pedidos
                            </a>
                            <div class="border-t border-blush mt-1 pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-2 w-full px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 transition-colors">
                                        <span>🚪</span> Sair
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-primary px-5 py-2 rounded-full text-sm font-medium">
                        Entrar
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:block text-sm text-mauve-dark hover:text-mauve font-medium border border-mauve rounded-full px-5 py-2 transition-colors hover:bg-blush">
                        Cadastrar
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
@if(session('success'))
<div class="fixed top-24 right-4 z-50 max-w-sm bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-2xl shadow-lg fade-up flex items-center gap-3" x-data x-init="setTimeout(() => $el.remove(), 4000)">
    <span class="text-xl">✅</span>
    <span class="text-sm font-medium">{{ session('success') }}</span>
</div>
@endif

@if(session('error'))
<div class="fixed top-24 right-4 z-50 max-w-sm bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-2xl shadow-lg fade-up flex items-center gap-3" x-data x-init="setTimeout(() => $el.remove(), 5000)">
    <span class="text-xl">❌</span>
    <span class="text-sm font-medium">{{ session('error') }}</span>
</div>
@endif

<!-- Main Content -->
<main>
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="bg-gray-900 text-gray-300 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
            <!-- Brand -->
            <div class="md:col-span-2">
                <div class="font-script text-3xl text-white mb-3">Doce Encanto</div>
                <p class="text-sm text-gray-400 leading-relaxed max-w-xs">
                    Confeitaria artesanal com amor em cada detalhe. Criamos momentos doces e inesquecíveis para suas celebrações mais especiais.
                </p>
                <div class="flex gap-4 mt-6">
                    <a href="#" class="w-10 h-10 rounded-full bg-mauve/20 hover:bg-mauve/40 flex items-center justify-center transition-colors">
                        <span>📷</span>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-mauve/20 hover:bg-mauve/40 flex items-center justify-center transition-colors">
                        <span>💬</span>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-mauve/20 hover:bg-mauve/40 flex items-center justify-center transition-colors">
                        <span>📘</span>
                    </a>
                </div>
            </div>

            <!-- Links -->
            <div>
                <h4 class="font-display text-lg text-white mb-4">Produtos</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('category', 'bolos') }}" class="hover:text-mauve-light transition-colors">Bolos</a></li>
                    <li><a href="{{ route('category', 'tortas') }}" class="hover:text-mauve-light transition-colors">Tortas</a></li>
                    <li><a href="{{ route('category', 'cupcakes') }}" class="hover:text-mauve-light transition-colors">Cupcakes</a></li>
                    <li><a href="{{ route('category', 'doces') }}" class="hover:text-mauve-light transition-colors">Doces Finos</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="font-display text-lg text-white mb-4">Contato</h4>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center gap-2">📍 São Paulo, SP</li>
                    <li class="flex items-center gap-2">📞 (11) 99999-0000</li>
                    <li class="flex items-center gap-2">✉️ contato@doceencanto.com.br</li>
                    <li class="flex items-center gap-2">⏰ Seg–Sáb: 8h às 20h</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col sm:flex-row justify-between items-center gap-4">
            <p class="text-xs text-gray-500">© {{ date('Y') }} Doce Encanto Confeitaria. Todos os direitos reservados.</p>
            <p class="text-xs text-gray-500">Feito com 💕 e muito açúcar</p>
        </div>
    </div>
</footer>

<!-- Alpine.js -->
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

@stack('scripts')
</body>
</html>
