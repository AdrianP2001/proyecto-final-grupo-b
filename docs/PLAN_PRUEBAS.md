# Plan de pruebas del Sistema de Gestión de Citas Odontológicas — Grupo B

**Objetivo:** verificar cada requerimiento funcional antes del segundo parcial. La columna «Resultado» se llena durante la ejecución en Docker; marcar **Pasa** o **Falla** y anotar el defecto si falla.

**Entorno de prueba:** `docker compose up -d --build` + `docker compose exec web php bin/crear_usuarios_demo.php`. Usuarios demo: `admin`, `recepcion`, `odontologo1` con la clave `DEMO_PASS` del `.env`.

**Leyenda de estados esperados:** 200 OK con datos; 403 sin permiso; 404 no existe; 422 validación; 409 regla de negocio.

---

## 1. M1 · CU-01 Inicio y cierre de sesión (RF-01, RF-02)

| # | Caso de prueba | Entrada / acción | Resultado esperado | Resultado | Estado |
| --- | --- | --- | --- | --- | --- |
| 1.1 | Ingreso correcto | `admin` + `DEMO_PASS` | Menú principal; sesión iniciada | | |
| 1.2 | Clave incorrecta | `admin` + clave cualquiera | Mensaje «Usuario o clave incorrectos»; no entra | | |
| 1.3 | Usuario inexistente | `nofue` + cualquier clave | Mismo mensaje neutro; no revela que el usuario no existe | | |
| 1.4 | Formulario sin token CSRF | Enviar POST `/login` eliminando el campo oculto | Rechazo 403 «Token de seguridad inválido» | | |
| 1.5 | Cerrar sesión | Botón Cerrar sesión | Vuelve a `/login`; al volver atrás no se ve el menú | | |
| 1.6 | Acceso de recepcionista a ruta de administrador | Iniciar como `recepcion` y abrir `/odontologos` | 403 «No tiene permiso para esta función» | | |
| 1.7 | Usuario desactivado no ingresa | Desactivar un usuario y reintentar login | Acceso denegado | | |

## 2. M1 · RF-03 Gestión de usuarios

| # | Caso de prueba | Entrada / acción | Resultado esperado | Resultado | Estado |
| --- | --- | --- | --- | --- | --- |
| 2.1 | Crear usuario con clave corta | Clave de 5 caracteres | Error 422 «mínimo 8 caracteres» | | |
| 2.2 | Nombre de usuario repetido | Crear `admin` otra vez | Error 409 de nombre existente | | |
| 2.3 | Desactivar el último administrador | Desactivar `admin` cuando es el único administrador activo | Error 409; no se desactiva | | |
| 2.4 | Vincular usuario con odontólogo | Crear usuario rol `odontologo` y elegir su ficha en el select | El odontólogo queda asociado por `usuario_id` | | |
| 2.5 | Editar usuario sin cambiar clave | Dejar el campo clave vacío | La clave anterior se mantiene | | |

## 3. M2 · CU-02 Pacientes (RF-04 a RF-06)

| # | Caso de prueba | Entrada / acción | Resultado esperado | Resultado | Estado |
| --- | --- | --- | --- | --- | --- |
| 3.1 | Cédula inválida | 9 dígitos o letras | Error 422 de 10 dígitos numéricos | | |
| 3.2 | Cédula duplicada | Repetir una cédula existente | Error 409 de identificación duplicada | | |
| 3.3 | Correo con formato inválido | `correo@mal` | Error 422 de formato de correo | | |
| 3.4 | Teléfono inválido | Caracteres no permitidos | Error 422 de teléfono | | |
| 3.5 | Búsqueda | Buscar apellido o cédula parcial | Solo coincidencias en la tabla | | |
| 3.6 | Editar paciente | Modificar teléfono y guardar | Datos actualizados; cédula se conserva única | | |
| 3.7 | Desactivar paciente | Botón Desactivar | Estado inactivo; el registro sigue en la tabla | | |

## 4. M3 · CU-03 Odontólogos (RF-07)

| # | Caso de prueba | Entrada / acción | Resultado esperado | Resultado | Estado |
| --- | --- | --- | --- | --- | --- |
| 4.1 | Listado | Abrir `/odontologos` | Tabla con los odontólogos de demostración | | |
| 4.2 | Registrar odontólogo nuevo | Nombres, apellidos y especialidad | Se guarda y aparece en el listado | | |
| 4.3 | Validación de campos vacíos | Enviar formulario sin datos | Error 422; el formulario conserva lo escrito | | |
| 4.4 | Editar odontólogo | Cambiar especialidad | Actualización reflejada | | |
| 4.5 | Desactivar con citas futuras | Desactivar un odontólogo con citas `programada` futuras | Error 409; no cambia el estado | | |
| 4.6 | Editar un id inexistente | `/odontologos/editar?id=9999` | 404 en lugar de error 500 | | |

## 5. M3 · RF-08 Horarios de atención

| # | Caso de prueba | Entrada / acción | Resultado esperado | Resultado | Estado |
| --- | --- | --- | --- | --- | --- |
| 5.1 | Registrar franja válida | Lunes 08:00–12:00 | Se lista en la pantalla del odontólogo | | |
| 5.2 | Hora fin <= hora inicio | 12:00–08:00 | Error 422 | | |
| 5.3 | Minutos fuera de bloque de 30 | 08:10–08:40 | Error 422 de bloques de 30 minutos | | |
| 5.4 | Cruce de franjas mismo día | Agregar 10:00–11:00 sobre 08:00–12:00 | Error 409 de cruce | | |
| 5.5 | Eliminar franja | Botón Eliminar | La franja desaparece del listado | | |

## 6. M4 · CU-04 Agendar cita (RF-09)

| # | Caso de prueba | Entrada / acción | Resultado esperado | Resultado | Estado |
| --- | --- | --- | --- | --- | --- |
| 6.1 | Cita en el pasado | Fecha y hora anteriores a hoy | Error 409 de pasado | | |
| 6.2 | Fuera del horario del odontólogo | Sábado o fuera de 08:00–17:00 | Error 409 de horario | | |
| 6.3 | Duración correcta | Seleccionar un hueco de 30 minutos | Se guarda con `fin = inicio + 30 min` | | |
| 6.4 | Cruce para el odontólogo | Segunda cita en el mismo hueco | Error 409; no se crea | | |
| 6.5 | Cruce para el paciente | Mismo paciente en dos citas simultáneas | Error 409; no se crea | | |
| 6.6 | Registro de historial | Agendar cita | Fila en `historial_citas` con acción `creada` y usuario | | |
| 6.7 | Paciente inactivo | Agendar a un paciente desactivado | Error 409 | | |

## 7. M4 · CU-05 Reprogramar (RF-10)

| # | Caso de prueba | Entrada / acción | Resultado esperado | Resultado | Estado |
| --- | --- | --- | --- | --- | --- |
| 7.1 | Reprogramación válida | Cambiar a otro hueco disponible | Fecha actualizada; historial `reprogramada` con horario anterior | | |
| 7.2 | Nuevo horario ocupado | Reprogramar a un hueco con cita | Error 409; la cita original no cambia | | |
| 7.3 | Reprogramar cita no programada | Editar una cita `atendida` | Error 409 | | |

## 8. M4 · CU-06 Cancelar (RF-11) y atender (RF-12)

| # | Caso de prueba | Entrada / acción | Resultado esperado | Resultado | Estado |
| --- | --- | --- | --- | --- | --- |
| 8.1 | Cancelar sin motivo | Textarea vacío | Error 422 de motivo obligatorio | | |
| 8.2 | Cancelar con motivo | Motivo escrito | Estado `cancelada`, motivo guardado, historial `cancelada` | | |
| 8.3 | Marcar atendida | Botón Atender en una cita programada | Estado `atendida`; historial `atendida` | | |
| 8.4 | Operación sobre cita cancelada | Intentar atender o reprogramar una cancelada | Error 409 | | |
| 8.5 | Historial completo | Abrir Historial de la cita | Todas las acciones con fecha, usuario y detalle | | |

## 9. M5 · CU-07 Agenda (RF-13, RF-14)

| # | Caso de prueba | Entrada / acción | Resultado esperado | Resultado | Estado |
| --- | --- | --- | --- | --- | --- |
| 9.1 | Carga del calendario | Abrir `/agenda` | Eventos del mes en curso con colores por estado | | |
| 9.2 | Filtro por odontólogo | Seleccionar un odontólogo y Filtrar | Solo sus citas en el calendario | | |
| 9.3 | Filtro por estado | Seleccionar `cancelada` | Solo citas canceladas | | |
| 9.4 | Enlace al historial | Clic sobre un evento | Navega al detalle de la cita | | |

## 10. Pruebas transversales

| # | Caso | Resultado esperado | Resultado | Estado |
| --- | --- | --- | --- | --- |
| 10.1 | Todo texto de salida escapado | No se ejecuta HTML enviado en formularios (prueba con `<b>` en un nombre) | | |
| 10.2 | SQL con parámetros | No existe concatenación de valores en consultas del repositorio | | |
| 10.3 | Archivo `.env` excluido del Git | `.gitignore` contiene `.env`; nunca se sube | | |
| 10.4 | Log de errores | Error inesperado queda registrado en `storage/errores.log` | | |

### Resultado global de la ejecución

- Casos ejecutados: ____ de 37
- Casos aprobados: ____
- Defectos corregidos: ____
- Responsable de la ejecución: ________________ Fecha: ____________
