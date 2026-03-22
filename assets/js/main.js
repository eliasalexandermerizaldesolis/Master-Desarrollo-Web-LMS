/**
 * ARCHIVO JAVASCRIPT VANILLA PRINCIPAL
 * Aquí agregaremos todo el dinamismo al Front-end.
 */

// DOMContentLoaded asegura que el código se ejecute cuando el HTML haya cargado completamente.
document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Lógica del Menú Responsive (Hamburger Menu)
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navlist = document.getElementById('navlist');

    if (mobileMenuBtn && navlist) {
        mobileMenuBtn.addEventListener('click', () => {
            // El método 'toggle' agrega la clase 'active' si no existe, o la quita si ya existe.
            // Esto interactúa con nuestras Media Queries en CSS que despliegan u ocultan el menú.
            navlist.classList.toggle('active');
        });
    }

    // =========================================================================
    // 2. FETCH API: Dinamizar el Sidebar con peticiones asincrónicas
    // =========================================================================
    // Explicación: En vez de un texto congelado para la frase diaria, conectaremos Javascript
    // como cliente autónomo hacia un servidor de la web (usaremos AdviceSlip API).
    
    const btnNuevaFrase = document.getElementById('btnNuevaFrase');
    const textoFrase = document.getElementById('textoFrase');

    if (btnNuevaFrase && textoFrase) {
        // La palabra mágica "async" nos habilita la capacidad de "pausar el código" usando "await"
        // hasta que el internet nos devuelva una respuesta remota. (Promesas JS)
        btnNuevaFrase.addEventListener('click', async (evento) => {
            // Evita que el navegador salte intentando cargar otra parte de la pantalla
            evento.preventDefault();
            
            // 💡 FEEDBACK VISUAL: Dándole entender al usuario que la PC "está pensando"
            textoFrase.style.transition = "opacity 0.2s ease";
            textoFrase.style.opacity = '0.4';
            textoFrase.innerText = "Pensando una buena frase...";

            try {
                // "fetch" ejecuta la misión HTTP (AJAX moderno). Pide datos a otro servidor sin reiniciar la web tuya.
                const respuesta = await fetch('https://api.adviceslip.com/advice');
                
                // Conviertiendo la maraña de bytes cibernéticos a una limpia variable en formato de Objeto JSON
                const objetoRecabado = await respuesta.json();
                
                // Extraemos el pedacito de oro e inyectamos al HTML (DOM Manipulation estricto)
                textoFrase.style.color = '#3d801b'; // Cambio color a Verde por diversión!
                textoFrase.innerText = `"${objetoRecabado.slip.advice}"`; 
            } catch (error) {
                // Catch atrapa cualquier explosión (como si se nos fuera el Wi-Fi repentinamente en medio del pedido).
                textoFrase.style.color = 'red';
                textoFrase.innerText = "🔌 Sin conexión a la matrix mental (Error HTTP).";
            } finally {
                // Siempre devolveremos visualización vibrante una vez los procesos estresantes de internet terminen.
                textoFrase.style.opacity = '1';
            }
        });
    }

    // =========================================================================
    // 3. FETCH API PROPIO: C.R.U.D. Silencioso (La modernización del Borrador)
    // ==========================================
    // ¿Por qué recargar la página tras borrar si podemos ser elegantes? Modificaremos todos los botones de borrar simultáneamente.
    const botonesBorrar = document.querySelectorAll('.btn-borrar-ajax');

    // Analizamos cada botón encontrado (por si hay 5 artículos o 50 en pantalla)
    botonesBorrar.forEach((boton) => {
        boton.addEventListener('click', async (eventHover) => {
            // Prevenimos que de saltitos repentinos (esto era comportamiento de las <a>, por si sigue habiendo defaults)
            eventHover.preventDefault();
            
            // Pop-up alerta clásico bloqueante. Si retorna 'false' aborta.
            if (!confirm('¿Seguro quieres desintegrar silenciosamente esto? (Es AJAX, se borrará sin parpadear la web)')) {
                return;
            }

            // Extraemos los metadatos ocultos. Dejé programado nuestro PHP para escribir "data-id='#'" secretamente. (Lo leemos via getAttribute)
            const idSecreto = boton.getAttribute('data-id');
            // 'closest' es una función de JS moderna espectacular que escanea hacia "afuera" hasta encontrar el envoltorio principal <tr> de la tabla... para poder fulminarlo visualmente al final.
            const filaCompletaTabla = boton.closest('tr');

            filaCompletaTabla.style.transition = 'all 0.3s ease';
            filaCompletaTabla.style.opacity = '0.3'; // Retroalimentación gris visual temporal

            try {
                // En vez de armar un enlace "href=?id=..." empacaremos nuestro ID invisiblemente tal y como funciona el protocolo POST tradicional.
                const datosEmpacados = new FormData();
                datosEmpacados.append('id', idSecreto);

                // ¡AQUÍ CONTACTAMOS MAGNÍFICAMENTE A NUESTRA PROPIA API! PHP puro a 1 milisegundo de aquí, que hemos fabricado en paralelo.
                const respuestaServidorPropio = await fetch('eliminar_noticia_ajax.php', {
                    method: 'POST', // Seguro ante espiadores de navegador
                    body: datosEmpacados
                });

                // Leemos con orgullo la salida de PHP (el echo json_encode() que programamos)
                const variablesDelBackend = await respuestaServidorPropio.json();

                // Nuestro script original decía {"exito": true} o {"exito": false} al final del camino.
                if (variablesDelBackend.exito) {
                    // Animación visual de compresión:
                    filaCompletaTabla.style.transformOrigin = 'center';
                    filaCompletaTabla.style.transform = 'scale(0)'; // Achicamos a 0

                    setTimeout(() => {
                        // Esperamos medío segundo la compresión visual (animación), y entonces matamos al DOM en RAM.
                        filaCompletaTabla.remove(); 
                    }, 300); 
                    
                    console.log('✅ Sistema: ', variablesDelBackend.mensaje);
                } else {
                    // El PHP se negó y respondió false. Probablemente hackers o permisos inválidos.
                    alert('Acción repelida por Servidor Backend: \n' + variablesDelBackend.mensaje);
                    filaCompletaTabla.style.opacity = '1'; 
                }

            } catch (errorTerrible) {
                alert('No se pudo establecer flujo telefónico local en puertos internos con PHP.');
                filaCompletaTabla.style.opacity = '1';
            }
        });
    });

});
