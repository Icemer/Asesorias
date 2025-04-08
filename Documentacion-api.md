# 📚 Documentación de la API – Sistema de Asesorías Universitarias

Esta documentación describe los endpoints disponibles en la API desarrollada con Laravel.

---
## 📚 Tabla de Contenido

- [📦 Base de Datos](#base-de-datos)
  - [Tabla `users`](#tabla-users)
  - [Tabla `asesores`](#tabla-asesores)
  - [Tabla `materias`](#tabla-materias)
  - [Tabla `materias_asesor`](#tabla-materias_asesor)
  - [Tabla `horarioasesor`](#tabla-horarioasesor)
  - [Tabla `asesorias`](#tabla-asesorias)
  - [Tabla `solicitudasesoria`](#tabla-solicitudasesoria)

- [🌐 Endpoints de la API](#endpoints-de-la-api)
  - [`POST /api/usuarios`](#post-apiusuarios)
  - [`GET /api/materias-aprobadas`](#get-apimaterias-aprobadas)
  - [`GET /api/asesores`](#get-apiasesores)

- [🧪 Pruebas Unitarias](#pruebas-unitarias)

- [🛠 To-Do List del Proyecto](#to-do-list-del-proyecto)


# 🗂️ Estado del proyecto - Sistema de Asesorías 10/04/2025

| 🟢 Hecho | 🟡 En proceso | 🔴 Por hacer |
|---------|---------------|--------------|
| Registro de usuario (asesor o asesorado) | Documentación de todas las tablas en Markdown | Endpoint para registrar horarios disponibles |
| Endpoint `/materias-aprobadas` | Estándar de respuestas con `ApiResponse` | Endpoint para agendar asesorías |
| Endpoint `/usuarios` con guardado en `materias_asesor` | Tests automáticos para `/asesores` | Implementar login y autenticación |
| Seeder con alumno de prueba | Documentación de endpoints (`usuarios`, `materias-aprobadas`) | CRUD de disponibilidad |
| Frontend funcional para registro con selección de materias | | Endpoint para enviar comentarios y calificaciones |
| Tests para registro exitoso y errores | | Endpoint para listar asesorías agendadas |



# 📦 Base de Datos

Aquí se describen todas las tablas utilizadas en el sistema de asesorías, incluyendo campos, tipos de datos, claves y relaciones.
### 📋 Tabla: `users`

| Campo             | Tipo de dato      | Clave | Nulo | Descripción                                       |
|------------------|-------------------|-------|------|--------------------------------------------------|
| `id`             | BIGINT(20) UNSIGNED | PK    | No   | Identificador único del usuario (auto increment) |
| `NoCuenta`       | VARCHAR(8)        |       | No   | Número de cuenta del alumno                      |
| `name`           | VARCHAR(255)      |       | No   | Nombre completo del usuario                      |
| `email`          | VARCHAR(255)      | UQ    | No   | Correo electrónico (único)                       |
| `email_verified_at` | TIMESTAMP      |       | Sí   | Fecha de verificación del correo (nullable)      |
| `password`       | VARCHAR(255)      |       | No   | Contraseña cifrada                               |
| `remember_token` | VARCHAR(100)      |       | Sí   | Token de sesión para recordar login              |
| `created_at`     | TIMESTAMP         |       | Sí   | Fecha de creación del registro                   |
| `updated_at`     | TIMESTAMP         |       | Sí   | Fecha de última actualización del registro       |


### 📋 Tabla: `asesorados`

| Campo          | Tipo de dato        | Clave | Nulo | Descripción                                     |
|----------------|---------------------|-------|------|------------------------------------------------|
| `IdAsesorado`  | BIGINT(20) UNSIGNED | PK    | No   | Identificador único del asesorado (auto increment) |
| `NoCuenta`     | INT(11)             |       | No   | Número de cuenta del alumno asesorado          |
| `Nombre`       | VARCHAR(255)        |       | No   | Nombre completo del asesorado                  |
| `IdCarrera`    | BIGINT(20) UNSIGNED | FK    | No   | Carrera a la que pertenece                     |
| `Semestre`     | TINYINT(4)          |       | No   | Semestre actual del asesorado                  |
| `created_at`   | TIMESTAMP           |       | Sí   | Fecha de creación del registro                 |
| `updated_at`   | TIMESTAMP           |       | Sí   | Fecha de última modificación                   |

### 📋 Tabla: `asesores`

| Campo        | Tipo de dato        | Clave | Nulo | Descripción                                     |
|--------------|---------------------|-------|------|------------------------------------------------|
| `IdAsesor`   | BIGINT(20) UNSIGNED | PK    | No   | Identificador único del asesor (auto increment) |
| `NoCuenta`   | CHAR(10)            | UQ    | No   | Número de cuenta del alumno asesor             |
| `Nombre`     | VARCHAR(255)        |       | No   | Nombre completo del asesor                     |
| `IdCarrera`  | BIGINT(20) UNSIGNED | FK    | No   | Carrera a la que pertenece                     |
| `Semestre`   | TINYINT(4)          |       | No   | Semestre actual del asesor                     |
| `created_at` | TIMESTAMP           |       | Sí   | Fecha de creación del registro                 |
| `updated_at` | TIMESTAMP           |       | Sí   | Fecha de última modificación                   |

### 📋 Tabla: `asesorias`

| Campo         | Tipo de dato        | Clave | Nulo | Descripción                                          |
|---------------|---------------------|-------|------|-----------------------------------------------------|
| `IdAsesoria`  | BIGINT(20) UNSIGNED | PK    | No   | Identificador único de la asesoría (auto increment) |
| `IdAsesor`    | BIGINT(20) UNSIGNED | FK    | No   | Relación con el asesor que imparte la asesoría      |
| `IdAsesorado` | BIGINT(20) UNSIGNED | FK    | No   | Relación con el asesorado que recibe la asesoría    |
| `IdCarrera`   | BIGINT(20) UNSIGNED | FK    | No   | Carrera relacionada con la asesoría                 |
| `IdMateria`   | BIGINT(20) UNSIGNED | FK    | No   | Materia que se está asesorando                      |
| `Fecha`       | DATE                |       | No   | Fecha programada para la asesoría                   |
| `created_at`  | TIMESTAMP           |       | Sí   | Fecha de creación del registro                      |
| `updated_at`  | TIMESTAMP           |       | Sí   | Fecha de última modificación                        |

### 📋 Tabla: `encargadotutorias`

| Campo               | Tipo de dato        | Clave | Nulo | Descripción                                             |
|---------------------|---------------------|-------|------|--------------------------------------------------------|
| `IdEncargadoTutorias` | BIGINT(20) UNSIGNED | PK    | No   | Identificador único del encargado (auto increment)     |
| `NoEmpleado`        | INT(11)              |       | No   | Número de empleado del encargado                       |
| `Nombre`            | VARCHAR(255)         |       | No   | Nombre completo del encargado                          |
| `IdFacultad`        | BIGINT(20) UNSIGNED  | FK    | No   | Relación con la tabla `facultades`                     |
| `created_at`        | TIMESTAMP            |       | Sí   | Fecha de creación del registro                         |
| `updated_at`        | TIMESTAMP            |       | Sí   | Fecha de última modificación del registro              |

### 📋 Tabla: `horarioasesor`

| Campo             | Tipo de dato        | Clave | Nulo | Descripción                                           |
|-------------------|---------------------|-------|------|------------------------------------------------------|
| `IdHorarioAsesor` | BIGINT(20) UNSIGNED | PK    | No   | Identificador único del horario (auto increment)     |
| `IdAsesor`        | BIGINT(20) UNSIGNED | FK    | No   | Relación con el asesor que define el horario         |
| `HoraInicial`     | TIME                |       | No   | Hora en la que inicia la asesoría                    |
| `HoraFinal`       | TIME                |       | No   | Hora en la que termina la asesoría                   |
| `created_at`      | TIMESTAMP           |       | Sí   | Fecha de creación del registro                       |
| `updated_at`      | TIMESTAMP           |       | Sí   | Fecha de última modificación                         |

### 📋 Tabla: `materias_asesor`

| Campo              | Tipo de dato        | Clave | Nulo | Descripción                                               |
|--------------------|---------------------|-------|------|------------------------------------------------------------|
| `IdMateriaAsesor`  | BIGINT(20) UNSIGNED | PK    | No   | Identificador único del registro (auto increment)          |
| `IdMateria`        | BIGINT(20) UNSIGNED | FK    | No   | Relación con la materia que el asesor puede impartir       |
| `IdAsesor`         | BIGINT(20) UNSIGNED | FK    | No   | Relación con el asesor que imparte la materia              |
| `created_at`       | TIMESTAMP           |       | Sí   | Fecha de creación del registro                             |
| `updated_at`       | TIMESTAMP           |       | Sí   | Fecha de última modificación                               |

### 📋 Tabla: `solicitudasesoria`

| Campo                  | Tipo de dato        | Clave | Nulo | Descripción                                                 |
|------------------------|---------------------|-------|------|------------------------------------------------------------|
| `IdSolicitudAsesoria`  | BIGINT(20) UNSIGNED | PK    | No   | Identificador único de la solicitud (auto increment)        |
| `IdAsesorado`          | BIGINT(20) UNSIGNED | FK    | No   | Relación con el asesorado que realiza la solicitud          |
| `IdAsesor`             | BIGINT(20) UNSIGNED | FK    | No   | Relación con el asesor al que se solicita la asesoría       |
| `Dia`                  | DATE                |       | No   | Día propuesto para la asesoría                              |
| `HoraInicial`          | TIME                |       | No   | Hora de inicio de la asesoría solicitada                    |
| `HoraFinal`            | TIME                |       | No   | Hora de fin de la asesoría solicitada                       |
| `ConfirmacionSolicitud`| TINYINT(1)          |       | No   | Confirmación del asesor (1 = confirmada, 0 = pendiente/rechazada) |
| `created_at`           | TIMESTAMP           |       | Sí   | Fecha de creación del registro                              |
| `updated_at`           | TIMESTAMP           |       | Sí   | Fecha de última modificación del registro                   |

# 🌐 Endpoints de la API

A continuación se describen los endpoints disponibles en la API, el formato de las solicitudes y las posibles respuestas.

## 🔐 POST /api/usuarios

### 📝 Descripción:
Registra un nuevo usuario como asesor o asesorado.

### 📥 Request (JSON body):
```json
{
  "no_cuenta": "20231234",
  "email": "ejemplo@correo.com",
  "password": "12345678",
  "asesor": true,
  "asesorado": false,
  "materias": [1, 3, 5] // Solo si el usuario es asesor
}
```

### ✅ Respuesta Exitosa:
```json
{
    "mensaje": "Usuario registrado exitosamente.",
    "usuario": {
        "name": "Camila Ortiz Díaz",
        "email": "alumno@ejeqqqqm1plaaa0o.com",
        "NoCuenta": "11252463",
        "updated_at": "2025-04-05T21:39:51.000000Z",
        "created_at": "2025-04-05T21:39:51.000000Z",
        "id": 12
    }
}
```
## 🔍 GET /api/materias-aprobadas

### 📝 Descripción:
Obtiene las materias en las que el asesor tiene la calificacione necesaria para dar asesorias

### 📥 Request (URL):
```
GET /api/materias-aprobadas?Nocuenta=20231234

```

### ✅ Respuesta Exitosa:
```json

[
  { "id": 12, "nombre": "Estructura de Datos" },
  { "id": 18, "nombre": "Bases de Datos I" }
]
```

