<style>
    #tablaTelevisiones th, #tablaTelevisiones td {
        text-align: center;
        vertical-align: middle;
    }

    .btn-contenido-tv {
        background-color: #00b894;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 6px 10px;
        transition: background-color 0.3s, transform 0.2s;
    }

    .btn-contenido-tv:hover {
        background-color: #019874;
        transform: scale(1.08);
    }

    .btn-contenido-tv i {
        font-size: 16px;
    }


    .btn-group {
        display: flex;
        gap: 5px;
    }

    .badge-activo {
        background-color: #28a745;
    }

    .badge-inactivo {
        background-color: #dc3545;
    }

    .badge-conectado {
        background-color: #17a2b8;
    }

    .badge-desconectado {
        background-color: #6c757d;
    }

    .tv-detail-card {
        border-left: 4px solid #6777ef;
        margin-bottom: 15px;
    }

    .tv-detail-header {
        background-color: #f8f9fa;
        padding: 10px 15px;
        border-bottom: 1px solid #eee;
    }

    .tv-detail-body {
        padding: 15px;
    }

    .detail-row {
        display: flex;
        margin-bottom: 10px;
    }

    .detail-label {
        font-weight: 600;
        width: 180px;
        color: #555;
    }

    .detail-value {
        flex: 1;
    }

    .password-field {
        font-family: 'Courier New', monospace;
        background-color: #f8f9fa;
        border: 1px dashed #ccc;
    }
</style>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Administración de Televisiones</h3>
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
                    <a href="#">Sistema TV</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Televisiones</a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Gestión de PCs para Televisiones</h4>
                            <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#modalAgregarTV">
                                <i class="fa fa-plus"></i>
                                Agregar Televisión
                            </button>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <!-- Filtros -->
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <select id="filtroEstado" class="form-select">
                                    <option value="">Todos los estados</option>
                                    <option value="activo">Activas</option>
                                    <option value="inactivo">Inactivas</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" id="filtroBusqueda" class="form-control" placeholder="Buscar televisión...">
                            </div>
                        </div>

                        <!-- Tabla de Televisiones -->
                        <div class="table-responsive">
                            <table id="tablaTelevisiones" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Nombre PC</th>
                                        <th>Contraseña</th>
                                        <th>Descripción</th>
                                        <th>Estado</th>
                                        <th>Última Conexión</th>
                                        <th>IP Última Conexión</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Datos se llenarán con AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para agregar televisión -->
<div class="modal fade" id="modalAgregarTV" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Nueva Televisión</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formAgregarTV">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nombre de la PC *</label>
                        <input type="text" class="form-control" name="nombre_pc" id="nombre_pc" required 
                               placeholder="Ej: Cafeteria, Kiosko, etc.">
                        <small class="text-muted">Nombre único para identificar la PC de la televisión</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Contraseña *</label>
                        <input type="text" class="form-control password-field" name="contrasena" id="contrasena" required 
                               placeholder="Contraseña para autenticación">
                        <small class="text-muted">Contraseña que usará la PC para conectarse al sistema</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea class="form-control" name="descripcion" id="descripcion" rows="3" 
                                  placeholder="Descripción de la ubicación y uso de esta televisión..."></textarea>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="estado" id="estado" value="activo" checked>
                        <label class="form-check-label" for="estado">
                            Televisión activa
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Televisión</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para editar televisión -->
<div class="modal fade" id="modalEditarTV" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Televisión</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditarTV">
                <input type="hidden" name="id" id="edit_tv_id">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nombre de la PC *</label>
                        <input type="text" class="form-control" name="nombre_pc" id="edit_nombre_pc" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Contraseña *</label>
                        <input type="text" class="form-control password-field" name="contrasena" id="edit_contrasena" required>
                        <small class="text-muted">Dejar en blanco para mantener la contraseña actual</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea class="form-control" name="descripcion" id="edit_descripcion" rows="3"></textarea>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="estado" id="edit_estado" value="activo">
                        <label class="form-check-label" for="edit_estado">
                            Televisión activa
                        </label>
                    </div>
                    
                    <div class="mt-3 p-3 bg-light rounded">
                        <h6>Información de Conexión:</h6>
                        <div class="detail-row">
                            <div class="detail-label">Última Conexión:</div>
                            <div class="detail-value" id="edit_ultima_conexion">Nunca</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">IP Última Conexión:</div>
                            <div class="detail-value" id="edit_ip_ultima_conexion">No disponible</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para ver televisión -->
<div class="modal fade" id="modalVerTV" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles de la Televisión</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="tv-detail-card">
                    <div class="tv-detail-header">
                        <h6 class="mb-0">Información General</h6>
                    </div>
                    <div class="tv-detail-body">
                        <div class="detail-row">
                            <div class="detail-label">Nombre PC:</div>
                            <div class="detail-value" id="view_nombre_pc"></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Contraseña:</div>
                            <div class="detail-value">
                                <code class="password-field p-2 rounded" id="view_contrasena"></code>
                            </div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Descripción:</div>
                            <div class="detail-value" id="view_descripcion"></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Estado:</div>
                            <div class="detail-value" id="view_estado"></div>
                        </div>
                    </div>
                </div>
                
                <div class="tv-detail-card">
                    <div class="tv-detail-header">
                        <h6 class="mb-0">Información de Conexión</h6>
                    </div>
                    <div class="tv-detail-body">
                        <div class="detail-row">
                            <div class="detail-label">Última Conexión:</div>
                            <div class="detail-value" id="view_ultima_conexion"></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">IP Última Conexión:</div>
                            <div class="detail-value" id="view_ip_ultima_conexion"></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Fecha Creación:</div>
                            <div class="detail-value" id="view_created_at"></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Última Actualización:</div>
                            <div class="detail-value" id="view_updated_at"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación para eliminar -->
<div class="modal fade" id="modalConfirmarEliminarTV" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmar eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro que desea eliminar esta televisión? Esta acción no se puede deshacer y se eliminará todo el contenido asociado.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarEliminarTV">Eliminar</button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>
    
<script>
    $(document).ready(function() {
        let idTVToDelete = null;

        // Inicializar la tabla de televisiones
        var tablaTelevisiones = $('#tablaTelevisiones').DataTable({
            "ajax": {
                "url": "ajax/televisiones.ajax.php?action=listar",
                "dataSrc": ""
            },
            "columns": [
                { "data": "nombre_pc" },
                { 
                    "data": "contrasena",
                    "render": function(data) {
                        return '<code class="password-field p-1 rounded">' + data + '</code>';
                    }
                },
                { 
                    "data": "descripcion",
                    "render": function(data) {
                        return data || 'Sin descripción';
                    }
                },
                { 
                    "data": "estado",
                    "render": function(data, type, row) {
                        let badgeClass = data == 'activo' ? 'badge badge-activo' : 'badge badge-inactivo';
                        let texto = data == 'activo' ? 'Activa' : 'Inactiva';
                        return '<span class="' + badgeClass + '">' + texto + '</span>';
                    }
                },
                { 
                    "data": "ultima_conexion",
                    "render": function(data) {
                        if (!data) return '<span class="badge badge-desconectado">Nunca</span>';
                        return new Date(data).toLocaleString();
                    }
                },
                { 
                    "data": "ip_ultima_conexion",
                    "render": function(data) {
                        return data || 'No disponible';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return `
                            <div class="btn-group">
                                <button class="btn btn-sm btn-primary btn-ver-tv" data-id="${row.id}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning btn-editar-tv" data-id="${row.id}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-contenido-tv" data-id="${row.id}">
                                    <i class="fas fa-tv"></i>
                                </button>
                                <button class="btn btn-sm btn-danger btn-eliminar-tv" data-id="${row.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        `;
                    }
                }
            ],
            "language": {
                "url": "assets/js/Spanish.json"
            },
            "order": [[0, "asc"]]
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

        // Guardar nueva televisión
        $('#formAgregarTV').submit(function(e) {
            e.preventDefault();
            
            var formData = $(this).serialize();
            
            $.ajax({
                url: 'ajax/televisiones.ajax.php?action=crear',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        showSuccess(response.message);
                        $('#modalAgregarTV').modal('hide');
                        $('#formAgregarTV')[0].reset();
                        tablaTelevisiones.ajax.reload();
                    } else {
                        showError(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    showError('Error al agregar televisión: ' + error);
                }
            });
        });

        // Editar televisión - Cargar datos
        $(document).on('click', '.btn-editar-tv', function() {
            var id = $(this).data('id');
            
            $.ajax({
                url: 'ajax/televisiones.ajax.php',
                type: 'POST',
                data: { 
                    action: 'obtener',
                    id: id 
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        var tv = response.data;
                        
                        // Llenar formulario de edición
                        $('#edit_tv_id').val(tv.id);
                        $('#edit_nombre_pc').val(tv.nombre_pc);
                        $('#edit_contrasena').val('');
                        $('#edit_descripcion').val(tv.descripcion || '');
                        $('#edit_estado').prop('checked', tv.estado === 'activo');
                        
                        // Información de conexión
                        $('#edit_ultima_conexion').text(tv.ultima_conexion ? new Date(tv.ultima_conexion).toLocaleString() : 'Nunca');
                        $('#edit_ip_ultima_conexion').text(tv.ip_ultima_conexion || 'No disponible');
                        
                        $('#modalEditarTV').modal('show');
                    } else {
                        showError(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    showError('Error al obtener datos de la televisión: ' + error);
                }
            });
        });

        // Guardar cambios en edición
        $('#formEditarTV').submit(function(e) {
            e.preventDefault();
            
            var formData = $(this).serialize();
            
            $.ajax({
                url: 'ajax/televisiones.ajax.php?action=editar',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        showSuccess(response.message);
                        $('#modalEditarTV').modal('hide');
                        tablaTelevisiones.ajax.reload();
                    } else {
                        showError(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    showError('Error al editar televisión: ' + error);
                }
            });
        });

        // Ver detalles de la televisión
        $(document).on('click', '.btn-ver-tv', function() {
            var id = $(this).data('id');
            
            $.ajax({
                url: 'ajax/televisiones.ajax.php',
                type: 'POST',
                data: { 
                    action: 'obtener',
                    id: id 
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        var tv = response.data;
                        
                        // Llenar modal de visualización
                        $('#view_nombre_pc').text(tv.nombre_pc);
                        $('#view_contrasena').text(tv.contrasena);
                        $('#view_descripcion').text(tv.descripcion || 'Sin descripción');
                        $('#view_estado').html(tv.estado === 'activo' ? 
                            '<span class="badge badge-activo">Activa</span>' : 
                            '<span class="badge badge-inactivo">Inactiva</span>');
                        $('#view_ultima_conexion').text(tv.ultima_conexion ? new Date(tv.ultima_conexion).toLocaleString() : 'Nunca');
                        $('#view_ip_ultima_conexion').text(tv.ip_ultima_conexion || 'No disponible');
                        $('#view_created_at').text(new Date(tv.created_at).toLocaleString());
                        $('#view_updated_at').text(new Date(tv.updated_at).toLocaleString());
                        
                        $('#modalVerTV').modal('show');
                    } else {
                        showError(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    showError('Error al obtener datos de la televisión: ' + error);
                }
            });
        });

        // Ver contenido de la televisión
        $(document).on('click', '.btn-contenido-tv', function() {
            var id = $(this).data('id'); // Obtener el ID del botón
            window.location.href = 'index.php?ruta=contenido&id=' + id; // Redireccionar con el ID en la URL
        });


        // Eliminar televisión con confirmación
        $(document).on('click', '.btn-eliminar-tv', function() {
            idTVToDelete = $(this).data('id');
            $('#modalConfirmarEliminarTV').modal('show');
        });

        // Confirmar eliminación
        $('#btnConfirmarEliminarTV').click(function() {
            if (idTVToDelete) {
                $.ajax({
                    url: 'ajax/televisiones.ajax.php',
                    type: 'POST',
                    data: { 
                        action: 'eliminar',
                        id: idTVToDelete 
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            showSuccess(response.message);
                            $('#modalConfirmarEliminarTV').modal('hide');
                            tablaTelevisiones.ajax.reload();
                        } else {
                            showError(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        showError('Error al eliminar televisión: ' + error);
                    }
                });
            }
        });

        // Filtros
        $('#filtroEstado').change(function() {
            tablaTelevisiones.ajax.url('ajax/televisiones.ajax.php?action=listar&estado=' + $(this).val()).load();
        });

        $('#filtroBusqueda').on('keyup', function() {
            tablaTelevisiones.search($(this).val()).draw();
        });

        // Exportar
        $('#btnExportar').click(function() {
            // Implementar lógica de exportación
            alert('Funcionalidad de exportación en desarrollo');
        });

        // Ajustar tabla al redimensionar
        $(window).on('resize', function() {
            tablaTelevisiones.columns.adjust().draw();
        });
    });
</script>