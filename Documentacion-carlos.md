# 📚 Documentación de las tablas simuladas – Sistema de Asesorías Universitarias

### 📋 Tabla: `facultades`

| Campo         | Tipo de dato        | Clave | Nulo | Descripción                                      |
|---------------|---------------------|-------|------|--------------------------------------------------|
| `IdFacultad`  | BIGINT(20) UNSIGNED | PK    | No   | Identificador único de la facultad               |
| `Nombre`      | VARCHAR(100)        |       | No   | Nombre de la facultad                            |
| `Zona`        | INT(11)             |       | No   | Zona geográfica o académica a la que pertenece   |

### 📋 Tabla: `carreras`

| Campo        | Tipo de dato        | Clave | Nulo | Descripción                            |
|--------------|---------------------|-------|------|----------------------------------------|
| `IdCarrera`  | BIGINT(20) UNSIGNED | PK    | No   | Identificador único de la carrera      |
| `Nombre`     | VARCHAR(100)        |       | No   | Nombre de la carrera                   |
| `IdFacultad` | BIGINT(20) UNSIGNED | FK    | No   | Relación con la facultad correspondiente |


### 📋 Tabla: `materias`

| Campo        | Tipo de dato        | Clave | Nulo | Descripción                                      |
|--------------|---------------------|-------|------|--------------------------------------------------|
| `IdMateria`  | BIGINT(20) UNSIGNED | PK    | No   | Identificador único de la materia                |
| `Nombre`     | VARCHAR(255)        |       | No   | Nombre de la materia                             |
| `Semestre`   | INT(11)             |       | No   | Semestre en el que se imparte la materia         |
| `IdCarrera`  | BIGINT(20) UNSIGNED | FK    | No   | Carrera a la que pertenece la materia            |


### 📋 Tabla: `alumnos`

| Campo            | Tipo de dato        | Clave | Nulo | Descripción                                  |
|------------------|---------------------|-------|------|----------------------------------------------|
| `IdAlumno`       | BIGINT(20) UNSIGNED | PK    | No   | Identificador único del alumno               |
| `NoCuenta`       | CHAR(8)             | UQ    | No   | Número de cuenta del alumno                  |
| `Nombre`         | VARCHAR(50)         |       | No   | Nombre del alumno                            |
| `ApellidoPaterno`| VARCHAR(50)         |       | No   | Apellido paterno del alumno                  |
| `ApellidoMaterno`| VARCHAR(50)         |       | No   | Apellido materno del alumno                  |
| `Semestre`       | INT(11)             |       | No   | Semestre actual del alumno                   |
| `IdCarrera`      | BIGINT(20) UNSIGNED | FK    | No   | Carrera que cursa el alumno                  |


### 📋 Tabla: `calificaciones`

| Campo         | Tipo de dato         | Clave | Nulo | Descripción                                 |
|---------------|----------------------|-------|------|---------------------------------------------|
| `Id`          | BIGINT(20) UNSIGNED  | PK    | No   | Identificador único del registro            |
| `NoCuenta`    | CHAR(8)              | FK    | No   | Número de cuenta del alumno                 |
| `IdMateria`   | BIGINT(20) UNSIGNED  | FK    | No   | Relación con la materia evaluada            |
| `Calificacion`| INT(11)              |       | No   | Calificación obtenida por el alumno         |
