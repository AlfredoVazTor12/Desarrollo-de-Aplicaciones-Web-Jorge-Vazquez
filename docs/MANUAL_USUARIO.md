# Manual de Usuario — DevTrack

## 1. Introducción
**DevTrack** es una aplicación web diseñada para gestionar proyectos de desarrollo de software, administrar repositorios asociados y visualizar indicadores de avance en tiempo real.

---

## 2. Acceso al Sistema

### 2.1 Inicio de Sesión (`login.php`)
1. Ingresa a la URL principal de la aplicación.
2. Introduce tu **Correo Electrónico** y **Contraseña** registrados.
   * *Usuario de prueba:* `admin@devtrack.com`
   * *Contraseña:* `admin123`
3. Haz clic en **Ingresar al Sistema**. Si las credenciales son válidas, accederás al *Panel de Control*.

### 2.2 Registro de Nuevos Usuarios (`registro.php`)
1. En la pantalla de acceso, haz clic en **Regístrate aquí**.
2. Completa tu nombre completo, correo electrónico válido y una contraseña de al menos 6 caracteres.
3. Pulsa **Registrar Usuario** para crear tu cuenta y volver al inicio de sesión.

---

## 3. Módulos Principales

### 3.1 Dashboard General (`index.php`)
* **Barra Superior:** Muestra la fecha actual del sistema, el nombre del usuario autenticado y el botón **Cerrar Sesión**.
* **Registrar Nuevo Proyecto (CREATE):**
  1. Escribe el **Nombre del Proyecto** (mínimo 4 caracteres).
  2. Ingresa el **Correo del Líder Técnico**.
  3. Selecciona la **Tecnología Principal** (*JavaScript / Node.js*, *Python / Django* o *Java / Spring*).
  4. Marca la casilla de creación de repositorio público y haz clic en **Guardar Proyecto**.
  5. El sistema validará los datos y mostrará una notificación confirmando el almacenamiento en la base de datos.
* **Calculadora:** Herramienta auxiliar ubicada en el panel derecho para realizar operaciones aritméticas rápidas.

### 3.2 Gestión de Repositorios (`repositorios.php`)
Muestra la tabla con todos los proyectos activos registrados en el sistema (**READ**):
* **Editar Proyecto (UPDATE):**
  1. Haz clic en el botón **Editar** en la fila del proyecto deseado.
  2. En la ventana emergente, actualiza el nombre, la tecnología o el porcentaje de progreso (`0` a `100`).
  3. Pulsa **Actualizar** para guardar los cambios. Si el progreso llega a `100%`, el estado cambiará automáticamente a `COMPLETADO (100%)`.
* **Desactivar Proyecto (DELETE):**
  1. Haz clic en el botón **Desactivar**.
  2. Confirma la acción en el cuadro de diálogo. El proyecto dejará de aparecer en la lista activa y se contabilizará como desactivado en los reportes.

### 3.3 Reportes y Estadísticas (`reportes.php`)
* **Progreso de Proyectos Activos:** Presenta barras de progreso visuales diferenciadas por color según el avance (naranja para avance inicial, verde para avance igual o superior al 60% y azul para proyectos al 100%).
* **Resumen General:** Muestra cuatro tarjetas con indicadores calculados automáticamente: *Proyectos Activos*, *Proyectos Completados*, *Avance Promedio Global* y *Proyectos Desactivados*.

---

## 4. Cierre de Sesión
Para salir de forma segura y finalizar tu sesión activa, haz clic en el botón **Cerrar Sesión** ubicado en la esquina superior derecha de cualquier pantalla.
