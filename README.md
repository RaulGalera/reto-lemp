# Entorno LEMP con Docker

Entorno de desarrollo **LEMP** (Linux, Nginx, MySQL, PHP) completamente dockerizado, diseñado para ejecutarse con **Docker Desktop en Windows**.

## Stack tecnológico

| Servicio | Tecnología |
|----------|-----------|
| Web Server | **Nginx** |
| Backend | **PHP** (con Dockerfile personalizado) |
| Base de datos | **MySQL** |
| Contenedores | **Docker / Docker Compose** |

## Estructura del proyecto

```
reto-lemp/
├── nginx/              # Configuración de Nginx
├── php/                # Dockerfile y configuración de PHP
├── src/                # Código fuente de la aplicación
└── docker-compose.yml  # Orquestación de servicios
```

## Requisitos previos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado y en ejecución (Windows)
- Git

## Instalación y uso

### 1. Clonar el repositorio

```bash
git clone https://github.com/RaulGalera/reto-lemp.git
cd reto-lemp
```

### 2. Levantar los contenedores

```bash
docker-compose up -d
```

### 3. Acceder a la aplicación

Abrir el navegador y dirigirse a:

```
http://localhost
```

### 4. Detener los contenedores

```bash
docker-compose down
```

## Comandos útiles

```bash
# Ver logs de todos los servicios
docker-compose logs -f

# Ver logs de un servicio específico
docker-compose logs -f nginx
docker-compose logs -f php

# Reconstruir las imágenes
docker-compose up -d --build

# Acceder al contenedor PHP
docker-compose exec php bash
```

## Desarrollo

El código fuente de la aplicación se encuentra en la carpeta `src/`. Cualquier cambio realizado en esta carpeta se reflejará automáticamente en el entorno gracias al volumen montado en Docker.

## Licencia

Este proyecto ha sido creado con fines educativos.