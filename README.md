# AppSalon — Sistema de Reserva de Citas y Administración (PHP 8 MVC + API REST + JS)

Aplicación web Full Stack para la gestión de reservas de citas en un salón de belleza / barbería, construida con **PHP 8 (POO, Arquitectura MVC y Active Record)**, una **API JSON propia consumida con Fetch API** desde **JavaScript ES6+** y estilos compilados con **SASS y Gulp 5**.

---

## Características Principales

- **Autenticación Completa con Confirmación por Token**:
  - Creación de cuentas de usuario con contraseñas encriptadas (`PASSWORD_BCRYPT`).
  - Verificación de correo electrónico mediante tokens únicos enviados por SMTP con **PHPMailer**.
  - Flujo completo de recuperación y restablecimiento seguro de contraseña (`/olvide` y `/recuperar`).
  - Separación de roles y permisos entre **Clientes** y **Administradores**.
- **Reserva Interactiva de Citas estilo SPA (`/cita`)**:
  - Interfaz fluida dividida en **3 pasos dinámicos por pestañas** (*Servicios*, *Información y Fecha/Hora*, *Resumen*) sin recargar la página.
  - Consumo asíncrono de servicios (`GET /api/servicios`) y registro de reservas (`POST /api/citas`) mediante **Fetch API** y `FormData`.
  - Reglas de negocio en tiempo real: bloqueo automático de fines de semana, validación de horario de atención (10:00 a 18:00), resumen dinámico y alertas interactivas con **SweetAlert2**.
- **Panel de Administración (`/admin` y `/servicios`)**:
  - Consulta de citas filtradas dinámicamente por fecha mediante consultas relacionales `LEFT OUTER JOIN` en **MySQL**, detallando servicios contratados y el total a pagar por cliente.
  - Eliminación de citas y **CRUD completo del catálogo de servicios** (crear, listar, actualizar y eliminar precios/servicios).
- **Pipeline Frontend Automatizado**:
  - Compilación **SASS (SCSS)**, minificación de JavaScript con **Terser** y optimización de imágenes a formatos modernos (**WebP / AVIF**) con **Gulp 5** y **Sharp**.

---

## Tecnologías Utilizadas

| Área | Tecnologías |
| :--- | :--- |
| **Backend & API** | PHP 8+, POO, Arquitectura MVC propia, Active Record, API JSON, Composer (PSR-4) |
| **Base de Datos** | MySQL (Relaciones muchos a muchos `citas` ↔ `servicios` y consultas `JOIN`) |
| **Frontend** | JavaScript ES6+ (`async/await`, `Fetch API`, DOM Scripting), HTML5, SASS (SCSS), SweetAlert2 |
| **Librerías & Build** | `phpmailer/phpmailer` (^7.2), Node.js, Gulp 5, Terser, Sharp |

---

## Estructura del Proyecto

```text
AppSalon_PHP_MVC_JS_SASS/
├── clases/             # Clase Email para envíos SMTP de confirmación y recuperación
├── controllers/        # Controladores MVC y API (Login, Cita, API, Admin, Servicio)
├── includes/           # Conexión MySQL, helpers de sesión/sanitización y bootstrap
├── models/             # ActiveRecord y modelos (Usuario, Servicio, Cita, CitaServicio, AdminCita)
├── public/             # Document root público (index.php y assets compilados en build/)
├── src/                # Código fuente frontend (SCSS, JavaScript modular e imágenes)
├── views/              # Vistas de autenticación, reserva de citas, panel admin y servicios
├── Router.php          # Enrutador personalizado GET / POST
├── composer.json       # Autoloading PSR-4 y dependencias PHP
└── package.json        # Scripts y dependencias de Gulp 5
```

---

## Instalación y Uso Local

### 1. Clonar el repositorio

```bash
git clone https://github.com/haroltapias599-star/AppSalon_PHP_MVC_JS_SASS.git
cd AppSalon_PHP_MVC_JS_SASS
```

### 2. Instalar dependencias

```bash
composer install
npm install
```

### 3. Configurar la base de datos MySQL

Crea la base de datos `appsalom_mvc` y sus tablas relacionales:

```sql
CREATE DATABASE IF NOT EXISTS appsalom_mvc CHARACTER SET utf8mb4;
USE appsalom_mvc;

CREATE TABLE usuarios (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    apellido VARCHAR(60) NOT NULL,
    email VARCHAR(60) NOT NULL,
    password VARCHAR(60) NOT NULL,
    telefono VARCHAR(10) NOT NULL,
    admin TINYINT(1) DEFAULT 0,
    confirmado TINYINT(1) DEFAULT 0,
    token VARCHAR(15) DEFAULT ''
);

CREATE TABLE servicios (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    precio DECIMAL(5,2) NOT NULL
);

CREATE TABLE citas (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    usuarioId INT(11) DEFAULT NULL,
    CONSTRAINT fk_citas_usuarios
        FOREIGN KEY (usuarioId) REFERENCES usuarios(id)
        ON DELETE SET NULL ON UPDATE SET NULL
);

CREATE TABLE citasservicios (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    citaId INT(11) DEFAULT NULL,
    servicioId INT(11) DEFAULT NULL,
    CONSTRAINT fk_cs_citas
        FOREIGN KEY (citaId) REFERENCES citas(id)
        ON DELETE SET NULL ON UPDATE SET NULL,
    CONSTRAINT fk_cs_servicios
        FOREIGN KEY (servicioId) REFERENCES servicios(id)
        ON DELETE SET NULL ON UPDATE SET NULL
);
```

Ajusta tus credenciales de base de datos en `includes/database.php` y las credenciales SMTP (por ejemplo, Mailtrap) en `clases/Email.php`.

### 4. Ejecutar el servidor de desarrollo

```bash
npm run dev
```

Y en otra terminal levanta el servidor integrado de PHP apuntando a `public`:

```bash
cd public
php -S localhost:3000
```

Abre `http://localhost:3000` en tu navegador.

---

## Autor

**Harol Tapias** — [Portafolio Web](https://haroltapias599-star.github.io) • [@haroltapias599-star](https://github.com/haroltapias599-star)
