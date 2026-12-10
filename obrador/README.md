# Obrador Navideño (Laravel 13)

Migración a Laravel 13 de la tienda de mantecados del examen de la UA 4 (PHP puro), con patrón MVC y una capa de repositorio.

**Funciones:** catálogo con precios formateados, página de agotados, tema claro/oscuro (cookie), carrito en sesión con control de stock, inicio de sesión con roles (administrador y cliente), «Mi cuenta» y panel de administración con gestión de productos (crear, editar y eliminar).

## Requisitos

- PHP 8.3 o superior (el curso usa 8.4)
- Composer 2.x
- No hacen falta base de datos ni Node.js.

## Instalación

```bash
composer install
cp .env.example .env        # en Windows (PowerShell): copy .env.example .env
php artisan key:generate
php artisan serve
```

Abre http://127.0.0.1:8000. El `.env.example` ya configura `SESSION_DRIVER=file` y `CACHE_STORE=file`.

## Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@obrador.test | Admin123! |
| Cliente | cliente@obrador.test | Cliente123! |

## Estructura y arquitectura

```
app/Enums/Rol.php                       roles (admin / customer) y su etiqueta
app/Models/                             Producto y Usuario (reglas sobre los datos)
app/Repositories/                       interfaces + implementaciones (JSON y array)
app/Http/Controllers/                   atienden las peticiones; sin HTML
app/Http/Controllers/Admin/             panel y gestión de productos
app/Http/Middleware/ComprobarRol.php    portero por rol (alias role)
app/Http/Requests/ProductoRequest.php   validación de formularios
app/Providers/AppServiceProvider.php    enlaza interfaz → implementación
resources/views/                        vistas Blade (layouts/app es la plantilla común)
routes/web.php                          todas las rutas
tests/                                  pruebas automáticas
```

Flujo de una petición: **ruta → middleware → controlador → repositorio/modelo → vista**.
Los controladores dependen de las interfaces `ProductoRepositorio` y `UsuarioRepositorio` (inyección de dependencias); en la UA 7 se cambiará la implementación sin tocarlos.

## Datos

Los productos se guardan en `storage/app/productos.json`, que se crea solo con los 8 productos iniciales. Para restablecerlos, borra ese archivo.

## Pruebas

```bash
php artisan test
```

Cubren catálogo y agotados, cookie del tema, login y acceso por roles (403 y redirección), carrito (sesión y stock), administración (crear, validar, editar y eliminar) y las reglas del modelo. Las pruebas usan un archivo JSON temporal y no modifican `productos.json`.

## Autoría

Nombre: _________ · Grupo: 2.º DAW · Curso 2026-2027 · Módulo Desarrollo Web en Entorno Servidor (0613)
