# DevTrack — Sistema Web de Gestión de Proyectos y Repositorios

Aplicación web full-stack desarrollada en **PHP 8**, **MySQL (PDO)**, **HTML5**, **CSS3** y **JavaScript (ES6+ / Fetch API)** para la gestión integral de proyectos de desarrollo de software, control de repositorios, seguimiento de progreso y reportes estadísticos.
Enlace de pagina desplegada: https://desarrollo-de-aplicaciones-web-jorge.onrender.com/login.php
Link del video de portafolio: https://youtu.be/TVbJ3wfn9ZM 

---

## 1. Arquitectura e Integración del Sistema

El sistema implementa una arquitectura cliente-servidor de tres capas con persistencia relacional:

```text
[Interfaz Web (HTML/CSS/JS)]
       │  1. Envía formularios (POST) y peticiones asíncronas JSON (fetch)
       ▼
[Código del Servidor (PHP 8 + Sesiones)]
       │  2. Valida sesión ($_SESSION), sanea datos y ejecuta consultas preparadas (PDO)
       ▼
[Base de Datos (MySQL - devtrack_db)]
       │  3. Almacena y consulta registros en tablas relacionales (usuarios <-> proyectos)
       ▼
[Respuesta (HTML Dinámico / JSON)]
          4. Actualiza la vista, tablas, métricas y notificaciones (SweetAlert2)
```

---

## 2. Componentes Funcionales Implementados

* **CRUD Completo:**
  * **CREATE (`api/crear_proyecto.php`):** Registro de nuevos proyectos desde `index.php` con validación tanto en cliente (JS) como en servidor (PHP).
  * **READ (`repositorios.php`, `reportes.php`):** Consulta de proyectos activos desde MySQL, cálculo de métricas globales y renderizado dinámico de barras de progreso.
  * **UPDATE (`api/actualizar_proyecto.php`):** Modificación de nombre, tecnología principal y porcentaje de avance mediante modal interactivo.
  * **DELETE (`api/eliminar_proyecto.php`):** Desactivación lógica (*Soft Delete* mediante `estado = 0`) para conservar la trazabilidad histórica en reportes.
* **Autenticación y Sesiones (`login.php`, `registro.php`, `logout.php`, `includes/auth_guard.php`):**
  * Registro e inicio de sesión con contraseñas cifradas mediante `password_hash()` y verificadas con `password_verify()`.
  * Protección de rutas privadas mediante `$_SESSION['usuario_id']` y regeneración de identificador de sesión (`session_regenerate_id(true)`).
* **Base de Datos Relacional (`sql/devtrack_db.sql`):**
  * Tabla `usuarios` (1) $
ightarrow$ Tabla `proyectos` (N) vinculadas mediante clave foránea `fk_proyectos_usuario (usuario_id)`.

---

## 3. Estructura del Proyecto

```text
devtrack/
├── api/
│   ├── actualizar_proyecto.php   # Endpoint UPDATE (JSON)
│   ├── crear_proyecto.php        # Endpoint CREATE (JSON)
│   └── eliminar_proyecto.php     # Endpoint DELETE lógico (JSON)
├── assets/
│   ├── css/
│   │   └── style.css             # Hoja de estilos principal
│   └── js/
│       └── script.js             # Lógica cliente, validaciones, calculadora y Fetch API
├── config/
│   └── conexion.php              # Conexión PDO compatible con entorno local y variables de nube
├── includes/
│   ├── auth_guard.php            # Middleware de verificación de sesión activa
│   └── sidebar.php               # Componente de navegación lateral
├── sql/
│   └── devtrack_db.sql           # Script DDL de tablas, índices y clave foránea
├── Dockerfile                    # Configuración de contenedor Apache + PHP 8.2 + PDO MySQL
├── index.php                     # Panel de control (CREATE + Calculadora)
├── login.php                     # Inicio de sesión y carga inicial de datos de prueba
├── logout.php                    # Destrucción de sesión
├── registro.php                  # Registro de nuevos usuarios
├── reportes.php                  # Estadísticas y barras de progreso dinámicas
├── repositorios.php              # Listado y gestión CRUD de proyectos activos
└── README.md                     # Documentación técnica y manual de despliegue
```

---

## 4. Instalación Local (XAMPP / Laragon)

1. Copia la carpeta del proyecto dentro de `htdocs/devtrack` (XAMPP) o `www/devtrack` (Laragon).
2. Inicia los servicios **Apache** y **MySQL**.
3. Abre **phpMyAdmin** (`http://localhost/phpmyadmin`), crea la base de datos `devtrack_db` e importa el archivo `sql/devtrack_db.sql`.
4. Verifica las credenciales en `config/conexion.php` (por defecto: `host=localhost`, `db=devtrack_db`, `user=root`, `pass=''`).
5. Accede desde el navegador a `http://localhost/devtrack/login.php`.

---

## 5. Publicación en Línea (Render + Base de Datos MySQL Remota)

El proyecto incluye un `Dockerfile` y soporte para variables de entorno en `config/conexion.php` para desplegarse directamente desde GitHub:

1. **Base de datos en la nube:** Crea una instancia gratuita de MySQL (por ejemplo en **Filess.io**, **Aiven** o **Railway**) e importa el archivo `sql/devtrack_db.sql`. Obtén los datos de conexión (`Host`, `Port`, `Database`, `User`, `Password`).
2. **Repositorio GitHub:** Sube todos los archivos de este proyecto a un repositorio en GitHub.
3. **Despliegue del servidor web (Render):**
   * Crea un nuevo **Web Service** conectado a tu repositorio de GitHub.
   * Selecciona **Docker** como entorno (*Runtime*).
   * En la sección **Environment Variables**, agrega las siguientes variables con los datos de tu base de datos remota:
     * `DB_HOST` = *(host de tu servidor MySQL)*
     * `DB_PORT` = *(puerto de tu servidor MySQL, ej. 3306)*
     * `DB_NAME` = *(nombre de tu base de datos)*
     * `DB_USER` = *(usuario de la base de datos)*
     * `DB_PASS` = *(contraseña de la base de datos)*
   * Haz clic en **Deploy Web Service**.

---

## 6. Credenciales de Acceso de Prueba

Al ingresar por primera vez a `login.php` con la base de datos recién creada, el sistema inicializa automáticamente el usuario administrador y los proyectos de muestra:

* **Correo electrónico:** `admin@devtrack.com`
* **Contraseña:** `admin123`

*(También puedes registrar cuentas adicionales desde `registro.php`).*

