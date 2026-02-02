# CRM PROMONTERO - Sistema de Gestión de Grado

Este es un sistema CRM (Customer Relationship Management) desarrollado con **Laravel 10** para la gestión administrativa de una empresa. Incluye módulos completos para administrar Clientes, Productos, Proveedores, Empleados y Categorías.

## 🚀 Características
* **Diseño Moderno**: Interfaz con menú lateral (Sidebar) optimizada para Web App.
* **Gestión CRUD**: Mantenimiento completo de las 5 entidades principales.
* **Base de Datos Relacional**: Estructura sólida en MySQL.

## 🛠️ Requisitos del Sistema
* PHP 8.1 o superior
* Composer
* XAMPP (con MySQL activo)

## 🔧 Instalación y Configuración

Sigue estos pasos para poner en marcha el proyecto en tu ordenador local:

1.  **Clonar el repositorio:**
    ```bash
    git clone [https://github.com/pinxitoconsalsa/laravel_project.git](https://github.com/pinxitoconsalsa/laravel_project.git)
    ```

2.  **Instalar dependencias de PHP:**
    ```bash
    composer install
    ```

3.  **Configurar el entorno:**
    * Renombrar el archivo `.env.example` a `.env`.
    * Crear una base de datos en phpMyAdmin llamada `crm_laravel`.
    * Configurar las credenciales en el `.env`:
        ```env
        DB_DATABASE=crm_laravel
        DB_USERNAME=root
        DB_PASSWORD=
        ```

4.  **Importar la Base de Datos:**
    * Importar el archivo `backup_final.sql` (incluido en la raíz) a través de phpMyAdmin o mediante el comando:
    ```bash
    mysql -u root crm_laravel < backup_final.sql
    ```

5.  **Iniciar el servidor:**
    ```bash
    php artisan serve
    ```
    Accede a: `http://127.0.0.1:8000`

## 📂 Estructura del Proyecto
* `/app/Http/Controllers`: Lógica de los 5 módulos.
* `/resources/views`: Vistas Blade con el nuevo Sidebar.
* `/routes/web.php`: Definición de rutas del sistema.

---
Desarrollado por **Antonio Montero** - Proyecto de Grado 2026.
