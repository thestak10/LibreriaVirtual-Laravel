# Capítulo & Verso - E-Commerce de Librería 

Este proyecto es una plataforma de comercio electrónico completamente funcional para una librería, desarrollada con **Laravel**. Permite a los usuarios explorar un catálogo de libros, gestionar un carrito de compras dinámico y realizar pedidos seguros con generación automática de facturas.

## Características Principales

* **Catálogo Dinámico:** Visualización de libros disponibles con sistema de paginación.
* **Carrito de Compras (Sesión):** 
  * Añadir, eliminar y vaciar el carrito.
  * Modificación de cantidades (+ / -) directamente desde la vista del carrito.
  * Almacenamiento optimizado utilizando la Sesión de Laravel.
* **Proceso de Checkout Seguro:**
  * Validación de stock en tiempo real (evita compras si la cantidad supera el inventario).
  * Descuento automático de stock en la base de datos tras la compra.
  * Captura de datos de envío y método de pago.
* **Panel de Usuario ("Mis Compras"):**
  * Historial completo de pedidos ordenados por fecha.
  * Visualización detallada de los artículos comprados en cada pedido.
* **Generación de Facturas:** Vista de factura completa adaptada con CSS (`@media print`) para impresión profesional o exportación a PDF, calculando automáticamente la Base Imponible y el IVA.

## Arquitectura y Buenas Prácticas

Este proyecto no solo funciona, sino que está construido siguiendo los estándares de la industria y el patrón de diseño MVC:

* **Patrón de Servicios (`CartService`):** La lógica matemática y de memoria del carrito se ha extraído de los controladores a una capa de Servicios (`app/Services/CartService.php`), garantizando controladores "delgados" y un código modular y mantenible.
* **Eloquent ORM & Relaciones:** Uso de relaciones de base de datos de Uno a Muchos (`hasMany` / `belongsTo`) para vincular los modelos `Invoice` (Factura) e `InvoiceDetail` (Líneas de la factura).
* **Seguridad (Middleware):** Protección de rutas mediante el middleware `auth` para asegurar que solo los usuarios registrados puedan acceder al proceso de pago y a su historial.
* **Mensajes Flash:** Implementación de notificaciones de estado (éxito/error) amigables para el usuario utilizando la sesión temporal de Laravel.

## Tecnologías Utilizadas

* **Backend:** PHP 8.x, Laravel Framework
* **Frontend:** Blade Templating Engine, Tailwind CSS (vía CDN)
* **Base de Datos:** MySQL / SQLite
* **Arquitectura:** MVC, Service Pattern
