#!/bin/bash
# Script para verificar logs e diagnosticar erro 500
# Execute via SSH no servidor de produção

echo "=== DIAGNÓSTICO ERRO 500 - POST /dashboard/pastas/add ==="
echo ""

# Cores
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# 1. Verificar logs do CodeIgniter
echo -e "${YELLOW}1. Verificando logs do CodeIgniter...${NC}"
CI_LOG_PATH="src/app/logs/log-$(date +%Y-%m-%d).php"
if [ -f "$CI_LOG_PATH" ]; then
    echo -e "${GREEN}✓ Log encontrado: $CI_LOG_PATH${NC}"
    echo "Últimas 20 linhas:"
    tail -20 "$CI_LOG_PATH" | grep -v "^<?php" | tail -20
else
    echo -e "${RED}✗ Log do CodeIgniter não encontrado em: $CI_LOG_PATH${NC}"
    echo "Verificando se diretório existe..."
    ls -la src/app/logs/ 2>/dev/null || echo "Diretório não existe"
fi
echo ""

# 2. Verificar logs do PHP/Apache
echo -e "${YELLOW}2. Verificando logs do PHP/Apache...${NC}"
POSSIBLE_LOGS=(
    "/usr/local/apache/logs/error_log"
    "/var/log/apache2/error.log"
    "~/logs/error_log"
    "~/domains/areadocliente.bottcher.com.br/logs/error_log"
    "/var/log/php-fpm/error.log"
)

for log in "${POSSIBLE_LOGS[@]}"; do
    expanded_log=$(eval echo "$log")
    if [ -f "$expanded_log" ]; then
        echo -e "${GREEN}✓ Log encontrado: $expanded_log${NC}"
        echo "Últimas 10 linhas relacionadas a 'pastas/add':"
        grep -i "pastas/add\|PastasController\|Fatal\|Warning\|Error" "$expanded_log" | tail -10
        echo ""
    fi
done
echo ""

# 3. Verificar se arquivo foi atualizado
echo -e "${YELLOW}3. Verificando arquivo PastasController.php...${NC}"
CONTROLLER_PATH="src/app/controllers/admin/PastasController.php"
if [ -f "$CONTROLLER_PATH" ]; then
    echo -e "${GREEN}✓ Arquivo encontrado${NC}"
    echo "Data de modificação:"
    ls -lh "$CONTROLLER_PATH" | awk '{print $6, $7, $8, $9}'
    echo ""
    echo "Verificando se tem header Content-Type:"
    if grep -q "Content-Type: application/json" "$CONTROLLER_PATH"; then
        echo -e "${GREEN}✓ Header Content-Type encontrado${NC}"
    else
        echo -e "${RED}✗ Header Content-Type NÃO encontrado - ARQUIVO NÃO ATUALIZADO!${NC}"
    fi
    echo ""
    echo "Verificando método add() - últimas linhas:"
    grep -A 10 "public function add" "$CONTROLLER_PATH" | head -15
else
    echo -e "${RED}✗ Arquivo não encontrado: $CONTROLLER_PATH${NC}"
fi
echo ""

# 4. Verificar permissões
echo -e "${YELLOW}4. Verificando permissões...${NC}"
if [ -f "$CONTROLLER_PATH" ]; then
    ls -la "$CONTROLLER_PATH"
fi
if [ -d "src/app/logs" ]; then
    echo "Permissões do diretório logs:"
    ls -ld src/app/logs
fi
echo ""

# 5. Verificar banco de dados (conexão)
echo -e "${YELLOW}5. Verificando configuração do banco de dados...${NC}"
DB_CONFIG="src/app/config/database.php"
if [ -f "$DB_CONFIG" ]; then
    echo "Arquivo de configuração encontrado"
    # Não mostrar senha, apenas verificar se existe
    if grep -q "password" "$DB_CONFIG"; then
        echo -e "${GREEN}✓ Configuração de banco encontrada${NC}"
    fi
else
    echo -e "${RED}✗ Arquivo de configuração não encontrado${NC}"
fi
echo ""

# 6. Testar sintaxe PHP
echo -e "${YELLOW}6. Verificando sintaxe PHP do controller...${NC}"
if command -v php &> /dev/null; then
    php -l "$CONTROLLER_PATH" 2>&1
else
    echo "PHP CLI não encontrado"
fi
echo ""

echo -e "${YELLOW}=== FIM DO DIAGNÓSTICO ===${NC}"
echo ""
echo "Próximos passos:"
echo "1. Se o arquivo não foi atualizado, fazer upload novamente"
echo "2. Se houver erros nos logs, corrigir conforme indicado"
echo "3. Verificar se o banco de dados está acessível"
echo "4. Testar novamente a criação de pasta"

