<?php
declare(strict_types=1);

include '../config.php';

// Definir constantes para la conexión
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWRD', DB_PASS);
define('DB_NAME', 'sis_tv');

// Función para crear conexión a la base de datos
function crearConexion(): mysqli {
    $conexion = new mysqli(DB_HOST, DB_USER, DB_PASSWRD, DB_NAME);
    
    if ($conexion->connect_error) {
        throw new RuntimeException('Error de conexión a la base de datos: ' . $conexion->connect_error);
    }
    
    $conexion->set_charset('utf8mb4');
    $conexion->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
    
    return $conexion;
}

// Función para sanitizar entradas
function sanitizarEntrada(mysqli $conexion, mixed $valor): string {
    return $conexion->real_escape_string((string)$valor);
}

// Función para obtener valor de request (GET o POST)
function obtenerRequestValue(string $key, mixed $default = null): mixed {
    if (isset($_POST[$key])) {
        return $_POST[$key];
    }
    if (isset($_GET[$key])) {
        return $_GET[$key];
    }
    return $default;
}

// Función para obtener entero de request
function obtenerRequestInt(string $key, int $default = 0): int {
    $valor = obtenerRequestValue($key, $default);
    return is_numeric($valor) ? (int)$valor : $default;
}

// Función para obtener string de request
function obtenerRequestString(string $key, string $default = ''): string {
    $valor = obtenerRequestValue($key, $default);
    return trim((string)$valor);
}

// Función para registrar logs
function registrarLog(mysqli $conexion, ?int $television_id, string $accion, string $descripcion, int $usuario_id): void {
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    $query = "INSERT INTO logs_televisiones (television_id, usuario_id, accion, descripcion, ip_address, user_agent) 
              VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conexion->prepare($query);
    if ($stmt) {
        $stmt->bind_param("iissss", $television_id, $usuario_id, $accion, $descripcion, $ip_address, $user_agent);
        $stmt->execute();
        $stmt->close();
    }
}

// Función para verificar permisos
function verificarPermiso(mysqli $conexion, int $television_id, int $usuario_id, bool $es_admin): bool {
    if ($es_admin) {
        return true;
    }
    
    $query = "SELECT id FROM televisiones t 
              INNER JOIN tv_usuarios tu ON t.id = tu.television_id 
              WHERE t.id = ? AND tu.usuario_id = ?";
    
    $stmt = $conexion->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param("ii", $television_id, $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tienePermiso = $result->num_rows > 0;
    $stmt->close();
    
    return $tienePermiso;
}

// Función para enviar respuesta JSON
function enviarRespuesta(array $data, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Iniciar manejo de errores
try {
    $conexion = crearConexion();
    
    $action = obtenerRequestString('action', '');
    $usuario_id = obtenerRequestInt('usuario_id', 0);
    $usuario_perfil = obtenerRequestString('usuario_perfil', '');
    $es_admin = ($usuario_perfil === 'Administrador');
    
    // Validar que el usuario esté identificado para acciones que lo requieren
    $accionesRequierenUsuario = ['crear', 'editar', 'eliminar', 'agregar_usuario_acceso', 'quitar_usuario_acceso'];
    if (in_array($action, $accionesRequierenUsuario) && $usuario_id === 0) {
        enviarRespuesta(['status' => 'error', 'message' => 'Usuario no identificado']);
    }
    
    switch ($action) {
        case 'listar':
            $filtroEstado = obtenerRequestString('estado', '');
            
            if ($es_admin) {
                $query = "SELECT * FROM televisiones WHERE 1=1";
                if ($filtroEstado === 'activo') {
                    $query .= " AND estado = 'activo'";
                } elseif ($filtroEstado === 'inactivo') {
                    $query .= " AND estado = 'inactivo'";
                }
                $query .= " ORDER BY nombre_pc ASC";
                
                $result = $conexion->query($query);
                $televisiones = $result->fetch_all(MYSQLI_ASSOC);
                enviarRespuesta($televisiones);
            } else {
                $stmt = $conexion->prepare("SELECT DISTINCT t.* FROM televisiones t
                                           LEFT JOIN tv_usuarios tu ON t.id = tu.television_id
                                           WHERE tu.usuario_id = ?
                                           ORDER BY t.nombre_pc ASC");
                $stmt->bind_param("i", $usuario_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $televisiones = $result->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
                enviarRespuesta($televisiones);
            }
            break;
            
        case 'crear':
            $nombre_pc = obtenerRequestString('nombre_pc', '');
            $contrasena = obtenerRequestString('contrasena', '');
            $descripcion = obtenerRequestString('descripcion', '');
            $estado = obtenerRequestValue('estado', false) ? 'activo' : 'inactivo';
            
            if (empty($nombre_pc) || empty($contrasena)) {
                enviarRespuesta(['status' => 'error', 'message' => 'Faltan campos obligatorios']);
            }
            
            // Verificar si ya existe
            $stmt = $conexion->prepare("SELECT id FROM televisiones WHERE nombre_pc = ?");
            $stmt->bind_param("s", $nombre_pc);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $stmt->close();
                enviarRespuesta(['status' => 'error', 'message' => 'Ya existe una televisión con ese nombre de PC']);
            }
            $stmt->close();
            
            // Insertar nueva televisión
            $stmt = $conexion->prepare("INSERT INTO televisiones (nombre_pc, contrasena, descripcion, estado) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nombre_pc, $contrasena, $descripcion, $estado);
            
            if ($stmt->execute()) {
                $tv_id = $conexion->insert_id;
                $stmt->close();
                
                // Asignar al usuario que la creó
                $stmt = $conexion->prepare("INSERT INTO tv_usuarios (television_id, usuario_id, asignado_por) VALUES (?, ?, ?)");
                $stmt->bind_param("iii", $tv_id, $usuario_id, $usuario_id);
                $stmt->execute();
                $stmt->close();
                
                registrarLog($conexion, $tv_id, 'CREAR', "Televisión creada: $nombre_pc", $usuario_id);
                
                enviarRespuesta([
                    'status' => 'success',
                    'message' => 'Televisión creada correctamente',
                    'tv_id' => $tv_id
                ]);
            } else {
                $error = $conexion->error;
                $stmt->close();
                enviarRespuesta(['status' => 'error', 'message' => "Error al crear televisión: $error"]);
            }
            break;
            
        case 'obtener':
            $id = obtenerRequestInt('id', 0);
            
            if ($id === 0) {
                enviarRespuesta(['status' => 'error', 'message' => 'ID no especificado']);
            }
            
            if ($es_admin) {
                $stmt = $conexion->prepare("SELECT * FROM televisiones WHERE id = ?");
                $stmt->bind_param("i", $id);
            } else {
                $stmt = $conexion->prepare("SELECT t.* FROM televisiones t
                                           INNER JOIN tv_usuarios tu ON t.id = tu.television_id
                                           WHERE t.id = ? AND tu.usuario_id = ?");
                $stmt->bind_param("ii", $id, $usuario_id);
            }
            
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $television = $result->fetch_assoc();
                $stmt->close();
                enviarRespuesta(['status' => 'success', 'data' => $television]);
            } else {
                $stmt->close();
                enviarRespuesta(['status' => 'error', 'message' => 'Televisión no encontrada']);
            }
            break;
            
        case 'editar':
            $id = obtenerRequestInt('id', 0);
            $nombre_pc = obtenerRequestString('nombre_pc', '');
            $descripcion = obtenerRequestString('descripcion', '');
            $contrasena = obtenerRequestString('contrasena', '');
            $estado = obtenerRequestValue('estado', false) ? 'activo' : 'inactivo';
            
            if ($id === 0 || empty($nombre_pc)) {
                enviarRespuesta(['status' => 'error', 'message' => 'Faltan campos obligatorios']);
            }
            
            // Verificar permisos
            if (!verificarPermiso($conexion, $id, $usuario_id, $es_admin)) {
                enviarRespuesta(['status' => 'error', 'message' => 'No tiene permisos para editar esta televisión']);
            }
            
            // Verificar nombre único
            $stmt = $conexion->prepare("SELECT id FROM televisiones WHERE nombre_pc = ? AND id != ?");
            $stmt->bind_param("si", $nombre_pc, $id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $stmt->close();
                enviarRespuesta(['status' => 'error', 'message' => 'Ya existe otra televisión con ese nombre de PC']);
            }
            $stmt->close();
            
            // Actualizar
            if (!empty($contrasena)) {
                $stmt = $conexion->prepare("UPDATE televisiones SET nombre_pc = ?, contrasena = ?, descripcion = ?, estado = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                $stmt->bind_param("ssssi", $nombre_pc, $contrasena, $descripcion, $estado, $id);
            } else {
                $stmt = $conexion->prepare("UPDATE televisiones SET nombre_pc = ?, descripcion = ?, estado = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                $stmt->bind_param("sssi", $nombre_pc, $descripcion, $estado, $id);
            }
            
            if ($stmt->execute()) {
                $stmt->close();
                registrarLog($conexion, $id, 'EDITAR', "Televisión actualizada: $nombre_pc", $usuario_id);
                enviarRespuesta(['status' => 'success', 'message' => 'Televisión actualizada correctamente']);
            } else {
                $error = $conexion->error;
                $stmt->close();
                enviarRespuesta(['status' => 'error', 'message' => "Error al actualizar televisión: $error"]);
            }
            break;
            
        case 'eliminar':
            $id = obtenerRequestInt('id', 0);
            
            if ($id === 0) {
                enviarRespuesta(['status' => 'error', 'message' => 'ID no especificado']);
            }
            
            // Verificar permisos y obtener nombre
            if ($es_admin) {
                $stmt = $conexion->prepare("SELECT nombre_pc FROM televisiones WHERE id = ?");
                $stmt->bind_param("i", $id);
            } else {
                $stmt = $conexion->prepare("SELECT t.nombre_pc FROM televisiones t
                                           INNER JOIN tv_usuarios tu ON t.id = tu.television_id
                                           WHERE t.id = ? AND tu.usuario_id = ?");
                $stmt->bind_param("ii", $id, $usuario_id);
            }
            
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                $stmt->close();
                enviarRespuesta(['status' => 'error', 'message' => 'No tiene permisos para eliminar esta televisión']);
            }
            
            $tvInfo = $result->fetch_assoc();
            $nombre_pc = $tvInfo['nombre_pc'];
            $stmt->close();
            
            // Iniciar transacción
            $conexion->begin_transaction();
            
            try {
                // Eliminar registros relacionados
                $conexion->query("DELETE FROM tv_usuarios WHERE television_id = $id");
                $conexion->query("DELETE FROM contenido_television WHERE television_id = $id");
                $conexion->query("DELETE FROM logs_televisiones WHERE television_id = $id");
                
                // Eliminar televisión
                $stmt = $conexion->prepare("DELETE FROM televisiones WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $stmt->close();
                
                $conexion->commit();
                registrarLog($conexion, null, 'ELIMINAR', "Televisión eliminada: $nombre_pc", $usuario_id);
                enviarRespuesta(['status' => 'success', 'message' => 'Televisión eliminada correctamente']);
            } catch (Exception $e) {
                $conexion->rollback();
                enviarRespuesta(['status' => 'error', 'message' => 'Error al eliminar televisión: ' . $e->getMessage()]);
            }
            break;
            
        case 'agregar_usuario_acceso':
            if (!$es_admin) {
                enviarRespuesta(['status' => 'error', 'message' => 'Solo el administrador puede agregar accesos']);
            }
            
            $television_id = obtenerRequestInt('television_id', 0);
            $usuario_acceso_id = obtenerRequestInt('usuario_acceso_id', 0);
            
            if ($television_id === 0 || $usuario_acceso_id === 0) {
                enviarRespuesta(['status' => 'error', 'message' => 'Faltan datos para la asignación']);
            }
            
            // Verificar si ya existe
            $stmt = $conexion->prepare("SELECT id FROM tv_usuarios WHERE television_id = ? AND usuario_id = ?");
            $stmt->bind_param("ii", $television_id, $usuario_acceso_id);
            $stmt->execute();
            
            if ($stmt->get_result()->num_rows > 0) {
                $stmt->close();
                enviarRespuesta(['status' => 'error', 'message' => 'El usuario ya tiene acceso a esta televisión']);
            }
            $stmt->close();
            
            // Agregar acceso
            $stmt = $conexion->prepare("INSERT INTO tv_usuarios (television_id, usuario_id, asignado_por) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $television_id, $usuario_acceso_id, $usuario_id);
            
            if ($stmt->execute()) {
                $stmt->close();
                registrarLog($conexion, $television_id, 'AGREGAR_ACCESO', "Usuario $usuario_acceso_id agregado a la televisión", $usuario_id);
                enviarRespuesta(['status' => 'success', 'message' => 'Acceso agregado correctamente']);
            } else {
                $error = $conexion->error;
                $stmt->close();
                enviarRespuesta(['status' => 'error', 'message' => "Error al agregar acceso: $error"]);
            }
            break;
            
        case 'quitar_usuario_acceso':
            if (!$es_admin) {
                enviarRespuesta(['status' => 'error', 'message' => 'Solo el administrador puede quitar accesos']);
            }
            
            $television_id = obtenerRequestInt('television_id', 0);
            $usuario_acceso_id = obtenerRequestInt('usuario_acceso_id', 0);
            
            if ($television_id === 0 || $usuario_acceso_id === 0) {
                enviarRespuesta(['status' => 'error', 'message' => 'Faltan datos para quitar el acceso']);
            }
            
            $stmt = $conexion->prepare("DELETE FROM tv_usuarios WHERE television_id = ? AND usuario_id = ?");
            $stmt->bind_param("ii", $television_id, $usuario_acceso_id);
            
            if ($stmt->execute()) {
                $stmt->close();
                registrarLog($conexion, $television_id, 'QUITAR_ACCESO', "Usuario $usuario_acceso_id removido de la televisión", $usuario_id);
                enviarRespuesta(['status' => 'success', 'message' => 'Acceso removido correctamente']);
            } else {
                $error = $conexion->error;
                $stmt->close();
                enviarRespuesta(['status' => 'error', 'message' => "Error al quitar acceso: $error"]);
            }
            break;
            
        case 'obtener_usuarios_asignados':
            if (!$es_admin) {
                enviarRespuesta(['status' => 'error', 'message' => 'Solo el administrador puede ver esta información']);
            }
            
            $television_id = obtenerRequestInt('television_id', 0);
            
            if ($television_id === 0) {
                enviarRespuesta(['status' => 'error', 'message' => 'ID de televisión no especificado']);
            }
            
            $query = "SELECT u.id, u.nombre, u.usuario, u.perfil 
                     FROM tv_usuarios tu 
                     JOIN usuarios u ON tu.usuario_id = u.id 
                     WHERE tu.television_id = ?
                     ORDER BY u.nombre ASC";
            
            $stmt = $conexion->prepare($query);
            $stmt->bind_param("i", $television_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $usuarios = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            
            enviarRespuesta(['status' => 'success', 'data' => $usuarios]);
            break;
            
        case 'buscar_usuarios_disponibles':
            if (!$es_admin) {
                enviarRespuesta([]);
            }
            
            $television_id = obtenerRequestInt('television_id', 0);
            $busqueda = obtenerRequestString('busqueda', '');
            
            $query = "SELECT id, nombre, usuario, perfil 
                     FROM usuarios 
                     WHERE estado = 1 
                     AND id NOT IN (SELECT usuario_id FROM tv_usuarios WHERE television_id = ?)";
            
            $params = [$television_id];
            $types = "i";
            
            if ($busqueda !== '') {
                $query .= " AND (nombre LIKE ? OR usuario LIKE ?)";
                $busquedaParam = "%$busqueda%";
                $params[] = $busquedaParam;
                $params[] = $busquedaParam;
                $types .= "ss";
            }
            
            $query .= " ORDER BY nombre ASC LIMIT 20";
            
            $stmt = $conexion->prepare($query);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
            $usuarios = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            
            enviarRespuesta($usuarios);
            break;
            
        default:
            enviarRespuesta(['status' => 'error', 'message' => 'Acción no válida'], 400);
            break;
    }
    
    $conexion->close();
    
} catch (Exception $e) {
    enviarRespuesta([
        'status' => 'error',
        'message' => 'Error interno del servidor',
        'debug' => $e->getMessage() // Eliminar en producción
    ], 500);
}
?>