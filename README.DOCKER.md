# Docker Setup - Fútbol Cloud

Este proyecto está dockerizado con PHP, MySQL y phpMyAdmin.

## Requisitos

- Docker
- Docker Compose

## Inicio Rápido

1. **Construir y levantar los contenedores:**
   ```bash
   docker-compose up -d --build
   ```

2. **Acceder a la aplicación:**
   - Aplicación web: http://localhost:8080
   - phpMyAdmin: http://localhost:8081

3. **Credenciales de base de datos:**
   - Host: `db` (desde dentro de Docker) o `localhost:3306` (desde fuera)
   - Usuario root: `root`
   - Contraseña root: `root`
   - Base de datos: `zizufc_fcloud`
   - Usuario adicional: `futbol_user` / `futbol_pass`

## Comandos Útiles

### Ver logs
```bash
docker-compose logs -f web
docker-compose logs -f db
```

### Detener contenedores
```bash
docker-compose down
```

### Detener y eliminar volúmenes (⚠️ elimina la base de datos)
```bash
docker-compose down -v
```

### Acceder al contenedor web
```bash
docker exec -it futbol_web bash
```

### Acceder a MySQL
```bash
docker exec -it futbol_mysql mysql -uroot -proot
```

### Reconstruir contenedores
```bash
docker-compose up -d --build
```

## Estructura de Servicios

- **web**: PHP 8.1 con Apache (puerto 8080)
- **db**: MySQL 8.0 (puerto 3306)
- **phpmyadmin**: phpMyAdmin (puerto 8081)

## Volúmenes

- El código fuente se monta como volumen para desarrollo
- Los datos de MySQL se persisten en el volumen `mysql_data`
- Los archivos de storage se montan desde `www/storage`

## Notas

- La base de datos se crea automáticamente al iniciar el contenedor
- Si necesitas importar un dump SQL, colócalo en `docker/mysql/init/` y se ejecutará automáticamente
- Los cambios en el código se reflejan inmediatamente (volumen montado)


