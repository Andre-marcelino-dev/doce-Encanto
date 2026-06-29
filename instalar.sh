#!/bin/bash
set -e

PINK='\033[1;35m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

echo -e "${PINK}🎂 Doce Encanto — Instalação Automática${NC}"
echo ""

# Verificar Docker
if ! command -v docker &>/dev/null; then
    echo "❌ Docker não encontrado. Instale o Docker primeiro."
    exit 1
fi

# Criar .env
if [ ! -f .env ]; then
    cp .env.example .env
    echo -e "${GREEN}✅ .env criado${NC}"
fi

# Subir apenas o container PHP primeiro (sem o app que precisa do Laravel)
echo -e "${YELLOW}🐳 Iniciando containers de suporte (MySQL, Redis)...${NC}"
docker compose up -d db redis

echo -e "${YELLOW}⏳ Aguardando MySQL iniciar (20s)...${NC}"
sleep 20

# Usar um container temporário PHP para instalar o Laravel
echo -e "${YELLOW}📦 Instalando Laravel e dependências (pode demorar 3-5 min)...${NC}"
docker run --rm \
  --network confeitaria_confeitaria_network \
  -v "$(pwd):/var/www" \
  -w /var/www \
  composer:latest \
  composer create-project laravel/laravel . --prefer-dist --no-interaction 2>&1 | tail -5

echo -e "${GREEN}✅ Laravel instalado${NC}"

# Agora copiar nossos arquivos customizados por cima
echo -e "${YELLOW}📁 Aplicando arquivos do projeto Doce Encanto...${NC}"

# Os arquivos já estão no lugar certo (copiados pelo zip)
# Só precisamos garantir que o .env está correto
grep -q "DB_HOST=db" .env || sed -i 's/DB_HOST=.*/DB_HOST=db/' .env
grep -q "DB_DATABASE=confeitaria_db" .env || sed -i 's/DB_DATABASE=.*/DB_DATABASE=confeitaria_db/' .env
grep -q "DB_USERNAME=confeitaria" .env || sed -i 's/DB_USERNAME=.*/DB_USERNAME=confeitaria/' .env
grep -q "DB_PASSWORD=confeitaria_secret" .env || sed -i 's/DB_PASSWORD=.*/DB_PASSWORD=confeitaria_secret/' .env
sed -i 's/CACHE_STORE=.*/CACHE_DRIVER=redis/' .env 2>/dev/null || true
sed -i 's/SESSION_DRIVER=.*/SESSION_DRIVER=file/' .env
grep -q "REDIS_HOST=redis" .env || sed -i 's/REDIS_HOST=.*/REDIS_HOST=redis/' .env

echo -e "${GREEN}✅ .env configurado${NC}"

# Subir o app agora
echo -e "${YELLOW}🐳 Subindo todos os containers...${NC}"
docker compose up -d --build

echo -e "${YELLOW}⏳ Aguardando app iniciar (15s)...${NC}"
sleep 15

# Permissões
docker compose exec app chmod -R 775 /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true
docker compose exec -T app chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

# Gerar chave
echo -e "${YELLOW}🔑 Gerando chave da aplicação...${NC}"
docker compose exec -T app php artisan key:generate --force

# Migrar
echo -e "${YELLOW}🗃️  Criando tabelas no banco...${NC}"
docker compose exec -T app php artisan migrate --force

# Seed
echo -e "${YELLOW}🌱 Inserindo dados iniciais...${NC}"
docker compose exec -T app php artisan db:seed --force

# Storage link
echo -e "${YELLOW}🔗 Configurando storage...${NC}"
docker compose exec -T app php artisan storage:link 2>/dev/null || true

# Cache
docker compose exec -T app php artisan config:clear
docker compose exec -T app php artisan route:clear
docker compose exec -T app php artisan view:clear

echo ""
echo -e "${PINK}🎉 ================================="
echo -e "   Instalação concluída com sucesso!"
echo -e "=================================${NC}"
echo ""
echo -e "${GREEN}  🌸 Loja:        http://localhost:8080"
echo -e "  ⚙️  Admin:       http://localhost:8080/admin/dashboard"
echo -e "  👩 Funcionários: http://localhost:8080/funcionarios/atendimento"
echo -e "  🗄️  phpMyAdmin:  http://localhost:8081"
echo ""
echo -e "  👑 Admin:   admin@doceencanto.com.br / Admin@2024!"
echo -e "  🛍️ Cliente: cliente@teste.com.br / Cliente@2024!"
echo -e "${NC}"
