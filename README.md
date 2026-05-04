# API de Tickets de Soporte - Desafío Técnico Netuy

Esta es una API REST construida con **Laravel 11** y **PHP 8.4** para la gestión de tickets de soporte técnico. El sistema permite la comunicación entre clientes y operadores, manteniendo la integridad de los datos y aplicando reglas de negocio.

## Requisitos
*   **PHP**: 8.4 o superior
*   **Composer**: Gestor de dependencias de PHP
*   **SQLite**: Motor de base de datos (configurado por defecto)

## Instalación

Pasos para poner el proyecto en marcha en entorno local:

1.  **Clonar el repositorio** y acceder a la carpeta del proyecto.
2.  **Instalar dependencias**:
    ```bash
    composer install
    ```
3.  **Configurar base de datos**: Ejecutar migracion para crear las tablas necesarias en SQLite.
    ```bash
    php artisan migrate
    ```
    *(Si el sistema pregunta si desea crear el archivo `database.sqlite`, responder **yes**)*.
4.  **Iniciar el servidor**:
    ```bash
    php artisan serve
    ```

---

## Cómo Probar la API (Swagger UI)

El proyecto incluye una interfaz de **Swagger/OpenAPI** para visualizar y probar todos los endpoints directamente desde el navegador sin necesidad de herramientas externas.

**URL de Documentación:** [http://127.0.0.1:8000/api/documentation](http://127.0.0.1:8000/api/documentation)

---

## Decisiones Técnicas y Reglas de Negocio

### Arquitectura y Persistencia
*   **Base de Datos**: Se utilizó **SQLite** para facilitar la revisión del desafío.
*   **Integridad**: Se implementaron **Enums** para estados y tipos de autor, y claves foráneas con `onDelete('cascade')` para garantizar una limpieza total al eliminar tickets.
*   **Transacciones**: La creación de tickets y su primer mensaje se envuelven en una transacción de base de datos para asegurar que no existan tickets sin un mensaje inicial.

### Reglas de Negocio
*   **Inmutabilidad por Cierre**: Una vez que un ticket tiene el estado `closed`, queda bloqueada cualquier creación, edición o eliminación de mensajes asociados.
*   **Protección del Mensaje Raíz**: El mensaje inicial que da origen al ticket no puede ser eliminado individualmente para preservar la integridad del caso de soporte.
*   **Automatización de Estados**: El flujo de estados (`customer_reply` / `operator_reply`) se gestiona automáticamente basándose en el tipo de autor que envía el mensaje.

## Tecnologías Utilizadas
*   **Framework**: Laravel 11
*   **Lenguaje**: PHP 8.4
*   **Documentación**: L5-Swagger (OpenAPI 3.0)