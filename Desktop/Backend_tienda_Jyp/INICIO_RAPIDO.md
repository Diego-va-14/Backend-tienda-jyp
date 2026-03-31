# 🚀 INICIO RÁPIDO - BACKEND JYP

## ✅ Estado Actual
- ✅ Base de datos MySQL configurada
- ✅ Todas las migraciones ejecutadas
- ✅ Datos de prueba insertados
- ✅ Servidor Laravel corriendo en `http://localhost:8000`
- ✅ API completamente funcional

---

## 🎯 PASOS PARA COMENZAR

### 1️⃣ Abrir Terminal en la Carpeta del Proyecto
```bash
cd c:\Users\CODECTA2\Desktop\Backend_tienda_Jyp\BackendTienda
```

### 2️⃣ Iniciar el Servidor (si no está corriendo)
```bash
php artisan serve
```
✅ Servidor disponible en: **http://localhost:8000**

### 3️⃣ Login y Obtener Token

**Opción A: Con Admin**
```bash
POST http://localhost:8000/api/auth/login
Content-Type: application/json

{
  "email": "admin@jyp.com",
  "password": "admin123"
}
```

**Opción B: Con Cliente**
```bash
POST http://localhost:8000/api/auth/login
Content-Type: application/json

{
  "email": "juan@example.com",
  "password": "cliente123"
}
```

### 4️⃣ Copiar el Token Retornado
La respuesta incluye un token como:
```json
{
  "status": "success",
  "data": {
    "token": "1|abc123def456..."
  }
}
```

### 5️⃣ Usar en Próximas Peticiones
```
Authorization: Bearer 1|abc123def456...
```

---

## 📚 Ejemplos de Uso Rápido

### Listar Productos
```bash
GET http://localhost:8000/api/products
```
✅ No requiere autenticación

### Crear Producto (Solo Admin)
```bash
POST http://localhost:8000/api/products
Authorization: Bearer {tu_token}
Content-Type: application/json

{
  "nombre": "Monitor 240Hz",
  "descripcion": "Monitor gaming de alta velocidad",
  "precio": 299.99,
  "stock": 10,
  "imagen_url": "https://example.com/monitor.jpg",
  "categoria_id": 4
}
```

### Ver Mi Perfil
```bash
GET http://localhost:8000/api/profile
Authorization: Bearer {tu_token}
```

### Ver Mis Órdenes
```bash
GET http://localhost:8000/api/orders
Authorization: Bearer {tu_token}
```

---

## 🛠️ Comandos Útiles

```bash
# Ver estado de migraciones
php artisan migrate:status

# Resetear base de datos con datos nuevos
php artisan migrate:fresh --seed

# Crear seeder adicional
php artisan make:seeder NombreSeeder

# Ver rutas disponibles
php artisan route:list

# Tinker (consola interactiva)
php artisan tinker
```

---

## 🎯 Usuarios de Prueba

| Email | Contraseña | Rol |
|-------|-----------|-----|
| admin@jyp.com | admin123 | admin |
| juan@example.com | cliente123 | cliente |
| maria@example.com | cliente123 | cliente |
| carlos@example.com | cliente123 | cliente |

---

## 📊 Datos de Prueba Disponibles

### 📦 Productos: 11
- Teclado Mecánico RGB ($120.50)
- Mouse Inalámbrico Pro ($45.99)
- Auriculares Inalámbricos ($199.99)
- GPU RTX 4070 ($599.99)
- CPU Intel i7 ($399.99)
- RAM DDR5 32GB ($149.99)
- Y más...

### 🏷️ Categorías: 5
1. Periféricos
2. Componentes
3. Accesorios
4. Monitores
5. Cables y Conectores

---

## 🔍 Estructura de Respuestas

### Éxito ✅
```json
{
  "status": "success",
  "message": "Productos obtenidos exitosamente",
  "data": [...]
}
```

### Error ❌
```json
{
  "status": "error",
  "message": "Descripción del error",
  "errors": {...}
}
```

---

## ⚙️ Configuración

**La aplicación está configurada para:**
- 🖥️ Frontend en: `http://localhost:5173`
- 🔌 Backend en: `http://localhost:8000`
- 💾 Base de datos: MySQL (jypdb)
- 🔐 Autenticación: Laravel Sanctum

---

## 📖 Documentación Completa

Para detalles de todos los endpoints, ver:
📄 **`API_DOCUMENTATION.md`** en la raíz del proyecto

---

## 🎓 Resumen de Implementación

Para ver qué se implementó exactamente, ver:
📄 **`RESUMEN_IMPLEMENTACION.md`** en la raíz del proyecto

---

## ❓ Preguntas Frecuentes

**P: ¿Por qué obtengo error 403?**
A: Probablemente no eres admin. Solo admins pueden crear/actualizar/eliminar productos y categorías.

**P: ¿Cómo creo un nuevo usuario?**
A: Usa `POST /api/auth/register` - Se creará con rol 'cliente' automáticamente.

**P: ¿Se expira el token?**
A: En desarrollo, no. En producción dependerá de la configuración de Sanctum.

**P: ¿Cómo reseteo la base de datos?**
A: Ejecuta: `php artisan migrate:fresh --seed`

---

## 🚨 Troubleshooting

**Error: "No se puede establecer conexión a MySQL"**
- Verifica que MySQL esté corriendo (phpMyAdmin debe funcionar)
- Verifica credenciales en `.env`

**Error: "Class not found"**
- Ejecuta: `composer install`
- Luego: `composer dump-autoload`

**Error: "CORS blocked"**
- Verifica que el frontend esté en `http://localhost:5173`
- O agrega la URL en `config/cors.php`

---

## 📞 Contacto y Soporte

Este backend está completamente funcional y listo para usar.

**Stack Tecnológico:**
- Laravel 11
- MySQL 5.7+
- Laravel Sanctum
- PHP 8.2+

---

**¡Listo para empezar! 🎉** 

El backend está 100% operativo. Ahora puedes conectar tu frontend en `http://localhost:5173` y consumir toda la API disponible.
