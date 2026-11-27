# Sistema de Gestión de Citas Odontológicas

Proyecto de Construcción de Software (Universidad de Guayaquil). PHP 8.4 · MySQL 8.4 · Bootstrap 5.3 · Docker Compose.

## Estado del primer parcial

| Módulo | Estado |
| --- | --- |
| Entorno Docker (web, MySQL, phpMyAdmin) | Hecho |
| Esquema MySQL (7 tablas) y datos de demostración | Hecho |
| M1 Inicio y cierre de sesión, roles, CSRF, excepciones | Hecho (falta probarlo) |
| M1 Gestión de usuarios | Pendiente |
| M2 Pacientes · M3 Odontólogos y horarios | Pendiente |
| M4 Citas · M5 Agenda | Pendiente |

## Manual de soporte (borrador)

### Requisitos previos
- Git
- Docker Desktop (Windows/Mac) o Docker Engine con el plugin Compose v2
- Puertos libres: 8080 (aplicación), 8081 (phpMyAdmin) y 3307 (MySQL)

No hace falta instalar PHP, MySQL ni XAMPP.

### Instalación
1. Clonar el repositorio y entrar en la carpeta:
   ```
   git clone <URL-del-repositorio> citas-odontologicas
   cd citas-odontologicas
   ```
2. Crear el archivo de variables y cambiar las claves:
   ```
   cp .env.example .env        # en Windows: copy .env.example .env
   ```
3. Levantar el sistema (la primera vez descarga imágenes y crea la base de datos):
   ```
   docker compose up -d --build
   ```
4. Crear los usuarios de demostración:
   ```
   docker compose exec web php bin/crear_usuarios_demo.php
   ```

### Comprobar que funciona
1. Abrir http://localhost:8080 e ingresar con `admin` y la clave `DEMO_PASS` del archivo `.env`.
2. Debe verse el menú principal.
3. Con una clave incorrecta debe aparecer «Usuario o clave incorrectos».
4. En http://localhost:8081 (servidor `db`, usuario `root`, clave `DB_ROOT_PASS`) deben verse las 7 tablas.

### Reiniciar la base de datos desde cero
```
docker compose down -v
docker compose up -d --build
docker compose exec web php bin/crear_usuarios_demo.php
```

### Problemas frecuentes
- *Puerto ocupado:* cambiar el puerto izquierdo en `docker-compose.yml` (por ejemplo `8082:80`).
- *Error de conexión a la base:* esperar unos segundos a que MySQL termine de iniciar y recargar.
- *No se ejecutó el script SQL:* los scripts de `database/` solo se aplican cuando el volumen está vacío; usar el reinicio de arriba.

## Estructura
Ver el Diseño Detallado de Software, sección 2.2.
