#!/bin/bash
# Script de verificación de Docker

echo "=== Verificando configuración Docker ==="
echo ""

# Verificar que docker-compose.yml existe
if [ ! -f "docker-compose.yml" ]; then
    echo "❌ ERROR: docker-compose.yml no encontrado"
    exit 1
else
    echo "✅ docker-compose.yml encontrado"
fi

# Verificar que Dockerfile existe
if [ ! -f "Dockerfile" ]; then
    echo "❌ ERROR: Dockerfile no encontrado"
    exit 1
else
    echo "✅ Dockerfile encontrado"
fi

# Verificar que los contenedores están corriendo
echo ""
echo "=== Estado de contenedores ==="
docker-compose ps

echo ""
echo "=== Verificando servicios ==="

# Verificar web
if curl -s http://localhost:8080 > /dev/null; then
    echo "✅ Servicio web respondiendo en http://localhost:8080"
else
    echo "❌ Servicio web NO responde en http://localhost:8080"
fi

# Verificar phpMyAdmin
if curl -s http://localhost:8081 > /dev/null; then
    echo "✅ phpMyAdmin respondiendo en http://localhost:8081"
else
    echo "❌ phpMyAdmin NO responde en http://localhost:8081"
fi

# Verificar MySQL
if docker exec futbol_mysql mysqladmin ping -h localhost -uroot -proot --silent; then
    echo "✅ MySQL está corriendo"
else
    echo "❌ MySQL NO está corriendo"
fi

echo ""
echo "=== Verificación completada ==="


