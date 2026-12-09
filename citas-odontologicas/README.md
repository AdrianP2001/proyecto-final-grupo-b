<!-- =============================================================
     Archivo: README.md
     Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
     Descripcion: Documento principal del repositorio: resumen del proyecto, estado por modulo, manual de soporte con pasos de instalacion y problemas frecuentes; remite a docs/INSTRUCCIONES_IDE.md.
     ============================================================= -->

# Sistema de Gestión de Citas Odontológicas

Proyecto de Construcción de Software (Universidad de Guayaquil). PHP 8.4 · MySQL 8.4 · Bootstrap 5.3 · Docker Compose.

## Estado del proyecto (implementación funcional de los 14 requerimientos; pruebas en ejecución)

| Módulo | Requerimientos implementados | Estado del código |
| --- | --- | --- |
| Entorno Docker (web PHP 8.4, MySQL 8.4, phpMyAdmin) | — | Hecho |
| Esquema MySQL (7 tablas) y datos de demostración | — | Hecho |
| Núcleo MVC (Router, PDO, Sesión, Csrf, Vista) y excepciones | — | Hecho |
| M1 Seguridad y acceso | RF-01 inicio de sesión, RF-02 cierre/roles/CSRF, RF-03 gestión de usuarios | Implementado; pendiente prueba de usuario administrador |
| M2 Pacientes | RF-04 registrar, RF-05 buscar y editar, RF-06 desactivar | Implementado; pendiente prueba de validaciones |
| M3 Odontólogos y horarios | RF-07 CRUD de odontólogos, RF-08 franjas horarias con validación de cruce | Implementado |
| M4 Citas | RF-09 agendar, RF-10 reprogramar, RF-11 cancelar con motivo, RF-12 atender e historial | Implementado; pendiente prueba de cruce y transacción |
| M5 Agenda | RF-13 calendario, RF-14 filtros por odontólogo y estado | Implementado con FullCalendar |

**Criterio de avance:** funcionalidad implementada para los 14 requerimientos (100 % del alcance funcional); falta la ejecución formal del plan de pruebas (`docs/PLAN_PRUEBAS.md`), corregir defectos que aparezcan y completar la documentación final. El detalle de actividades y porcentajes está en `ENTREGA_PARCIAL1_Grupo_B.md`; la guía paso a paso para abrir el proyecto en el IDE está en `docs/INSTRUCCIONES_IDE.md`.

### Rutas principales

| Área | Rutas |
| --- | --- |
| Sesión | `GET/POST /login`, `POST /logout`, `GET /` |
| Odontólogos | `/odontologos` (listar, nuevo, guardar, editar, actualizar, activar, desactivar) |
| Horarios | `/horarios`, `/horarios/guardar`, `/horarios/eliminar` |
| Pacientes | `/pacientes` (listar con búsqueda, nuevo, guardar, editar, actualizar, activar, desactivar) |
| Usuarios | `/usuarios` (nuevo, guardar, editar, actualizar, activar, desactivar) |
| Citas | `/citas` (nuevo, guardar, editar, actualizar, cancelar, procesarCancelar, atender, historial) |
| Agenda | `GET /agenda`, `GET /agenda/eventos` (JSON para FullCalendar) |

## Manual de soporte (borrador)

### Requisitos previos
- Git
- Docker Desktop (Windows/Mac) o Docker Engine con el plugin Compose v2
- Puertos libres: 8080 (aplicación), 8081 (phpMyAdmin) y 3307 (MySQL)

No hace falta instalar PHP, MySQL ni XAMPP.

### Instalación
1. Clonar el repositorio y entrar en la carpeta:
   ```
   git clone https://github.com/AdrianP2001/proyecto-final-grupo-b.git citas-odontologicas
   cd citas-odontologicas
   ```
   Si se recibe el `.zip` de la entrega en lugar del clon: extraerlo y abrir la carpeta `citas-odontologicas` en Visual Studio Code; el resto de pasos es el mismo.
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
