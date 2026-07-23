# 🥖 Panadería "La Flor" — Plataforma web de pedidos en línea

Plataforma web para la panadería **La Flor** que moderniza su modelo de negocio
tradicional: permite a los clientes explorar el catálogo de productos, realizar
pedidos en línea y elegir sucursal, e incluye un **panel de administración**
completo para gestionar productos, sucursales, usuarios, roles, permisos,
inventario y transacciones.

Proyecto desarrollado para la materia de **Programación Web**
(Tecnológico Nacional de México), mayo de 2025.

> **Autor:** Bolaños García Omar Gadiel

---

## ✨ Características

- **Sitio público (cliente):** inicio, nosotros, sucursales, catálogo de
  productos con filtro por categoría, carrito y proceso de compra.
- **Autenticación de usuarios:** registro, inicio de sesión, recuperación de
  contraseña por correo (con token) mediante PHPMailer/SMTP.
- **Panel de administración** con control de acceso basado en **roles y
  permisos**: CRUD de productos, categorías, sucursales, usuarios, empleados,
  roles, permisos y transacciones.
- **Reportes** exportables en **PDF** (mPDF) y **Excel** (PhpSpreadsheet).
- **Inventario por sucursal** y registro de métodos de pago.
- Diseño responsivo con HTML5, CSS3 y JavaScript.

## 🛠️ Tecnologías

- **Backend:** PHP (7.4 / 8.x) con PDO
- **Base de datos:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, JavaScript
- **Servidor local:** XAMPP (Apache + MySQL + phpMyAdmin)
- **Dependencias (Composer):**
  [mPDF](https://mpdf.github.io/) · [PhpSpreadsheet](https://phpspreadsheet.readthedocs.io/) · [PHPMailer](https://github.com/PHPMailer/PHPMailer)

> Las dependencias ya están incluidas en las carpetas `vendor/` y `vendor_E/`,
> por lo que **no es necesario ejecutar `composer install`** para usar el proyecto.

## 📁 Estructura del proyecto

```
Panaderia-La-Flor/
├── admin/              # Panel de administración (MVC: controllers, modelos, views)
│   ├── conexion.php    # Configuración de BD y correo
│   ├── model.php       # Modelo base (auth, correo, subida de imágenes)
│   ├── controllers/    # Controladores por entidad
│   ├── modelos/        # Modelos por entidad
│   ├── views/          # Vistas del panel admin
│   ├── reportes_pdf/   # Reportes en PDF (mPDF)
│   ├── reportes_excel/ # Reportes en Excel (PhpSpreadsheet)
│   └── uploads/        # Imágenes de productos/sucursales
├── vistas/             # Sitio público (index, productos, sucursales, etc.)
├── css/                # Hojas de estilo
├── js/                 # Scripts del cliente
├── images/             # Recursos gráficos
├── vendor/ vendor_E/   # Dependencias de Composer
├── panaderia.sql       # Dump de la base de datos (esquema + datos de ejemplo)
└── composer.json
```

## 🚀 Instalación y ejecución (XAMPP)

1. **Clona el repositorio** dentro de la carpeta `htdocs` de XAMPP:
   ```bash
   git clone https://github.com/Shinra3245/Panaderia-La-Flor.git panaderia
   ```
   La ruta debe quedar como `xampp/htdocs/panaderia`.

2. **Inicia Apache y MySQL** desde el panel de control de XAMPP.

3. **Importa la base de datos:**
   - Abre [phpMyAdmin](http://localhost/phpmyadmin).
   - Crea una base de datos llamada `panaderia`.
   - En la pestaña **Importar**, selecciona el archivo `panaderia.sql` y ejecuta.

4. **Configura las credenciales** en `admin/conexion.php`:
   ```php
   define('USER', 'root');   // usuario de MySQL
   define('PASSWORD', '');    // contraseña de MySQL (vacía por defecto en XAMPP)
   ```
   Para la recuperación de contraseña por correo, coloca tus propias
   credenciales SMTP en `MAILUSER` y `MAILPASSWORD` (para Gmail usa una
   *Contraseña de aplicación*).

5. **Abre el sitio** en tu navegador:
   ```
   http://localhost/panaderia/vistas/index.php
   ```
   Panel de administración:
   ```
   http://localhost/panaderia/admin/views/panel_admin/panel_admin.php
   ```

## 🔑 Cuentas de prueba

La contraseña de todas las cuentas de ejemplo es **`123`**.

| Rol           | Correo                     | Contraseña |
|---------------|----------------------------|------------|
| Administrador | `AdminPanaderia@gmail.com` | `123`      |
| Cliente       | `usuario@panaderia.com`    | `123`      |

## ⚠️ Notas de seguridad

Este es un proyecto **académico** pensado para ejecutarse en un entorno local.
Antes de usarlo en producción se recomienda:

- No versionar credenciales reales (las de este repositorio son de ejemplo).
- Sustituir el hash de contraseñas `md5` por `password_hash()` / `bcrypt`.
- Validar y sanear todas las entradas de usuario.

## 📄 Licencia

Proyecto con fines educativos. Uso libre para aprendizaje.
