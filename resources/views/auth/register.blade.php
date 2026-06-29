<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cadastrar — Doce Encanto</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400&family=Nunito:wght@300;400;500;600&family=Dancing+Script:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Nunito', sans-serif; }
        .font-script { font-family: 'Dancing Script', cursive; }
        .font-display { font-family: 'Cormorant Garamond', serif; }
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
        <div class="text-center mb-10">
            <div class="font-script text-5xl text-[#A07880] mb-1">Doce Encanto</div>
            <div class="text-xs text-[#C4A0A8] tracking-widest uppercase">Confeitaria Artesanal</div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-[#F9E4E8] p-10">
            <h1 class="font-display text-3xl font-light text-gray-800 mb-2">Criar sua conta</h1>
            <p class="text-gray-500 text-sm mb-8">Junte-se a nós e peça seus doces favoritos</p>

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                <ul class="text-sm text-red-700 space-y-1">
                    @foreach($errors->all() as $error) <li>• {{ $error }}</li> @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nome completo</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="input-field" placeholder="Seu nome" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">E-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="input-field" placeholder="seu@email.com.br" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Telefone / WhatsApp</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" class="input-field" placeholder="(11) 99999-9999">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Senha</label>
                        <input type="password" name="password" class="input-field" placeholder="Mínimo 8 caracteres" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirmar senha</label>
                        <input type="password" name="password_confirmation" class="input-field" placeholder="Repita a senha" required>
                    </div>
                </div>

                <div class="flex items-start gap-2 pt-2">
                    <input type="checkbox" name="terms" id="terms" class="mt-1 rounded" required>
                    <label for="terms" class="text-xs text-gray-500 leading-relaxed">
                        Concordo com os <a href="#" class="text-[#A07880]">Termos de Uso</a> e
                        <a href="#" class="text-[#A07880]">Política de Privacidade</a>
                    </label>
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-[#C4A0A8] to-[#A07880] text-white py-3.5 rounded-full font-medium text-sm tracking-wide hover:opacity-90 transition-opacity">
                    Criar Conta 🎂
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">
                    Já tem conta?
                    <a href="{{ route('login') }}" class="text-[#A07880] font-medium hover:text-[#7D5C63]">Entrar</a>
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
