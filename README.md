# Logística Integral Perú

Sistema web de gestión y consulta de envíos desarrollado para el curso de Herramientas de Desarrollo.

## Descripción

El proyecto implementa un ambiente de desarrollo automatizado mediante Docker y Docker Compose, utilizando Apache, PHP 8.4 y MySQL 8.4.

## Requisitos

- Docker Desktop
- Docker Compose
- Git
- Navegador web

## Tecnologías utilizadas

- Apache
- PHP 8.4
- MySQL 8.4
- HTML y CSS
- Docker
- Docker Compose
- Git y GitHub

## Configuración

Clonar el repositorio e ingresar a la carpeta del proyecto.

Crear el archivo .env utilizando la plantilla:

    copy .env.example .env

Configurar las contraseñas en el archivo .env.

## Levantar el ambiente

    docker compose up -d --build

## Acceso al sistema

Página principal:

    http://localhost:8090

Consulta de envíos:

    http://localhost:8090/envios.php

## Contenedores

- web-logistica: Apache y PHP.
- mysql-logistica: Base de datos MySQL.

## Red y almacenamiento

- Red personalizada: logistica-network.
- Volumen persistente: logistica-data.
- Bind Mount: carpeta www vinculada a /var/www/html.

## Inicialización de la base de datos

El archivo database/init.sql crea automáticamente la tabla envios e inserta los diez registros iniciales cuando se inicializa un volumen vacío.

## Comandos de administración

Listar contenedores:

    docker compose ps

Listar imágenes:

    docker images

Listar redes:

    docker network ls

Listar volúmenes:

    docker volume ls

Consultar registros de ejecución:

    docker compose logs

Ingresar a MySQL:

    docker exec -it mysql-logistica mysql -u developer -p logistica_db

## Persistencia de datos

Eliminar los contenedores conservando la información:

    docker compose down

Levantar nuevamente los contenedores:

    docker compose up -d

Eliminar los contenedores y el volumen del proyecto:

    docker compose down -v

Advertencia: este último comando elimina los datos almacenados en el volumen del proyecto.

## Seguridad

El archivo .env contiene las credenciales locales y no debe publicarse en GitHub. Se incluye .env.example como plantilla de configuración.

## Conclusión

Docker permite estandarizar los ambientes de desarrollo, automatizar la instalación de dependencias y facilitar la distribución del proyecto entre desarrolladores.