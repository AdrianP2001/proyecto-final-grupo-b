# Entrega del Proyecto — Sistema de Gestión de Citas Odontológicas (Grupo B)

| Dato | Valor |
| --- | --- |
| Universidad / carrera | Universidad de Guayaquil · Carrera de Software |
| Asignatura | Construcción de Software |
| Docente | Franklin Ricardo Parrales Bravo |
| Curso | SOF-S-MA-6-3 · Grupo B (8 integrantes) |
| Proyecto | Sistema de Gestión de Citas Odontológicas |
| Tecnologías | PHP 8.4 · MySQL 8.4 · Bootstrap 5.3 · FullCalendar 5 · Docker Compose · Visual Studio Code |
| Repositorio GitHub | https://github.com/AdrianP2001/proyecto-final-grupo-b |
| Estado | Código funcional de los 14 requerimientos; en ejecución del plan de pruebas |

> Documento consolidado en un solo `.md`: entrega de código comentado, instrucciones para abrir el proyecto en el IDE, avance del artículo y bitácora con módulos implementados y porcentaje de avance.

---

## 1. Correspondencia entre lo pedido y la entrega

| Lo solicitado | Dónde está |
| --- | --- |
| Proyecto en `.zip` o con link de GitHub | Link del repositorio en la tabla superior; `.zip` con el código completo |
| Código comentado | Sección 2: cabecera `Archivo / Proyecto / Descripción` en cada archivo y comentarios en reglas de negocio |
| Instrucciones detalladas para abrir el proyecto en el IDE seleccionado (Visual Studio Code) | Sección 3; guía ampliada en `docs/INSTRUCCIONES_IDE.md` |
| Avance del artículo (conclusiones y experiencias de aprendizaje) | Sección 4 |
| Bitácora con módulos/componentes implementados y porcentaje | Sección 5 |
| Plan de pruebas | `docs/PLAN_PRUEBAS.md` (37 casos funcionales y transversales) |

---

## 2. Código fuente comentado

Convenciones: cada archivo PHP abre con un bloque `/** Archivo / Proyecto / Descripción */`; las vistas llevan comentario de encabezado; las reglas de negocio se explican en el `Service`; las consultas SQL viven solo en el `Repository`, con parámetros preparados; todo `POST` incluye el token `Csrf::campo()`; toda salida de vista pasa por `Vista::e(...)`.

### Estructura y archivos (62 archivos: 48 PHP, 2 SQL y el resto de configuración, documentación y estilos)

| Capa | Archivos | Contenido |
| --- | --- | --- |
| Entrada | `public/index.php`, `public/.htaccess`, `public/css/app.css` | Rutas de los 5 módulos, reescritura de Apache y estilos |
| Núcleo `app/Core/` | `Config`, `Database` (PDO), `Sesion`, `Csrf`, `Vista`, `Router` | Configuración por entorno, conexión, sesión segura, CSRF, render y enrutador con control de roles |
| Controladores `app/Controllers/` | `Auth`, `Home`, `Odontologo`, `Horario`, `Paciente`, `Usuario`, `Cita`, `Agenda` | Acciones web de cada módulo |
| Servicios `app/Services/` | `Auth`, `Odontologo`, `Horario`, `Paciente`, `Usuario`, `Cita` | Validaciones y reglas de negocio (422, 409) |
| Repositorios `app/Repositories/` | `Usuario`, `Odontologo`, `Horario`, `Paciente`, `Cita` | Única capa con SQL preparado; transacción y `FOR UPDATE` en citas |
| Vistas `app/Views/` | `auth/login`, `layout/base`, `home/inicio`, `errors/error`, `odontologos/*`, `horarios/index`, `pacientes/*`, `usuarios/*`, `citas/*`, `agenda/index` | Formularios, tablas, calendario FullCalendar y pantallas de error |
| Excepciones `app/Exceptions/` | `Validacion` (422), `ReglaNegocio` (409), `NoAutorizado` (403), `NoEncontrado` (404) | Manejo centralizado de errores |
| Base de datos `database/` | `01_esquema.sql`, `02_datos_demo.sql` | 7 tablas con claves foráneas, `CHECK` e índices; datos de demostración |
| Orquestación | `docker-compose.yml`, `Dockerfile`, `docker/apache.conf`, `.env.example`, `.gitignore` | Servicios web (8080), MySQL (3307) y phpMyAdmin (8081) |
| Documentación | `README.md`, `docs/INSTRUCCIONES_IDE.md`, `docs/PLAN_PRUEBAS.md`, este documento | Soporte, IDE y pruebas |

### Rutas implementadas

| Módulo | Rutas principales |
| --- | --- |
| Sesión | `GET/POST /login`, `POST /logout`, `GET /` |
| M3 Odontólogos (RF-07) | `/odontologos` listar, `nuevo`, `guardar`, `editar`, `actualizar`, `activar`, `desactivar` |
| M3 Horarios (RF-08) | `/horarios`, `/horarios/guardar`, `/horarios/eliminar` |
| M2 Pacientes (RF-04 a RF-06) | `/pacientes` con búsqueda, `nuevo`, `guardar`, `editar`, `actualizar`, `activar`, `desactivar` |
| M1 Usuarios (RF-03) | `/usuarios`, `nuevo`, `guardar`, `editar`, `actualizar`, `activar`, `desactivar` |
| M4 Citas (RF-09 a RF-12) | `/citas`, `nuevo`, `guardar`, `editar`, `actualizar`, `cancelar`, `procesarCancelar`, `atender`, `historial` |
| M5 Agenda (RF-13, RF-14) | `GET /agenda`, `GET /agenda/eventos` (JSON para FullCalendar) |

---

## 3. Instrucciones para abrir el proyecto en Visual Studio Code

Guía ampliada y con solución de problemas en `docs/INSTRUCCIONES_IDE.md`. Pasos esenciales:

1. **Instalar:** Git, Docker Desktop (con WSL 2 en Windows) y Visual Studio Code; extensiones recomendadas *PHP Intelephense* y *Docker*. Liberar los puertos 8080, 8081 y 3307.
2. **Obtener el código:**
   - GitHub: `git clone https://github.com/AdrianP2001/proyecto-final-grupo-b.git citas-odontologicas`
   - Zip: extraer el comprimido y abrir la carpeta `citas-odontologicas` con **Archivo → Abrir carpeta**.
3. **Variables de entorno:** copiar `.env.example` a `.env` (`cp .env.example .env` o `copy .env.example .env`) y definir `DEMO_PASS` con al menos 8 caracteres.
4. **Levantar el sistema** en la terminal integrada:
   ```bash
   docker compose up -d --build
   docker compose exec web php bin/crear_usuarios_demo.php
   ```
5. **Verificar:**
   - http://localhost:8080 → ingresar con `admin` y la `DEMO_PASS` del `.env`.
   - Menú con Agenda, Pacientes, Odontólogos, Citas y Usuarios.
   - http://localhost:8081 (phpMyAdmin, servidor `db`, usuario `root`, clave `DB_ROOT_PASS`) con las 7 tablas.
6. **Comandos diarios:** encender `docker compose up -d`; apagar `docker compose down`; errores `docker compose logs web --tail 30`; log de la app `docker compose exec web cat storage/errores.log`; sintaxis `docker compose exec web php -l ruta/archivo.php`; reiniciar base `docker compose down -v` y volver a levantar.

Flujo de una petición: `public/index.php` (rutas) → **Controlador** → **Servicio** (reglas) → **Repositorio** (SQL preparado) → **Vista** (Bootstrap).

---

## 4. Avance del artículo (borrador de conclusiones y experiencias)

### Título
**Desarrollo de un sistema web de gestión de citas odontológicas con PHP, MySQL y Docker: implementación de los módulos funcionales del Grupo B**

**Autores:** Jonathan Ismael Cruz Alvarado; Dave Jesus Guaranda Quirumbay; Adan Jeffry Mendez Ponce; Cristhian Xavier Montaño Acosta; Shirley Magdalena Ortiz Lastra; Robinson Adrian Plaza Leon; Anthony Orlando Suarez Mendez; Kelvin Leandro Triviño Fuentes.

#### Resumen
El sistema digitaliza la gestión de una agenda odontológica con tres roles (administrador, recepcionista y odontólogo). Se implementó la funcionalidad de los 14 requerimientos funcionales sobre PHP 8.4 con arquitectura MVC por capas, MySQL 8.4, Bootstrap 5.3 y calendario FullCalendar, bajo Docker Compose. Este borrador documenta las decisiones técnicas, las reglas de negocio aplicadas, los obstáculos resueltos y los aprendizajes del equipo; el cierre del artículo se completará con los resultados del plan de pruebas.

#### 1. Introducción
La agenda manual de la clínica propicia cruces de horarios, pérdida de historiales y dificultad para consultar la disponibilidad. El sistema ofrece registro de pacientes, odontólogos y horarios, agendación de citas de 30 minutos con control de disponibilidad, cancelación y atención con historial, además de una vista de calendario.

#### 2. Objetivo
Construir una aplicación web funcional, reproducible en cualquier equipo, que cubra el ciclo de la cita: registrar datos maestros, agendar sin cruces, modificar o cancelar dejando constancia, atender la cita y consultarla en calendario, con acceso controlado por rol.

#### 3. Tecnologías y arquitectura
PHP 8.4 por capas (controlador, servicio, repositorio, vista); MySQL 8.4 LTS con 7 tablas; PDO con consultas preparadas; Docker Compose con los servicios `web`, `db` y `phpMyAdmin`; Bootstrap 5.3 en la interfaz; FullCalendar para la agenda; GitHub con ramas por módulo y Pull Request. Se descartó XAMPP porque incluye MariaDB y la asignatura exige MySQL.

La arquitectura aísla las reglas de negocio en servicios y concentra el SQL en repositorios; las excepciones con código HTTP (403, 404, 409, 422) se capturan en el front controller y se registran en `storage/errores.log`.

#### 4. Funcionalidad implementada
- **M1 Seguridad (RF-01 a RF-03):** inicio de sesión con `password_hash` y mensaje neutro; cierre de sesión; control de acceso por rol en el enrutador; token CSRF en formularios `POST`; gestión de usuarios con clave mínima de 8 caracteres, protección del último administrador y vinculación con la ficha del odontólogo.
- **M2 Pacientes (RF-04 a RF-06):** cédula única de 10 dígitos, validación de teléfono y correo, búsqueda por cualquier campo, edición y baja lógica.
- **M3 Odontólogos y horarios (RF-07, RF-08):** CRUD con activar/desactivar y regla de bloqueo si existen citas futuras; franjas de 30 minutos por día de la semana con validación de cruces.
- **M4 Citas (RF-09 a RF-12):** agendación en bloques de 30 minutos dentro del horario del odontólogo, sin citas en el pasado, sin cruce para el odontólogo ni para el paciente con bloqueo `FOR UPDATE` dentro de transacción; reprogramación, cancelación con motivo, marcado de atendida e historial por cada cambio en `historial_citas`.
- **M5 Agenda (RF-13, RF-14):** calendario mensual, semanal y diario con colores por estado y filtros por odontólogo y estado; los eventos se sirven por JSON desde `/agenda/eventos`.

#### 5. Dificultades encontradas y solución

| Problema | Solución aplicada |
| --- | --- |
| XAMPP incluye MariaDB y se exige MySQL | Entorno Docker con la imagen oficial `mysql:8.4` |
| Error 500 al cambiar estado: PDO recibía un booleano en columna numérica | Enviar el valor como `1` o `0` antes de `execute()` |
| Conflictos al fusionar en GitHub por archivos versionados en remoto | Resolución manual, `git pull` antes de subir y trabajo en ramas por módulo |
| Posible reserva doble de un mismo hueco entre dos usuarios | Transacción con `SELECT ... FOR UPDATE` sobre citas programadas que se cruzan |
| Franjas de horario superpuestas | Validación de cruce comparando `hora_inicio < :fin AND hora_fin > :inicio` por odontólogo y día |
| Formularios reenviados o manipulación de URL | Token CSRF en todo `POST` y verificación de rol en el enrutador |
| Pruebas con `php -r` fuera del servidor no reproducían las variables web | Validar siempre en el navegador contra el contenedor Apache |

#### 6. Aprendizajes
1. Separar controlador, servicio y repositorio evita mezclar SQL con interfaz y facilita las pruebas.
2. La seguridad se construye desde el primer formulario: hash de claves, CSRF, escape de salida y nunca revelar si el usuario existe.
3. Las consultas preparadas con PDO son obligatorias; concatenar valores habilitaría inyección SQL.
4. Una regla de negocio se modela antes de programar: bloques de 30 minutos, baja lógica, cruce de citas e historial obligatorio.
5. El entorno Docker elimina diferencias entre computadores del equipo; el código no depende de una instalación local de PHP o MySQL.
6. El historial de cambios (Git) y el de operaciones (tabla `historial_citas`) permiten reconstruir qué hizo cada usuario.

#### 7. Conclusiones parciales
Los 14 requerimientos funcionales quedaron implementados con la arquitectura y las reglas de negocio definidas en el diseño. La base técnica (entorno, datos, seguridad y reglas de integridad) está consolidada. El estado actual es de funcionalidad completa pendiente de validación formal: el siguiente paso es ejecutar `docs/PLAN_PRUEBAS.md`, corregir los defectos encontrados, probar el sistema en un computador distinto para el manual de soporte y cerrar el artículo con los resultados obtenidos.

#### 8. Trabajo pendiente
1. Ejecutar los 37 casos del plan de pruebas y registrar resultados.
2. Probar el manual de soporte en otro computador y ajustar el manual de soporte.
3. Actualizar diagramas de clases, secuencia y estados al código final.
4. Completar el manual de usuario con capturas de pantalla.
5. Fusión final de ramas a `main` y verificación de que el `.zip` de entrega contenga solo código, documentación y `.env.example` (nunca `.env`).

#### Referencias técnicas
- Documentación oficial de PHP 8.4: sesiones, `password_hash` y PDO.
- Documentación de MySQL 8.4: `CHECK`, claves foráneas, `ENUM` y `FOR UPDATE`.
- Documentación de Docker Compose, Bootstrap 5.3 y FullCalendar 5.
- Documento de diseño detallado y catálogo de requerimientos RF-01 a RF-14 del Grupo B.

---

## 5. Bitácora de actividades del Grupo B

### 5.1 Equipo y responsabilidades

| N° | Integrante | Rol principal | Módulo / documento |
| --- | --- | --- | --- |
| 1 | Jonathan Ismael Cruz Alvarado | Líder e integrador | GitHub, ramas, Docker, entrega; documento de alcance |
| 2 | Dave Jesus Guaranda Quirumbay | Desarrollo M1 | Seguridad, sesión, CSRF; RF-03 usuarios |
| 3 | Adan Jeffry Mendez Ponce | Desarrollo M2 | Pacientes; documento de requerimientos |
| 4 | Cristhian Xavier Montaño Acosta | Desarrollo M3 y base de datos | Odontólogos, horarios; script MySQL y datos de prueba |
| 5 | Shirley Magdalena Ortiz Lastra | Desarrollo M4 (agendar) | Agendar cita y disponibilidad; diagramas de secuencia |
| 6 | Robinson Adrian Plaza Leon | Desarrollo M4 (cambios) | Reprogramar, cancelar, atender, historial; diagramas de estados |
| 7 | Anthony Orlando Suarez Mendez | Desarrollo M5 e interfaz | Agenda FullCalendar y plantilla Bootstrap; diagrama de casos de uso |
| 8 | Kelvin Leandro Triviño Fuentes | Calidad y documentación | Plan de pruebas, manual de soporte; bitácora del grupo |

### 5.2 Registro cronológico de actividades

> La columna **Horas** se completa con el registro real de cada integrante antes de la entrega formal.

| Fecha | Integrante(s) | Actividad | Módulo / evidencia | Horas |
| --- | --- | --- | --- | --- |
| 26/11 16:01 | R. A. Plaza | Crear el repositorio en GitHub y la estructura inicial | Commit `82aa955` | __ |
| 26/11 16:13 | R. A. Plaza | Registrar nombres y reparto de roles del grupo | Commit `080998c` | __ |
| 27/11 13:52 | C. X. Montaño | Docker Compose, esquema de 7 tablas, datos demo e inicio de sesión | Commit `b8029c9`; base común + RF-01 | __ |
| 27/11 14:01 | C. X. Montaño | Resolver conflictos de fusión del repositorio | Commit `bfd6b36` | __ |
| 27/11 21:53 | C. X. Montaño | Listado de odontólogos funcionando | Commit `c31648d`; RF-07 | __ |
| 27/11 22:15 | C. X. Montaño | Registro de odontólogos con validación de campos | Commit `8585f59`; RF-07 | __ |
| 27/11 23:12 | C. X. Montaño | Edición, activación y desactivación con CSRF | Commit `7eed721`; RF-07 | __ |
| 27–29/11 | D. J. Guaranda | Hash de claves, token CSRF, control de rol, cierre de sesión, excepciones | `app/Core/`, `AuthService`, `AuthController`; RF-01, RF-02 | __ |
| 30/11 | C. X. Montaño | Módulo de horarios: validación de bloques de 30 minutos y cruces | `HorarioService`, `HorarioRepository`, `HorarioController`, `Views/horarios`; RF-08 | __ |
| 30/11 | A. J. Mendez (estructura) | Módulo de pacientes: búsqueda, alta, edición y baja lógica | `PacienteService`, `PacienteRepository`, `PacienteController`, `Views/pacientes`; RF-04 a RF-06 | __ |
| 30/11 | D. J. Guaranda | Gestión de usuarios, clave mínima, último administrador y vínculo con odontólogo | `UsuarioService`, `UsuarioRepository`, `UsuarioController`, `Views/usuarios`; RF-03 | __ |
| 30/11 | S. M. Ortiz · R. A. Plaza | Citas: agendar con transacción y `FOR UPDATE`, reprogramar, cancelar con motivo, atender e historial | `CitaService`, `CitaRepository`, `CitaController`, `Views/citas`; RF-09 a RF-12 | __ |
| 30/11 | A. O. Suarez | Agenda con FullCalendar y filtros por odontólogo y estado; correcciones de la interfaz | `AgendaController`, `Views/agenda`, rutas `/agenda`; RF-13, RF-14 | __ |
| 30/11 | J. I. Cruz · K. L. Triviño | Rutas completas, plan de pruebas, guía del IDE y documento de entrega | `public/index.php`, `docs/`, este documento | __ |
| Pendiente | Grupo completo | Ejecutar pruebas, registrar horas reales y actas de reunión; aprobar el reparto | `docs/PLAN_PRUEBAS.md` | __ |

### 5.3 Avance por componentes base

| Componente implementado | Responsable | Estado | Avance |
| --- | --- | --- | --- |
| Entorno Docker: web PHP 8.4 (8080), MySQL 8.4 (3307), phpMyAdmin (8081), volumen persistente | J. Cruz | Hecho | 100 % |
| Esquema MySQL: 7 tablas, claves foráneas, índices y `CHECK` | C. Montaño | Hecho | 100 % |
| Datos de demostración: pacientes, odontólogos y horarios | C. Montaño | Hecho | 100 % |
| Núcleo MVC: enrutador, PDO, sesión, CSRF, vistas y configuración | J. Cruz · D. Guaranda | Hecho | 100 % |
| Manejo de errores: cuatro excepciones HTTP, vista de error y `storage/errores.log` | D. Guaranda | Hecho | 100 % |
| Código comentado en todos los archivos de la entrega | Grupo | Hecho | 100 % |
| Plan de pruebas | K. Triviño | Redactado; en ejecución | 100 % del guion, casos por ejecutar |

### 5.4 Avance por módulo y requerimiento funcional

| Módulo | Requerimiento | Estado del código | Avance del RF |
| --- | --- | --- | --- |
| **M1 Seguridad y acceso** | RF-01 Inicio de sesión con hash y mensaje neutro | Implementado; probado en versión inicial | 100 % |
| | RF-02 Cierre de sesión, control por rol y CSRF | Implementado | 100 % |
| | RF-03 Gestión de usuarios y vínculo con odontólogo | Implementado; pendiente prueba formal | 100 % |
| **M2 Pacientes** | RF-04 Registrar paciente con cédula única | Implementado; pendiente prueba | 100 % |
| | RF-05 Buscar y editar paciente | Implementado; pendiente prueba | 100 % |
| | RF-06 Desactivar paciente (baja lógica) | Implementado; pendiente prueba | 100 % |
| **M3 Odontólogos y horarios** | RF-07 CRUD de odontólogos con bloqueo por citas futuras | Implementado | 100 % |
| | RF-08 Franjas horarias de 30 minutos sin cruces | Implementado; pendiente prueba | 100 % |
| **M4 Citas** | RF-09 Agendar con validación de horario y solapa (transacción) | Implementado; pendiente prueba de cruce | 100 % |
| | RF-10 Reprogramar con registro de horario anterior | Implementado; pendiente prueba | 100 % |
| | RF-11 Cancelar con motivo | Implementado; pendiente prueba | 100 % |
| | RF-12 Atender cita e historial de cambios | Implementado; pendiente prueba | 100 % |
| **M5 Agenda** | RF-13 Calendario mensual, semanal y diario | Implementado con FullCalendar | 100 % |
| | RF-14 Filtros por odontólogo y estado | Implementado | 100 % |

### 5.5 Resumen cuantitativo

| Indicador | Valor |
| --- | --- |
| Requerimientos funcionales totales | 14 (RF-01 a RF-14) |
| Requerimientos con código implementado | 14 |
| **Avance funcional del código** | **100 % (14 de 14)** |
| Casos de prueba redactados | 37 en `docs/PLAN_PRUEBAS.md` |
| Pendiente de cierre | Ejecutar pruebas, corregir defectos, manual de usuario, diagramas finales y fusión a `main` |

La diferencia entre «código implementado» y «probado» es deliberada: los módulos nuevos se validan contra el plan de pruebas antes de considerarse aprobados; hasta entonces el avance formal de calidad se reporta caso por caso en el plan de pruebas.

### 5.6 Orden de cierre del proyecto

1. Levantar el entorno y ejecutar los casos 1.1 a 10.4 del plan de pruebas; anotar resultados y corregir fallos.
2. Probar el manual de soporte en un computador distinto al de desarrollo.
3. Actualizar diagramas de clases, de secuencia y de estados al código final.
4. Redactar el manual de usuario con capturas de cada pantalla.
5. Fusionar las ramas a `main`, verificar que el `.zip` no contenga `.env` ni logs, y cerrar el artículo con los resultados de las pruebas.

---

## 6. Reglas técnicas y de seguridad aplicadas

- Trabajo en ramas por módulo; la fusión a `main` se hace por Pull Request revisado.
- Todo formulario `POST` incluye `<?= Csrf::campo() ?>`; el enrutador verifica token, sesión y rol.
- Las salidas de vista usan `Vista::e(...)`; el SQL solo aparece en repositorios con parámetros preparados.
- Los booleanos se guardan como `1`/`0`; las claves nunca van en el código ni en el repositorio (`.env` excluido por `.gitignore`).
- Los registros se desactivan, no se borran; cada cambio de cita queda en `historial_citas`.
- Las citas duran 30 minutos, no pueden agendarse en el pasado ni fuera del horario del odontólogo, y no se cruzan para el odontólogo o el paciente.

---

## 7. Checklist de la entrega

- [x] Código disponible en GitHub y en `.zip`
- [x] Código comentado (cabeceras por archivo y comentarios de reglas)
- [x] Instrucciones detalladas para abrir el proyecto en Visual Studio Code
- [x] Avance del artículo de conclusiones y experiencias
- [x] Bitácora con módulos/componentes y porcentaje de avance
- [x] Plan de pruebas funcional y transversal
- [ ] Ejecutar los 37 casos de prueba y registrar aprobados/defectos
- [ ] Completar horas reales, correos de integrantes y actas de reunión
- [ ] Manual de usuario con capturas y diagramas actualizados al código final
- [ ] Fusión final a `main` y verificación del `.zip` sin secretos ni logs
