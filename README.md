# Master Desarrollo Web Freelance - LMS Full-Stack Edition 🚀

> Un proyecto monolítico transformado arquitectónicamente desde una maqueta estática HTML/CSS pura, hacia una poderosa plataforma **E-learning (LMS)** dinámica y protegida.
> *Co-desarrollado y re-programado en sinergia por [eliasalexandermerizaldesolis](https://github.com/eliasalexandermerizaldesolis) y la Inteligencia Artificial de Google Antigravity.*

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

---

## 📖 Historia de Evolución
Originalmente concebido como un template visual (front-end) perteneciente al aclamado curso **"Máster en CSS" impartido por Víctor Robles Web**, este repositorio evidencia la metamorfosis programática que elevó una maqueta educativa HTML/CSS estática hacia un robusto sistema operativo de base de datos. Durante 3 fases intensivas de desarrollo, se descartaron frameworks mágicos de terceros (como Laravel o React) en favor de la pura lógica computacional nativa (**Vanilla PHP y JavaScript Puro**) para demostrar consolidación de los fundamentos web de su autor.

## 🛠️ Hitos de Arquitectura Implementados

### Fase 1: Desacoplamiento y Cimentación Backend
- **Estructura Modular (DRY):** Destrucción de todos los duplicados HTML estáticos y fragmentación estratégica en piezas maestras PHP (`header.php`, `sidebar.php`, `footer.php`).
- **Seguridad Perimetral (SQL):** Adopción férrea de interfaces **PDO (PHP Data Objects)** con Prepared Statements previniendo ataques maliciosos de Inyección SQL.
- **Micro-Auth System:** Sistema de autenticación de variables super-globales mediante `$_SESSION` y encriptaciones de una sola vía (Hashing Computacional `password_verify`).

### Fase 2: Gestor de Contenidos (Headless CMS)
- **Multimedia Segura:** Despliegue de cabeceras encriptadas (`multipart/form-data`) interceptando variables `$_FILES`, inyectando entropía matemática (`uniqid()`) a cada nombre de imagen almacenada para erradicar las colisiones y sobre-escrituras directas al servidor.
- **Vanilla AJAX y Saneamiento Ecológico:** Interceptores de eventos asincrónicos `fetch()` permitiendo operar Eliminaciones físicas sobre el Hardware (`unlink()`) en segundo plano sin refrescar innecesariamente la red DOM visual. 

### Fase 3: La Academia (Plataforma E-learning LMS)
- **R.B.A.C Middleware (Role-Based Access Control):** Interceptor de seguridad multinivel, verificando roles dinámicamente (`Profesor` vs `Alumno`) en la décima parte de milisegundo anterior al renderizado de cabecera, denegando y saboteando intrusos a las zonas Administrativas de Gestión en Cascada.
- **Multidimensionalidad Relacional:** Ensamble de Tablas complejas y Matrices Anidadas conectando `Cursos -> Capítulos -> Lecciones_Video` aplicando políticas **ON DELETE CASCADE** liberando a los servidores locales del peso de la memoria huérfana.
- **Cine Privado Estudiantil:** Componentes modulares visualmente responsive construidos con enfoques CSS Grid & Flexbox, entregando un render final de reproducción inmersiva adaptativo para Móviles e iterado con parseadores de URLs cruzados de Plataformas como Youtube o Vimeo.

---

## ⚙️ Instrucciones de Clonado Local

Al haber aplicado barreras de seguridad, este repositorio GitHub fue purgado de archivos sensibles. Si clonas esto, para levantar tu máquina sigue estos comandos:

1. Importa con tu motor MySQL (Ej. PHPMyAdmin en XAMPP) el mapa adjunto y rellénalo con usuarios si lo requieres.
2. Acércate a la carpeta `/config`. Retira el sufijo de `database.example.php` para llamarlo `database.php`.
3. Introduce los puertos correspondientes de tu máquina (`3306` o `3307` dependiendo si usas MariaDB) en el archivo de configuración.

*Surgido del escritorio creativo de Elias. Empujado por los motores de Google Antigravity.*
