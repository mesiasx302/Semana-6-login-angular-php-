# Sistema de autenticación con Angular y PHP

## 1. Descripción del proyecto

Aplicación web de autenticación desarrollada con Angular para el frontend, PHP para el backend y MySQL como sistema de gestión de bases de datos.

El sistema permite iniciar sesión mediante correo electrónico y contraseña, validar las credenciales desde el servidor, mantener una sesión autenticada y proteger las rutas privadas de la aplicación.

El nombre del usuario autenticado se almacena en `localStorage` para mostrarlo en la interfaz. La autenticación y la autorización se controlan mediante sesiones PHP y cookies protegidas.

## 2. Objetivos

- Implementar un sistema de inicio y cierre de sesión.
- Conectar Angular con una API desarrollada en PHP.
- Validar las credenciales utilizando una base de datos MySQL.
- Mantener la sesión del usuario desde el backend.
- Almacenar el nombre del usuario en `localStorage`.
- Proteger las rutas privadas mediante guards de Angular.
- Aplicar medidas de seguridad para la gestión de sesiones y solicitudes.

## 3. Tecnologías utilizadas

| Tecnología | Función |
|------------|---------|
| Angular    | Desarrollo de la interfaz y navegación
| TypeScript | Lógica del frontend
| PHP 8.3    | Desarrollo del backend
| MySQL      | Almacenamiento de usuarios
| PDO        | Conexión segura con la base de datos
| HTML5      | Estructura de la interfaz
| CSS3       | Diseño y estilos 
| RxJS       | Gestión de solicitudes asíncronas 
| MAMP       | Entorno de desarrollo local 
| Git        | Control de versiones 

## 4. Estructura del proyecto

```text
login-angular-php/
│
├── frontend/
│   └── login-app/
│       └── src/
│           └── app/
│               ├── core/
│               │   ├── guards/
│               │   │   └── auth.guard.ts
│               │   ├── interceptors/
│               │   │   └── auth.interceptor.ts
│               │   └── services/
│               │       └── auth.service.ts
│               │
│               ├── pages/
│               │   ├── login/
│               │   └── dashboard/
│               │
│               ├── app.config.ts
│               ├── app.routes.ts
│               ├── app.ts
│               └── app.html
│
├── backend/
│   ├── config/
│   │   └── database.php
│   ├── controllers/
│   │   └── AuthController.php
│   ├── middleware/
│   │   └── AuthMiddleware.php
│   ├── services/
│   │   └── AuthService.php
│   └── public/
│       └── index.php
│
├── database/
│
└── README.md
```

## 5. Base de datos

Nombre de la base de datos: `login_db`

Tabla: `usuarios`

| Campo | Tipo | Descripción |
|---|---|---|
| id | INT | Identificador del usuario |
| nombre | VARCHAR(100) | Nombre del usuario |
| correo | VARCHAR(150) | Correo electrónico único |
| password | VARCHAR(255) | Contraseña almacenada mediante hash |
| creado_en | TIMESTAMP | Fecha de creación |

### Script SQL

```sql
CREATE DATABASE login_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE login_db;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Las contraseñas deben almacenarse utilizando `password_hash()` de PHP. Para verificarlas se utiliza `password_verify()`.

## 6. Configuración del entorno

### Requisitos previos

- Node.js y npm.
- Angular CLI.
- PHP 8.1 o superior.
- MySQL.
- MAMP.
- Visual Studio Code.

### Configuración de MySQL

1. Iniciar MAMP.
2. Activar Apache y MySQL.
3. Abrir phpMyAdmin.
4. Crear la base de datos `login_db`.
5. Ejecutar el script SQL anterior.
6. Configurar las credenciales de conexión en `backend/config/database.php`.

### Configuración de Angular

Abrir una terminal en la carpeta del frontend:

```bash
cd frontend/login-app
npm install
```

Iniciar el servidor de desarrollo:

```bash
ng serve
```

Aplicación disponible en:

http://localhost:4200

### Configuración de PHP en MAMP

Configurar el Document Root de Apache para que apunte a:

`login-angular-php/backend/public`

Reiniciar Apache.

API disponible en:

http://localhost:8888/

## 7. Funcionamiento del sistema

### Inicio de sesión

1. El usuario introduce su correo electrónico y contraseña.
2. Angular valida los campos mediante formularios reactivos.
3. `AuthService` envía las credenciales al backend PHP.
4. PHP consulta el usuario mediante PDO.
5. Se verifica la contraseña con `password_verify()`.
6. Si las credenciales son correctas, PHP regenera el identificador de sesión.
7. El backend crea la sesión y genera un token CSRF.
8. Angular almacena el nombre del usuario en `localStorage`.
9. El usuario accede al dashboard.

### Validación de sesión

El backend comprueba la existencia y vigencia de la sesión mediante:

`GET ?action=check`


Angular utiliza `authGuard` para impedir el acceso a rutas privadas cuando no existe una sesión válida.

### Cierre de sesión

1. Angular envía una solicitud al backend.
2. Incluye el token CSRF en el encabezado `X-CSRF-Token`.
3. PHP valida el token.
4. Se destruye la sesión del servidor.
5. Angular elimina el nombre almacenado en `localStorage`.
6. El usuario regresa al formulario de inicio de sesión.

## 8. Medidas de seguridad implementadas

- Consultas preparadas mediante PDO.
- Contraseñas protegidas con `password_hash()` y `password_verify()`.
- Regeneración del identificador de sesión mediante `session_regenerate_id(true)`.
- Cookies de sesión con las propiedades `HttpOnly` y `SameSite`.
- Propiedad `Secure` habilitada cuando se utiliza HTTPS.
- Protección CSRF mediante tokens asociados a la sesión.
- Validación de sesiones desde el backend.
- Expiración de sesión por inactividad configurada en 30 minutos.
- Control de acceso a rutas privadas mediante guards.
- Comunicación entre Angular y PHP con solicitudes HTTP y credenciales de sesión.

**Nota:** La configuración actual utiliza HTTP para desarrollo local con MAMP. Para producción se debe utilizar HTTPS y configurar las cookies seguras.

## 9. Endpoints de autenticación

| Método |     Acción       | Descripción |
|--------|------------------|-------------|
| POST   | `?action=login`  | Autentica al usuario 
| GET    | `?action=check`  | Comprueba la sesión 
| POST   | `?action=logout` | Cierra la sesión 

### Respuestas HTTP

| Código | Significado |
|--------|-------------|
| 200    | Solicitud procesada correctamente 
| 400    | Datos o formato de solicitud inválidos 
| 401    | Credenciales incorrectas o sesión no válida 
| 403    | Solicitud no autorizada o token CSRF inválido 
| 404    | Ruta o acción no encontrada 
| 500    | Error interno del servidor 

## 10. Pruebas funcionales

El sistema contempla las siguientes pruebas:

- Inicio de sesión con credenciales válidas.
- Rechazo de credenciales incorrectas.
- Validación de campos obligatorios.
- Validación del formato del correo electrónico.
- Acceso al dashboard después de autenticarse.
- Protección de rutas privadas.
- Persistencia de la sesión al recargar la aplicación.
- Cierre de sesión.
- Rechazo de solicitudes con token CSRF inválido.
- Expiración de la sesión por inactividad.

## 11. Consideraciones

`localStorage` se utiliza únicamente para almacenar el nombre del usuario y mostrarlo en la interfaz. No se almacena la contraseña ni se utiliza como mecanismo de autenticación.

La validez de la sesión se determina desde PHP mediante una cookie de sesión y los datos almacenados en el servidor.

## 12. Autor

**Proyecto académico:** Sistema de autenticación con Angular y PHP.

**Desarrollado como práctica de integración entre frontend, backend y base de datos.**