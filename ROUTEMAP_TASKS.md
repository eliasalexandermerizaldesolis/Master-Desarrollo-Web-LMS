# Plan de Migración a Full-Stack (PHP, SQL, JS Vanilla)

## 1. Planificación y Diseño Básico
- [x] Definir arquitectura del proyecto (Estructura de carpetas: `public/`, `includes/`, `config/`, `assets/`, etc.).
- [x] Diseñar el esquema de la base de datos (Entidades: Usuarios, Noticias/Artículos, Categorías, etc.).

## 2. Configuración del Servidor y Base de Datos
- [x] Configurar el entorno de desarrollo local (XAMPP elegido).
- [x] Escribir el script SQL para crear la base de datos y sus tablas (`database/setup.sql`).
- [x] Crear archivo de conexión a la base de datos en PHP (`config/database.php`).

## 3. Reestructuración del Frontend (Plantillas PHP)
- [x] Separar componentes compartidos (Header, Footer, Sidebar, Navbar) en archivos PHP (`includes/header.php`, `includes/footer.php`, etc.).
- [x] Modificar `index.html` y los archivos en `pages/` a `.php` y en raíz.
- [x] Integrar los "includes" en todas las páginas para evitar repetición de código.

## 4. Desarrollo Back-end (Autenticación y CRUD)
- [x] Crear sistema de registro e inicio de sesión de usuarios (Manejo de sesiones en PHP).
- [x] Implementar validación de formularios en el cliente (JS Vanilla) y en el servidor (PHP).
- [x] Construir un pequeño panel (CRUD) para poder añadir, editar o eliminar noticias desde la interfaz web.

## 5. Dinamismo en el Front-end (Base de datos -> UI)
- [x] Obtener y renderizar las "Noticias de front-end" y "Noticias de back-end" desde la base de datos usando PHP.
- [ ] Dinamizar el widget de "Frase del día" o los bloques laterales que se requieran.

## 6. Mejoras con JavaScript Vanilla
- [ ] Implementar validaciones visuales en los formularios de la Sidebar (Aula Virtual y Entrar a la web).
- [ ] Implementar peticiones AJAX (con `fetch`) para optimizar flujos (por ejemplo, cargar noticias sin recargar toda la página).

## 7. Pruebas y Seguridad
- [ ] Validar métodos para evitar inyección SQL (PDO Statements).
- [ ] Prevenir ataques XSS escaneando salidas con `htmlspecialchars()`.
- [ ] Pruebas funcionales de los flujos del usuario (Login, Lectura de Noticias).

---

## FASE 2: Administración y JavaScript Asíncrono

### 8. Completar el C.R.U.D. Administrativo
- [x] Construir `panel_noticias.php` (Vista de tabla HTML con todas las noticias publicadas por el usuario).
- [x] Implementar `editar_noticia.php` (Poblar valores existentes y ejecutar `UPDATE` SQL).
- [x] Implementar `eliminar_noticia.php` (Ejecutar `DELETE` SQL incluyendo una alerta de confirmación previa en JS Vanilla).

### 9. Asincronismo con Vanilla JS (Fetch API) 
- [x] Convertir el proceso de "Borrar Noticia" usando promesas con `fetch()` en vez de recargar la página entera.
- [x] Dinamizar la "Frase del Día" del Sidebar obteniéndola desde una API externa aleatoria mediante JS Vanilla.

### 10. Archivos Multimedia (Subir Imágenes)
- [x] Alterar tabla SQL: `ALTER TABLE noticias ADD imagen VARCHAR(255) NULL`.
- [x] Modificar el formulario de `crear_noticia.php` para aceptar archivos (`enctype="multipart/form-data"`).
- [x] Lógica PHP (`move_uploaded_file`) para validar seguridad de imagen y archivar físicamente en la carpeta `/assets/img/uploads/`.
- [x] Cambiar el Frontend (`index.php`) para enmaquetar y renderizar las nuevas imágenes.

### 11. Paginación SQL y Optimizaciones
- [x] Implementar controles de Paginación en `index.php` (Pág 1, 2, 3...) calculados con las cláusulas `LIMIT` y `OFFSET` en MySQL.

---

## FASE 3: Plataforma E-learning (Aula Virtual LMS)

### 12. Arquitectura de Base de Datos (LMS Relacional)
- [ ] Crear tabla `cursos` (ID, titulo, descripcion, portada, profesor_id).
- [ ] Crear tabla `capitulos` (ID, curso_id, titulo, orden_posicion).
- [ ] Crear tabla `lecciones_video` (ID, capitulo_id, titulo, url_video_embebido).

### 13. Seguridad y Roles (RBAC)
- [x] Implementar middleware/candados en PHP para restringir accesos. Prohibir a usuarios con `rol = 'alumno'` modificar la base de datos.
- [x] Restringir las visualizaciones del Sidebar (Ocultar "Añadir publicación" en el frontend si no eres admin).

### 14. Panel Exclusivo de Cursos (C.R.U.D Especializado)
- [x] Crear Vista administrativa para "Añadir / Editar Cursos" (`gestionar_cursos.php`).
- [x] Crear lógica para adjuntar Módulos(Capítulos) y Videos de YouTube/Vimeo.

### 15. Vista Pública de Alumno (Aula Virtual C.R.E.A)
- [x] Renovar `aula_virtual.php`: Un Catálogo Matrix de los cursos disponibles para aprender.
- [x] Crear `reproductor.php`: Página híbrida inmersiva que cargue el iFrame del videocurso activo a la izquierda, y el temario interactivo lateral del lado derecho para cambiar de clase instantáneamente.
