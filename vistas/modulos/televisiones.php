<?php 
    $usuario_id = $_SESSION["id"];
    $usuario_perfil = $_SESSION["perfil"];
    $es_admin = ($usuario_perfil == 'Administrador');
?>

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

    .btn-contenido-tv:disabled {
        background-color: #95a5a6;
        cursor: not-allowed;
        transform: none;
    }

    .btn-contenido-tv:disabled:hover {
        background-color: #95a5a6;
        transform: none;
    }

    .btn-contenido-tv i {
        font-size: 16px;
    }

    .btn-asignar-usuarios {
        background-color: #6c5ce7;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 6px 10px;
        transition: background-color 0.3s, transform 0.2s;
    }

    .btn-asignar-usuarios:hover {
        background-color: #5b4bc4;
        transform: scale(1.08);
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

    .list-group-usuarios {
        max-height: 400px;
        overflow-y: auto;
    }
    
    /* =========================
       MEJORA: Alineación y separación botón-texto
       ========================= */
    .usuario-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 12px;
        border-bottom: 1px solid #eee;
        transition: background-color 0.2s;
    }
    
    .usuario-item:last-child {
        border-bottom: none;
    }
    
    .usuario-item:hover {
        background-color: #f8f9fa;
    }

    .usuario-item button {
        margin-left: 10px;
    }
    
    .asignado-badge {
        background-color: #28a745;
        color: white;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 11px;
    }
    
    .btn-agregar-acceso {
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        transition: all 0.2s;
    }
    
    .btn-agregar-acceso:hover {
        background-color: #218838;
        transform: scale(1.05);
    }
    
    .btn-quitar-acceso {
        background-color: #dc3545;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        transition: all 0.2s;
    }
    
    .btn-quitar-acceso:hover {
        background-color: #c82333;
        transform: scale(1.05);
    }
    
    .buscador-usuarios {
        margin-bottom: 15px;
    }
    
    .buscador-usuarios input {
        border-radius: 20px;
        padding: 8px 15px;
        border: 1px solid #ddd;
    }
    
    .resultado-busqueda {
        font-size: 12px;
        color: #666;
        margin-top: 5px;
    }

    /* =========================
       NUEVO: Bordes redondeados modal y cards
       ========================= */

    .modal-content {
        border-radius: 15px;
    }

    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .card-header {
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }

    .modal-footer .btn {
        margin-left: 6px;
    }

</style>

<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Gestion de PCs para Televisiones</h4>
                            <?php if ($es_admin): ?>
                            <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#modalAgregarTV">
                                <i class="fa fa-plus"></i>
                                Agregar Television
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <select id="filtroEstado" class="form-select">
                                    <option value="">Todos los estados</option>
                                    <option value="activo">Activas</option>
                                    <option value="inactivo">Inactivas</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" id="filtroBusqueda" class="form-control" placeholder="Buscar television...">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="tablaTelevisiones" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Nombre PC</th>
                                        <th>Contrasena</th>
                                        <th>Descripcion</th>
                                        <th>Estado</th>
                                        <?php if ($es_admin): ?>
                                        <th>Ultima Conexion</th>
                                        <th>IP Ultima Conexion</th>
                                        <?php endif; ?>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($es_admin): ?>
<div class="modal fade" id="modalAgregarTV" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Nueva Television</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formAgregarTV">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nombre de la PC *</label>
                        <input type="text" class="form-control" name="nombre_pc" id="nombre_pc" required 
                               placeholder="Ej: Cafeteria, Kiosko, etc.">
                        <small class="text-muted">Nombre unico para identificar la PC de la television</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Contrasena *</label>
                        <input type="text" class="form-control password-field" name="contrasena" id="contrasena" required 
                               placeholder="Contrasena para autenticacion">
                        <small class="text-muted">Contrasena que usara la PC para conectarse al sistema</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Descripcion</label>
                        <textarea class="form-control" name="descripcion" id="descripcion" rows="3" 
                                  placeholder="Descripcion de la ubicacion y uso de esta television..."></textarea>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="estado" id="estado" value="activo" checked>
                        <label class="form-check-label" for="estado">
                            Television activa
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Television</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditarTV" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Television</h5>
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
                        <label>Contrasena *</label>
                        <input type="text" class="form-control password-field" name="contrasena" id="edit_contrasena">
                        <small class="text-muted">Dejar en blanco para mantener la contrasena actual</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Descripcion</label>
                        <textarea class="form-control" name="descripcion" id="edit_descripcion" rows="3"></textarea>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="estado" id="edit_estado" value="activo">
                        <label class="form-check-label" for="edit_estado">
                            Television activa
                        </label>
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

<div class="modal fade" id="modalVerTV" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles de la Television</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="tv-detail-card">
                    <div class="tv-detail-header">
                        <h6 class="mb-0">Informacion General</h6>
                    </div>
                    <div class="tv-detail-body">
                        <div class="detail-row">
                            <div class="detail-label">Nombre PC:</div>
                            <div class="detail-value" id="view_nombre_pc"></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Contrasena:</div>
                            <div class="detail-value">
                                <code class="password-field p-2 rounded" id="view_contrasena"></code>
                            </div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Descripcion:</div>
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
                        <h6 class="mb-0">Informacion de Conexion</h6>
                    </div>
                    <div class="tv-detail-body">
                        <div class="detail-row">
                            <div class="detail-label">Ultima Conexion:</div>
                            <div class="detail-value" id="view_ultima_conexion"></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">IP Ultima Conexion:</div>
                            <div class="detail-value" id="view_ip_ultima_conexion"></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Fecha Creacion:</div>
                            <div class="detail-value" id="view_created_at"></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Ultima Actualizacion:</div>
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

<div class="modal fade" id="modalAsignarUsuarios" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Gestionar Acceso a Television</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="asignar_tv_id">
                <input type="hidden" id="asignar_tv_nombre">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0">Agregar Usuarios</h6>
                            </div>
                            <div class="card-body">
                                <div class="buscador-usuarios">
                                    <input type="text" id="buscadorUsuarios" class="form-control" placeholder="Escriba el nombre del usuario...">
                                    <div class="resultado-busqueda" id="resultadoBusqueda"></div>
                                </div>
                                <div class="list-group-usuarios" id="listaUsuariosDisponibles">
                                    <div class="text-center py-3 text-muted">
                                        <i class="fas fa-search"></i> Escriba para buscar usuarios
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0">Usuarios con Acceso</h6>
                            </div>
                            <div class="card-body">
                                <div class="list-group-usuarios" id="listaUsuariosAsignados">
                                    <div class="text-center py-3">
                                        <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                                        Cargando...
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Listo</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalConfirmarEliminarTV" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmar eliminacion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Esta seguro que desea eliminar esta television? Esta accion no se puede deshacer y se eliminara todo el contenido asociado.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarEliminarTV">Eliminar</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
<script>
$(document).ready(function() {
    let idTVToDelete = null;
    var esAdmin = <?php echo json_encode($es_admin); ?>;
    var usuarioId = <?php echo json_encode($usuario_id); ?>;
    var usuarioPerfil = <?php echo json_encode($usuario_perfil); ?>;
    var timeoutBusqueda;

    var columns = [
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
                return data || 'Sin descripcion';
            }
        },
        { 
            "data": "estado",
            "render": function(data, type, row) {
                let badgeClass = data == 'activo' ? 'badge badge-activo' : 'badge badge-inactivo';
                let texto = data == 'activo' ? 'Activa' : 'Inactiva';
                return '<span class="' + badgeClass + '">' + texto + '</span>';
            }
        }
    ];
    
    if (esAdmin) {
        columns.push(
            { 
                "data": "ultima_conexion",
                "render": function(data) {
                    if (!data || data == '0000-00-00 00:00:00') return '<span class="badge badge-desconectado">Nunca</span>';
                    return new Date(data).toLocaleString();
                }
            },
            { 
                "data": "ip_ultima_conexion",
                "render": function(data) {
                    return data || 'No disponible';
                }
            }
        );
    }
    
    columns.push({
        "data": null,
        "render": function(data, type, row) {
            let botones = `<div class="btn-group">`;
            
            if (row.estado == 'activo') {
                botones += `
                    <button class="btn btn-sm btn-contenido-tv" data-id="${row.id}" data-estado="${row.estado}">
                        <i class="fas fa-tv"></i>
                    </button>
                `;
            } else {
                botones += `
                    <button class="btn btn-sm btn-contenido-tv" data-id="${row.id}" data-estado="${row.estado}" disabled style="background-color:#95a5a6; cursor:not-allowed;" 
                            onclick="mostrarAlertaInactiva()">
                        <i class="fas fa-tv"></i>
                    </button>
                `;
            }

            if (esAdmin) {
                botones += `
                    <button class="btn btn-sm btn-asignar-usuarios" data-id="${row.id}" data-nombre="${row.nombre_pc}">
                        <i class="fas fa-users"></i>
                    </button>
                    <button class="btn btn-sm btn-warning btn-editar-tv" data-id="${row.id}">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger btn-eliminar-tv" data-id="${row.id}">
                        <i class="fas fa-trash"></i>
                    </button>
                `;
            }
            
            botones += `</div>`;
            return botones;
        }
    });

    var tablaTelevisiones = $('#tablaTelevisiones').DataTable({
        "ajax": {
            "url": "ajax/televisiones.ajax.php?action=listar",
            "type": "POST",
            "data": function(d) {
                d.usuario_id = usuarioId;
                d.usuario_perfil = usuarioPerfil;
                d.estado = $('#filtroEstado').val();
            },
            "dataSrc": ""
        },
        "columns": columns,
        "language": {
            "url": "assets/js/Spanish.json"
        },
        "order": [[0, "asc"]]
    });

    window.mostrarAlertaInactiva = function() {
        Swal.fire({
            icon: 'warning',
            title: 'Television Desactivada',
            html: `
                <div class="text-start">
                    <p><strong>Esta television se encuentra desactivada.</strong></p>
                    <p>No es posible acceder al contenido porque la television esta en estado inactivo.</p>
                    <p class="mb-0">Por favor, contacte al administrador para activar esta television.</p>
                </div>
            `,
            confirmButtonText: 'Entendido',
            confirmButtonColor: '#3085d6'
        });
    };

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

    function showSuccess(message) {
        $.notify({
            icon: 'icon-check',
            title: 'Exito',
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

    <?php if ($es_admin): ?>
    $('#formAgregarTV').submit(function(e) {
        e.preventDefault();
        
        var formData = $(this).serialize();
        formData += '&usuario_id=' + usuarioId;
        formData += '&usuario_perfil=' + usuarioPerfil;
        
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
                showError('Error al agregar television: ' + error);
            }
        });
    });

    $(document).on('click', '.btn-editar-tv', function() {
        var id = $(this).data('id');
        
        $.ajax({
            url: 'ajax/televisiones.ajax.php',
            type: 'POST',
            data: { 
                action: 'obtener',
                id: id,
                usuario_id: usuarioId,
                usuario_perfil: usuarioPerfil
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var tv = response.data;
                    
                    $('#edit_tv_id').val(tv.id);
                    $('#edit_nombre_pc').val(tv.nombre_pc);
                    $('#edit_contrasena').val('');
                    $('#edit_descripcion').val(tv.descripcion || '');
                    $('#edit_estado').prop('checked', tv.estado === 'activo');
                    $('#edit_ultima_conexion').text(tv.ultima_conexion && tv.ultima_conexion != '0000-00-00 00:00:00' ? new Date(tv.ultima_conexion).toLocaleString() : 'Nunca');
                    $('#edit_ip_ultima_conexion').text(tv.ip_ultima_conexion || 'No disponible');
                    
                    $('#modalEditarTV').modal('show');
                } else {
                    showError(response.message);
                }
            },
            error: function(xhr, status, error) {
                showError('Error al obtener datos de la television: ' + error);
            }
        });
    });

    $('#formEditarTV').submit(function(e) {
        e.preventDefault();
        
        var formData = $(this).serialize();
        formData += '&usuario_id=' + usuarioId;
        formData += '&usuario_perfil=' + usuarioPerfil;
        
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
                showError('Error al editar television: ' + error);
            }
        });
    });

    $(document).on('click', '.btn-ver-tv', function() {
        var id = $(this).data('id');
        
        $.ajax({
            url: 'ajax/televisiones.ajax.php',
            type: 'POST',
            data: { 
                action: 'obtener',
                id: id,
                usuario_id: usuarioId,
                usuario_perfil: usuarioPerfil
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var tv = response.data;
                    
                    $('#view_nombre_pc').text(tv.nombre_pc);
                    $('#view_contrasena').text(tv.contrasena);
                    $('#view_descripcion').text(tv.descripcion || 'Sin descripcion');
                    $('#view_estado').html(tv.estado === 'activo' ? 
                        '<span class="badge badge-activo">Activa</span>' : 
                        '<span class="badge badge-inactivo">Inactiva</span>');
                    $('#view_ultima_conexion').text(tv.ultima_conexion && tv.ultima_conexion != '0000-00-00 00:00:00' ? new Date(tv.ultima_conexion).toLocaleString() : 'Nunca');
                    $('#view_ip_ultima_conexion').text(tv.ip_ultima_conexion || 'No disponible');
                    $('#view_created_at').text(new Date(tv.created_at).toLocaleString());
                    $('#view_updated_at').text(new Date(tv.updated_at).toLocaleString());
                    
                    $('#modalVerTV').modal('show');
                } else {
                    showError(response.message);
                }
            },
            error: function(xhr, status, error) {
                showError('Error al obtener datos de la television: ' + error);
            }
        });
    });

    function cargarUsuariosAsignados(tvId) {
        $('#listaUsuariosAsignados').html(`
            <div class="text-center py-3">
                <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                Cargando...
            </div>
        `);
        
        $.ajax({
            url: 'ajax/televisiones.ajax.php',
            type: 'POST',
            data: { 
                action: 'obtener_usuarios_asignados',
                television_id: tvId,
                usuario_perfil: usuarioPerfil
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    if (!response.data || response.data.length === 0) {
                        $('#listaUsuariosAsignados').html('<div class="alert alert-info text-center">No hay usuarios con acceso a esta television</div>');
                        return;
                    }
                    
                    var html = '<div class="list-group">';
                    response.data.forEach(function(usuario) {
                        html += `
                            <div class="list-group-item usuario-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>${usuario.nombre}</strong><br>
                                        <small class="text-muted">@${usuario.usuario} - ${usuario.perfil}</small>
                                    </div>
                                    <button class="btn-quitar-acceso" data-id="${usuario.id}" data-nombre="${usuario.nombre}">
                                        <i class="fas fa-times"></i> Quitar
                                    </button>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    $('#listaUsuariosAsignados').html(html);
                } else {
                    $('#listaUsuariosAsignados').html('<div class="alert alert-danger text-center">' + response.message + '</div>');
                }
            },
            error: function() {
                $('#listaUsuariosAsignados').html('<div class="alert alert-danger text-center">Error al cargar usuarios</div>');
            }
        });
    }
    
    function buscarUsuariosDisponibles(tvId, busqueda) {
        if (busqueda.length < 1) {
            $('#listaUsuariosDisponibles').html(`
                <div class="text-center py-3 text-muted">
                    <i class="fas fa-search"></i> Escriba para buscar usuarios
                </div>
            `);
            return;
        }
        
        $('#listaUsuariosDisponibles').html(`
            <div class="text-center py-3">
                <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                Buscando...
            </div>
        `);
        
        $.ajax({
            url: 'ajax/televisiones.ajax.php?action=buscar_usuarios_disponibles&television_id=' + tvId + '&busqueda=' + encodeURIComponent(busqueda) + '&usuario_perfil=' + usuarioPerfil,
            type: 'GET',
            dataType: 'json',
            success: function(usuarios) {
                if (!usuarios || usuarios.length === 0) {
                    $('#listaUsuariosDisponibles').html('<div class="alert alert-warning text-center">No se encontraron usuarios</div>');
                    return;
                }
                
                var html = '<div class="list-group">';
                usuarios.forEach(function(usuario) {
                    html += `
                        <div class="list-group-item usuario-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>${usuario.nombre}</strong><br>
                                    <small class="text-muted">@${usuario.usuario} - ${usuario.perfil}</small>
                                </div>
                                <button class="btn-agregar-acceso" data-id="${usuario.id}" data-nombre="${usuario.nombre}">
                                    <i class="fas fa-plus"></i> Agregar
                                </button>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                $('#listaUsuariosDisponibles').html(html);
            },
            error: function() {
                $('#listaUsuariosDisponibles').html('<div class="alert alert-danger text-center">Error al buscar usuarios</div>');
            }
        });
    }
    
    $(document).on('click', '.btn-asignar-usuarios', function() {
        var tvId = $(this).data('id');
        var tvNombre = $(this).data('nombre');
        
        $('#asignar_tv_id').val(tvId);
        $('#asignar_tv_nombre').val(tvNombre);
        $('#modalAsignarUsuarios .modal-title').text('Gestionar Acceso: ' + tvNombre);
        
        $('#buscadorUsuarios').val('');
        $('#listaUsuariosDisponibles').html(`
            <div class="text-center py-3 text-muted">
                <i class="fas fa-search"></i> Escriba para buscar usuarios
            </div>
        `);
        
        cargarUsuariosAsignados(tvId);
        
        $('#modalAsignarUsuarios').modal('show');
    });
    
    $('#buscadorUsuarios').on('keyup', function() {
        var tvId = $('#asignar_tv_id').val();
        var busqueda = $(this).val();
        
        clearTimeout(timeoutBusqueda);
        timeoutBusqueda = setTimeout(function() {
            buscarUsuariosDisponibles(tvId, busqueda);
        }, 300);
    });
    
    $(document).on('click', '.btn-agregar-acceso', function() {
        var tvId = $('#asignar_tv_id').val();
        var usuarioAccesoId = $(this).data('id');
        var usuarioNombre = $(this).data('nombre');
        
        $.ajax({
            url: 'ajax/televisiones.ajax.php?action=agregar_usuario_acceso',
            type: 'POST',
            data: {
                television_id: tvId,
                usuario_acceso_id: usuarioAccesoId,
                usuario_id: usuarioId,
                usuario_perfil: usuarioPerfil
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showSuccess('Acceso agregado para: ' + usuarioNombre);
                    cargarUsuariosAsignados(tvId);
                    var busqueda = $('#buscadorUsuarios').val();
                    buscarUsuariosDisponibles(tvId, busqueda);
                } else {
                    showError(response.message);
                }
            },
            error: function() {
                showError('Error al agregar acceso');
            }
        });
    });
    
    $(document).on('click', '.btn-quitar-acceso', function() {
        var tvId = $('#asignar_tv_id').val();
        var usuarioAccesoId = $(this).data('id');
        var usuarioNombre = $(this).data('nombre');
        
        Swal.fire({
            title: '¿Quitar acceso?',
            text: `¿Esta seguro que desea quitar el acceso a "${usuarioNombre}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Si, quitar acceso',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/televisiones.ajax.php?action=quitar_usuario_acceso',
                    type: 'POST',
                    data: {
                        television_id: tvId,
                        usuario_acceso_id: usuarioAccesoId,
                        usuario_id: usuarioId,
                        usuario_perfil: usuarioPerfil
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            showSuccess('Acceso removido para: ' + usuarioNombre);
                            cargarUsuariosAsignados(tvId);
                            var busqueda = $('#buscadorUsuarios').val();
                            buscarUsuariosDisponibles(tvId, busqueda);
                        } else {
                            showError(response.message);
                        }
                    },
                    error: function() {
                        showError('Error al quitar acceso');
                    }
                });
            }
        });
    });
    
    $('#modalAsignarUsuarios').on('hidden.bs.modal', function() {
        $('#listaUsuariosDisponibles').empty();
        $('#listaUsuariosAsignados').empty();
        $('#buscadorUsuarios').val('');
    });

    $(document).on('click', '.btn-eliminar-tv', function() {
        idTVToDelete = $(this).data('id');
        $('#modalConfirmarEliminarTV').modal('show');
    });

    $('#btnConfirmarEliminarTV').click(function() {
        if (idTVToDelete) {
            $.ajax({
                url: 'ajax/televisiones.ajax.php',
                type: 'POST',
                data: { 
                    action: 'eliminar',
                    id: idTVToDelete,
                    usuario_id: usuarioId,
                    usuario_perfil: usuarioPerfil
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
                    showError('Error al eliminar television: ' + error);
                }
            });
        }
    });
    <?php endif; ?>

    $(document).on('click', '.btn-contenido-tv', function() {
        var id = $(this).data('id');
        var estado = $(this).data('estado');
        
        if (estado === 'inactivo') {
            mostrarAlertaInactiva();
        } else {
            window.location.href = 'index.php?ruta=contenido&id=' + id;
        }
    });

    $('#filtroEstado').change(function() {
        tablaTelevisiones.ajax.reload();
    });

    $('#filtroBusqueda').on('keyup', function() {
        tablaTelevisiones.search($(this).val()).draw();
    });

    $(window).on('resize', function() {
        tablaTelevisiones.columns.adjust().draw();
    });
});
</script>