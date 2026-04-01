<?php
    // Incluir configuración
    include '../config.php';

    // Configuración de base de datos
    $DB_HOST = "localhost";
    $DB_USER = "root";
    $DB_PASSWRD = DB_PASS;
    $DB_NAME = "sis_tv";

    // Conexión a la base de datos
    $conexion = new mysqli($DB_HOST, $DB_USER, $DB_PASSWRD, $DB_NAME);
    if ($conexion->connect_error) {
        header('Content-Type: application/json');
        echo json_encode(["status" => "error", "message" => "Error de conexión: " . $conexion->connect_error]);
        exit;
    }

    // Configurar charset
    $conexion->set_charset("utf8");

    // Obtener la acción
    $action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : '');

    // Establecer cabecera JSON para todas las respuestas
    header('Content-Type: application/json');

    // Configurar límites para subida de archivos (sin límites prácticos)
    ini_set('upload_max_filesize', '0');
    ini_set('post_max_size', '0');
    ini_set('max_execution_time', '0');
    ini_set('max_input_time', '0');
    ini_set('memory_limit', '-1');

    // Verificar si la solicitud POST fue truncada por post_max_size
    if (empty($_POST) && !empty($_GET['action']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
        $content_length = isset($_SERVER['CONTENT_LENGTH']) ? (int)$_SERVER['CONTENT_LENGTH'] : 0;
        $post_max_size = ini_get('post_max_size');
        
        // Convertir post_max_size a bytes
        $post_max_bytes = (int)$post_max_size;
        $unit = strtoupper(substr($post_max_size, -1));
        if ($unit == 'G') {
            $post_max_bytes *= 1024 * 1024 * 1024;
        } elseif ($unit == 'M') {
            $post_max_bytes *= 1024 * 1024;
        } elseif ($unit == 'K') {
            $post_max_bytes *= 1024;
        }
        
        if ($content_length > $post_max_bytes) {
            echo json_encode([
                "status" => "error", 
                "message" => "El archivo es demasiado grande. Tamaño máximo permitido: " . $post_max_size
            ]);
            exit;
        }
    }

    // Función para registrar logs
    function registrarLog($conexion, $accion, $descripcion, $contenido_id = null, $television_id = null, $usuario_id = null) {
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        
        $query = "INSERT INTO logs_contenido (contenido_id, television_id, usuario_id, accion, descripcion, ip_address, user_agent) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conexion->prepare($query);
        if ($stmt) {
            $stmt->bind_param("iiissss", $contenido_id, $television_id, $usuario_id, $accion, $descripcion, $ip_address, $user_agent);
            $stmt->execute();
            $stmt->close();
        }
    }

    // Función para enviar respuesta JSON
    function sendJsonResponse($data) {
        echo json_encode($data);
        exit();
    }

    // Manejar las diferentes acciones
    try {
        switch ($action) {
            case "listar":
                // Listar contenido de una televisión
                $television_id = isset($_POST['television_id']) ? intval($_POST['television_id']) : 0;
                
                if ($television_id == 0) {
                    sendJsonResponse(["status" => "error", "message" => "ID de televisión no válido"]);
                }
                
                $query = "SELECT ct.*, u.nombre as usuario_nombre 
                        FROM contenido_television ct 
                        LEFT JOIN usuarios u ON ct.usuario_id = u.id 
                        WHERE ct.television_id = ? AND ct.estado = 'activo' 
                        ORDER BY ct.orden ASC, ct.created_at ASC";
                
                $stmt = $conexion->prepare($query);
                if (!$stmt) {
                    sendJsonResponse(["status" => "error", "message" => "Error en la consulta: " . $conexion->error]);
                }
                
                $stmt->bind_param("i", $television_id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                $contenido = [];
                while ($row = $result->fetch_assoc()) {
                    $contenido[] = $row;
                }
                
                sendJsonResponse($contenido);
                break;
                
            case "obtener_television":
                // Obtener información de una televisión
                if (!isset($_POST["id"])) {
                    sendJsonResponse(["status" => "error", "message" => "ID no especificado"]);
                }
                
                $id = intval($_POST["id"]);
                $query = "SELECT * FROM televisiones WHERE id = ?";
                
                $stmt = $conexion->prepare($query);
                if (!$stmt) {
                    sendJsonResponse(["status" => "error", "message" => "Error en la consulta: " . $conexion->error]);
                }
                
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result && $result->num_rows > 0) {
                    $television = $result->fetch_assoc();
                    sendJsonResponse(["status" => "success", "data" => $television]);
                } else {
                    sendJsonResponse(["status" => "error", "message" => "Televisión no encontrada"]);
                }
                break;
                
            case "crear":
                // Crear nuevo contenido - manejo especial para archivos grandes
                $television_id = isset($_POST["television_id"]) ? intval($_POST["television_id"]) : 0;
                $tipo = isset($_POST["tipo"]) ? $conexion->real_escape_string($_POST["tipo"]) : '';
                $usuario_id = isset($_POST["usuario_id"]) ? intval($_POST["usuario_id"]) : 0;
                
                if ($television_id == 0 || empty($tipo) || $usuario_id == 0) {
                    sendJsonResponse(["status" => "error", "message" => "Faltan campos obligatorios"]);
                }
                
                // Verificar si hay archivos
                if (empty($_FILES) || !isset($_FILES['archivo'])) {
                    sendJsonResponse(["status" => "error", "message" => "No se recibió ningún archivo"]);
                }
                
                // Verificar errores de subida
                if ($_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
                    $errorMsg = "Error en la subida del archivo: ";
                    switch ($_FILES['archivo']['error']) {
                        case UPLOAD_ERR_INI_SIZE:
                        case UPLOAD_ERR_FORM_SIZE:
                            $max_size = ini_get('upload_max_filesize');
                            $errorMsg .= "El archivo es demasiado grande. Tamaño máximo: " . $max_size;
                            break;
                        case UPLOAD_ERR_PARTIAL:
                            $errorMsg .= "El archivo se subió parcialmente";
                            break;
                        case UPLOAD_ERR_NO_FILE:
                            $errorMsg .= "No se seleccionó ningún archivo";
                            break;
                        case UPLOAD_ERR_NO_TMP_DIR:
                            $errorMsg .= "Falta directorio temporal";
                            break;
                        case UPLOAD_ERR_CANT_WRITE:
                            $errorMsg .= "Error al escribir en el disco";
                            break;
                        case UPLOAD_ERR_EXTENSION:
                            $errorMsg .= "Extensión no permitida";
                            break;
                        default:
                            $errorMsg .= "Error desconocido (Código: " . $_FILES['archivo']['error'] . ")";
                            break;
                    }
                    sendJsonResponse(["status" => "error", "message" => $errorMsg]);
                }
                
                // Obtener el siguiente orden
                $ordenQuery = "SELECT COALESCE(MAX(orden), 0) + 1 as siguiente_orden 
                            FROM contenido_television 
                            WHERE television_id = ?";
                $stmt = $conexion->prepare($ordenQuery);
                if (!$stmt) {
                    sendJsonResponse(["icon" => "icon-alert", "status" => "error", "message" => "Error en la consulta: " . $conexion->error]);
                }
                
                $stmt->bind_param("i", $television_id);
                $stmt->execute();
                $ordenResult = $stmt->get_result();
                $siguienteOrden = $ordenResult->fetch_assoc()['siguiente_orden'];
                $stmt->close();
                
                // Procesar archivo
                $archivoSubido = procesarArchivo($television_id, $tipo, $conexion);
                
                if (!$archivoSubido) {
                    sendJsonResponse(["status" => "error", "message" => "Error al procesar el archivo"]);
                }
                
                // Insertar en base de datos
                $query = "INSERT INTO contenido_television (television_id, tipo, nombre_archivo, ruta_archivo, tamaño, orden, usuario_id) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                
                $stmt = $conexion->prepare($query);
                if (!$stmt) {
                    // Eliminar archivo físico si falla la preparación
                    if (file_exists($archivoSubido['ruta_archivo'])) {
                        unlink($archivoSubido['ruta_archivo']);
                    }
                    sendJsonResponse(["status" => "error", "message" => "Error en la consulta: " . $conexion->error]);
                }
                
                $stmt->bind_param("issssii", $television_id, $tipo, $archivoSubido['nombre_archivo'], 
                                $archivoSubido['ruta_archivo'], $archivoSubido['tamaño'], $siguienteOrden, $usuario_id);
                
                if ($stmt->execute()) {
                    $contenido_id = $conexion->insert_id;
                    
                    // Registrar log
                    registrarLog($conexion, 'CREAR', 
                                "Contenido creado: {$archivoSubido['nombre_archivo']} (Tipo: {$tipo}, Tamaño: " . 
                                round($archivoSubido['tamaño'] / (1024 * 1024), 2) . " MB)", 
                                $contenido_id, $television_id, $usuario_id);
                    
                    sendJsonResponse([
                        "status" => "success", 
                        "message" => "Contenido agregado correctamente",
                        "contenido_id" => $contenido_id
                    ]);
                } else {
                    // Eliminar archivo físico si falla la inserción
                    if (file_exists($archivoSubido['ruta_archivo'])) {
                        unlink($archivoSubido['ruta_archivo']);
                    }
                    sendJsonResponse(["status" => "error", "message" => "Error al guardar en base de datos: " . $conexion->error]);
                }
                break;
                
            case "actualizar_orden":
                // CORREGIDO: Actualizar orden del contenido
                if (!isset($_POST["ordenes"], $_POST["television_id"], $_POST["usuario_id"])) {
                    sendJsonResponse(["status" => "error", "message" => "Datos de orden no válidos"]);
                }
                
                $ordenes = $_POST["ordenes"];
                // Si ordenes es un string JSON, decodificarlo
                if (is_string($ordenes)) {
                    $ordenes = json_decode($ordenes, true);
                }
                
                $television_id = intval($_POST["television_id"]);
                $usuario_id = intval($_POST["usuario_id"]);
                
                if (!is_array($ordenes)) {
                    sendJsonResponse(["status" => "error", "message" => "Formato de ordenes inválido: " . gettype($ordenes)]);
                }
                
                $conexion->autocommit(FALSE);
                $success = true;
                $errorMsg = "";
                
                foreach ($ordenes as $orden) {
                    $id = intval($orden['id']);
                    $nuevoOrden = intval($orden['orden']);
                    
                    $query = "UPDATE contenido_television SET orden = ? WHERE id = ? AND television_id = ?";
                    $stmt = $conexion->prepare($query);
                    if (!$stmt) {
                        $success = false;
                        $errorMsg = "Error en la consulta: " . $conexion->error;
                        break;
                    }
                    
                    $stmt->bind_param("iii", $nuevoOrden, $id, $television_id);
                    if (!$stmt->execute()) {
                        $success = false;
                        $errorMsg = "Error al ejecutar consulta: " . $stmt->error;
                        $stmt->close();
                        break;
                    }
                    $stmt->close();
                }
                
                if ($success) {
                    $conexion->commit();
                    
                    // Registrar log
                    registrarLog($conexion, 'REORDENAR', 
                                "Contenido reordenado para televisión ID: {$television_id}", 
                                null, $television_id, $usuario_id);
                    
                    sendJsonResponse(["status" => "success", "message" => "Orden actualizado correctamente"]);
                } else {
                    $conexion->rollback();
                    sendJsonResponse(["status" => "error", "message" => "Error al actualizar el orden: " . $errorMsg]);
                }
                
                $conexion->autocommit(TRUE);
                break;
                
            case "eliminar":
                // Eliminar contenido
                if (!isset($_POST["id"], $_POST["television_id"], $_POST["usuario_id"])) {
                    sendJsonResponse(["status" => "error", "message" => "ID no especificado"]);
                }
                
                $id = intval($_POST["id"]);
                $television_id = intval($_POST["television_id"]);
                $usuario_id = intval($_POST["usuario_id"]);
                
                // Obtener información del contenido antes de eliminar
                $query = "SELECT * FROM contenido_television WHERE id = ?";
                $stmt = $conexion->prepare($query);
                if (!$stmt) {
                    sendJsonResponse(["status" => "error", "message" => "Error en la consulta: " . $conexion->error]);
                }
                
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result && $result->num_rows > 0) {
                    $contenido = $result->fetch_assoc();
                    
                    // Eliminar archivo físico
                    $miRutaArchivo = '../' . $contenido['ruta_archivo'];

                    if (file_exists($miRutaArchivo)) {
                        if (!unlink($miRutaArchivo)) {
                            sendJsonResponse(["status" => "error", "message" => "Error al eliminar el archivo físico"]);
                        }
                    }

                    
                    // Eliminar de base de datos (cambiar estado a inactivo)
                    $updateQuery = "UPDATE contenido_television SET estado = 'inactivo' WHERE id = ?";
                    $updateStmt = $conexion->prepare($updateQuery);
                    if (!$updateStmt) {
                        sendJsonResponse(["status" => "error", "message" => "Error en la consulta: " . $conexion->error]);
                    }
                    
                    $updateStmt->bind_param("i", $id);
                    if ($updateStmt->execute()) {
                        // Registrar log
                        registrarLog($conexion, 'ELIMINAR', 
                                    "Contenido eliminado: {$contenido['nombre_archivo']} (Tipo: {$contenido['tipo']})", 
                                    $id, $television_id, $usuario_id);
                        
                        sendJsonResponse(["status" => "success", "message" => "Contenido eliminado correctamente"]);
                    } else {
                        sendJsonResponse(["status" => "error", "message" => "Error al eliminar contenido de la base de datos"]);
                    }
                    $updateStmt->close();
                } else {
                    sendJsonResponse(["status" => "error", "message" => "Contenido no encontrado"]);
                }
                $stmt->close();
                break;
            
            case "contar_contenido":
                // Contar contenido activo de una televisión
                $television_id = isset($_POST['television_id']) ? intval($_POST['television_id']) : 0;
                
                if ($television_id == 0) {
                    sendJsonResponse(["status" => "error", "message" => "ID de televisión no válido"]);
                }
                
                $query = "SELECT COUNT(*) as total FROM contenido_television 
                        WHERE television_id = ? AND estado = 'activo'";
                
                $stmt = $conexion->prepare($query);
                if (!$stmt) {
                    sendJsonResponse(["status" => "error", "message" => "Error en la consulta: " . $conexion->error]);
                }
                
                $stmt->bind_param("i", $television_id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result) {
                    $row = $result->fetch_assoc();
                    sendJsonResponse(["status" => "success", "total" => $row['total']]);
                } else {
                    sendJsonResponse(["status" => "error", "message" => "Error al contar contenido"]);
                }
                break;

            default:
                sendJsonResponse(["status" => "error", "message" => "Acción no válida"]);
                break;
        }
    } catch (Exception $e) {
        sendJsonResponse(["icon" => "icon-alert", "status" => "error", "message" => "Error interno: " . $e->getMessage()]);
    }

    // Función para procesar archivos
    function procesarArchivo($television_id, $tipo, $conexion) {
        if ($_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Error en la subida del archivo: " . $_FILES['archivo']['error']);
        }
        
        $directorio = "../uploads/contenido/television_{$television_id}/";
        $otroDirectorio = "uploads/contenido/television_{$television_id}/";
        
        // Crear directorio si no existe
        if (!file_exists($directorio)) {
            if (!mkdir($directorio, 0777, true)) {
                throw new Exception("No se pudo crear el directorio: " . $directorio);
            }
        }
        
        // Verificar que el directorio sea escribible
        if (!is_writable($directorio)) {
            throw new Exception("El directorio no tiene permisos de escritura: " . $directorio);
        }
        
        // Obtener información del archivo
        $nombreOriginal = basename($_FILES['archivo']['name']);
        $extension = pathinfo($nombreOriginal, PATHINFO_EXTENSION);
        $tamaño = $_FILES['archivo']['size'];
        
        // Generar nombre único usando ID de televisión y timestamp
        $timestamp = time();
        $nombreUnico = "tv_{$television_id}_{$timestamp}";
        
        // Si no hay extensión, intentar determinar por tipo MIME
        if (empty($extension)) {
            $mime = $_FILES['archivo']['type'];
            $extension = obtenerExtensionPorMime($mime, $tipo);
        }
        
        // Agregar extensión al nombre único
        if (!empty($extension)) {
            $nombreUnico .= "." . strtolower($extension);
        }
        
        $rutaArchivo = $directorio . $nombreUnico;
        $otraRutaArchivo = $otroDirectorio . $nombreUnico;
        
        // Validar tipo de archivo
        $tipoArchivo = $_FILES['archivo']['type'];
        if ($tipo === 'imagen' && !str_starts_with($tipoArchivo, 'image/')) {
            throw new Exception("El archivo seleccionado no es una imagen válida. Tipo recibido: " . $tipoArchivo);
        }
        if ($tipo === 'video' && !str_starts_with($tipoArchivo, 'video/')) {
            throw new Exception("El archivo seleccionado no es un video válido. Tipo recibido: " . $tipoArchivo);
        }
        
        // Mover archivo
        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $rutaArchivo)) {
            // Verificar que el archivo se movió correctamente
            if (!file_exists($rutaArchivo)) {
                throw new Exception("El archivo no se movió correctamente");
            }
            
            return [
                'nombre_archivo' => $nombreOriginal, // Guardamos el nombre original para mostrar
                'ruta_archivo' => $otraRutaArchivo, // Pero usamos ruta con nombre único
                'tamaño' => $tamaño
            ];
        } else {
            throw new Exception("Error al mover el archivo subido. Verifique los permisos del directorio.");
        }
    }

    // Función auxiliar para obtener extensión por tipo MIME
    function obtenerExtensionPorMime($mime, $tipo) {
        $extensiones = [
            'image/jpeg' => 'jpg',
            'image/jpg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            'image/bmp' => 'bmp',
            'video/mp4' => 'mp4',
            'video/avi' => 'avi',
            'video/mov' => 'mov',
            'video/wmv' => 'wmv',
            'video/flv' => 'flv',
            'video/webm' => 'webm',
            'video/mkv' => 'mkv'
        ];
        
        return isset($extensiones[$mime]) ? $extensiones[$mime] : '';
    }

    $conexion->close();
?>