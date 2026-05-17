#!/bin/bash

# Script para iniciar o servidor do Sistema de Educação Financeira

echo "🚀 Iniciando Sistema de Educação Financeira..."
echo ""

# Verificar se PHP está instalado
if ! command -v php &> /dev/null; then
    echo "❌ PHP não encontrado!"
    echo "📦 Instalando PHP via Homebrew..."
    echo ""

    # Verificar se Homebrew está instalado
    if ! command -v brew &> /dev/null; then
        echo "📦 Instalando Homebrew..."
        /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
    fi

    # Instalar PHP
    brew install php
    echo ""
fi

# Verificar se MySQL está instalado
if ! command -v mysql &> /dev/null; then
    echo "⚠️  MySQL não encontrado!"
    echo "💡 Para instalar: brew install mysql"
    echo "💡 Para iniciar: brew services start mysql"
    echo ""
fi

echo "🌐 Iniciando servidor PHP em http://localhost:8000"
echo "📁 Diretório: $(pwd)"
echo ""
echo "Para parar o servidor: Ctrl+C"
echo ""

# Iniciar servidor PHP
php -S localhost:8000