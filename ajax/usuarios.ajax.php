<?php
    include '../config.php';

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

    // Función para subir imágenes
    function subirImagen($file, $usuario) {
        $directorio = "../vistas/img/usuarios/" . $usuario . "/";
        
        // Crear directorio si no existe
        if (!file_exists($directorio)) {
            mkdir($directorio, 0755, true);
        }
        
        // Generar nombre único para la imagen
        $nombreImagen = md5(uniqid(rand(), true)) . ".png";
        $ruta = $directorio . $nombreImagen;
        
        // Mover el archivo subido
        if (move_uploaded_file($file["tmp_name"], $ruta)) {
            return "vistas/img/usuarios/" . $usuario . "/" . $nombreImagen;
        }
        
        return false;
    }

    // Procesar diferentes acciones
    $action = isset($_GET["action"]) ? $_GET["action"] : "";

    // Establecer cabecera JSON para todas las respuestas
    header('Content-Type: application/json');

    switch ($action) {
        case "listar":
            // Listar todos los usuarios
            $query = "SELECT * FROM usuarios ORDER BY id DESC";
            $result = $conexion->query($query);
            
            if (!$result) {
                echo json_encode(["error" => "Error en la consulta: " . $conexion->error]);
                exit;
            }
            
            $usuarios = [];
            $contador = 1;
            while ($row = $result->fetch_assoc()) {
                // Asegurar que todos los campos requeridos estén presentes
                $usuarios[] = [
                    "contador" => $contador,
                    "id" => $row["id"],
                    "nombre" => $row["nombre"],
                    "usuario" => $row["usuario"],
                    "foto" => $row["foto"] ? $row["foto"] : "vistas/img/usuarios/default/anonymous.png",
                    "perfil" => $row["perfil"],
                    "estado" => $row["estado"],
                    "ultimo_login" => $row["ultimo_login"] == "0000-00-00 00:00:00" ? "Nunca" : $row["ultimo_login"]
                ];
                $contador++;
            }
            
            echo json_encode($usuarios);
            break;
            
        case "crear":
            // Crear nuevo usuario
            $response = ["status" => "error", "message" => "Error al crear usuario"];
            
            if (isset($_POST["nuevoNombre"], $_POST["nuevoUsuario"], $_POST["nuevoPassword"], $_POST["nuevoPerfil"])) {
                $nombre = trim($conexion->real_escape_string($_POST["nuevoNombre"]));
                $usuario = trim($conexion->real_escape_string($_POST["nuevoUsuario"]));
                $password = $conexion->real_escape_string($_POST["nuevoPassword"]);
                $perfil = $conexion->real_escape_string($_POST["nuevoPerfil"]);
                
                // Verificar si el usuario ya existe
                $check = $conexion->query("SELECT id FROM usuarios WHERE usuario = '$usuario'");
                if ($check->num_rows > 0) {
                    $response["message"] = "El usuario ya existe";
                    echo json_encode($response);
                    exit;
                }
                
                // Encriptar contraseña
                $passwordEncriptado = password_hash($password, PASSWORD_DEFAULT, ["cost" => 12]);
                
                // Procesar imagen si se subió
                $foto = "vistas/img/usuarios/default/anonymous.png";
                if (!empty($_FILES["nuevaFoto"]["name"])) {
                    $upload = subirImagen($_FILES["nuevaFoto"], $usuario);
                    if ($upload) {
                        $foto = $upload;
                    }
                }
                
                // Insertar nuevo usuario
                $query = "INSERT INTO usuarios (nombre, usuario, password, perfil, foto, estado, ultimo_login, fecha) 
                        VALUES ('$nombre', '$usuario', '$passwordEncriptado', '$perfil', '$foto', 1, '0000-00-00 00:00:00', CURRENT_TIMESTAMP)";
                
                if ($conexion->query($query)) {
                    $response["status"] = "success";
                    $response["message"] = "Usuario creado correctamente";
                } else {
                    $response["message"] = "Error al crear usuario: " . $conexion->error;
                }
            }
            
            echo json_encode($response);
            break;

        case "obtener":
            // Obtener datos de un usuario específico para editar
            if (isset($_POST["idUsuario"])) {
                $id = intval($_POST["idUsuario"]);
                $query = "SELECT * FROM usuarios WHERE id = $id";
                $result = $conexion->query($query);

                if ($result && $result->num_rows > 0) {
                    $usuario = $result->fetch_assoc();
                    
                    // Foto por defecto si está vacía
                    if (empty($usuario["foto"])) {
                        $usuario["foto"] = "vistas/img/usuarios/default/anonymous.png";
                    }

                    echo json_encode($usuario);
                } else {
                    echo json_encode(["error" => "Usuario no encontrado"]);
                }
            } else {
                echo json_encode(["error" => "ID no recibido"]);
            }
            break;

        case "editar":
            // Editar usuario existente
            $response = ["status" => "error", "message" => "Error al editar usuario"];
            
            if (isset($_POST["idUsuario"], $_POST["editarNombre"], $_POST["editarPerfil"])) {
                $id = intval($_POST["idUsuario"]);
                $nombre = trim($conexion->real_escape_string($_POST["editarNombre"]));
                $perfil = $conexion->real_escape_string($_POST["editarPerfil"]);
                $passwordActual = $conexion->real_escape_string($_POST["passwordActual"]);
                $fotoActual = $conexion->real_escape_string($_POST["fotoActual"]);
                
                // Procesar contraseña si se cambió
                $password = $passwordActual;
                if (!empty($_POST["editarPassword"])) {
                    $nuevoPassword = $conexion->real_escape_string($_POST["editarPassword"]);
                    $password = password_hash($nuevoPassword, PASSWORD_DEFAULT, ["cost" => 12]);
                }
                
                // Procesar imagen si se cambió
                $foto = $fotoActual;
                if (!empty($_FILES["editarFoto"]["name"])) {
                    // Eliminar foto anterior si no es la default
                    if ($fotoActual != "vistas/img/usuarios/default/anonymous.png" && file_exists("../" . $fotoActual)) {
                        unlink("../" . $fotoActual);
                    }
                    
                    $usuarioData = $conexion->query("SELECT usuario FROM usuarios WHERE id = $id");
                    if ($usuarioData && $usuarioData->num_rows > 0) {
                        $usuario = $usuarioData->fetch_assoc()["usuario"];
                        $upload = subirImagen($_FILES["editarFoto"], $usuario);
                        if ($upload) {
                            $foto = $upload;
                        }
                    }
                }
                
                // Actualizar usuario
                $query = "UPDATE usuarios SET 
                        nombre = '$nombre', 
                        password = '$password', 
                        perfil = '$perfil', 
                        foto = '$foto' 
                        WHERE id = $id";
                
                if ($conexion->query($query)) {
                    $response["status"] = "success";
                    $response["message"] = "Usuario actualizado correctamente";
                } else {
                    $response["message"] = "Error al actualizar usuario: " . $conexion->error;
                }
            }
            
            echo json_encode($response);
            break;
            
        case "eliminar":
            // Eliminar usuario
            $response = ["status" => "error", "message" => "Error al eliminar usuario"];
            
            if (isset($_POST["idUsuario"], $_POST["fotoUsuario"], $_POST["usuario"])) {
                $id = intval($_POST["idUsuario"]);
                $foto = $conexion->real_escape_string($_POST["fotoUsuario"]);
                $usuario = $conexion->real_escape_string($_POST["usuario"]);
                
                // No permitir eliminar al usuario admin
                if ($usuario == "admin") {
                    $response["message"] = "No se puede eliminar al usuario administrador principal";
                    echo json_encode($response);
                    exit;
                }
                
                // Eliminar foto si no es la default
                if ($foto != "vistas/img/usuarios/default/anonymous.png" && file_exists("../" . $foto)) {
                    unlink("../" . $foto);
                }
                
                // Eliminar directorio de usuario si existe
                $directorio = "../vistas/img/usuarios/" . $usuario . "/";
                if (file_exists($directorio)) {
                    array_map('unlink', glob($directorio . "*"));
                    rmdir($directorio);
                }
                
                // Eliminar usuario de la base de datos
                $query = "DELETE FROM usuarios WHERE id = $id";
                
                if ($conexion->query($query)) {
                    $response["status"] = "success";
                    $response["message"] = "Usuario eliminado correctamente";
                } else {
                    $response["message"] = "Error al eliminar usuario: " . $conexion->error;
                }
            }
            
            echo json_encode($response);
            break;
            
        default:
            // Validar usuario existente (para el formulario de agregar)
            if (isset($_POST["validarUsuario"])) {
                $usuario = trim($conexion->real_escape_string($_POST["validarUsuario"]));
                $query = "SELECT id FROM usuarios WHERE usuario = '$usuario'";
                $result = $conexion->query($query);
                
                echo json_encode($result->num_rows > 0);
                exit;
            }
            
            // Activar/desactivar usuario
            if (isset($_POST["activarId"], $_POST["activarUsuario"])) {
                $id = intval($_POST["activarId"]);
                $estado = intval($_POST["activarUsuario"]);
                
                $query = "UPDATE usuarios SET estado = $estado WHERE id = $id";
                if ($conexion->query($query)) {
                    echo json_encode(["status" => "success", "message" => "Estado del usuario actualizado"]);
                } else {
                    echo json_encode(["status" => "error", "message" => "Error al actualizar estado"]);
                }
                exit;
            }
            
            // Obtener datos de usuario para editar
            if (isset($_POST["idUsuario"])) {
                $id = intval($_POST["idUsuario"]);
                $query = "SELECT * FROM usuarios WHERE id = $id";
                $result = $conexion->query($query);
                
                if ($result && $result->num_rows > 0) {
                    $usuario = $result->fetch_assoc();
                    // Asegurar que la foto tenga un valor por defecto si está vacía
                    if (empty($usuario["foto"])) {
                        $usuario["foto"] = "vistas/img/usuarios/default/anonymous.png";
                    }
                    echo json_encode($usuario);
                } else {
                    echo json_encode(["error" => "Usuario no encontrado"]);
                }
                exit;
            }
            
            echo json_encode(["error" => "Acción no válida"]);
            break;
    }

    $conexion->close();
?>