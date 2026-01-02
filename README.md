# WordPress Development Environment

Entorno de desarrollo dockerizado para WordPress con MySQL y phpMyAdmin.

## 📋 Descripción

Este repositorio contiene una configuración completa de Docker Compose para un entorno de desarrollo de WordPress. Incluye:

- **WordPress** en puerto `8080`
- **MySQL 8.0** como base de datos
- **phpMyAdmin** en puerto `8081` para gestión de base de datos
- **Volúmenes persistentes** para plugins y datos

## 🚀 Requisitos Previos

- Docker Desktop instalado
- Docker Compose 2.0+
- Al menos 4GB de RAM disponible
- Puertos 8080 y 8081 disponibles

## ⚙️ Instalación y Configuración

### 1. Clonar el repositorio
```bash
git clone <tu-repo>
cd codespaces-ia
```

### 2. Configurar variables de entorno
```bash
cp .env.example .env
```

El archivo `.env` ya contiene credenciales por defecto. Personaliza si es necesario.

### 3. Construir e iniciar los contenedores
```bash
docker-compose up -d
```

Esto creará e iniciará:
- Contenedor de WordPress
- Contenedor de MySQL
- Contenedor de phpMyAdmin

### 4. Esperar a que los servicios estén listos
```bash
# Ver logs del servicio WordPress
docker-compose logs wordpress

# El servidor estará listo cuando veas "Apache is running"
```

## 🌐 Acceso a los Servicios

- **WordPress**: http://localhost:8080
- **phpMyAdmin**: http://localhost:8081

### Credenciales por defecto:
```
Usuario: wp
Contraseña: wp
Base de datos: wp
```

## 📁 Estructura de Carpetas

```
codespaces-ia/
├── docker-compose.yml       # Configuración de servicios Docker
├── .env.example             # Template de variables de entorno
├── .env                     # Variables de entorno (no commitar)
├── .gitignore               # Archivos a ignorar en git
├── README.md                # Este archivo
├── plugins-demo/            # Directorio para plugins de desarrollo
│   └── (Los plugins aparecerán aquí automáticamente)
└── wp-content/              # Contenido de WordPress
    └── plugins/             # Plugins (conectado a plugins-demo/)
```

## 🔌 Montaje de Volúmenes

El directorio `./plugins-demo` está montado en `/var/www/html/wp-content/plugins` dentro del contenedor. Esto permite:

- Desarrollar plugins localmente en tu máquina
- Que los cambios se reflejen automáticamente en WordPress
- Mantener el versionado de plugins en el repositorio

## 🛠️ Comandos Útiles

### Ver estado de los contenedores
```bash
docker-compose ps
```

### Ver logs
```bash
docker-compose logs -f wordpress
docker-compose logs -f db
docker-compose logs -f phpmyadmin
```

### Detener servicios
```bash
docker-compose down
```

### Eliminar volúmenes (⚠️ borra datos)
```bash
docker-compose down -v
```

### Acceder al contenedor WordPress
```bash
docker-compose exec wordpress bash
```

### Acceder a MySQL
```bash
docker-compose exec db mysql -u wp -p wp
```

## 📦 Desarrollo de Plugins

Los plugins deben colocarse en el directorio `./plugins-demo`:

```bash
# Ejemplo: crear un nuevo plugin
mkdir plugins-demo/mi-plugin
cd plugins-demo/mi-plugin
# Crear archivo mi-plugin.php
```

El plugin aparecerá automáticamente en la administración de WordPress.

## 🗄️ Gestión de Base de Datos

### Acceder a phpMyAdmin
1. Ir a http://localhost:8081
2. Usuario: `wp`
3. Contraseña: `wp`

### Hacer backup de la base de datos
```bash
docker-compose exec db mysqldump -u wp -p wp > backup.sql
```

### Restaurar base de datos
```bash
docker-compose exec -T db mysql -u wp -p wp < backup.sql
```

## 🔐 Seguridad

⚠️ **Importante**: Las credenciales en este repositorio son para desarrollo local únicamente. **NO usar en producción**. Cambiar inmediatamente en un entorno real.

## 🐛 Troubleshooting

### Puerto 8080 ya está en uso
```bash
# Cambiar puerto en .env o docker-compose.yml
# O liberar el puerto:
lsof -i :8080
kill -9 <PID>
```

### Base de datos no se inicializa
```bash
# Eliminar volúmenes y reiniciar
docker-compose down -v
docker-compose up -d
```

### WordPress muy lento
- Aumentar recursos de Docker
- Verificar con `docker stats`
- Revisar logs: `docker-compose logs wordpress`

## 📚 Recursos Útiles

- [Documentación de WordPress](https://wordpress.org/support/)
- [Documentación de Docker](https://docs.docker.com/)
- [Documentación de Docker Compose](https://docs.docker.com/compose/)
- [Documentación de MySQL](https://dev.mysql.com/doc/)

## 📝 Licencia

MIT

## 👤 Autor

Proyecto de desarrollo

---

**¿Preguntas?** Revisar los logs o documentación de Docker.