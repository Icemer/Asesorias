# 📚 Documentación de la API – Sistema de Asesorías Universitarias

Esta documentación describe los endpoints disponibles en la API desarrollada con Laravel.

---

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

