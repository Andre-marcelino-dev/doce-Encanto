# 🎂 Doce Encanto — Sistema Completo de Confeitaria

> Plataforma e-commerce artesanal com painel admin, área de funcionários e sistema de pedidos completo.

## ✨ Funcionalidades

### 🛍️ Loja (Clientes)
- Página inicial elegante com hero animado e produtos em destaque
- Catálogo completo: Bolos, Tortas, Cupcakes e Doces
- Carrinho de compras com atualização dinâmica
- Checkout com seleção de endereço, data de entrega e pagamento
- Histórico de pedidos com rastreamento de status
- Cadastro e login de clientes

### ⚙️ Painel Administrativo
- Dashboard com métricas em tempo real
- Gestão de pedidos com atualização de status
- Cadastro e edição de produtos
- Listagem de clientes
- Relatório financeiro

### 👩‍🍳 Área de Funcionários (4 Departamentos)
| Departamento | Responsabilidades |
|---|---|
| 🎀 **Atendimento** | Confirmar pedidos pendentes, contato com clientes |
| 🏭 **Produção** | Gerenciar fila de produção, marcar pedidos prontos |
| 🚚 **Entrega** | Despachar e confirmar entregas |
| 💰 **Financeiro** | Aprovar e acompanhar pagamentos |

---

## 🚀 Instalação com Docker

### Pré-requisitos
- Docker Desktop (Windows/Mac) ou Docker Engine + Compose (Linux/Ubuntu)
- Mínimo 4GB RAM disponível para Docker

### Ubuntu Workbench / Linux

```bash
# 1. Instalar Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh
sudo usermod -aG docker $USER
newgrp docker

# 2. Clonar / entrar no projeto
cd confeitaria

# 3. Executar setup automático
chmod +x setup.sh
./setup.sh
```

### Windows (com Docker Desktop)

```powershell
# No PowerShell, dentro da pasta do projeto:
docker compose up -d --build

# Aguardar ~30 segundos, depois:
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
```

### Comandos manuais (qualquer OS)

```bash
# Subir containers
docker compose up -d

# Gerar chave
docker compose exec app php artisan key:generate

# Migrar banco
docker compose exec app php artisan migrate

# Popular dados iniciais
docker compose exec app php artisan db:seed

# Link de storage
docker compose exec app php artisan storage:link
```

---

## 🌐 URLs de Acesso

| URL | Descrição |
|---|---|
| `http://localhost:8080` | Loja principal |
| `http://localhost:8080/admin/dashboard` | Painel administrativo |
| `http://localhost:8080/funcionarios/atendimento` | Dept. Atendimento |
| `http://localhost:8080/funcionarios/producao` | Dept. Produção |
| `http://localhost:8080/funcionarios/entrega` | Dept. Entrega |
| `http://localhost:8080/funcionarios/financeiro` | Dept. Financeiro |
| `http://localhost:8081` | phpMyAdmin (banco de dados) |

---

## 🔑 Credenciais Padrão

| Perfil | E-mail | Senha |
|---|---|---|
| 👑 Administrador | admin@doceencanto.com.br | Admin@2024! |
| 🛍️ Cliente Teste | cliente@teste.com.br | Cliente@2024! |
| 🎀 Atendente | ana@doceencanto.com.br | Employee@2024! |
| 🏭 Confeiteira | maria@doceencanto.com.br | Employee@2024! |
| 🚚 Entregador | carlos@doceencanto.com.br | Employee@2024! |
| 💰 Financeiro | fernanda@doceencanto.com.br | Employee@2024! |

---

## 🏗️ Arquitetura do Projeto

```
confeitaria/
├── docker/
│   ├── Dockerfile              # PHP 8.2 + Composer + Node
│   ├── nginx/default.conf      # Servidor web
│   └── mysql/init.sql          # Init do banco
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # AdminController
│   │   │   ├── Employee/       # EmployeeController
│   │   │   └── Shop/           # ShopController, CartController, OrderController
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── EmployeeMiddleware.php
│   └── Models/                 # User, Product, Category, Order, Payment...
├── database/
│   ├── migrations/             # Schema do banco
│   └── seeders/                # Dados iniciais
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php       # Layout principal (loja)
│   │   └── admin.blade.php     # Layout admin/funcionários
│   ├── pages/                  # Home, produtos, carrinho, checkout
│   ├── admin/                  # Dashboard, pedidos, produtos
│   ├── employee/               # Atendimento, produção, entrega, financeiro
│   └── auth/                   # Login, registro
├── routes/web.php              # Todas as rotas
├── docker-compose.yml          # Orquestração dos serviços
└── setup.sh                    # Script de instalação
```

---

## 🗄️ Banco de Dados

### Tabelas Principais

| Tabela | Descrição |
|---|---|
| `users` | Clientes, funcionários e admin |
| `categories` | Bolos, Tortas, Cupcakes, Doces |
| `products` | Produtos com preço, estoque, customizações |
| `orders` | Pedidos com status completo |
| `order_items` | Itens de cada pedido |
| `payments` | Pagamentos (PIX, cartão, boleto) |
| `addresses` | Endereços dos clientes |
| `departments` | Atendimento, Produção, Entrega, Financeiro |
| `employees` | Funcionários vinculados a departamentos |
| `coupons` | Cupons de desconto |

---

## 💳 Integração de Pagamento

O sistema usa **Mercado Pago** como gateway. Para ativar:

```env
# No arquivo .env
MERCADOPAGO_PUBLIC_KEY=APP_USR-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
MERCADOPAGO_ACCESS_TOKEN=APP_USR-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx-xxxxxx-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx-xxxxxxxx
```

Obter credenciais em: https://www.mercadopago.com.br/developers

---

## 🎨 Design System

### Paleta de Cores
| Nome | Hex | Uso |
|---|---|---|
| Blush | `#F9E4E8` | Fundos sutis, hover |
| Mauve | `#C4A0A8` | Cor principal |
| Mauve Dark | `#A07880` | Textos de destaque |
| Cream | `#FDF6F0` | Fundo principal |
| Gold | `#C9A96E` | CTAs secundários |

### Fontes
- **Display:** Cormorant Garamond (títulos elegantes)
- **Script:** Dancing Script (assinaturas, detalhes)
- **Body:** Nunito (texto corrido, labels)

---

## 📦 Stack Tecnológica

| Camada | Tecnologia |
|---|---|
| Backend | Laravel 11 (PHP 8.2) |
| Frontend | Blade + Tailwind CSS + Alpine.js |
| Banco de dados | MySQL 8.0 |
| Cache/Sessão | Redis |
| Servidor web | Nginx |
| Containerização | Docker + Docker Compose |
| Gerenciador DB | phpMyAdmin |
| Assets | Vite |

---

## 🔧 Comandos Úteis

```bash
# Ver logs em tempo real
docker compose logs -f app

# Acessar o container PHP
docker compose exec app bash

# Rodar artisan
docker compose exec app php artisan {comando}

# Limpar caches
docker compose exec app php artisan optimize:clear

# Parar containers
docker compose down

# Parar e remover volumes (RESET TOTAL)
docker compose down -v
```

---

*Desenvolvido com 💕 e muito açúcar — Doce Encanto Confeitaria Artesanal*
