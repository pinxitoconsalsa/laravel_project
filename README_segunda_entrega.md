# CRM Laravel - Segunda Entrega

## Descripción
Este proyecto es un CRM desarrollado en Laravel 11 que permite la gestión de clientes y productos, incorporando un sistema de seguridad por roles y manejo de archivos multimedia.

## Funcionalidades Implementadas (Entrega 2)
- **DataTables:** Listados avanzados con búsqueda, ordenación y paginación en tiempo real.
- **Gestión de Imágenes:** Subida y visualización de fotos para productos y clientes.
- **Gestión de Archivos (PDF):** Posibilidad de subir fichas técnicas en formato PDF a los productos.
- **Sistema de Roles:** - **Admin:** Acceso total (Crear, Editar, Borrar).
    - **Usuario:** Acceso limitado (No puede borrar registros).
- **Validación:** Implementación de reglas de validación en los formularios.

## Instalación
1. Clonar el repositorio.
2. Ejecutar `composer install` y `npm install`.
3. Configurar el archivo `.env` con la base de datos.
4. Ejecutar `php artisan migrate`.
5. Ejecutar `php artisan storage:link`.
