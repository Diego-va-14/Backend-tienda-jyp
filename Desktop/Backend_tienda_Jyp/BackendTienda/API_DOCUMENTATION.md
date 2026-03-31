# 🛒 API Backend - Tienda JYP

## 📋 Descripción General

Backend de una tienda de electrónica construida con **Laravel 11**, **MySQL**, y **Laravel Sanctum** para autenticación con tokens. Implementa un sistema completo de autenticación, gestión de productos, categorías y órdenes.

---

## 🚀 Instalación y Configuración

### 1️⃣ Requisitos Previos
- PHP 8.2 o superior
- Composer
- MySQL 5.7 o superior
- Node.js (opcional, para assets)

### 2️⃣ Instalación del Proyecto

```bash
# Clonar o navegar al directorio del proyecto
cd BackendTienda

# Instalar dependencias de PHP
composer install

# Copiar archivo de configuración
cp .env.example .env

# Generar clave de la aplicación
php artisan key:generate

# Crear base de datos (en phpMyAdmin o CLI)
# CREATE DATABASE jypdb;

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders (datos de prueba)
php artisan db:seed

# Generar clave Sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### 3️⃣ Iniciar el Servidor

```bash
php artisan serve
```

El servidor estará disponible en: **http://localhost:8000**

---

## 🔐 Autenticación con Tokens (Sanctum)

### Credenciales de Prueba

**Admin:**
```
Email: admin@jyp.com
Contraseña: admin123
Rol: admin
```

**Clientes:**
```
Email: juan@example.com
Contraseña: cliente123
Rol: cliente

Email: maria@example.com
Contraseña: cliente123
Rol: cliente

Email: carlos@example.com
Contraseña: cliente123
Rol: cliente
```

### Uso del Token

1. **Login** para obtener token:
```bash
POST /api/auth/login
Content-Type: application/json

{
  "email": "admin@jyp.com",
  "password": "admin123"
}
```

2. **Respuesta con token:**
```json
{
  "status": "success",
  "message": "Login exitoso",
  "data": {
    "token": "1|QWerty1234567890...",
    "user": {
      "id": 1,
      "name": "Administrador",
      "email": "admin@jyp.com",
      "rol": "admin"
    }
  }
}
```

3. **Usar token en siguientes peticiones:**
```
Authorization: Bearer 1|QWerty1234567890...
```

---

## 📚 Documentación de Endpoints

### 🔒 **AUTENTICACIÓN** (sin autenticación requerida)

#### Registro de Usuario
```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "Nuevo Usuario",
  "email": "nuevo@example.com",
  "password": "123456",
  "password_confirmation": "123456"
}

✅ Response (201):
{
  "status": "success",
  "message": "Usuario registrado exitosamente",
  "data": {
    "token": "1|...",
    "user": { ... }
  }
}
```

#### Login
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "admin@jyp.com",
  "password": "admin123"
}

✅ Response (200): Retorna token y datos del usuario
```

#### Logout
```http
POST /api/auth/logout
Authorization: Bearer {token}

✅ Response (200): Sesión cerrada exitosamente
```

---

### 👤 **PERFIL DE USUARIO** (autenticado)

#### Obtener Mi Perfil
```http
GET /api/profile
Authorization: Bearer {token}

✅ Response (200):
{
  "status": "success",
  "message": "Perfil obtenido exitosamente",
  "data": {
    "id": 1,
    "name": "Administrador",
    "email": "admin@jyp.com",
    "rol": "admin",
    "created_at": "2026-03-31T..."
  }
}
```

#### Actualizar Perfil
```http
PUT /api/profile/update
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Nuevo Nombre",
  "email": "nuevo@email.com"
}

✅ Response (200): Perfil actualizado
```

#### Cambiar Contraseña
```http
PUT /api/profile/change-password
Authorization: Bearer {token}
Content-Type: application/json

{
  "current_password": "admin123",
  "new_password": "nuevaPassword123",
  "new_password_confirmation": "nuevaPassword123"
}

✅ Response (200): Contraseña cambiada, inicia sesión nuevamente
```

---

### 📦 **PRODUCTOS** 

#### Listar Todos los Productos
```http
GET /api/products

✅ Response (200):
{
  "status": "success",
  "message": "Productos obtenidos exitosamente",
  "data": [
    {
      "id": 1,
      "nombre": "Teclado Mecánico RGB",
      "descripcion": "...",
      "precio": "120.50",
      "stock": 25,
      "imagen_url": "...",
      "categoria_id": 1,
      "categoria": "Periféricos",
      "created_at": "..."
    }
  ]
}
```

#### Obtener Producto por ID
```http
GET /api/products/{id}

✅ Response (200): Retorna detalles del producto
```

#### Crear Producto (Solo Admin)
```http
POST /api/products
Authorization: Bearer {token}
Content-Type: application/json

{
  "nombre": "Monitor Gaming 144Hz",
  "descripcion": "Monitor de alta gama para gaming competitivo",
  "precio": 299.99,
  "stock": 15,
  "imagen_url": "https://example.com/monitor.jpg",
  "categoria_id": 4
}

✅ Response (201): Producto creado
❌ Response (403): Solo admins pueden crear productos
```

#### Actualizar Producto (Solo Admin)
```http
PUT /api/products/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "nombre": "Monitor Gaming 165Hz",
  "precio": 349.99,
  "stock": 20
}

✅ Response (200): Producto actualizado
```

#### Eliminar Producto (Solo Admin)
```http
DELETE /api/products/{id}
Authorization: Bearer {token}

✅ Response (200): Producto eliminado
```

---

### 🏷️ **CATEGORÍAS**

#### Listar Categorías
```http
GET /api/categories

✅ Response (200):
{
  "status": "success",
  "message": "Categorías obtenidas exitosamente",
  "data": [
    {
      "id": 1,
      "nombre": "Periféricos",
      "productos_count": 3,
      "created_at": "..."
    }
  ]
}
```

#### Obtener Categoría con Productos
```http
GET /api/categories/{id}

✅ Response (200): Retorna categoría y sus productos
```

#### Crear Categoría (Solo Admin)
```http
POST /api/categories
Authorization: Bearer {token}
Content-Type: application/json

{
  "nombre": "Refrigeración"
}

✅ Response (201): Categoría creada
```

#### Actualizar Categoría (Solo Admin)
```http
PUT /api/categories/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "nombre": "Periféricos Gaming"
}

✅ Response (200): Actualizado
```

#### Eliminar Categoría (Solo Admin)
```http
DELETE /api/categories/{id}
Authorization: Bearer {token}

✅ Response (200): Eliminado (solo si no tiene productos)
❌ Response (409): No se puede eliminar si tiene productos
```

---

### 🛒 **ÓRDENES** (autenticado)

#### Obtener Mis Órdenes
```http
GET /api/orders
Authorization: Bearer {token}

✅ Response (200):
{
  "status": "success",
  "message": "Órdenes obtenidas exitosamente",
  "data": [
    {
      "id": 1,
      "user_id": 2,
      "total": "199.99",
      "estado": "completado",
      "direccion_envio": "Calle Principal 123, Apto 4B",
      "created_at": "..."
    }
  ]
}
```

#### Obtener Orden por ID
```http
GET /api/orders/{id}
Authorization: Bearer {token}

✅ Response (200): Detalles de la orden (solo si eres el dueño o admin)
```

#### Crear Orden (Solo Admin)
```http
POST /api/orders
Authorization: Bearer {token}
Content-Type: application/json

{
  "user_id": 2,
  "total": 199.99,
  "estado": "pendiente",
  "direccion_envio": "Calle Principal 123, Apto 4B"
}

✅ Response (201): Orden creada
```

#### Actualizar Estado de Orden (Solo Admin)
```http
PUT /api/orders/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "estado": "completado",
  "direccion_envio": "Nueva dirección..."
}

✅ Response (200): Orden actualizada
```

#### Eliminar Orden (Solo Admin)
```http
DELETE /api/orders/{id}
Authorization: Bearer {token}

✅ Response (200): Orden eliminada
```

---

## 📝 Formatos de Respuesta

### ✅ Respuesta Exitosa
```json
{
  "status": "success",
  "message": "Descripción del éxito",
  "data": {
    // Datos de la respuesta
  }
}
```

### ❌ Respuesta de Error
```json
{
  "status": "error",
  "message": "Descripción del error",
  "errors": {
    "campo": ["Mensaje de error"]
  }
}
```

### 🚫 Error de Autorización (403)
```json
{
  "status": "error",
  "message": "No tienes permiso para realizar esta acción",
  "errors": {}
}
```

### 🔍 No Encontrado (404)
```json
{
  "status": "error",
  "message": "Recurso no encontrado",
  "errors": {}
}
```

---

## 🏗️ Estructura del Proyecto

```
BackendTienda/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/
│   │   │   ├── AuthController.php         (Login, Register, Logout)
│   │   │   ├── ProductController.php      (CRUD Productos)
│   │   │   ├── CategoryController.php     (CRUD Categorías)
│   │   │   ├── OrderController.php        (CRUD Órdenes)
│   │   │   └── ProfileController.php      (Perfil y Órdenes del Usuario)
│   │   ├── Requests/                      (Form Requests - Validación)
│   │   ├── Middleware/
│   │   │   └── CheckAdminRole.php         (Middleware de Autorización)
│   │   └── Traits/
│   │       └── ApiResponse.php            (Respuestas JSON Estandarizadas)
│   ├── Models/
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Order.php
│   │   ├── Cart.php
│   │   └── Review.php
│   └── Providers/
├── database/
│   ├── migrations/
│   │   ├── create_categories_table.php
│   │   ├── create_products_table.php
│   │   ├── create_orders_table.php
│   │   ├── create_carts_table.php
│   │   └── create_reviews_table.php
│   └── seeders/
│       ├── UserSeeder.php
│       ├── CategorySeeder.php
│       └── ProductSeeder.php
├── routes/
│   └── api.php                           (Todas las rutas API)
├── config/
│   ├── cors.php                          (CORS permitido: localhost:5173)
│   └── app.php
└── .env                                  (Variables de entorno)
```

---

## 🔑 Buenas Prácticas Implementadas

✅ **Autenticación Segura:**
- Laravel Sanctum para tokens API
- Contraseñas hasheadas con bcrypt
- Middleware de autenticación por ruta

✅ **Validación Robuста:**
- Form Requests con reglas personalizadas
- Mensajes de error en español
- Validación de permisos (roles)

✅ **Respuestas Consistentes:**
- Trait `ApiResponse` para formato estándar
- Códigos HTTP correctos (200, 201, 400, 403, 404, 422)
- Estructura uniforme: { status, message, data, errors }

✅ **Modelos y Relaciones:**
- Relaciones Eloquent bien definidas
- Atributos con #[Fillable]
- Casteo de datos apropiado

✅ **Autorización:**
- Verificación de roles (admin vs cliente)
- Validación de pertenencia (usuario solo ve sus órdenes)
- Middleware personalizado

✅ **Documentación:**
- Comentarios en controladores y métodos
- Docblocks con tipos de parámetros
- Este README con todos los endpoints

---

## 🧪 Testing de Endpoints

Puedes usar **Postman**, **Insomnia** o **Thunder Client** para probar los endpoints. 

**Variables útiles en Postman:**
```
{{baseUrl}} = http://localhost:8000/api
{{token}} = Tu token de autenticación
```

---

## 🔄 CORS

El backend acepta solicitudes desde:
- `http://localhost:5173` (Frontend)
- `http://localhost:3000` (Puerto alternativo)

Configurado en `config/cors.php`

---

## 📦 Dependencias Principales

- **Laravel 11** - Framework PHP
- **Laravel Sanctum** - Autenticación API con tokens
- **MySQL** - Base de datos
- **Composer** - Gestor de dependencias PHP

---

## 💡 Notas Importantes

1. **Env Variables:** Asegúrate de configurar correctamente `.env` con tus credenciales MySQL
2. **CORS:** El frontend debe estar en `http://localhost:5173` o agregar la URL en `config/cors.php`
3. **Base de Datos:** Ejecuta `php artisan migrate:fresh --seed` para resetear la BD con datos de prueba
4. **Tokens:** Los tokens expiran según la configuración de Sanctum (por defecto, nunca en desarrollo)

---

## 📞 Soporte

Para más información sobre Laravel Sanctum:
- https://laravel.com/docs/sanctum
- https://laravel.com/docs/eloquent

---

**Hecho con ❤️ por el equipo de JYP**
