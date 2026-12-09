# Instrucciones para abrir el proyecto en Visual Studio Code

**Proyecto:** Sistema de Gestión de Citas Odontológicas — Grupo B · Construcción de Software
**IDE seleccionado:** Visual Studio Code (gratuito, multiplataforma)
**Repositorio:** https://github.com/AdrianP2001/proyecto-final-grupo-b

Esta guía permite a otra persona levantar el proyecto en un computador nuevo. No hace falta instalar PHP ni MySQL en el equipo: ambos corren dentro de contenedores Docker.

---

## 1. Requisitos previos (instalar una sola vez)

| Software | Versión recomendada | Para qué sirve |
| --- | --- | --- |
| Git | 2.40 o superior | Clonar el repositorio y subir cambios |
| Docker Desktop | última versión estable | Ejecutar PHP, MySQL y phpMyAdmin sin instalarlos localmente |
| Visual Studio Code | última versión estable | Editar el código |
| WSL 2 (solo Windows) | activado en Docker Desktop | Motor de contenedores en Windows |

Puertos que deben estar libres en el equipo: **8080** (aplicación), **8081** (phpMyAdmin) y **3307** (MySQL). Si alguno está ocupado, cambiar el puerto izquierdo en `docker-compose.yml`.

> No se usa XAMPP: la asignatura exige MySQL (no MariaDB), y el entorno ya viene con MySQL 8.4 dentro de Docker.

Verificar la instalación en la terminal (menú Terminal → Nueva Terminal en VS Code, o CMD/PowerShell en Windows):

```bash
git --version
docker --version
docker compose version
```

## 2. Obtener el código

### Opción A — Clonar desde GitHub (vía recomendada)

```bash
git clone https://github.com/AdrianP2001/proyecto-final-grupo-b.git citas-odontologicas
cd citas-odontologicas
```

### Opción B — Abrir el `.zip` de la entrega

1. Extraer el `.zip` entregado con clic derecho → *Extraer todo* (Windows) o `unzip`.
2. Abrir la carpeta extraída `citas-odontologicas` en VS Code (Archivo → Abrir carpeta).

## 3. Abrir el proyecto en Visual Studio Code

1. Abrir VS Code.
2. **Archivo → Abrir carpeta…** y seleccionar la carpeta `citas-odontologicas` (la que contiene `docker-compose.yml`).
3. En la barra superior: **Terminal → Nueva Terminal** para usar la terminal integrada (atajo `Ctrl + Ñ` en distribución latina, `` Ctrl + ` `` en inglés).

### Extensiones recomendadas (panel de extensiones, `Ctrl + Shift + X`)

| Extensión | Uso |
| --- | --- |
| PHP Intelephense | Autocompletado, resaltado y detección de errores de PHP |
| Docker | Vista previa de contenedores y gestión de `docker-compose.yml` |
| MySQL, MariaDB and SQLite Viewer (o similar) | Consultar tablas sin salir de VS Code (opcional; también está phpMyAdmin en el navegador) |
| Error Lens | Muestra los errores de sintaxis en línea (opcional) |

## 4. Configurar las variables de entorno

El proyecto necesita un archivo `.env` que **no** se sube a GitHub. Desde la carpeta del proyecto en la terminal:

```bash
# Linux / macOS / WSL:
cp .env.example .env

# Windows (CMD/PowerShell):
copy .env.example .env
```

Abrir `.env` y definir una clave de al menos 8 caracteres en `DEMO_PASS`; revisar `DB_PASS` y `DB_ROOT_PASS` (pueden dejar los valores de ejemplo en desarrollo).

```env
DB_NAME=citas_odontologicas
DB_USER=citas_user
DB_PASS=CambiarEstaClave123
DB_ROOT_PASS=CambiarClaveRoot123
APP_DEBUG=0
DEMO_PASS=Demo2026!
```

> `APP_DEBUG=1` muestra el mensaje real de los errores durante el desarrollo; volver a `0` antes de entregar. Nunca subir `.env` a GitHub (ya está en `.gitignore`).

## 5. Levantar el sistema con Docker Compose

En la terminal de la carpeta del proyecto:

```bash
docker compose up -d --build
```

La primera ejecución descarga las imágenes de PHP 8.4, MySQL 8.4 y phpMyAdmin y crea la base de datos. Esperar a que termine (1–5 minutos según la conexión).

Crear los usuarios de demostración:

```bash
docker compose exec web php bin/crear_usuarios_demo.php
```

## 6. Comprobar que funciona

| Prueba | Dirección / dato | Resultado esperado |
| --- | --- | --- |
| Inicio de sesión | http://localhost:8080 · usuario `admin`, clave = `DEMO_PASS` del `.env` | Menú principal con 5 tarjetas |
| Clave incorrecta | cualquier clave errónea | Mensaje «Usuario o clave incorrectos» |
| Agenda (RF-13, RF-14) | Menú → Agenda | Calendario FullCalendar; filtros por odontólogo y estado |
| Pacientes (RF-04 a RF-06) | Menú → Pacientes | Tabla con pacientes demo; búsqueda, Nuevo, Editar, Desactivar |
| Odontólogos (RF-07, RF-08) | Menú → Odontólogos · botón Horarios | CRUD de odontólogos; franjas horarias por día |
| Citas (RF-09 a RF-12) | Menú → Citas · Nueva cita | Agendar en bloques de 30 min; Reprogramar, Cancelar, Atender, Historial |
| Usuarios (RF-03) | Menú → Usuarios (solo administrador) | Listado, creación, edición y protección del último administrador |
| Base de datos | http://localhost:8081 · servidor `db`, usuario `root`, clave = `DB_ROOT_PASS` | Las 7 tablas: roles, usuarios, pacientes, odontologos, horarios, citas, historial_citas |

Usuarios de demostración: `admin` (administrador), `recepcion` (recepcionista), `odontologo1` (odontólogo). Todos usan la misma clave `DEMO_PASS`.

## 7. Estructura del proyecto y flujo de una petición

```
citas-odontologicas/
├── public/index.php          Entrada única: rutas M1–M5, excepciones, arranque de sesión
├── app/
│   ├── Core/                  Config, Database (PDO), Sesion, Csrf, Vista, Router
│   ├── Controllers/          Auth, Home, Odontologo, Horario, Paciente, Usuario, Cita, Agenda
│   ├── Services/             Auth, Odontologo, Horario, Paciente, Usuario, Cita (reglas de negocio)
│   ├── Repositories/         Usuario, Odontologo, Horario, Paciente, Cita (solo capa con SQL)
│   ├── Views/                Vistas PHP con Bootstrap 5.3 y calendario FullCalendar
│   └── Exceptions/           Validacion (422), ReglaNegocio (409), NoAutorizado (403), NoEncontrado (404)
├── database/                 01_esquema.sql, 02_datos_demo.sql
├── bin/crear_usuarios_demo.php
├── config/config.php
├── docs/                     INSTRUCCIONES_IDE.md, PLAN_PRUEBAS.md
├── docker-compose.yml, Dockerfile, docker/apache.conf
└── storage/                  Log de errores y datos locales (no se versiona el contenido)
```

**Flujo:** `public/index.php` (rutas) → Controlador → Servicio (validaciones y reglas) → Repositorio (SQL preparado) → Vista.

**Rutas principales:** `/login`, `/logout`, `/odontologos`, `/horarios`, `/pacientes`, `/usuarios`, `/citas`, `/citas/historial`, `/agenda`, `/agenda/eventos` (JSON para el calendario). El plan de pruebas `docs/PLAN_PRUEBAS.md` lista los 53 casos que deben recorrerse antes de la entrega final.

## 8. Comandos de uso diario

| Acción | Comando |
| --- | --- |
| Encender el sistema | `docker compose up -d` |
| Apagar el sistema | `docker compose down` |
| Ver los errores recientes | `docker compose logs web --tail 30` |
| Leer el log de la aplicación | `docker compose exec web cat storage/errores.log` |
| Revisar sintaxis de un PHP | `docker compose exec web php -l app/Controllers/OdontologoController.php` |
| Reiniciar la base desde cero | `docker compose down -v` → `docker compose up -d --build` → crear usuarios demo |

Los cambios en los archivos PHP se reflejan al recargar el navegador; no es necesario reiniciar Docker. Los scripts de `database/` solo se ejecutan cuando el volumen de MySQL está vacío: si se modifican las tablas, avisar al grupo y reiniciar la base con el comando anterior.

## 9. Convenciones para agregar un módulo

1. Trabajar siempre en una rama: `git checkout -b modulo-nombre`; nunca editar directamente en `main`.
2. Registrar la ruta en `public/index.php` con `$r->agregar(método, ruta, Controlador::class, 'acción', roles)`.
3. Toda petición POST debe incluir `<?= Csrf::campo() ?>` en el formulario.
4. Todo texto mostrado en una vista debe pasar por `Vista::e(...)`.
5. El SQL va solo en el Repositorio, con consultas preparadas (`:parametro`); nunca concatenar valores.
6. Las claves nunca van en el código: salen del `.env` mediante `config/config.php`.
7. Commits pequeños con mensaje claro y Pull Request para revisión antes de unir a `main`.

## 10. Solución de problemas frecuentes

| Síntoma | Causa probable | Solución |
| --- | --- | --- |
| Puerto 8080 ocupado | Otro programa usa el puerto | Cambiar `8080:80` por `8082:80` en `docker-compose.yml` y reiniciar |
| «Connection refused» en localhost:8080 | MySQL aún no terminaba de iniciar | Esperar 10 segundos y recargar; revisar `docker compose logs db` |
| Las tablas no aparecen en phpMyAdmin | El volumen ya existía con otra versión del esquema | `docker compose down -v` y volver a levantar |
| Error 500 al guardar un registro | Envío de un valor booleano en una columna numérica de MySQL | Enviar `$valor ? 1 : 0` desde el repositorio |
| «Token de seguridad inválido» | Falta el campo CSRF en el formulario POST | Agregar `<?= Csrf::campo() ?>` dentro del `<form>` |
| `unknown shorthand flag: 'd' in -docker` | Al pegar, dos comandos quedaron en una sola línea sin separador (por ejemplo `down -vdocker compose up`) | Escribir cada comando en su propia línea (presionar Enter entre uno y otro) o separarlos con `;` en PowerShell |
| Aviso «LF will be replaced by CRLF» en Windows | Diferencia de saltos de línea entre Git y Windows | Es informativo, no impide trabajar |
| No aparece la carpeta `vendor/` | No se usan dependencias externas PHP; no es necesario | Ignorar; `.gitignore` ya la excluye |
