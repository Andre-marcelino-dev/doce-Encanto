<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Doce Encanto</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Nunito:wght@300;400;500;600&family=Dancing+Script:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        blush: { DEFAULT: '#F9E4E8', dark: '#F2C9D0' },
                        cream: { DEFAULT: '#FDF6F0' },
                        mauve: { DEFAULT: '#C4A0A8', dark: '#A07880', light: '#DFC5CA' },
                        gold: { DEFAULT: '#C9A96E' },
                    },
                    fontFamily: {
                        display: ['"Cormorant Garamond"', 'serif'],
                        script: ['"Dancing Script"', 'cursive'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Nunito', sans-serif; background: #F8F4F2; }
        .font-display { font-family: 'Cormorant Garamond', serif; }
        .font-script { font-family: 'Dancing Script', cursive; }
        .nav-item { transition: all 0.2s; border-radius: 12px; }
        .nav-item:hover, .nav-item.active { background: rgba(196,160,168,0.15); color: #A07880; }
        .card-hover { transition: all 0.3s; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(196,160,168,0.15); }
        .status-pending { background: #FEF9C3; color: #854D0E; }
        .status-confirmed { background: #DBEAFE; color: #1E40AF; }
        .status-in_production { background: #FFEDD5; color: #9A3412; }
        .status-ready { background: #F3E8FF; color: #6B21A8; }
        .status-out_for_delivery { background: #E0E7FF; color: #3730A3; }
        .status-delivered { background: #DCFCE7; color: #166534; }
        .status-cancelled { background: #FEE2E2; color: #991B1B; }
    </style>
</head>
<body>
<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-100 flex flex-col shadow-sm">
        <!-- Logo -->
        <div class="p-6 border-b border-gray-50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-mauve to-mauve-dark flex items-center justify-center">
                    <span class="text-white text-lg">🎂</span>
                </div>
                <div>
                    <div class="font-script text-xl text-mauve-dark leading-none">Doce Encanto</div>
                    <div class="text-xs text-gray-400 tracking-wide">Admin Panel</div>
                </div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="p-4 flex-1 overflow-y-auto">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-3">Principal</div>

            @foreach([
                ['admin.dashboard', '📊', 'Dashboard'],
                ['admin.orders', '📦', 'Pedidos'],
                ['admin.products', '🎂', 'Produtos'],
                ['admin.customers', '👥', 'Clientes'],
                ['admin.financial', '💰', 'Financeiro'],
            ] as [$route, $icon, $label])
            <a href="{{ route($route) }}"
               class="nav-item {{ request()->routeIs($route) ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 mb-1 text-sm text-gray-600 font-medium">
                <span class="text-lg">{{ $icon }}</span>
                {{ $label }}
            </a>
            @endforeach

            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-3 mt-6">Funcionários</div>
            @foreach([
                ['employee.atendimento', '🎀', 'Atendimento'],
                ['employee.producao', '🏭', 'Produção'],
                ['employee.entrega', '🚚', 'Entrega'],
                ['employee.financeiro', '📊', 'Financeiro Func.'],
            ] as [$route, $icon, $label])
            <a href="{{ route($route) }}"
               class="nav-item flex items-center gap-3 px-3 py-2.5 mb-1 text-sm text-gray-600 font-medium">
                <span class="text-lg">{{ $icon }}</span>
                {{ $label }}
            </a>
            @endforeach
        </nav>

        <!-- User -->
        <div class="p-4 border-t border-gray-50">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-mauve to-mauve-dark flex items-center justify-center">
                    <span class="text-white text-sm font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                </div>
                <div>
                    <div class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-gray-400">Administrador</div>
                </div>
            </div>
            <a href="{{ route('home') }}" class="text-xs text-mauve hover:text-mauve-dark flex items-center gap-1 mb-1">
                🏠 Ver Loja
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs text-red-400 hover:text-red-600 flex items-center gap-1">
                    🚪 Sair
                </button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <main class="flex-1 overflow-y-auto">
        @if(session('success'))
        <div class="fixed top-4 right-4 z-50 bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-2xl shadow-lg flex items-center gap-3" x-data x-init="setTimeout(() => $el.remove(), 4000)">
            ✅ {{ session('success') }}
        </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@stack('scripts')
</body>
</html>
