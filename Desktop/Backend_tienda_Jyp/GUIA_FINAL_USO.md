# 🚀 TIENDA JYP - GUÍA FINAL DE USO

## ✅ TODO ESTÁ LISTO Y FUNCIONANDO

### 🖥️ SERVIDORES EN EJECUCIÓN

#### **Backend Laravel**
```
🔌 URL: http://localhost:8000
✅ Estado: EJECUTANDO
✅ Base de Datos: MySQL (jypdb) - POBLADA
✅ API REST: 28 ENDPOINTS LISTOS
```

#### **Frontend React + Vite**
```
🔌 URL: http://localhost:5173
✅ Estado: EJECUTANDO
✅ Conexión Backend: CONFIGURADA a http://localhost:8000/api
✅ Dependencias: INSTALADAS
```

---

## 🎯 CÓMO USAR LA APLICACIÓN

### 1️⃣ **Abrir la Aplicación**
Abre tu navegador y ve a:
```
http://localhost:5173
```

### 2️⃣ **Login o Registro**

**Opción A: Login con Usuario Existente**
```
Email: admin@jyp.com
Contraseña: admin123
Rol: Admin (puede crear/editar/eliminar productos)
```

**Opción B: Login con Cliente**
```
Email: juan@example.com
Contraseña: cliente123
Rol: Cliente (puede ver productos y hacer compras)
```

**Opción C: Crear Nuevo Usuario**
- Click en "Registrarse"
- Ingresa nombre, email y contraseña
- Se creará automáticamente con rol "cliente"

### 3️⃣ **Funcionalidades Disponibles**

#### Para **Clientes**:
- ✅ Ver todos los productos
- ✅ Filtrar por categoría
- ✅ Ver detalles del producto
- ✅ Ver mi perfil
- ✅ Actualizar nombre/email
- ✅ Cambiar contraseña
- ✅ Ver mis compras

#### Para **Admins** (además de lo anterior):
- ✅ Crear productos
- ✅ Editar productos
- ✅ Eliminar productos
- ✅ Crear categorías
- ✅ Editar categorías
- ✅ Eliminar categorías
- ✅ Ver todas las órdenes

---

## 📊 DATOS DE PRUEBA CARGADOS

### 👥 **4 Usuarios**
| Email | Contraseña | Rol |
|-------|-----------|-----|
| admin@jyp.com | admin123 | Admin |
| juan@example.com | cliente123 | Cliente |
| maria@example.com | cliente123 | Cliente |
| carlos@example.com | cliente123 | Cliente |

### 🏷️ **5 Categorías**
1. **Periféricos** (3 productos)
   - Teclado Mecánico RGB ($120.50)
   - Mouse Inalámbrico Pro ($45.99)
   - Auriculares Inalámbricos ($199.99)

2. **Componentes** (3 productos)
   - GPU RTX 4070 ($599.99)
   - CPU Intel i7-13700K ($399.99)
   - RAM DDR5 32GB ($149.99)

3. **Accesorios** (2 productos)
   - Alfombrilla Gaming XXL ($29.99)
   - Soporte para Monitor ($54.50)

4. **Monitores** (2 productos)
   - Monitor 4K 27" ($449.99)
   - Monitor Gaming 240Hz ($279.99)

5. **Cables y Conectores** (2 productos)
   - Cable HDMI 2.1 ($19.99)
   - Hub USB-C 7 puertos ($79.99)

---

## 🔐 FLUJO DE AUTENTICACIÓN

```
1. Usuario ingresa email/contraseña
   ↓
2. Frontend envía POST /api/auth/login
   ↓
3. Backend valida credenciales y retorna TOKEN
   ↓
4. Frontend almacena token (localStorage)
   ↓
5. En próximas peticiones, frontend envía:
   Authorization: Bearer {token}
   ↓
6. Backend valida token y retorna datos
```

---

## 📱 PANTALLAS PRINCIPALES

### **Página de Login**
- Email + Contraseña
- Link para registrarse
- Botón de login

### **Página Home/Productos**
- Listado de todos los productos
- Filtro por categoría (si existe)
- Información de cada producto
- Acceso a perfil (usuario autenticado)

### **Página de Perfil**
- Mostrar datos del usuario
- Editar nombre/email
- Cambiar contraseña
- Ver mis compras (si las hay)

### **Panel Admin** (solo si eres admin)
- Crear producto
- Editar producto
- Eliminar producto
- Crear categoría
- Editar categoría
- Eliminar categoría

---

## 🔧 COMANDOS ÚTILES

### **Backend**
```bash
# Terminal 1 - Backend (ya ejecutándose)
cd BackendTienda
php artisan serve

# Resetear base de datos con datos nuevos
php artisan migrate:fresh --seed

# Ver estado de migraciones
php artisan migrate:status
```

### **Frontend**
```bash
# Terminal 2 - Frontend (ya ejecutándose)
cd Frontend-Proyecto-Ventas/Frontend
npm run dev

# Build para producción
npm run build

# Verificar errores
npm run lint
```

---

## 🧪 PRUEBAS RÁPIDAS

### **Test 1: Login como Admin**
1. Abre http://localhost:5173
2. Email: `admin@jyp.com`
3. Contraseña: `admin123`
4. Deberías ver acceso a panel de admin

### **Test 2: Ver Productos**
1. Sin login, abre http://localhost:5173
2. Deberías ver lista de 11 productos
3. Haz click en una categoría para filtrar

### **Test 3: Crear Producto (Admin)**
1. Login como admin
2. Accede a panel de admin
3. Click en "Crear Producto"
4. Ingresa datos y guarda
5. Verifica que apareza en la lista

### **Test 4: Cambiar Perfil**
1. Login como cualquier usuario
2. Ve a Mi Perfil
3. Cambia nombre o email
4. Guarda cambios

---

## 🚨 SI ALGO NO FUNCIONA

### **Error: "No puedo conectarme al backend"**
- Verifica que el backend esté corriendo: http://localhost:8000
- Verifica que MySQL esté ejecutándose (phpMyAdmin debe funcionar)
- Revisa que el `.env` del frontend tenga: `VITE_API_URL=http://localhost:8000/api`

### **Error: "401 Unauthorized"**
- Tu token expiró o es inválido
- Intenta hacer logout y login nuevamente

### **Error: "403 Forbidden"**
- Probablemente intentas una acción de admin sin ser admin
- Solo admins pueden crear/editar/eliminar productos y categorías

### **Error: "404 Not Found"**
- El recurso no existe
- Verifica que el producto/categoría exista

### **Error: CORS bloqueado**
- El backend rechaza conexiones del frontend
- Verifica que el frontend esté en `http://localhost:5173`

---

## 📚 DOCUMENTACIÓN COMPLETA

Para detalles técnicos detallados:

1. **API Documentation**
   - Archivo: `BackendTienda/API_DOCUMENTATION.md`
   - Contiene: Todos los endpoints, ejemplos, validaciones

2. **Resumen de Implementación**
   - Archivo: `RESUMEN_IMPLEMENTACION.md`
   - Contiene: Qué se implementó, estructura, buenas prácticas

3. **Inicio Rápido**
   - Archivo: `BackendTienda/INICIO_RAPIDO.md`
   - Contiene: Guía de setup y comandos útiles

---

## ✨ CARACTERÍSTICAS IMPLEMENTADAS

### ✅ Backend
- [x] Autenticación con Sanctum
- [x] 28 endpoints REST funcionales
- [x] CRUD de productos (con autorización)
- [x] CRUD de categorías (con autorización)
- [x] Gestión de órdenes
- [x] Perfil de usuario y cambio de contraseña
- [x] 6 Form Requests con validaciones
- [x] Respuestas JSON consistentes
- [x] CORS configurado
- [x] Base de datos poblada con datos de prueba

### ✅ Frontend
- [x] Pagina de login/registro
- [x] Listado de productos
- [x] Filtro por categoría
- [x] Detalles del producto
- [x] Perfil de usuario
- [x] Edición de perfil
- [x] Cambio de contraseña
- [x] Panel admin (crear/editar/eliminar productos y categorías)
- [x] Integración con API
- [x] Manejo de errores y validaciones

---

## 🎓 STACK TECNOLÓGICO

**Backend:**
- Laravel 11
- MySQL 5.7+
- Laravel Sanctum
- PHP 8.2+

**Frontend:**
- React 19
- Vite 8
- React Router 7
- Tailwind CSS 3
- Axios

---

## 🎯 RESUMEN FINAL

```
✅ Backend:  http://localhost:8000  - EJECUTANDO
✅ Frontend: http://localhost:5173  - EJECUTANDO
✅ Base de datos: MySQL jypdb - POBLADA
✅ API: 28 endpoints funcionales
✅ Autenticación: Sanctum tokens
✅ Validaciones: Completas en servidor y cliente
✅ Autorización: Por roles (admin/cliente)
✅ Documentación: Completa en archivos .md
```

---

## 🚀 SIGUIENTE PASO

**Abre tu navegador en:**
```
http://localhost:5173
```

**Y comienza a usar la aplicación!**

---

**¡La tienda JYP está 100% operativa!** 🎉

¿Preguntas o necesitas ayuda? Revisa la documentación o intenta los tests rápidos arriba.
