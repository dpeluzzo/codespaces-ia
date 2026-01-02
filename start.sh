#!/bin/bash

# WordPress Development Environment - Quick Start

set -e

echo "🚀 Iniciando entorno de desarrollo de WordPress..."
echo ""

# Verificar si Docker está instalado
if ! command -v docker &> /dev/null; then
    echo "❌ Docker no está instalado. Por favor instala Docker Desktop."
    exit 1
fi

# Verificar si Docker Compose está disponible
if ! docker compose version &> /dev/null; then
    echo "❌ Docker Compose no está disponible."
    exit 1
fi

echo "✓ Docker disponible"
echo ""

# Crear archivo .env si no existe
if [ ! -f .env ]; then
    echo "📝 Creando archivo .env..."
    cp .env.example .env
    echo "✓ Archivo .env creado"
else
    echo "✓ Archivo .env ya existe"
fi

echo ""
echo "🐳 Iniciando contenedores..."
docker compose up -d

echo ""
echo "⏳ Esperando a que los servicios estén listos..."
sleep 5

# Mostrar estado de los contenedores
docker compose ps

echo ""
echo "✅ ¡Entorno listo!"
echo ""
echo "📍 Accesos disponibles:"
echo "   WordPress:  http://localhost:8080"
echo "   phpMyAdmin: http://localhost:8081"
echo ""
echo "🔐 Credenciales por defecto:"
echo "   Usuario: wp"
echo "   Contraseña: wp"
echo ""
echo "📋 Próximos pasos:"
echo "   1. Abre http://localhost:8080 en tu navegador"
echo "   2. Completa la instalación de WordPress"
echo "   3. Comienza a desarrollar plugins en ./plugins-demo"
echo ""
echo "💡 Ver logs: docker compose logs -f wordpress"
echo ""
