# Migración a PHP, SQL, HTML, CSS y JS Vanilla

Este plan detalla cómo transformaremos el proyecto estático (Master en CSS) en una aplicación web dinámica, conectada a una base de datos relacional y empleando un backend en PHP libre de frameworks, tal como solicitaste para potenciar tu aprendizaje estructural y fundamental de la web.

## User Review Required
> [!IMPORTANT]
> - **Entorno de Desarrollo:** ¿Qué entorno PHP/SQL estás usando localmente? (XAMPP, Laragon, MAMP, entorno de contenedores, o PHP incorporado con SQLite/MySQL). Esto definirá la forma en que nos conectemos a la base de datos.
> - **Alcance de la Base de Datos:** Vamos a almacenar las **Noticias (Artículos)** y los **Usuarios** (para el Login de la sidebar). ¿Te gustaría gestionar dinámicamente algún otro contenido como el Menú de Módulos, Reseñas, o la Frase del Día?
> - **AJAX vs SSR:** Para los formularios como el Login, ¿prefieres que la página recargue de forma tradicional con PHP (Server-Side Rendering) o que usemos JS Vanilla (`fetch`) para gestionar inicio de sesión y validaciones de forma fluida/asincrónica?

## Propuesta de Reestructuración de Directorios
Actualizaremos la estructura a un entorno backend profesional para mantener buenas prácticas (Separation of Concerns):
```text
/VR desarrollo web/
├── assets/
│   ├── css/ (se moverá styles.css aquí)
│   ├── js/ (scripts vanilla main.js)
│   └── img/ (imágenes existentes)
├── includes/ (Partes de vista reusables)
│   ├── header.php
│   ├── footer.php
│   ├── sidebar.php
│   └── navbar.php
├── config/
│   └── database.php
├── controllers/ (si dividimos la logica para mantener orden)
├── index.php (antiguo index.html)
└── ...
```

## Proposed Changes

### 1. Base de Datos (SQL)
- Crearemos un archivo de configuración e inicialización (`database/setup.sql`) con las sentencias DDL para inicializar y popular:
  - `usuarios` (`id`, `nombre_usuario`, `password_hash`, `rol`)
  - `noticias` (`id`, `titulo`, `contenido`, `fecha`, `categoria_id`, `autor_id`)
  - `categorias` (`id`, `nombre`) - Para distinguir Noticias Frontend de Backend.

### 2. Capa Backend (PHP)
- **Modularización:** Convertiremos el archivo raíz y los de la carpeta `pages/` de `.html` a `.php`. Centralizaremos el diseño común empleando `include` o `require` hacia los segmentos guardados en `/includes/`.
- **Conexión a BD (PDO):** Utilizaremos la clase genérica de PHP Data Objects (PDO), para conectarnos y hacer las peticiones, que es el estándar recomendado sin frameworks al ofrecer protección natural contra Inyecciones SQL por medio de consultas preparadas (Prepared Statements).
- **Lógica de Autenticación:** Interceptar las solicitudes a los formularios de la Sidebar (Entrar a la web) para validar sesión (`$_SESSION`) basándonos en hashes (`password_verify`).

### 3. Capa Frontend (JavaScript Vanilla)
- **Validaciones:** Añadir comprobaciones antes de enviar datos al servidor en `assets/js/main.js` previniendo errores de usuario en tiempo real (ej. resaltar campos en rojo si falta texto).
- **Consumo Fetch API:** Implementar `fetch` para realizar peticiones HTTP eficientes, como obtener más artículos, cargar comentarios, o realizar comprobaciones sin necesidad de refrescar toda la web (Modern Web).

## Verification Plan

### Manual Verification
1. Comproba localmente que una vez arranca el servidor PHP y SQL, la vista de la página permanece igual visualmente.
2. Navegar a través de los directorios tras la arquitectura implementada en PHP (Asegurar que todas las rutas CSS, IMG y Enlaces se hayan ajustado bien).
3. Insertar un nuevo artículo directamente desde el cliente para ver si se refleja en la Base de Datos y, en reversa, añadir un registro a la BD y observar que aparece en el Main Document (`index.php`).
4. Intentar iniciar sesión con información errónea comparando el rebote (Feedback visual).

---

## FASE 2: Arquitectura Avanzada y Dinamismo Asíncrono

### 1. Sistema de Administración (Full C.R.U.D.)
Para darle verdadero control al usuario `profesor`, implementaremos un listado estandarizado (`panel_noticias.php`) que fungirá de intermediario para la **Actualización** y **Borrado** de registros. Utilizaremos sentencias `UPDATE` y `DELETE` protegidas y combinadas con identificadores pasados por URL (`?id=14`).

### 2. Gestión de Subida de Archivos (Multimedia)
Este es un pilar crítico en PHP. Modificaremos el Backend de creación de noticias usando el variable global `$_FILES` y la función `move_uploaded_file()`. Aplicaremos candados de ciberseguridad para asegurar que un actor malicioso no pueda subir scripts ejecutables camuflados como imágenes. El nombre de archivo pasará a guardarse en una nueva columna de MySQL.

### 3. Fetch API (AJAX Moderno con JavaScript)
Al contrario de PHP que requiere Server-Side Rendering completo para accionar vistas (refrescar la pantalla entera), pondremos en práctica el motor asincrónico del navegador con JavaScript (`fetch`). Lo aplicaremos para cargar contenido vivo o ejecutar pequeños comandos (borrado de noticias silencioso).

### 4. Paginación (UX / SQL)
Cuando el proyecto escale a 50+ artículos, cargarlos de un jalón sobrecargará la memoria del servidor de XAMPP. Calcularemos el número de páginas dinámicamente dividiendo las métricas del SQL `COUNT()`, y pasaremos la posición exacta desde el Offset en URL (`index.php?page=2`).
