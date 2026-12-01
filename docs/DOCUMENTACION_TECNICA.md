# Documentación Técnica — DevTrack

## 1. Arquitectura del Sistema
DevTrack opera bajo una arquitectura cliente-servidor de tres capas desplegada mediante contenedores:

1. **Capa de Presentación (Frontend):** HTML5, CSS3 (`assets/css/style.css`), JavaScript ES6 (`includes/scripts.php`) y SweetAlert2 para retroalimentación visual.
2. **Capa de Lógica de Negocio (Backend):** PHP 8.2 sobre servidor Apache. Procesa formularios tradicionales (POST) y endpoints REST/JSON (`api/*.php`).
3. **Capa de Datos:** Motor relacional MySQL 8.0 / MariaDB conectado mediante la extensión **PDO** (`config/conexion.php`) con consultas preparadas.

---

## 2. Modelo Relacional y Diccionario de Datos

La base de datos `devtrack_db` (`sql/devtrack_db.sql`) está compuesta por dos tablas relacionadas mediante integridad referencial (`1:N`):

### Tabla `usuarios`
Almacena las cuentas autorizadas para acceder al sistema.

| Campo | Tipo | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id` | `INT` | `PRIMARY KEY, AUTO_INCREMENT` | Identificador único del usuario. |
| `nombre` | `VARCHAR(100)` | `NOT NULL` | Nombre completo del usuario. |
| `email` | `VARCHAR(150)` | `NOT NULL, UNIQUE` | Correo electrónico de acceso. |
| `password` | `VARCHAR(255)` | `NOT NULL` | Hash seguro generado con `password_hash()`. |
| `creado_en` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | Fecha y hora de registro. |

### Tabla `proyectos`
Almacena los proyectos y repositorios gestionados por los usuarios.

| Campo | Tipo | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id` | `INT` | `PRIMARY KEY, AUTO_INCREMENT` | Identificador único del proyecto. |
| `nombre` | `VARCHAR(150)` | `NOT NULL` | Nombre del proyecto o repositorio. |
| `email_lider` | `VARCHAR(150)` | `NOT NULL` | Correo del responsable técnico. |
| `tecnologia` | `VARCHAR(50)` | `NOT NULL` | Stack principal (`js`, `py`, `java`). |
| `repo_publico` | `TINYINT(1)` | `NOT NULL, DEFAULT 0` | Visibilidad (`1` Público, `0` Privado). |
| `progreso` | `INT` | `NOT NULL, DEFAULT 0` | Porcentaje de avance (`0` a `100`). |
| `estado` | `TINYINT(1)` | `NOT NULL, DEFAULT 1` | Control de borrado lógico (`1` Activo, `0` Inactivo). |
| `usuario_id` | `INT` | `NOT NULL, FOREIGN KEY` | Referencia a `usuarios(id)`. |
| `creado_en` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | Fecha de creación. |
| `actualizado_en` | `TIMESTAMP` | `ON UPDATE CURRENT_TIMESTAMP` | Fecha de última modificación. |

---

## 3. Especificación de Endpoints del Servidor (`api/`)

Todos los endpoints verifican previamente la existencia de `$_SESSION['usuario_id']` (devolviendo HTTP `401` si no hay sesión) y utilizan `Content-Type: application/json`.

| Endpoint | Método | Operación CRUD | Parámetros JSON recibidos | Acción en Base de Datos |
| :--- | :--- | :--- | :--- | :--- |
| `api/crear_proyecto.php` | `POST` | **CREATE** | `nombre`, `email`, `tecnologia`, `repositorio` | `INSERT INTO proyectos (...) VALUES (...)` |
| `api/actualizar_proyecto.php` | `POST` | **UPDATE** | `id`, `nombre`, `tecnologia`, `progreso` | `UPDATE proyectos SET ... WHERE id = ?` |
| `api/eliminar_proyecto.php` | `POST` | **DELETE** | `id` | `UPDATE proyectos SET estado = 0 WHERE id = ?` |

---

## 4. Seguridad y Control de Sesiones
* **Autenticación:** Verificación de contraseñas mediante `password_verify()` en `login.php`.
* **Protección de Sesión:** Regeneración de identificador con `session_regenerate_id(true)` al iniciar sesión para mitigar ataques de fijación de sesión (*Session Fixation*).
* **Guardia de Rutas:** El archivo `includes/auth_guard.php` se incluye al inicio de `index.php`, `repositorios.php` y `reportes.php` para redirigir a `login.php` a cualquier usuario no autenticado.
* **Prevención de XSS e Inyección SQL:** Uso sistemático de `htmlspecialchars()` en salidas HTML y sentencias preparadas (`$pdo->prepare()`) en todas las consultas SQL.
