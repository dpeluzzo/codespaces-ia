# Guía de Desarrollo - WordPress Development Environment

Este documento contiene instrucciones detalladas para trabajar con el entorno de desarrollo.

## 🚀 Inicio Rápido

```bash
# Opción 1: Usar el script automatizado
./start.sh

# Opción 2: Comandos manuales
cp .env.example .env
docker compose up -d
```

## 📦 Desarrollo de Plugins

### Crear un nuevo plugin

```bash
# 1. Crear carpeta del plugin
mkdir plugins-demo/mi-plugin
cd plugins-demo/mi-plugin

# 2. Crear archivo principal (ejemplo básico)
cat > mi-plugin.php << 'EOF'
<?php
/**
 * Plugin Name: Mi Plugin
 * Plugin URI: https://ejemplo.com
 * Description: Descripción del plugin
 * Version: 1.0.0
 * Author: Tu Nombre
 * License: GPL v2 or later
 */

// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

// Aquí va tu código
?>
EOF
```

### Activar el plugin

1. Ve a http://localhost:8080/wp-admin
2. Ingresa a Plugins
3. Busca "Mi Plugin"
4. Haz clic en "Activar"

### Estructura recomendada para plugins

```
plugins-demo/mi-plugin/
├── mi-plugin.php           # Archivo principal del plugin
├── readme.txt              # Información del plugin
├── includes/
│   ├── class-activator.php
│   ├── class-deactivator.php
│   └── class-mi-plugin.php
├── admin/
│   ├── css/
│   ├── js/
│   └── partials/
├── public/
│   ├── css/
│   ├── js/
│   └── partials/
└── assets/
    ├── images/
    └── icons/
```

## 🗄️ Trabajar con la Base de Datos

### Acceder a MySQL directamente

```bash
# Conectarse a MySQL desde tu máquina
docker compose exec db mysql -u wp -p wp

# Dentro de MySQL:
mysql> SHOW TABLES;
mysql> SELECT * FROM wp_users;
mysql> EXIT;
```

### Hacer backup de la base de datos

```bash
# Crear backup SQL
docker compose exec db mysqldump -u wp -p wp > backups/backup-$(date +%Y%m%d-%H%M%S).sql

# Crear carpeta de backups si no existe
mkdir -p backups
```

### Restaurar desde backup

```bash
# Restaurar un backup
docker compose exec -T db mysql -u wp -p wp < backups/mi-backup.sql
```

## 🔌 Gestionar el Entorno Docker

### Ver logs

```bash
# Logs de WordPress
docker compose logs -f wordpress

# Logs de MySQL
docker compose logs -f db

# Logs de phpMyAdmin
docker compose logs -f phpmyadmin

# Todos los logs
docker compose logs -f
```

### Ejecutar comandos en contenedores

```bash
# En el contenedor de WordPress
docker compose exec wordpress bash

# En el contenedor de MySQL
docker compose exec db bash

# Ejecutar WP-CLI en WordPress
docker compose exec wordpress wp --help
```

### Reiniciar servicios

```bash
# Reiniciar todos
docker compose restart

# Reiniciar solo WordPress
docker compose restart wordpress

# Reiniciar solo MySQL
docker compose restart db
```

### Detener servicios

```bash
# Detener sin eliminar datos
docker compose down

# Detener y eliminar volúmenes (⚠️ borra datos)
docker compose down -v

# Detener solo un servicio
docker compose stop wordpress
```

## 🛠️ Desarrollo con WP-CLI

```bash
# Instalar WP-CLI en el contenedor (si no está)
docker compose exec wordpress bash -c "curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar && chmod +x wp-cli.phar && mv wp-cli.phar /usr/local/bin/wp"

# Listar usuarios
docker compose exec wordpress wp user list

# Crear un nuevo usuario
docker compose exec wordpress wp user create newuser user@example.com --role=editor

# Activar un plugin
docker compose exec wordpress wp plugin activate mi-plugin

# Desactivar un plugin
docker compose exec wordpress wp plugin deactivate mi-plugin

# Listar plugins activos
docker compose exec wordpress wp plugin list
```

## 🔧 Configuración Personalizada

### Cambiar puertos

Edita `.env` o `docker-compose.yml`:

```yml
services:
  wordpress:
    ports:
      - "8080:80"  # Cambiar "8080" por tu puerto deseado
  
  phpmyadmin:
    ports:
      - "8081:80"  # Cambiar "8081" por tu puerto deseado
```

### Cambiar credenciales

⚠️ **Solo si aún no has iniciado los contenedores**:

Edita `.env`:

```env
WP_DB_NAME=tu_base_datos
WP_DB_USER=tu_usuario
WP_DB_PASSWORD=tu_contraseña
WP_DB_ROOT_PASSWORD=tu_password_root
```

Luego:

```bash
docker compose down -v
docker compose up -d
```

## 📝 Debugging

### Activar debug en WordPress

Ya está habilitado por defecto en `.env`:

```env
WORDPRESS_DEBUG=true
WORDPRESS_DEBUG_LOG=/var/www/html/wp-content/debug.log
```

Ver logs:

```bash
docker compose exec wordpress tail -f /var/www/html/wp-content/debug.log
```

### Verificar salud de los servicios

```bash
docker compose ps

# Debe mostrar "healthy" para WordPress y MySQL
```

### Reinstalar todo (con pérdida de datos)

```bash
# Eliminar volúmenes, contenedores e imágenes
docker compose down -v --rmi all

# Reiniciar desde cero
docker compose up -d
```

## 📤 Despliegue

### Preparar para producción

Antes de hacer un despliegue real:

1. Cambiar credenciales en `.env`
2. Establecer `WORDPRESS_DEBUG=false`
3. Configurar certificados SSL
4. Usar una base de datos separada
5. Implementar backups automáticos
6. Usar variables de entorno seguros

## 🚨 Troubleshooting Común

### Puerto ya en uso

```bash
# Ver qué proceso usa el puerto 8080
lsof -i :8080

# Matar el proceso (obtén el PID del comando anterior)
kill -9 <PID>
```

### WordPress no inicia

```bash
# Ver logs detallados
docker compose logs wordpress

# Verificar salud del servicio
docker compose ps

# Si MySQL no está healthy, esperar más tiempo:
sleep 30 && docker compose ps
```

### Permisos de carpetas

```bash
# Entrar al contenedor
docker compose exec wordpress bash

# Cambiar permisos
chmod -R 755 /var/www/html/wp-content
chown -R www-data:www-data /var/www/html
```

### Limpiar caché

```bash
# Borrar cache de WordPress (si tienes plugin de caché)
docker compose exec wordpress wp cache flush

# Regenerar archivos .htaccess
docker compose exec wordpress wp rewrite flush
```

## 📚 Recursos Útiles

- [WordPress Plugin Handbook](https://developer.wordpress.org/plugins/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)
- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Documentation](https://docs.docker.com/compose/)
- [WP-CLI Documentation](https://wp-cli.org/)
- [MySQL Documentation](https://dev.mysql.com/doc/)

## 💬 Notas

- Los plugins deben estar en `plugins-demo/`
- Los cambios se sincronizarán automáticamente
- Los datos persisten en volúmenes Docker
- Se recomienda hacer backups regularmente

---

¿Tienes preguntas? Revisa los logs o consulta la documentación oficial.
