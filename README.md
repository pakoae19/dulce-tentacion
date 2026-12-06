
# Dulce Tentación — Manual del Programador

## 1. Nombre, descripción y objetivo

**Dulce Tentación** es una aplicación web desarrollada en Laravel para una repostería artesanal con servicio de entrega a domicilio (*delivery express*). El sistema permite a los clientes explorar el catálogo de postres, gestionar un carrito de compras interactivo, aplicar cupones de descuento, realizar pagos y dar seguimiento a sus órdenes, mientras ofrece a los administradores un panel completo para la gestión de pedidos, inventario, promociones, configuración de tienda y usuarios.

Todos los precios y transacciones del sistema están configurados en pesos mexicanos (MXN).

---

## 2. Tecnologías, frameworks y herramientas utilizadas

| Tecnología / Herramienta | Versión / Referencia | Propósito en el proyecto |
| :--- | :--- | :--- |
| **PHP** | `^8.3` | Lenguaje principal del servidor. |
| **Laravel Framework** | `^13.17` (`v13.39.0`) | Arquitectura MVC, enrutamiento, ORM Eloquent, validación, sesiones y correo. |
| **Laravel DomPDF** | `^3.1` (`v3.1.2`) | Generación y descarga de reportes de inventario en formato PDF. |
| **Bootstrap** | `5.3.2` | Diseño responsivo, sistema de rejilla, modales y componentes de interfaz. |
| **Bootstrap Icons** | `1.11.1` | Iconografía vectorial en toda la interfaz. |
| **jQuery** | `3.7.1` | Peticiones asíncronas (AJAX) para el carrito, cupones y actualizaciones en tiempo real. |
| **Chart.js** | CDN | Visualización gráfica de ingresos en el dashboard administrativo. |
| **Vite & Tailwind CSS** | `^8.0.0` / `^4.0.0` | Compilación de recursos frontend (`resources/css` y `resources/js`). |
| **SQLite / MySQL** | SQLite (por defecto) | Motor de base de datos relacional. |
| **PayPal REST API** | Sandbox / Live | Procesamiento de pagos mediante autenticación OAuth y captura de órdenes. |
| **Laravel Mail (SMTP)** | Integrado | Envío automático de comprobantes digitales de compra por correo electrónico. |

---

## 3. Requisitos previos e instalación

### Requisitos del sistema
* PHP `8.3` o superior con extensiones `pdo_sqlite` o `pdo_mysql`, `mbstring`, `openssl`, `gd` y `xml`.
* Composer.
* Node.js y npm.

### Pasos de instalación

1. **Obtener el código fuente:**
```bash
git clone <URL_DEL_REPOSITORIO> dulce-tentacion
cd dulce-tentacion

```

*(O bien, descomprimir el archivo `.ZIP` del proyecto y abrir una terminal dentro de la carpeta raíz).*

2. **Instalar dependencias de PHP y Node:**
```bash
composer install
npm install
npm run build

```


3. **Configurar el archivo de entorno y generar la clave de aplicación:**
```bash
cp .env.example .env
php artisan key:generate

```


4. **Crear enlace simbólico para almacenamiento público (imágenes de productos):**
```bash
php artisan storage:link

```



---

## 4. Configuración de base de datos y variables de entorno

Edita el archivo `.env` en la raíz del proyecto según tu entorno local.

### Base de datos (SQLite por defecto)

Si utilizas SQLite, verifica que exista el archivo de base de datos (si no existe, créalo con `touch database/database.sqlite`):

```dotenv
DB_CONNECTION=sqlite

```

Si prefieres utilizar **MySQL / MariaDB**:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dulce_tentacion
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña

```

### Zona horaria

```dotenv
APP_TIMEZONE=America/Mexico_City

```

### Correo electrónico (SMTP para envío de tickets)

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.ejemplo.com
MAIL_PORT=587
MAIL_USERNAME=usuario@ejemplo.com
MAIL_PASSWORD=contraseña_de_aplicacion
MAIL_SCHEME=tls
MAIL_FROM_ADDRESS=pedidos@dulcetentacion.com
MAIL_FROM_NAME="${APP_NAME}"

```

### Pasarela de pagos PayPal (Modo Sandbox)

```dotenv
PAYPAL_CLIENT_ID=tu_client_id_sandbox
PAYPAL_SECRET=tu_secret_sandbox
PAYPAL_MODE=sandbox

```

**Nota de seguridad:** Nunca subas el archivo `.env` con credenciales reales al repositorio ni lo incluyas en entregas públicas. Utiliza `.env.example` como plantilla.

---

## 5. Migraciones, Seeders y Factories

Para crear todas las tablas de la base de datos y cargar los datos iniciales (catálogo de postres y usuarios de prueba), ejecuta:

```bash
php artisan migrate --seed

```

* `DatabaseSeeder` ejecuta `ProductoSeeder` (puebla el catálogo de repostería) y `UserSeeder` (crea las cuentas base con distintos roles).
* Si necesitas reiniciar la base de datos desde cero en desarrollo:
```bash
php artisan migrate:fresh --seed

```


* Para generar usuarios de prueba adicionales mediante **Factories** desde Tinker:
```bash
php artisan tinker
\App\Models\User::factory()->count(5)->create();

```



---

## 6. Ejecución de la aplicación

Inicia el servidor local de Laravel:

```bash
php artisan serve

```

Accede desde tu navegador a: **`http://127.0.0.1:8000`**

---

## 7. Estructura principal del proyecto

```text
dulce-tentacion/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php       # Dashboard, pedidos, stock, usuarios, cupones y PDF
│   │   │   ├── AuthController.php        # Login, registro y cierre de sesión
│   │   │   ├── CartController.php        # Gestión del carrito de compras en sesión (AJAX)
│   │   │   ├── CheckoutController.php    # Cupones, pagos (Tarjeta/PayPal/Efectivo) y órdenes
│   │   │   └── ProductoController.php    # Catálogo público y CRUD de productos
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php       # Protección de rutas exclusivas de administración
│   │       └── StaffMiddleware.php       # Acceso operativo a pedidos y stock (admin y trabajador)
│   ├── Mail/
│   │   └── TicketPedidoMail.php          # Clase Mailable para envío de comprobantes digitales
│   └── Models/
│       ├── Configuracion.php             # Parámetros visuales y estado de apertura de la tienda
│       ├── Cupon.php                     # Códigos promocionales y reglas de descuento
│       ├── DetallePedido.php             # Partidas individuales de cada pedido
│       ├── Pedido.php                    # Órdenes de compra, folios y estados de entrega/pago
│       ├── Producto.php                  # Catálogo de postres, precios, stock y etiquetas
│       └── User.php                      # Usuarios, roles y estado de cuenta
├── database/
│   ├── factories/
│   │   └── UserFactory.php               # Generador de usuarios ficticios
│   ├── migrations/                       # Definición de esquema y claves foráneas
│   └── seeders/                          # Datos iniciales de productos y usuarios
├── public/
│   └── assets/recetas/                   # Recursos gráficos del catálogo
├── resources/
│   └── views/
│       ├── admin/                        # Vistas del panel administrativo y plantilla PDF
│       ├── auth/                         # Vistas de inicio de sesión y registro
│       ├── cart/                         # Vista del carrito y modal de checkout
│       ├── emails/                       # Plantilla HTML del ticket de compra
│       ├── layouts/                      # Plantilla maestra (app.blade.php)
│       ├── pedidos/                      # Vista "Mis Pedidos" con seguimiento de estado
│       └── productos/                    # Catálogo principal, detalle, creación y edición
└── routes/
    └── web.php                           # Definición de rutas públicas, protegidas y admin

```

---

## 8. Módulos, controladores y funcionalidades principales

* **`AuthController`:** Gestiona el registro de nuevos clientes (`role = cliente`), autenticación mediante `Auth::attempt()`, regeneración de sesión y cierre seguro invalidando el token CSRF.
* **`ProductoController`:** Controla la visualización del catálogo y la ficha individual. Filtra automáticamente productos agotados o inactivos para clientes, mientras permite a administradores visualizarlos y realizar operaciones CRUD completas con carga de imágenes.
* **`CartController`:** Administra el carrito almacenado en sesión mediante endpoints AJAX (`add`, `update`, `remove`), validando en cada operación la disponibilidad de stock real en base de datos.
* **`CheckoutController`:** Gestiona la validación de cupones de descuento, el procesamiento transaccional de pedidos (`DB::transaction`), el descuento automático de inventario y los tres métodos de pago:
    * **Tarjeta (Simulador):** Valida formato y simula aprobación o rechazo (rechaza tarjetas terminadas en `0000`).
    * **PayPal:** Conecta vía HTTP con la REST API de PayPal (OAuth + creación y captura de orden).
    * **Efectivo:** Registra el pedido con pago pendiente hasta su entrega.
    * Al confirmar el pago, envía el ticket digital mediante `TicketPedidoMail`.


* **`AdminController`:** Provee métricas en tiempo real (ingresos mensuales, pedidos entregados, clientes activos, gráfica de ventas de los últimos 7 días y top de productos), gestión de estados de pedidos con impresión de ticket térmico, control masivo de stock con exportación a PDF (`DomPDF`), administración de cupones, personalización del banner y gestión de usuarios.

---

## 9. Base de datos y relaciones Eloquent

| Tabla | Descripción |
| --- | --- |
| `users` | Almacena credenciales, rol (`cliente`, `trabajador`, `admin`) y estado (`activo`). |
| `productos` | Información del catálogo, precio, inventario (`stock`), visibilidad (`activo`) y etiquetas (`tags`). |
| `pedidos` | Registro de compras con `folio` único, datos de envío, montos, método de pago y `estado_pedido`. |
| `detalle_pedidos` | Desglose de productos adquiridos por pedido, conservando nombre, cantidad y precio histórico. |
| `cupones` | Códigos de descuento (porcentaje o monto fijo), compra mínima y límite de usos. |
| `configuraciones` | Textos dinámicos del Hero, barra de avisos y estado de apertura de la tienda. |

### Relaciones principales

* **`User` $\rightarrow$ `Pedido` (`1:N`):** Un usuario puede realizar múltiples pedidos (`$user->pedidos()`). Si se elimina un usuario, `user_id` en `pedidos` se establece en `NULL`.
* **`Pedido` $\rightarrow$ `DetallePedido` (`1:N`):** Un pedido contiene múltiples líneas de detalle (`$pedido->detalles()`). Al eliminar un pedido, sus detalles se eliminan en cascada.
* **`Producto` $\rightarrow$ `DetallePedido` (`1:N`):** Cada detalle referencia al producto adquirido (`producto_id`), conservando el nombre histórico aunque el producto sea eliminado posteriormente.

---

## 10. Autenticación y autorización

* **Control de acceso en rutas (`routes/web.php` y `bootstrap/app.php`):**
  * Rutas de autenticación protegidas con middleware `guest`.
  * Rutas de carrito, checkout, PayPal y consulta de pedidos protegidas con middleware `auth`.
  * Rutas operativas (gestión de pedidos y control de inventario/PDF) protegidas con `auth` y `StaffMiddleware` (`staff`), permitiendo el acceso a usuarios con rol `trabajador` o `admin` mediante `$user->isStaff()`.
  * Rutas administrativas (dashboard, CRUD de productos, cupones, usuarios y configuración de tienda) protegidas con `auth` y `AdminMiddleware` (`admin`), restringidas exclusivamente a `$user->isAdmin()`.
* **Control en vistas Blade:** Uso de directivas `@auth`, `@guest` y verificaciones de rol (`auth()->user()->isStaff()` y `auth()->user()->isAdmin()`) para mostrar u ocultar los menús de **Operación** y **Administración** según los permisos de cada usuario.
* **Seguridad:** Todos los formularios y peticiones AJAX incluyen protección mediante tokens `@csrf`.

---

## 11. Usuarios de prueba

El seeder `UserSeeder` registra las siguientes cuentas de prueba para validar los distintos perfiles del sistema:

| Rol | Correo electrónico |
| --- | --- |
| **Administrador** | `admin@dulcetentacion.com` |
| **Trabajador** | `trabajador@dulcetentacion.com` |
| **Cliente** | `cliente@dulcetentacion.com` |

*(Por seguridad, las contraseñas de prueba no se publican en este documento; puedes consultarlas directamente en `database/seeders/UserSeeder.php` dentro del entorno local).*

