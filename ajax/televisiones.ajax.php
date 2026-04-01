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

    // Función para registrar logs
    function registrarLog($television_id, $accion, $descripcion = '', $conexion) {
        $usuario_id = isset($_SESSION['id']) ? $_SESSION['id'] : null;
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        
        $query = "INSERT INTO logs_televisiones (television_id, usuario_id, accion, descripcion, ip_address, user_agent) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("iissss", $television_id, $usuario_id, $accion, $descripcion, $ip_address, $user_agent);
        $stmt->execute();
        $stmt->close();
    }

    // Manejar las diferentes acciones
    switch ($action) {
        case "listar":
            // Listar todas las televisiones
            $filtroEstado = isset($_GET['estado']) ? $_GET['estado'] : '';
            
            $query = "SELECT * FROM televisiones WHERE 1=1";
            
            // Aplicar filtros
            if ($filtroEstado === 'activo') {
                $query .= " AND estado = 'activo'";
            } elseif ($filtroEstado === 'inactivo') {
                $query .= " AND estado = 'inactivo'";
            }
            
            $query .= " ORDER BY nombre_pc ASC";
            
            $result = $conexion->query($query);
            
            if (!$result) {
                echo json_encode(["error" => "Error en la consulta: " . $conexion->error]);
                exit;
            }
            
            $televisiones = [];
            while ($row = $result->fetch_assoc()) {
                $televisiones[] = $row;
            }
            
            echo json_encode($televisiones);
            break;
            
        case "crear":
            // Crear nueva televisión
            $response = ["status" => "error", "message" => "Error al crear televisión"];
            
            if (isset($_POST["nombre_pc"], $_POST["contrasena"])) {
                $nombre_pc = $conexion->real_escape_string($_POST["nombre_pc"]);
                $contrasena = $conexion->real_escape_string($_POST["contrasena"]);
                $descripcion = isset($_POST["descripcion"]) ? $conexion->real_escape_string($_POST["descripcion"]) : "";
                $estado = isset($_POST["estado"]) ? 'activo' : 'inactivo';
                
                // Verificar si el nombre de PC ya existe
                $checkQuery = "SELECT id FROM televisiones WHERE nombre_pc = '$nombre_pc'";
                $checkResult = $conexion->query($checkQuery);
                
                if ($checkResult->num_rows > 0) {
                    $response["message"] = "Ya existe una televisión con ese nombre de PC";
                    echo json_encode($response);
                    exit;
                }
                
                // Insertar nueva televisión
                $query = "INSERT INTO televisiones (nombre_pc, contrasena, descripcion, estado) 
                        VALUES ('$nombre_pc', '$contrasena', '$descripcion', '$estado')";
                
                if ($conexion->query($query)) {
                    $tv_id = $conexion->insert_id;
                    
                    // Registrar log
                    registrarLog($tv_id, 'CREAR', "Televisión creada: $nombre_pc", $conexion);
                    
                    $response["status"] = "success";
                    $response["message"] = "Televisión creada correctamente";
                    $response["tv_id"] = $tv_id;
                } else {
                    $response["message"] = "Error al crear televisión: " . $conexion->error;
                }
            } else {
                $response["message"] = "Faltan campos obligatorios";
            }
            
            echo json_encode($response);
            break;
            
        case "obtener":
            // Obtener datos de una televisión específica
            $response = ["status" => "error", "message" => "Error al obtener datos de la televisión"];
            
            if (isset($_POST["id"])) {
                $id = intval($_POST["id"]);
                $query = "SELECT * FROM televisiones WHERE id = $id";
                
                $result = $conexion->query($query);
                
                if ($result && $result->num_rows > 0) {
                    $television = $result->fetch_assoc();
                    
                    $response["status"] = "success";
                    $response["data"] = $television;
                } else {
                    $response["message"] = "Televisión no encontrada";
                }
            } else {
                $response["message"] = "ID no especificado";
            }
            
            echo json_encode($response);
            break;
            
        case "editar":
            // Editar televisión existente
            $response = ["status" => "error", "message" => "Error al editar televisión"];
            
            if (isset($_POST["id"], $_POST["nombre_pc"])) {
                $id = intval($_POST["id"]);
                $nombre_pc = $conexion->real_escape_string($_POST["nombre_pc"]);
                $descripcion = isset($_POST["descripcion"]) ? $conexion->real_escape_string($_POST["descripcion"]) : "";
                $estado = isset($_POST["estado"]) ? 'activo' : 'inactivo';
                
                // Verificar si el nombre de PC ya existe (excluyendo el actual)
                $checkQuery = "SELECT id FROM televisiones WHERE nombre_pc = '$nombre_pc' AND id != $id";
                $checkResult = $conexion->query($checkQuery);
                
                if ($checkResult->num_rows > 0) {
                    $response["message"] = "Ya existe otra televisión con ese nombre de PC";
                    echo json_encode($response);
                    exit;
                }
                
                // Construir query de actualización
                $query = "UPDATE televisiones SET 
                        nombre_pc = '$nombre_pc', 
                        descripcion = '$descripcion', 
                        estado = '$estado',
                        updated_at = CURRENT_TIMESTAMP";
                
                // Actualizar contraseña solo si se proporcionó una nueva
                if (!empty($_POST["contrasena"])) {
                    $contrasena = $conexion->real_escape_string($_POST["contrasena"]);
                    $query .= ", contrasena = '$contrasena'";
                }
                
                $query .= " WHERE id = $id";
                
                if ($conexion->query($query)) {
                    // Registrar log
                    registrarLog($id, 'EDITAR', "Televisión actualizada: $nombre_pc", $conexion);
                    
                    $response["status"] = "success";
                    $response["message"] = "Televisión actualizada correctamente";
                } else {
                    $response["message"] = "Error al actualizar televisión: " . $conexion->error;
                }
            } else {
                $response["message"] = "Faltan campos obligatorios";
            }
            
            echo json_encode($response);
            break;
            
        case "eliminar":
            // Eliminar televisión
            $response = ["status" => "error", "message" => "Error al eliminar televisión"];
            
            if (isset($_POST["id"])) {
                $id = intval($_POST["id"]);
                
                // Obtener información de la televisión antes de eliminar
                $queryInfo = "SELECT nombre_pc FROM televisiones WHERE id = $id";
                $resultInfo = $conexion->query($queryInfo);
                $tvInfo = $resultInfo->fetch_assoc();
                $nombre_pc = $tvInfo['nombre_pc'];
                
                // Eliminar contenido asociado primero
                $conexion->query("DELETE FROM contenido_tv WHERE television_id = $id");
                
                // Eliminar logs asociados
                $conexion->query("DELETE FROM logs_televisiones WHERE television_id = $id");
                
                // Eliminar televisión
                $query = "DELETE FROM televisiones WHERE id = $id";
                
                if ($conexion->query($query)) {
                    // Registrar log (sin television_id ya que fue eliminada)
                    registrarLog(null, 'ELIMINAR', "Televisión eliminada: $nombre_pc", $conexion);
                    
                    $response["status"] = "success";
                    $response["message"] = "Televisión eliminada correctamente";
                } else {
                    $response["message"] = "Error al eliminar televisión: " . $conexion->error;
                }
            } else {
                $response["message"] = "ID no especificado";
            }
            
            echo json_encode($response);
            break;
            
        default:
            echo json_encode(["status" => "error", "message" => "Acción no válida"]);
            break;
    }

    $conexion->close();
    exit();
?>