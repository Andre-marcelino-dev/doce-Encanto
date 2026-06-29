<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Entrar — Doce Encanto</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300&family=Nunito:wght@300;400;500;600&family=Dancing+Script:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Nunito', sans-serif; }
        .font-display { font-family: 'Cormorant Garamond', serif; }
        .font-script { font-family: 'Dancing Script', cursive; }
        .input-field {
            width: 100%; border: 1px solid #F2C9D0; border-radius: 12px;
            padding: 12px 16px; font-size: 14px; outline: none;
            transition: border-color 0.2s; background: #FDF6F0;
        }
        .input-field:focus { border-color: #C4A0A8; background: white; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#FDF6F0] via-[#F9E4E8] to-[#FDF6F0] flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-10">
            <div class="font-script text-5xl text-[#A07880] mb-1">Doce Encanto</div>
            <div class="text-xs text-[#C4A0A8] tracking-widest uppercase">Confeitaria Artesanal</div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-[#F9E4E8] p-10">
            <h1 class="font-display text-3xl font-light text-gray-800 mb-2">Bem-vinda de volta</h1>
            <p class="text-gray-500 text-sm mb-8">Entre para acessar seus pedidos e favoritos</p>

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                <ul class="text-sm text-red-700 space-y-1">
                    @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">E-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="input-field" placeholder="seu@email.com.br" required>
                </div>

                <div>
                    <div class="flex justify-between mb-1.5">
                        <label class="text-sm font-medium text-gray-700">Senha</label>
                        <a href="{{ route('password.request') }}" class="text-xs text-[#C4A0A8] hover:text-[#A07880]">
                            Esqueceu a senha?
                        </a>
                    </div>
                    <input type="password" name="password" class="input-field" placeholder="••••••••" required>
                </div>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded">
                    <span class="text-sm text-gray-600">Lembrar de mim</span>
                </label>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-[#C4A0A8] to-[#A07880] text-white py-3.5 rounded-full font-medium text-sm tracking-wide hover:opacity-90 transition-opacity mt-2">
                    Entrar
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-sm text-gray-500">
                    Não tem conta?
                    <a href="{{ route('register') }}" class="text-[#A07880] font-medium hover:text-[#7D5C63]">
                        Criar conta grátis
                    </a>
                </p>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-sm text-[#C4A0A8] hover:text-[#A07880] transition-colors">
                ← Voltar à loja
            </a>
        </div>
    </div>
</body>
</html>
