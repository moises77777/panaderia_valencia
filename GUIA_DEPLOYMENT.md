# 🚀 GUÍA DE DEPLOYMENT - PANADERÍA VALENCIA
## Subir tu sistema al servidor PandoraXDN

---

## 📋 PASO 1: PREPARAR TU BASE DE DATOS LOCAL

### 1.1 Exportar tu base de datos actual

1. Abre **phpMyAdmin** en tu navegador: `http://localhost/phpmyadmin`
2. Selecciona la base de datos `panaderia_valencia`
3. Click en la pestaña **"Exportar"**
4. Selecciona **"Método: Rápido"**
5. Formato: **SQL**
6. Click en **"Continuar"**
7. Se descargará un archivo `panaderia_valencia.sql`

**Guarda este archivo, lo necesitarás después.**

---

## 📋 PASO 2: PREPARAR ARCHIVOS DEL PROYECTO

### 2.1 Crear archivo .env para producción

1. En la carpeta de tu proyecto, copia el archivo `env.production.example`
2. Renómbralo a `.env` (solo .env, sin nada más)
3. Este archivo ya tiene las credenciales correctas del servidor

### 2.2 Generar nueva APP_KEY

Abre la terminal en tu proyecto y ejecuta:

```bash
php artisan key:generate
```

Esto generará una nueva clave de seguridad en tu archivo `.env`

### 2.3 Archivos a subir

Necesitas subir **TODA** la carpeta del proyecto EXCEPTO:
- ❌ `node_modules/` (si existe)
- ❌ `vendor/` (se regenerará en el servidor)
- ❌ `.env.example`
- ✅ `.env` (el que acabas de configurar)

---

## 📋 PASO 3: SUBIR ARCHIVOS AL SERVIDOR

### Opción A: Usando FileZilla (FTP)

1. Descarga **FileZilla** si no lo tienes
2. Conecta con estas credenciales:
   - **Host:** `files.utvt.cloud` o `web-sandbox.utvt.cloud`
   - **Usuario:** `sandbox` (o el que te dé tu maestro)
   - **Contraseña:** (pregunta a tu maestro)
   - **Puerto:** 21 (FTP) o 22 (SFTP)

3. Navega a la carpeta `public_html` o `www` en el servidor
4. Sube TODOS los archivos de tu proyecto

### Opción B: Usando panel de control (cPanel)

1. Accede al panel de control del servidor
2. Ve a **"Administrador de archivos"**
3. Sube un ZIP de tu proyecto
4. Descomprímelo en el servidor

---

## 📋 PASO 4: CONFIGURAR BASE DE DATOS EN EL SERVIDOR

### 4.1 Acceder a phpMyAdmin del servidor

1. Abre en tu navegador: `https://db.utvt.cloud`
2. Inicia sesión con:
   - **Usuario:** `sandbox`
   - **Contraseña:** `y3$0NQrv@RoU`

### 4.2 Importar tu base de datos

1. Selecciona la base de datos `db_sandbox`
2. Click en **"Importar"**
3. Click en **"Seleccionar archivo"**
4. Selecciona el archivo `panaderia_valencia.sql` que exportaste
5. Click en **"Continuar"**
6. Espera a que termine la importación

---

## 📋 PASO 5: CONFIGURAR PERMISOS EN EL SERVIDOR

Conecta por **SSH** o usa la **terminal del panel de control** y ejecuta:

```bash
cd /ruta/de/tu/proyecto

# Dar permisos a carpetas de almacenamiento
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Si no existe vendor, instalar dependencias
composer install --optimize-autoloader --no-dev

# Limpiar caché
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Crear enlace simbólico para imágenes
php artisan storage:link
```

---

## 📋 PASO 6: VERIFICAR QUE TODO FUNCIONE

1. Abre tu navegador
2. Ve a: `https://web-sandbox.utvt.cloud`
3. Deberías ver tu sistema funcionando

### Si ves errores:

**Error 500:**
- Verifica que el archivo `.env` esté correctamente configurado
- Verifica permisos de carpetas `storage` y `bootstrap/cache`

**Error de conexión a BD:**
- Verifica credenciales en `.env`
- Verifica que la BD esté importada correctamente

**Imágenes no se ven:**
- Ejecuta: `php artisan storage:link`
- Verifica que las imágenes estén en `storage/app/public/productos`

---

## 📱 PASO 7: CONECTAR CON EXPO GO (APP MÓVIL)

Para crear una app móvil con Expo Go que se conecte a tu sistema:

### 7.1 Crear API endpoints

Tu Laravel ya tiene endpoints API en `/api/*`, solo necesitas:

1. Asegurarte que las rutas API estén accesibles
2. Configurar CORS para permitir peticiones desde la app móvil

### 7.2 Configurar CORS

Edita `config/cors.php`:

```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_origins' => ['*'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

### 7.3 En tu app Expo

```javascript
const API_URL = 'https://web-sandbox.utvt.cloud/api';

// Ejemplo de petición
const obtenerProductos = async () => {
  const response = await fetch(`${API_URL}/productos`);
  const data = await response.json();
  return data;
};
```

---

## 📞 CONTACTO Y AYUDA

Si tienes problemas:
1. Revisa los logs: `storage/logs/laravel.log`
2. Consulta con tu maestro
3. Verifica que todas las credenciales sean correctas

---

## ✅ CHECKLIST FINAL

- [ ] Base de datos exportada
- [ ] Archivo .env configurado con credenciales del servidor
- [ ] APP_KEY generada
- [ ] Archivos subidos al servidor
- [ ] Base de datos importada en el servidor
- [ ] Permisos configurados
- [ ] Storage link creado
- [ ] Sistema funcionando en https://web-sandbox.utvt.cloud

---

**¡Tu sistema está listo para producción!** 🥖✨
