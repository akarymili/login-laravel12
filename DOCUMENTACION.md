# Documentación del Proyecto: Sistema de Gestión de Usuarios Laravel 12

Este proyecto es un sistema de gestión de usuarios completo que incluye autenticación, roles por permisos, deshabilitación de cuentas (Soft Deletes) y recuperación de contraseña.

## 🚀 Requisitos del Sistema

- **PHP**: 8.2 o superior
- **Composer**: Gestión de dependencias de PHP
- **Node.js & NPM**: Para la compilación de assets (Tailwind CSS)
- **MySQL**: Base de datos

## 🛠️ Cómo se creó el Proyecto (Paso a Paso)

1.  **Instalación Core**:
    ```bash
    composer create-project laravel/laravel .
    ```
2.  **Autenticación**:
    - Se instaló **Laravel Breeze** (versión Blade/Tailwind):
      ```bash
      composer require laravel/breeze --dev
      php artisan breeze:install blade
      ```
3.  **Roles y Permisos**:
    - Se integró el paquete `spatie/laravel-permission`:
      ```bash
      composer require spatie/laravel-permission
      php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
      ```
4.  **Base de Datos**:
    - Se modificó la migración de `users` para incluir `$table->softDeletes()`.
    - Se crearon seeders para automatizar la creación de roles (`Administrador`, `Supervisor`, `Pasante`) y un usuario administrador por defecto.

## 📂 Estructura Principal

- `app/Http/Controllers/UserController.php`: Controlador principal del CRUD de usuarios.
- `app/Models/User.php`: Modelo con traits `HasRoles` y `SoftDeletes`.
- `app/Http/Middleware/EnsureNotDisabled.php`: Bloquea el acceso a usuarios deshabilitados.
- `resources/views/users/`: Vistas de gestión, creación y edición de usuarios.

## 🏁 Cómo Correr el Proyecto (En un nuevo entorno)

Si acabas de clonar el proyecto, sigue estos pasos:

1.  **Instalar Dependencias**:
    ```bash
    composer install
    npm install
    ```
2.  **Configurar Variables de Entorno**:
    - Renombra `.env.example` a `.env`.
    - Configura tu base de datos MySQL (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
    - Configura tus credenciales de **Mailtrap** para los correos.
3.  **Generar Clave de Aplicación**:
    ```bash
    php artisan key:generate
    ```
4.  **Migraciones y Datos Iniciales**:
    ```bash
    php artisan migrate --seed
    ```
5.  **Compilar Assets**:
    ```bash
    npm run build
    ```
6.  **Iniciar Servidor**:
    ```bash
    php artisan serve
    ```

## 🔐 Acceso Inicial

- **URL**: `http://127.0.0.1:8000`
- **Usuario Admin**: `admin@example.com`
- **Contraseña**: `password`

---
*Desarrollado como una solución robusta para gestión de acceso en Laravel 12.*
