<?php
    if (!isset($_SESSION["id"])) {
        header("Location: ../index.php");
        exit();
    }

    if ($_SESSION["perfil"] == "Guardia") {
        echo '<script>
            window.location = "index.php?ruta=televisiones";
        </script>';
        return;
    }

    // Obtener ID de la televisión desde la URL
    $television_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($television_id == 0) {
        echo '<script>
            window.location = "televisiones.php";
        </script>';
        return;
    }
?>

<style>
    .content-card {
        border: 1px solid #e3e3e3;
        border-radius: 8px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    
    .content-card:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .content-card-header {
        background-color: #f8f9fa;
        padding: 10px 15px;
        border-bottom: 1px solid #e3e3e3;
        border-radius: 8px 8px 0 0;
    }
    
    .content-card-body {
        padding: 15px;
    }
    
    .content-preview {
        max-width: 100%;
        max-height: 200px;
        display: block;
        margin: 0 auto;
    }
    
    .video-preview {
        width: 100%;
        height: 200px;
        background: #000;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }
    
    .file-info {
        margin-top: 10px;
        font-size: 0.9em;
        color: #666;
    }
    
    .btn-group-vertical .btn {
        margin-bottom: 5px;
    }
    
    .sortable-ghost {
        opacity: 0.4;
    }
    
    .sortable-chosen {
        background-color: #f8f9fa;
    }
    
    .file-preview {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 10px;
        margin-bottom: 10px;
        background-color: #f9f9f9;
    }
    
    .file-preview .file-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .file-preview .file-name {
        flex: 1;
        font-weight: 500;
    }
    
    .file-preview .file-size {
        color: #666;
        font-size: 0.9em;
    }
    
    .file-preview .file-actions {
        margin-left: 10px;
    }
</style>
<br>
<div class="page-inner">
    <div class="page-header">
        <h3 class="fw-bold mb-3">Gestión de Contenido - Televisión</h3>
        <ul class="breadcrumbs mb-3">
            <li class="nav-home">
                <a href="#">
                    <i class="icon-home"></i>
                </a>
            </li>
            <li class="separator">
                <i class="icon-arrow-right"></i>
            </li>
            <li class="nav-item">
                <a href="index.php?ruta=televisiones">Televisiones</a>
            </li>
            <li class="separator">
                <i class="icon-arrow-right"></i>
            </li>
            <li class="nav-item">
                <a href="#">Contenido</a>
            </li>
        </ul>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Contenido de la Televisión</h4>
                        <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#modalAgregarContenido">
                            <i class="fa fa-plus"></i>
                            Agregar Contenido
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Información de la televisión -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <h6 class="alert-heading">Televisión Seleccionada</h6>
                                <div id="infoTelevision">
                                    Cargando información...
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lista de contenido ordenable -->
                    <div class="row">
                        <div class="col-md-12">
                            <h5>Contenido Actual</h5>
                            <p class="text-muted">Arrastra las tarjetas para cambiar el orden o usa los botones para mover arriba/abajo</p>
                            
                            <div id="contenidoList" class="row">
                                <!-- El contenido se cargará aquí mediante AJAX -->
                            </div>
                            
                            <div id="sinContenido" class="text-center py-5" style="display: none;">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No hay contenido agregado</h5>
                                <p class="text-muted">Agrega contenido usando el botón "Agregar Contenido"</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para agregar contenido -->
<div class="modal fade" id="modalAgregarContenido" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Contenido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formAgregarContenido" enctype="multipart/form-data">
                <input type="hidden" name="television_id" id="television_id" value="<?php echo $television_id; ?>">
                <input type="hidden" name="usuario_id" id="usuario_id" value="<?php echo $_SESSION["id"]; ?>">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label>Tipo de Contenido *</label>
                        <select class="form-control" name="tipo" id="tipo" required>
                            <option value="">Seleccionar tipo...</option>
                            <option value="imagen">Imagen</option>
                            <option value="video">Video</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Archivo *</label>
                        <input type="file" class="form-control" name="archivo" id="archivo" required>
                        <small class="text-muted" id="ayudaArchivo">
                            Seleccione un archivo de imagen o video
                        </small>
                    </div>
                    
                    <div id="previewContainer" style="display: none;">
                        <label>Vista Previa:</label>
                        <div id="archivoPreview" class="mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Agregar Contenido</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de confirmación para eliminar -->
<div class="modal fade" id="modalConfirmarEliminar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmar eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro que desea eliminar este contenido? Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarEliminar">Eliminar</button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
<script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
<script>
    $(document).ready(function() {
        let idContenidoToDelete = null;
        const televisionId = <?php echo $television_id; ?>;

        // Cargar información de la televisión
        function cargarInfoTelevision() {
            $.ajax({
                url: 'ajax/contenido.ajax.php',
                type: 'POST',
                data: { 
                    action: 'obtener_television',
                    id: televisionId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#infoTelevision').html(`
                            <strong>Nombre:</strong> ${response.data.nombre_pc} | 
                            <strong>Descripción:</strong> ${response.data.descripcion || 'Sin descripción'} | 
                            <strong>Estado:</strong> ${response.data.estado}
                        `);
                    }
                }
            });
        }

        // Cargar contenido
        function cargarContenido() {
            $.ajax({
                url: 'ajax/contenido.ajax.php',
                type: 'POST',
                data: { 
                    action: 'listar',
                    television_id: televisionId
                },
                dataType: 'json',
                success: function(response) {
                    const container = $('#contenidoList');
                    const sinContenido = $('#sinContenido');
                    
                    container.empty();
                    
                    if (response.length > 0) {
                        sinContenido.hide();
                        
                        response.forEach(function(contenido) {
                            const card = crearCardContenido(contenido);
                            container.append(card);
                        });
                        
                        // Inicializar Sortable
                        new Sortable(container[0], {
                            animation: 150,
                            ghostClass: 'sortable-ghost',
                            chosenClass: 'sortable-chosen',
                            onEnd: function(evt) {
                                actualizarOrden();
                            }
                        });
                    } else {
                        sinContenido.show();
                    }
                }
            });
        }

        // En la función crearCardContenido, actualiza los botones para que muestren mejor el estado:
        function crearCardContenido(contenido) {
            const esImagen = contenido.tipo === 'imagen';
            const tamanoMB = (contenido.tamaño / (1024 * 1024)).toFixed(2);
            
            // Usar la ruta del archivo que ahora tiene nombre único
            const rutaArchivo = contenido.ruta_archivo;
            
            return `
                <div class="col-md-4 mb-3" data-id="${contenido.id}">
                    <div class="content-card">
                        <div class="content-card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge ${esImagen ? 'bg-info' : 'bg-warning'}">
                                    ${esImagen ? 'Imagen' : 'Video'}
                                </span>
                                <small class="text-muted">Orden: ${contenido.orden}</small>
                            </div>
                        </div>
                        <div class="content-card-body">
                            ${esImagen ? 
                                `<img src="${rutaArchivo}" class="content-preview" alt="${contenido.nombre_archivo}">` :
                                `<div class="video-preview">
                                    <video controls style="width: 100%; height: 100%;">
                                        <source src="${rutaArchivo}" type="video/mp4">
                                        Tu navegador no soporta el elemento video.
                                    </video>
                                </div>`
                            }
                            
                            <div class="file-info">
                                <div><strong>Archivo:</strong> ${contenido.nombre_archivo}</div>
                                <div><strong>Tamaño:</strong> ${tamanoMB} MB</div>
                                <div><strong>Agregado:</strong> ${new Date(contenido.created_at).toLocaleDateString()}</div>
                            </div>
                            
                            <div class="btn-group-vertical w-100 mt-3">
                                <button type="button" class="btn btn-sm btn-outline-primary btn-mover-arriba" ${contenido.orden === 1 ? 'disabled' : ''}>
                                    <i class="fas fa-arrow-up"></i> Mover Arriba
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-primary btn-mover-abajo">
                                    <i class="fas fa-arrow-down"></i> Mover Abajo
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar-contenido" data-id="${contenido.id}">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        // Actualizar orden después de arrastrar
        function actualizarOrden() {
            const ordenes = [];
            $('#contenidoList .col-md-4').each(function(index) {
                const id = $(this).data('id');
                ordenes.push({
                    id: id,
                    orden: index + 1
                });
            });
            
            console.log('Enviando ordenes:', ordenes); // Para debug
            
            $.ajax({
                url: 'ajax/contenido.ajax.php',
                type: 'POST',
                data: {
                    action: 'actualizar_orden',
                    ordenes: JSON.stringify(ordenes), // Convertir a JSON string
                    television_id: televisionId,
                    usuario_id: $('#usuario_id').val()
                },
                dataType: 'json',
                success: function(response) {
                    console.log('Respuesta del servidor:', response); // Para debug
                    if (response.status === 'success') {
                        showSuccess('Orden actualizado correctamente');
                        // No recargar todo, solo actualizar los números de orden visualmente
                        actualizarNumerosOrden();
                    } else {
                        showError(response.message || 'Error al actualizar el orden');
                        // Recargar para restaurar el orden original
                        cargarContenido();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error en AJAX:', error);
                    showError('Error al actualizar el orden: ' + error);
                    // Recargar para restaurar el orden original
                    cargarContenido();
                }
            });
        }

        // Función para actualizar solo los números de orden visualmente
        function actualizarNumerosOrden() {
            $('#contenidoList .col-md-4').each(function(index) {
                $(this).find('.text-muted').text('Orden: ' + (index + 1));
                
                // Actualizar estado de botones
                const btnArriba = $(this).find('.btn-mover-arriba');
                if (index === 0) {
                    btnArriba.prop('disabled', true);
                } else {
                    btnArriba.prop('disabled', false);
                }
            });
        }

        // Mover contenido arriba (versión mejorada)
        $(document).on('click', '.btn-mover-arriba', function() {
            const card = $(this).closest('.col-md-4');
            const prevCard = card.prev('.col-md-4');
            
            if (prevCard.length) {
                card.insertBefore(prevCard);
                actualizarNumerosOrden(); // Actualizar visualmente primero
                actualizarOrden(); // Luego guardar en base de datos
            }
        });

        // Mover contenido abajo (versión mejorada)
        $(document).on('click', '.btn-mover-abajo', function() {
            const card = $(this).closest('.col-md-4');
            const nextCard = card.next('.col-md-4');
            
            if (nextCard.length) {
                card.insertAfter(nextCard);
                actualizarNumerosOrden(); // Actualizar visualmente primero
                actualizarOrden(); // Luego guardar en base de datos
            }
        });

        // Preview de archivo antes de subir
        $('#archivo').change(function() {
            const file = this.files[0];
            const previewContainer = $('#previewContainer');
            const preview = $('#archivoPreview');
            const tipo = $('#tipo').val();
            
            previewContainer.hide();
            preview.empty();
            
            if (file && tipo) {
                const url = URL.createObjectURL(file);
                
                if (tipo === 'imagen' && file.type.startsWith('image/')) {
                    preview.html(`<img src="${url}" class="img-fluid" style="max-height: 200px;">`);
                    previewContainer.show();
                } else if (tipo === 'video' && file.type.startsWith('video/')) {
                    preview.html(`
                        <video controls class="w-100" style="max-height: 200px;">
                            <source src="${url}" type="${file.type}">
                            Tu navegador no soporta el elemento video.
                        </video>
                    `);
                    previewContainer.show();
                }
                
                // Liberar URL cuando ya no sea necesaria
                setTimeout(() => URL.revokeObjectURL(url), 1000);
            }
        });

        // Actualizar ayuda según el tipo seleccionado
        $('#tipo').change(function() {
            const tipo = $(this).val();
            const ayuda = $('#ayudaArchivo');
            
            if (tipo === 'imagen') {
                ayuda.text('Formatos soportados: JPG, PNG, GIF, etc. (Tamaño máximo: 50MB)');
            } else if (tipo === 'video') {
                ayuda.text('Formatos soportados: MP4, AVI, MOV, etc. (Tamaño máximo: 500MB)');
            } else {
                ayuda.text('Seleccione un archivo de imagen o video');
            }
        });

        // En el script de contenido.php, actualiza la función de submit:
        $('#formAgregarContenido').submit(function(e) {
            e.preventDefault();
            
            const tipo = $('#tipo').val();
            const file = $('#archivo')[0].files[0];
            
            if (!tipo) {
                showError('Por favor seleccione el tipo de contenido');
                return;
            }
            
            if (!file) {
                showError('Por favor seleccione un archivo');
                return;
            }
            
            // Mostrar información del archivo
            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
            console.log(`Subiendo archivo: ${file.name}, Tamaño: ${fileSizeMB} MB, Tipo: ${file.type}`);
            
            // Mostrar loading
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.html();
            submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Subiendo...').prop('disabled', true);
            
            // Enviar formulario
            const formData = new FormData(this);
            
            $.ajax({
                url: 'ajax/contenido.ajax.php?action=crear',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                timeout: 300000, // 5 minutos timeout
                success: function(response) {
                    submitBtn.html(originalText).prop('disabled', false);
                    
                    if (response.status === 'success') {
                        showSuccess(response.message);
                        $('#modalAgregarContenido').modal('hide');
                        $('#formAgregarContenido')[0].reset();
                        $('#previewContainer').hide();
                        cargarContenido();
                    } else {
                        showError(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    submitBtn.html(originalText).prop('disabled', false);
                    
                    if (status === 'timeout') {
                        showError('La subida tardó demasiado tiempo. Intente con un archivo más pequeño.');
                        return;
                    }
                    
                    // Manejar errores de parseo JSON
                    if (xhr.responseText) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            showError(response.message || 'Error al procesar la respuesta');
                        } catch (e) {
                            // Si no es JSON, mostrar el error crudo
                            console.error('Respuesta del servidor:', xhr.responseText);
                            if (xhr.responseText.includes('exceeds the limit')) {
                                showError('El archivo es demasiado grande para la configuración actual del servidor.');
                            } else {
                                showError('Error del servidor. Verifica la configuración de PHP.');
                            }
                        }
                    } else {
                        showError('Error de conexión: ' + error);
                    }
                }
            });
        });

        // Modificar el evento de eliminar contenido
        $(document).on('click', '.btn-eliminar-contenido', function() {
            const contenidoId = $(this).data('id');
            
            // Verificar si es el último contenido
            verificarUltimoContenido(function(totalContenido) {
                if (totalContenido <= 1) {
                    // Mostrar alerta especial para el último elemento
                    Swal.fire({
                        icon: 'warning',
                        title: 'No se puede eliminar',
                        html: `
                            <div class="text-start">
                                <p><strong>No se puede eliminar el último elemento de contenido.</strong></p>
                                <p>La televisión debe tener al menos un archivo para reproducir.</p>
                                <p class="mb-0">Por favor, agregue nuevo contenido antes de eliminar este archivo.</p>
                            </div>
                        `,
                        showCancelButton: false,
                        confirmButtonText: 'Entendido',
                        confirmButtonColor: '#3085d6'
                    });
                } else {
                    // Proceder con eliminación normal
                    idContenidoToDelete = contenidoId;
                    $('#modalConfirmarEliminar').modal('show');
                }
            });
        });

        // Confirmar eliminación
        $('#btnConfirmarEliminar').click(function() {
            if (idContenidoToDelete) {
                $.ajax({
                    url: 'ajax/contenido.ajax.php',
                    type: 'POST',
                    data: { 
                        action: 'eliminar',
                        id: idContenidoToDelete,
                        usuario_id: $('#usuario_id').val(),
                        television_id: televisionId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            showSuccess(response.message);
                            $('#modalConfirmarEliminar').modal('hide');
                            cargarContenido();
                        } else {
                            showError(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        showError('Error al eliminar contenido: ' + error);
                    }
                });
            }
        });

        // Función para mostrar errores
        function showError(message) {
            $.notify({
                icon: 'icon-alert',
                title: 'Error',
                message: message,
            },{
                type: 'danger',
                placement: {
                    from: "bottom",
                    align: "right"
                },
                time: 1000,
            });
        }

        // Función para mostrar éxito
        function showSuccess(message) {
            $.notify({
                icon: 'icon-check',
                title: 'Éxito',
                message: message,
            },{
                type: 'success',
                placement: {
                    from: "bottom",
                    align: "right"
                },
                time: 1000,
            });
        }

        // Función para verificar si es el último contenido
        function verificarUltimoContenido(callback) {
            $.ajax({
                url: 'ajax/contenido.ajax.php',
                type: 'POST',
                data: { 
                    action: 'contar_contenido',
                    television_id: televisionId
                },
                dataType: 'json',
                success: function(response) {
                    callback(response.total);
                }
            });
        }

        // Inicializar
        cargarInfoTelevision();
        cargarContenido();
    });
</script>