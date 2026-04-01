<?php
    // Usar un nombre de sesión basado en el ID de TV y un parámetro único
    $tv_id_original = null;
    $session_suffix = '';
    
    // Verificar si viene un parámetro de sesión única
    if (isset($_GET['sesion_id'])) {
        $session_suffix = '_' . preg_replace('/[^a-zA-Z0-9]/', '', $_GET['sesion_id']);
    }
    
    // Nombre de sesión único por pestaña
    $session_name = 'sistemaTvPresentaciones' . $session_suffix;
    session_name($session_name);
    session_start();
    
    include 'config.php';

    // Si no hay sesión pero viene un parámetro de recarga, intentar restaurar
    if (!isset($_SESSION['tv_id']) && isset($_GET['tv_id']) && isset($_GET['sesion_id'])) {
        $_SESSION['tv_id'] = intval($_GET['tv_id']);
        $_SESSION['tv_nombre'] = urldecode($_GET['tv_nombre']);
    }

    // Verificar si está logueado
    if (!isset($_SESSION['tv_id'])) {
        header('Location: login.php');
        exit();
    }

    // Guardar el ID de TV para usarlo después
    $tv_id_actual = $_SESSION['tv_id'];
    $tv_nombre_actual = $_SESSION['tv_nombre'];

    // Configuración de la base de datos
    $host = '127.0.0.1';
    $dbname = 'sis_tv';
    $username = 'root';
    $password = DB_PASS;

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }

    // Obtener contenido activo ordenado
    function obtenerContenido($pdo, $tv_id) {
        $stmt = $pdo->prepare("
            SELECT * FROM contenido_television 
            WHERE television_id = ? AND estado = 'activo' 
            ORDER BY orden ASC
        ");
        $stmt->execute([$tv_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    $contenido = obtenerContenido($pdo, $tv_id_actual);

    // Si se solicita recarga vía AJAX, devolver solo JSON
    if (isset($_GET['ajax']) && $_GET['ajax'] == 'contenido') {
        header('Content-Type: application/json');
        echo json_encode([
            'contenido' => $contenido,
            'tv_id' => $tv_id_actual,
            'tv_nombre' => $tv_nombre_actual
        ]);
        exit();
    }
    
    // Generar un ID único para esta pestaña si no existe
    if (!isset($_GET['sesion_id'])) {
        $sesion_unica = md5(uniqid(mt_rand(), true) . $tv_id_actual . time());
        $params = $_GET;
        $params['sesion_id'] = $sesion_unica;
        $params['tv_id'] = $tv_id_actual;
        $params['tv_nombre'] = urlencode($tv_nombre_actual);
        $nueva_url = 'presentaciones.php?' . http_build_query($params);
        header('Location: ' . $nueva_url);
        exit();
    }
    
    $sesion_actual = htmlspecialchars($_GET['sesion_id']);
?>

<!DOCTYPE html>
    <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Presentación - <?php echo htmlspecialchars($tv_nombre_actual); ?></title>
            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                
                body {
                    background: #000;
                    overflow: hidden;
                    height: 100vh;
                    width: 100vw;
                }
                
                #contenedor-presentacion {
                    width: 100%;
                    height: 100%;
                    position: relative;
                }
                
                .medio {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                    display: none;
                }
                
                .medio.activo {
                    display: block;
                }
                
                .imagen {
                    background-color: #000;
                    background-position: center;
                    background-repeat: no-repeat;
                    background-size: contain;
                }
                
                .video {
                    background: #000;
                }
                
                video {
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                    outline: none;
                }
                
                video::-webkit-media-controls {
                    display: none !important;
                }
                
                video::-webkit-media-controls-enclosure {
                    display: none !important;
                }
            </style>
        </head>
        <body>
            <div id="contenedor-presentacion">
                <?php if (empty($contenido)): ?>
                    <div style="color: white; font-size: 24px; text-align: center; padding-top: 50px;">
                        No hay contenido disponible para esta TV
                    </div>
                <?php else: ?>
                    <?php foreach ($contenido as $index => $item): ?>
                        <?php if ($item['tipo'] == 'imagen'): ?>
                            <div class="medio imagen" id="medio-<?php echo $index; ?>" 
                                data-id="<?php echo $item['id']; ?>"
                                data-tipo="imagen"
                                data-duracion="10000"
                                style="background-image: url('<?php echo htmlspecialchars($item['ruta_archivo']); ?>')">
                            </div>
                        <?php else: ?>
                            <div class="medio video" id="medio-<?php echo $index; ?>" 
                                data-id="<?php echo $item['id']; ?>"
                                data-tipo="video"
                                data-duracion="0">
                                <video id="video-<?php echo $index; ?>" 
                                    src="<?php echo htmlspecialchars($item['ruta_archivo']); ?>" 
                                    playsinline preload="auto">
                                </video>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <script>
                class PresentacionTV {
                    constructor() {
                        this.contenido = <?php echo json_encode($contenido); ?>;
                        this.tvId = <?php echo json_encode($tv_id_actual); ?>;
                        this.tvNombre = <?php echo json_encode($tv_nombre_actual); ?>;
                        this.sesionId = <?php echo json_encode($sesion_actual); ?>;
                        this.indiceActual = 0;
                        this.medios = document.querySelectorAll('.medio');
                        this.timeoutImagen = null;
                        this.urlBase = window.location.pathname + '?sesion_id=' + this.sesionId + '&tv_id=' + this.tvId + '&tv_nombre=' + encodeURIComponent(this.tvNombre);
                        this.iniciarPresentacion();
                    }
                    
                    iniciarPresentacion() {
                        if (this.medios.length === 0) {
                            console.log('No hay contenido disponible');
                            setTimeout(() => this.verificarNuevoContenido(), 5000);
                            return;
                        }
                        
                        this.mostrarMedio(0);
                    }
                    
                    mostrarMedio(indice) {
                        // Limpiar timeout anterior
                        if (this.timeoutImagen) {
                            clearTimeout(this.timeoutImagen);
                        }
                        
                        // Ocultar todos los medios y pausar videos
                        this.medios.forEach(medio => {
                            medio.classList.remove('activo');
                            const video = medio.querySelector('video');
                            if (video) {
                                video.pause();
                                video.currentTime = 0;
                                video.onended = null;
                                video.onerror = null;
                            }
                        });
                        
                        if (indice >= this.medios.length) {
                            // Fin del ciclo, verificar nuevo contenido
                            this.verificarNuevoContenido();
                            return;
                        }
                        
                        const medio = this.medios[indice];
                        const item = this.contenido[indice];
                        
                        medio.classList.add('activo');
                        this.indiceActual = indice;
                        
                        if (item.tipo === 'imagen') {
                            // Imagen: mostrar por 10 segundos
                            this.timeoutImagen = setTimeout(() => {
                                this.siguienteMedio();
                            }, 10000);
                            
                        } else if (item.tipo === 'video') {
                            // Video: reproducir y esperar a que termine
                            const video = medio.querySelector('video');
                            if (video) {
                                // Configurar eventos del video
                                video.onended = () => {
                                    console.log('Video terminado, pasando al siguiente');
                                    this.siguienteMedio();
                                };
                                
                                video.onerror = (e) => {
                                    console.log('Error en video:', e);
                                    // Si hay error, pasar al siguiente después de 2 segundos
                                    setTimeout(() => this.siguienteMedio(), 2000);
                                };
                                
                                // Intentar reproducir el video
                                const playVideo = async () => {
                                    try {
                                        // Activar sonido
                                        video.muted = false;
                                        video.volume = 1.0;
                                        
                                        // Esperar a que el video esté listo
                                        if (video.readyState < 3) {
                                            video.load();
                                        }
                                        
                                        await video.play();
                                        console.log('Video reproduciéndose correctamente');
                                        
                                    } catch (error) {
                                        console.log('Error al reproducir video:', error);
                                        
                                        // Si falla por políticas de autoplay, intentar con mute primero
                                        try {
                                            video.muted = true;
                                            await video.play();
                                            console.log('Video reproduciéndose con mute inicial');
                                            
                                            // Una vez iniciado, intentar activar sonido
                                            setTimeout(() => {
                                                video.muted = false;
                                            }, 1000);
                                            
                                        } catch (error2) {
                                            console.log('Error incluso con mute:', error2);
                                            // Si sigue fallando, pasar al siguiente después de 3 segundos
                                            setTimeout(() => this.siguienteMedio(), 3000);
                                        }
                                    }
                                };
                                
                                playVideo();
                                
                            } else {
                                // Si no hay elemento video, pasar al siguiente
                                setTimeout(() => this.siguienteMedio(), 1000);
                            }
                        }
                    }
                    
                    siguienteMedio() {
                        this.mostrarMedio(this.indiceActual + 1);
                    }
                    
                    async verificarNuevoContenido() {
                        try {
                            console.log('Verificando nuevo contenido...');
                            const url = this.urlBase + '&ajax=contenido&t=' + Date.now();
                            const response = await fetch(url);
                            const data = await response.json();
                            
                            // Verificar que los datos correspondan a esta TV
                            if (data.tv_id !== this.tvId) {
                                console.log('Datos no corresponden a esta TV, ignorando...');
                                this.reiniciarCiclo();
                                return;
                            }
                            
                            const nuevoContenido = data.contenido;
                            
                            // Comparar con el contenido actual
                            if (this.hayCambios(this.contenido, nuevoContenido)) {
                                console.log('Se detectaron cambios, recargando presentación...');
                                this.recargarPresentacion(nuevoContenido);
                            } else {
                                console.log('No hay cambios, reiniciando ciclo...');
                                this.reiniciarCiclo();
                            }
                            
                        } catch (error) {
                            console.log('Error al verificar contenido:', error);
                            this.reiniciarCiclo();
                        }
                    }
                    
                    reiniciarCiclo() {
                        this.indiceActual = 0;
                        this.mostrarMedio(0);
                    }
                    
                    hayCambios(contenidoViejo, contenidoNuevo) {
                        // Si la cantidad es diferente, hay cambios
                        if (contenidoViejo.length !== contenidoNuevo.length) {
                            return true;
                        }
                        
                        // Verificar si hay cambios en IDs u orden
                        for (let i = 0; i < contenidoViejo.length; i++) {
                            if (contenidoViejo[i].id !== contenidoNuevo[i].id) {
                                return true;
                            }
                            if (contenidoViejo[i].orden !== contenidoNuevo[i].orden) {
                                return true;
                            }
                        }
                        
                        return false;
                    }
                    
                    recargarPresentacion(nuevoContenido) {
                        // Limpiar timeout
                        if (this.timeoutImagen) {
                            clearTimeout(this.timeoutImagen);
                        }
                        
                        // Actualizar contenido
                        this.contenido = nuevoContenido;
                        this.indiceActual = 0;
                        
                        // Limpiar contenedor
                        const contenedor = document.getElementById('contenedor-presentacion');
                        contenedor.innerHTML = '';
                        
                        if (this.contenido.length === 0) {
                            contenedor.innerHTML = '<div style="color: white; font-size: 24px; text-align: center; padding-top: 50px;">No hay contenido disponible para esta TV</div>';
                            setTimeout(() => this.verificarNuevoContenido(), 5000);
                            return;
                        }
                        
                        // Crear nuevos elementos
                        this.contenido.forEach((item, index) => {
                            let medio;
                            if (item.tipo === 'imagen') {
                                medio = document.createElement('div');
                                medio.className = 'medio imagen';
                                medio.id = 'medio-' + index;
                                medio.setAttribute('data-id', item.id);
                                medio.setAttribute('data-tipo', 'imagen');
                                medio.setAttribute('data-duracion', '10000');
                                medio.style.backgroundImage = url('${item.ruta_archivo}');
                            } else {
                                medio = document.createElement('div');
                                medio.className = 'medio video';
                                medio.id = 'medio-' + index;
                                medio.setAttribute('data-id', item.id);
                                medio.setAttribute('data-tipo', 'video');
                                medio.setAttribute('data-duracion', '0');
                                
                                const video = document.createElement('video');
                                video.id = 'video-' + index;
                                video.src = item.ruta_archivo;
                                video.playsInline = true;
                                video.preload = 'auto';
                                
                                medio.appendChild(video);
                            }
                            
                            contenedor.appendChild(medio);
                        });
                        
                        // Actualizar referencia a medios
                        this.medios = document.querySelectorAll('.medio');
                        
                        // Iniciar presentación con nuevo contenido
                        this.mostrarMedio(0);
                    }
                }
                
                // Iniciar cuando el DOM esté listo
                document.addEventListener('DOMContentLoaded', () => {
                    new PresentacionTV();
                });
                
                // Intentar pantalla completa
                function entrarPantallaCompleta() {
                    if (!document.fullscreenElement) {
                        document.documentElement.requestFullscreen().catch(err => {
                            console.log('Pantalla completa no disponible:', err);
                        });
                    }
                }
                
                // Intentar pantalla completa al hacer click
                document.addEventListener('click', entrarPantallaCompleta);
                
                // Intentar pantalla completa al cargar
                window.addEventListener('load', () => {
                    setTimeout(entrarPantallaCompleta, 500);
                });
            </script>
        </body>
    </html>