# 📚 Documentación de la API – Sistema de Asesorías Universitarias

Esta documentación describe los endpoints disponibles en la API desarrollada con Laravel.

---

## 📚Tabla de Contenido

- [📦Base de Datos](#base-de-datos)
  - [Tabla `users`](#tabla-users)
  - [Tabla `asesores`](#tabla-asesores)
  - [Tabla `asesorados`](#tabla-asesorados)
  - [Tabla `materias`](#tabla-materias)
  - [Tabla `materias_asesor`](#tabla-materias_asesor)
  - [Tabla `horarioasesor`](#tabla-horarioasesor)
  - [Tabla `asesorias`](#tabla-asesorias)
  - [Tabla `solicitudasesoria`](#tabla-solicitudasesoria)
  - [Tabla `encargadotutorias`](#tabla-encargadotutorias)

- [🌐Endpoints de la API](#endpoints-de-la-api)
  - [`POST /api/usuarios`](#post-apiusuarios)
  - [`GET /api/materias-aprobadas`](#get-apimaterias-aprobadas)
  - [`POST /api/RegistrarHorariosAsesor`](#post-apiregistrarhorariosasesor)
  - [`POST /api/RegistrarSolicitarAsesoria`](#post-apiregistrarsolicitarasesoria)




---

## 🗂️ Estado del proyecto - Sistema de Asesorías (10/04/2025)

| 🟢 Hecho | 🟡 En proceso | 🔴 Por hacer |
|-------|------------|-----------|
| Estructuramos la BD | Confirmación de la solicitud (genera registro en asesorias) | Endpoint para Subir Evidencia |
| Endpoint `/materias-aprobadas` | DELETE HorariosAsesor | Endpoint para confirmar evidencia |
| Endpoint `/usuarios` con guardado en `materias_asesor` | DELETE MateriasAsesor | Reportes asesorados |
| Endpoint para registrar horarios disponibles `/RegistrarHorariosAsesor`|DELETE SolicitudesAsesoria (asesorado) | Implementar sistema de notificaciones |
| Endpoint para agendar asesorías`/RegistrarSolicitarAsesoria` |Reporte HorariosAsesor | Middlewares para proteccion de rutas segun el rol  |
| Endpoint `/login` | Reporte MateriasAsesor|  

---
# 🗂️ Estado del proyecto - Sistema de Asesorías (9/05/2025)

| 🟢 Hecho | 🟡 En proceso | 🔴 Por hacer |
|---------|---------------|--------------|
| **Endpoint** `/ConfirmarSolicitudAsesoria` | DELETE AsesoresFavoritos | Endpoint para Subir Evidencia |
| **Endpoint** `/EliminarHorario` | Cancelar solicitud asesoria | Endpoint para confirmar evidencia |
| **Endpoint** `/VerMateriasAsesor` | Cancelar asesoria | Requests personalizados para los endpoints que los necesiten |
| **Endpoint** `/VerHorariosAsesor` | Crear tabla calificaciones | Notificaciones de cancelación y confirmación |
| **Endpoint** `/VerSolicitudesAsesor` | Implementando notificaciones por correo | Middlewares para protección de rutas según el rol |
| **Endpoint** `/VerHistorialAsesorias` | Filtrado de Asesores (carrera, materia, horario)  | Endpoint para reportar a un usuario |
| Se agregaron notificaciones al registrarse y solicitar asesoría | Filtros para asesorias (carrera,status,evidencia) |  |
| Se creó la tabla `asesores_favoritos` | Endpoint para que el **asesorado y asesor confirmen si asistirán** a la asesoría |  |
| Se agregó el campo `modalidad` a la tabla de solicitudes |Evitar que un asesorado solicite una asesoría **en la misma hora y día** que ya tiene otra. |  |
| **Endpoint** `/VerAsesoresFavoritos` | Filtros para Solicitudes por status |  |
| **Endpoint** `/AgregarAsesorFavorito` | Implementar calificación de la asesoría (asesor y asesorado califican por separado). |  |

---
# 🗂️ Estado del proyecto - Sistema de Asesorías (21/05/2025)

| 🟢 Hecho | 🟡 En proceso | 🔴 Por hacer |
|---------|---------------|--------------|
| **Endpoint** `/CalificarAsesor` | DELETE AsesoresFavoritos | Endpoint para que el asesor inscriba mas materias  |
| **Endpoint** `/CalificarAsesorado` |Endpoint para Subir Evidencia  | Implementar recordatorios para las asesorias |
| **Endpoint** `/CalificarAsesoria` | Endpoint para confirmar evidencia  | Implementar un chat basico entre asesor y asesorado cuando se acepte la asesoria  |
| **Endpoint** `/VerAsesoresPorCarerra` | Notificaciones de cancelación y confirmación  |  |
| **Endpoint** `/VerAsesoresPorMateria` | Endpoint para reportar a un usuario   |  |
| **Endpoint** `/VerAsesoresPorHorario` | Endpoint para que el **asesorado y asesor confirmen si asistirán** a la asesoría    |  |
| Reportes de las solicitudes por filtros(por asesor/asesorado,por materia, por modalidad etc.) | Evitar que un asesorado solicite una asesoría **en la misma hora y día** que ya tiene otra. |  |
| **Endpoint** `/CancelarSolicitudAsesoria` | |  |
| **Endpoint** `/CancelarAsesoria` | |  |
| **Endpoint** `/VerAsesoresFavoritos` |  |  |
| **Endpoint** `/AgregarAsesorFavorito` | |  |

---
## Base de Datos

### Tabla: users

| Campo             | Tipo de dato        | Clave | Nulo | Descripción                                       |
|------------------|---------------------|-------|------|--------------------------------------------------|
| `id`             | BIGINT(20) UNSIGNED | PK    | No   | Identificador único del usuario (auto increment) |
| `NoCuenta`       | VARCHAR(8)          |       | No   | Número de cuenta del alumno                      |
| `name`           | VARCHAR(255)        |       | No   | Nombre completo del usuario                      |
| `email`          | VARCHAR(255)        | UQ    | No   | Correo electrónico (único)                       |
| `email_verified_at` | TIMESTAMP         |       | Sí   | Fecha de verificación del correo                 |
| `password`       | VARCHAR(255)        |       | No   | Contraseña cifrada                               |
| `remember_token` | VARCHAR(100)        |       | Sí   | Token de sesión                                  |
| `created_at`     | TIMESTAMP           |       | Sí   | Fecha de creación del registro                   |
| `updated_at`     | TIMESTAMP           |       | Sí   | Fecha de última modificación del registro        |

### Tabla: asesorados

| Campo          | Tipo de dato        | Clave | Nulo | Descripción                                     |
|----------------|---------------------|-------|------|------------------------------------------------|
| `IdAsesorado`  | BIGINT(20) UNSIGNED | PK    | No   | Identificador único del asesorado              |
| `NoCuenta`     | INT(11)             |       | No   | Número de cuenta del alumno asesorado          |
| `Nombre`       | VARCHAR(255)        |       | No   | Nombre completo del asesorado                  |
| `IdCarrera`    | BIGINT(20) UNSIGNED | FK    | No   | Carrera a la que pertenece                     |
| `Semestre`     | TINYINT(4)          |       | No   | Semestre actual del asesorado                  |
| `created_at`   | TIMESTAMP           |       | Sí   | Fecha de creación del registro                 |
| `updated_at`   | TIMESTAMP           |       | Sí   | Fecha de última modificación                   |

### Tabla: asesores

| Campo        | Tipo de dato        | Clave | Nulo | Descripción                                     |
|--------------|---------------------|-------|------|------------------------------------------------|
| `IdAsesor`   | BIGINT(20) UNSIGNED | PK    | No   | Identificador único del asesor                 |
| `NoCuenta`   | CHAR(10)            | UQ    | No   | Número de cuenta del asesor                    |
| `Nombre`     | VARCHAR(255)        |       | No   | Nombre completo del asesor                     |
| `IdCarrera`  | BIGINT(20) UNSIGNED | FK    | No   | Carrera a la que pertenece                     |
| `Semestre`   | TINYINT(4)          |       | No   | Semestre actual del asesor                     |
| `created_at` | TIMESTAMP           |       | Sí   | Fecha de creación del registro                 |
| `updated_at` | TIMESTAMP           |       | Sí   | Fecha de última modificación                   |

### Tabla: materias_asesor

| Campo              | Tipo de dato        | Clave | Nulo | Descripción                                           |
|--------------------|---------------------|-------|------|------------------------------------------------------|
| `IdMateriaAsesor`  | BIGINT(20) UNSIGNED | PK    | No   | Identificador del registro                          |
| `IdMateria`        | BIGINT(20) UNSIGNED | FK    | No   | Materia que el asesor puede impartir               |
| `IdAsesor`         | BIGINT(20) UNSIGNED | FK    | No   | Asesor que imparte la materia                      |
| `created_at`       | TIMESTAMP           |       | Sí   | Fecha de creación                                   |
| `updated_at`       | TIMESTAMP           |       | Sí   | Fecha de última modificación                       |

### Tabla: horarioasesor

| Campo             | Tipo de dato        | Clave | Nulo | Descripción                                         |
|-------------------|---------------------|-------|------|----------------------------------------------------|
| `IdHorarioAsesor` | BIGINT(20) UNSIGNED | PK    | No   | Identificador del horario                          |
| `IdAsesor`        | BIGINT(20) UNSIGNED | FK    | No   | Asesor relacionado                                 |
| `HoraInicial`     | TIME                |       | No   | Hora de inicio                                     |
| `HoraFinal`       | TIME                |       | No   | Hora de finalización                               |
| `created_at`      | TIMESTAMP           |       | Sí   | Fecha de creación                                  |
| `updated_at`      | TIMESTAMP           |       | Sí   | Fecha de última modificación                       |

### Tabla: asesorias

| Campo         | Tipo de dato        | Clave | Nulo | Descripción                                           |
|---------------|---------------------|-------|------|------------------------------------------------------|
| `IdAsesoria`  | BIGINT(20) UNSIGNED | PK    | No   | Identificador de la asesoría                         |
| `IdAsesor`    | BIGINT(20) UNSIGNED | FK    | No   | Asesor asignado                                      |
| `IdAsesorado` | BIGINT(20) UNSIGNED | FK    | No   | Asesorado asignado                                   |
| `IdCarrera`   | BIGINT(20) UNSIGNED | FK    | No   | Carrera relacionada                                  |
| `IdMateria`   | BIGINT(20) UNSIGNED | FK    | No   | Materia de la asesoría                               |
| `Fecha`       | DATE                |       | No   | Fecha de la asesoría                                 |
| `created_at`  | TIMESTAMP           |       | Sí   | Fecha de creación                                    |
| `updated_at`  | TIMESTAMP           |       | Sí   | Fecha de última modificación                         |

### Tabla: solicitudasesoria

| Campo                  | Tipo de dato        | Clave | Nulo | Descripción                                                 |
|------------------------|---------------------|-------|------|--------------------------------------------------------------|
| `IdSolicitudAsesoria`  | BIGINT(20) UNSIGNED | PK    | No   | ID de la solicitud                                           |
| `IdAsesorado`          | BIGINT(20) UNSIGNED | FK    | No   | Asesorado que solicita                                       |
| `IdAsesor`             | BIGINT(20) UNSIGNED | FK    | No   | Asesor solicitado                                            |
| `Dia`                  | DATE                |       | No   | Día propuesto                                                |
| `HoraInicial`          | TIME                |       | No   | Hora de inicio                                               |
| `HoraFinal`            | TIME                |       | No   | Hora de fin                                                  |
| `ConfirmacionSolicitud`| TINYINT(1)          |       | No   | Confirmación del asesor (1 = sí, 0 = no)                     |
| `created_at`           | TIMESTAMP           |       | Sí   | Fecha de creación                                            |
| `updated_at`           | TIMESTAMP           |       | Sí   | Fecha de última modificación                                 |

### Tabla: encargadotutorias

| Campo               | Tipo de dato        | Clave | Nulo | Descripción                                              |
|---------------------|---------------------|-------|------|-----------------------------------------------------------|
| `IdEncargadoTutorias` | BIGINT(20) UNSIGNED | PK    | No   | ID del encargado                                          |
| `NoEmpleado`        | INT(11)              |       | No   | Número de empleado                                        |
| `Nombre`            | VARCHAR(255)         |       | No   | Nombre completo                                           |
| `IdFacultad`        | BIGINT(20) UNSIGNED  | FK    | No   | Facultad relacionada                                      |
| `created_at`        | TIMESTAMP            |       | Sí   | Fecha de creación                                         |
| `updated_at`        | TIMESTAMP            |       | Sí   | Fecha de última modificación                              |

---

## Endpoints de la API

### POST /api/usuarios

#### Descripción:
Registra un nuevo usuario como asesor o asesorado.

#### Request (JSON body):
```json
{
  "no_cuenta": "20231234",
  "email": "ejemplo@correo.com",
  "password": "12345678",
  "asesor": true,
  "asesorado": false,
  "materias": [1, 3, 5]
}
```
##  GET /api/materias-aprobadas

###  Descripción:
Obtiene las materias en las que el asesor tiene la calificacione necesaria para dar asesorias

###  Request (URL):
```
GET /api/materias-aprobadas?Nocuenta=20231234

```

### Respuesta Exitosa:
```json

[
  { "id": 12, "nombre": "Estructura de Datos" },
  { "id": 18, "nombre": "Bases de Datos I" }
]
```


## POST /api/RegistrarHorariosAsesor

### Descripcion: 
Registra el horario de un asesor

### Request (JSON body):
```json
{
  "HoraInicial": "17:00",
  "HoraFinal": "18:00"
}
```
### Respuesta Exitosa: 
```json
{
    "mensaje": "Horario registrado exitosamente.",
    "Horario": {
        "IdAsesor": 14,
        "HoraInicial": "17:00",
        "HoraFinal": "18:00",
        "updated_at": "2025-04-10T00:46:55.000000Z",
        "created_at": "2025-04-10T00:46:55.000000Z",
        "IdHorarioAsesor": 2
    }
}
```
## POST /api/RegistrarSolicitarAsesoria

### Descripcion: 
Solicita una asesoria

### Request (JSON body):
```json
{
  {
  "IdAsesor": 18,
  "Dia": "2025-04-11",
  "IdMateriaAsesor": 9,
  "IdHorarioAsesor": 2
}

}
```
### Respuesta Exitosa: 
```json
{
    "mensaje": "Solicitud registrada exitosamente.",
    "Solicitud": {
        "IdAsesorado": 5,
        "IdAsesor": "18",
        "Dia": "2025-04-11",
        "IdMateriaAsesor": "9",
        "IdHorarioAsesor": "2",
        "ConfirmacionSolicitud": 0,
        "updated_at": "2025-04-10T17:16:56.000000Z",
        "created_at": "2025-04-10T17:16:56.000000Z",
        "IdSolicitudAsesoria": 1
    }
}
```
### `POST /api/ConfirmarSolicitudAsesoria`

**Descripción:**  
Confirma una solicitud previamente registrada para convertirla en asesoría activa.

**Request (JSON body):**
```json
{
  "IdSolicitudAsesoria": 1,
  "Confirmar": true
}

```

**Respuesta Exitosa:**
```json
{
  "mensaje": "Asesoría confirmada exitosamente.",
  "Asesoria": {
    "IdAsesoria": 3,
    "IdSolicitudAsesoria": 1,
    "IdAsesor": 18,
    "IdAsesorado": 5,
    "Fecha": "2025-04-11",
    "IdMateriaAsesor": 9,
    "IdHorarioAsesor": 2,
    "created_at": "2025-04-10T17:30:00.000000Z",
    "updated_at": "2025-04-10T17:30:00.000000Z"
  }
}
```

---

### `DELETE /api/EliminarHorario/{IdHorario}`

**Descripción:**  
Elimina un horario disponible del asesor.

**Parámetro en URL:**  
- `IdHorario`: ID del horario que se desea eliminar.

**Respuesta Exitosa:**
```json
{
  "mensaje": "Horario eliminado correctamente.",
}
```

---

### `GET /api/VerMateriasAsesor/{IdAsesor}/materias`

**Descripción:**  
Obtiene las materias que ofrece un asesor específico.

**Parámetro en URL:**  
- `IdAsesor`: ID del asesor.

**Respuesta Exitosa:**
```json
{
  "materias": [
    {
      "IdMateria": 3,
      "Nombre": "Matemáticas Discretas"
    },
    {
      "IdMateria": 7,
      "Nombre": "Estructura de Datos"
    }
  ]
}
```

---

### `GET /api/VerHorariosAsesor/{IdAsesor}/horarios`

**Descripción:**  
Obtiene los horarios disponibles de un asesor.

**Parámetro en URL:**  
- `IdAsesor`: ID del asesor.

**Respuesta Exitosa:**
```json
{
  "horarios": [
    {
      "IdHorario": 1,
      "HoraInicio": "10:00",
      "HoraFin": "11:00",
    },
    {
      "IdHorario": 2,
      "HoraInicio": "12:00",
      "HoraFin": "13:00",
    }
  ]
}
```

---

### `GET /api/VerSolicitudesAsesor`

**Descripción:**  
Muestra las solicitudes que ha recibido el asesor autenticado.

**Respuesta Exitosa:**
```json
{
  "solicitudes": [
    {
      "ID":1,
      "NombreAsesorado": "Juan Pérez",
      "Materia": "Cálculo",
      "Dia": "2025-04-11",
      "Horario": "10:00 - 11:00",
    }
  ]
}
```

---

### `GET /api/VerHistorialAsesorias`

**Descripción:**  
Muestra el historial de asesorías realizadas por el asesor autenticado.

**Respuesta Exitosa:**
```json
{
  "historial": [
    {
      "NombreAsesorado": "Ana López",
      "Materia": "Álgebra Lineal",
      "Fecha": "2025-03-15",
      "Horario": "08:00 - 09:00"
    },
    {
      "NombreAsesorado": "Luis Torres",
      "Materia": "POO",
      "Fecha": "2025-03-20",
      "Horario": "14:00 - 15:00"
    }
  ]
}
```

---

### `POST /api/AgregarAsesorFavorito`

**Descripción:**  
Agrega un asesor a la lista de favoritos del asesorado autenticado.

**Request (JSON body):**
```json
{
  "IdAsesor": 18
}
```

**Respuesta Exitosa:**
```json
{
  "mensaje": "Asesor agregado a favoritos exitosamente.",
  "IdAsesor": 18
}
```

---

### `GET /api/VerAsesoresFavoritos`

**Descripción:**  
Devuelve la lista de asesores favoritos del asesorado autenticado.

**Respuesta Exitosa:**
```json
{
  "favoritos": [
    {
      "IdAsesor": 18,
      "Nombre": "Carlos Hernández",
    }
  ]
}
```

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
