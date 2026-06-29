#!/bin/bash

# ================================================
# Doce Encanto - Script de Configuração Inicial
# ================================================

set -e

GREEN='\033[0;32m'
PINK='\033[1;35m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

echo -e "${PINK}"
echo "  🎂 =============================================="
echo "       Doce Encanto - Confeitaria Artesanal       "
echo "       Setup Inicial do Sistema                   "
echo "  ================================================ ${NC}"
echo ""

# Check Docker
if ! command -v docker &> /dev/null; then
    echo -e "${RED}❌ Docker não encontrado. Instale o Docker Desktop primeiro.${NC}"
    echo "   Download: https://www.docker.com/products/docker-desktop"
    exit 1
fi

if ! command -v docker compose &> /dev/null; then
    echo -e "${RED}❌ Docker Compose não encontrado.${NC}"
    exit 1
fi

echo -e "${GREEN}✅ Docker encontrado${NC}"

# Copy .env
if [ ! -f .env ]; then
    echo -e "${YELLOW}📋 Criando arquivo .env...${NC}"
    cp .env.example .env
    echo -e "${GREEN}✅ .env criado${NC}"
fi

# Start containers
echo ""
echo -e "${PINK}🐳 Iniciando containers Docker...${NC}"
docker compose up -d --build

echo ""
echo -e "${YELLOW}⏳ Aguardando banco de dados estar pronto...${NC}"
sleep 15

# Generate key
echo -e "${PINK}🔑 Gerando chave da aplicação...${NC}"
docker compose exec app php artisan key:generate

# Run migrations
echo -e "${PINK}🗃️ Executando migrações...${NC}"
docker compose exec app php artisan migrate --force

# Seed database
echo -e "${PINK}🌱 Populando banco de dados...${NC}"
docker compose exec app php artisan db:seed --force

# Storage link
echo -e "${PINK}🔗 Criando link de storage...${NC}"
docker compose exec app php artisan storage:link

# Cache config
echo -e "${PINK}⚡ Otimizando configurações...${NC}"
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache

echo ""
echo -e "${PINK}"
echo "  🎉 =============================================="
echo "       Instalação Concluída com Sucesso! 🎂       "
echo "  ================================================"
echo ""
echo -e "${GREEN}  URLs de Acesso:${NC}"
echo -e "  🌸 Loja:        ${GREEN}http://localhost:8080${NC}"
echo -e "  ⚙️  Admin:       ${GREEN}http://localhost:8080/admin/dashboard${NC}"
echo -e "  👩‍🍳 Funcionários: ${GREEN}http://localhost:8080/funcionarios/dashboard${NC}"
echo -e "  🗄️  phpMyAdmin:  ${GREEN}http://localhost:8081${NC}"
echo ""
echo -e "${GREEN}  Credenciais:${NC}"
echo -e "  👑 Admin:    admin@doceencanto.com.br / Admin@2024!"
echo -e "  🛍️ Cliente:  cliente@teste.com.br / Cliente@2024!"
echo -e "  👩 Funcionários: {nome}@doceencanto.com.br / Employee@2024!"
echo -e "${PINK}"
echo "  Departamentos disponíveis:"
echo "    🎀 Atendimento → /funcionarios/atendimento"
echo "    🏭 Produção    → /funcionarios/producao"
echo "    🚚 Entrega     → /funcionarios/entrega"
echo "    💰 Financeiro  → /funcionarios/financeiro"
echo ""
echo -e "${NC}"
