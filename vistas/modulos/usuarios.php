<?php
  if ($_SESSION["perfil"] == "EHS" || $_SESSION["perfil"] == "") {
    echo '<script>
      window.location = "index.php?ruta=televisiones";
    </script>';
    return;
  }
?>

<style>
    /* Estilos para la tabla */
    #tablaUsuarios th, #tablaUsuarios td {
        text-align: center;
        vertical-align: middle;
    }

    .btn-group {
        display: flex;
        gap: 5px;
    }
    
    .profile-img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
</style>

<div class="container">
  <div class="page-inner">
    <div class="page-header">
      <h3 class="fw-bold mb-3">Administración de Usuarios</h3>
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
          <a href="#">Configuración</a>
        </li>
        <li class="separator">
          <i class="icon-arrow-right"></i>
        </li>
        <li class="nav-item">
          <a href="#">Usuarios</a>
        </li>
      </ul>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <div class="d-flex align-items-center">
              <h4 class="card-title">Listado de Usuarios</h4>
              <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#modalAgregarUsuario">
                <i class="fa fa-plus"></i>
                Agregar Usuario
              </button>
            </div>
          </div>
          
          <div class="card-body">
            <!-- Tabla de Usuarios -->
            <div class="table-responsive">
              <table id="tablaUsuarios" class="display table table-striped table-hover">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Foto</th>
                    <th>Perfil</th>
                    <th>Estado</th>
                    <th>Último login</th>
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

<!-- Modal para agregar usuario -->
<div class="modal fade" id="modalAgregarUsuario" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Agregar Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formAgregarUsuario" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="form-group">
            <label>Nombre completo</label>
            <input type="text" class="form-control" name="nuevoNombre" placeholder="Ingresar nombre" required>
          </div>
          
          <div class="form-group">
            <label>Usuario</label>
            <input type="text" class="form-control" name="nuevoUsuario" placeholder="Ingresar usuario" id="nuevoUsuario" required>
            <div id="usuarioError" class="text-danger" style="display:none;"></div>
          </div>
          
          <div class="form-group">
            <label>Contraseña</label>
            <input type="password" class="form-control" name="nuevoPassword" placeholder="Ingresar contraseña" required>
          </div>
          
          <div class="form-group">
            <label>Perfil de usuario</label>
            <select class="form-control" name="nuevoPerfil" required>
              <option value="">Seleccionar perfil</option>
              <option value="Administrador">Administrador</option>
              <option value="Usuario">Usuario</option>
            </select>
          </div>
          
          <div class="form-group">
            <label>Foto de perfil</label>
            <input type="file" class="form-control nuevaFoto" name="nuevaFoto" accept="image/jpeg,image/png">
            <p class="help-block">Peso máximo de la foto 2MB (JPEG o PNG)</p>
            <div class="text-center mt-2">
              <img src="vistas/img/usuarios/default/anonymous.png" class="img-thumbnail previsualizar" width="100px">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar usuario</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal para editar usuario -->
<div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formEditarUsuario" enctype="multipart/form-data">
        <input type="hidden" name="idUsuario" id="edit_id">
        <input type="hidden" name="passwordActual" id="passwordActual">
        <input type="hidden" name="fotoActual" id="fotoActual">
        <div class="modal-body">
          <div class="form-group">
            <label>Nombre completo</label>
            <input type="text" class="form-control" name="editarNombre" id="editarNombre" required>
          </div>
          
          <div class="form-group">
            <label>Usuario</label>
            <input type="text" class="form-control" name="editarUsuario" id="editarUsuario" readonly>
          </div>
          
          <div class="form-group">
            <label>Contraseña</label>
            <input type="password" class="form-control" name="editarPassword" placeholder="Dejar vacío para no cambiar">
          </div>
          
          <div class="form-group">
            <label>Perfil de usuario</label>
            <select class="form-control" name="editarPerfil" id="editarPerfil" required>
              <option value="Administrador">Administrador</option>
              <option value="Usuario">Usuario</option>
            </select>
          </div>
          
          <div class="form-group">
            <label>Foto de perfil</label>
            <input type="file" class="form-control nuevaFoto" name="editarFoto" accept="image/jpeg,image/png">
            <p class="help-block">Peso máximo de la foto 2MB (JPEG o PNG)</p>
            <div class="text-center mt-2">
              <img src="vistas/img/usuarios/default/anonymous.png" class="img-thumbnail previsualizarEditar" width="100px">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal para confirmar eliminación -->
<div class="modal fade" id="modalConfirmarEliminar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirmar Eliminación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>¿Está seguro que desea eliminar este usuario? Esta acción no se puede deshacer.</p>
        <input type="hidden" id="usuarioAEliminar">
        <input type="hidden" id="fotoAEliminar">
        <input type="hidden" id="nombreUsuarioAEliminar">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger" id="confirmarEliminar">Eliminar</button>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>
<script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

<script>
  $(document).ready(function() {
      // Inicializar la tabla de usuarios
      var tablaUsuarios = $('#tablaUsuarios').DataTable({
          "ajax": {
              "url": "ajax/usuarios.ajax.php?action=listar",
              "dataSrc": ""
          },
          "columns": [
              { "data": "contador" },
              { "data": "nombre" },
              { "data": "usuario" },
              { 
                  "data": "foto",
                  "render": function(data) {
                      if(data && data != "") {
                          return '<img src="'+data+'" class="profile-img">';
                      } else {
                          return '<img src="vistas/img/usuarios/default/anonymous.png" class="profile-img">';
                      }
                  }
              },
              { "data": "perfil" },
              { 
                  "data": "estado",
                  "render": function(data, type, row) {
                      if(data == 1) {
                          return '<button class="btn btn-success btn-xs btnActivar" data-id="'+row.id+'" data-estado="0">Activado</button>';
                      } else {
                          return '<button class="btn btn-danger btn-xs btnActivar" data-id="'+row.id+'" data-estado="1">Desactivado</button>';
                      }
                  }
              },
              { "data": "ultimo_login" },
              {
                  "data": null,
                  "render": function(data, type, row) {
                      return `
                          <div class="btn-group">
                              <button class="btn btn-warning btnEditarUsuario" data-id="${row.id}">
                                  <i class="fas fa-edit"></i>
                              </button>
                              <button class="btn btn-danger btnEliminarUsuario" data-id="${row.id}" data-foto="${row.foto}" data-usuario="${row.usuario}">
                                  <i class="fas fa-trash"></i>
                              </button>
                          </div>
                      `;
                  }
              }
          ],
          "language": {
              "url": "assets/js/Spanish.json"
          }
      });

      // Previsualización de imagen al seleccionar
      $(".nuevaFoto").change(function() {
          var imagen = this.files[0];
          
          // Validar formato y tamaño
          if(imagen["type"] != "image/jpeg" && imagen["type"] != "image/png") {
              $(this).val("");
              $.notify({
                  icon: 'icon-alert',
                  title: "Error",
                  message: "La imagen debe estar en formato JPG o PNG",
              },{
                  type: "danger",
                  placement: {
                      from: "bottom",
                      align: "right"
                  },
                  time: 1000,
              });
              return;
          } else if(imagen["size"] > 2000000) {
              $(this).val("");
              $.notify({
                  icon: 'icon-alert',
                  title: "Error",
                  message: "La imagen no debe pesar más de 2MB",
              },{
                  type: "danger",
                  placement: {
                      from: "bottom",
                      align: "right"
                  },
                  time: 1000,
              });
              return;
          }

          var datosImagen = new FileReader;
          datosImagen.readAsDataURL(imagen);

          $(datosImagen).on("load", function(event) {
              var rutaImagen = event.target.result;
              if($(this).closest('form').attr('id') == 'formAgregarUsuario') {
                  $(".previsualizar").attr("src", rutaImagen);
              } else {
                  $(".previsualizarEditar").attr("src", rutaImagen);
              }
          });
      });

      // Validar usuario existente
      $("#nuevoUsuario").on('change', function() {
          var usuario = $(this).val();
          
          if(usuario == "") {
              $("#usuarioError").hide();
              return;
          }
          
          $.ajax({
              url: "ajax/usuarios.ajax.php",
              method: "POST",
              data: { validarUsuario: usuario },
              dataType: "json",
              success: function(respuesta) {
                  if(respuesta) {
                      $("#usuarioError").text("Este usuario ya existe").show();
                      $("#nuevoUsuario").val("");
                  } else {
                      $("#usuarioError").hide();
                  }
              }
          });
      });

      // Agregar nuevo usuario
      $("#formAgregarUsuario").submit(function(e) {
          e.preventDefault();
          
          var formData = new FormData(this);
          
          $.ajax({
              url: "ajax/usuarios.ajax.php?action=crear",
              type: "POST",
              data: formData,
              processData: false,
              contentType: false,
              dataType: "json",
              success: function(response) {
                  if(response.status == "success") {
                      $.notify({
                          icon: 'icon-check',
                          title: "Éxito",
                          message: response.message,
                      },{
                          type: "success",
                          placement: {
                              from: "bottom",
                              align: "right"
                          },
                          time: 1000,
                      });
                      
                      $("#modalAgregarUsuario").modal("hide");
                      $("#formAgregarUsuario")[0].reset();
                      $(".previsualizar").attr("src", "vistas/img/usuarios/default/anonymous.png");
                      tablaUsuarios.ajax.reload();
                  } else {
                      $.notify({
                          icon: 'icon-alert',
                          title: "Error",
                          message: response.message,
                      },{
                          type: "danger",
                          placement: {
                              from: "bottom",
                              align: "right"
                          },
                          time: 1000,
                      });
                  }
              },
              error: function(xhr, status, error) {
                  $.notify({
                      icon: 'icon-alert',
                      title: "Error",
                      message: "Error al agregar usuario: " + error,
                  },{
                      type: "danger",
                      placement: {
                          from: "bottom",
                          align: "right"
                      },
                      time: 1000,
                  });
              }
          });
      });

      // Editar usuario - Abrir modal
      $(document).on('click', '.btnEditarUsuario', function() {
          var idUsuario = $(this).data('id');
          
          $.ajax({
              url: "ajax/usuarios.ajax.php?action=obtener",
              type: "POST",
              data: { idUsuario: idUsuario },
              dataType: "json",
              success: function(response) {
                  $("#edit_id").val(response.id);
                  $("#editarNombre").val(response.nombre);
                  $("#editarUsuario").val(response.usuario);
                  $("#passwordActual").val(response.password);
                  $("#editarPerfil").val(response.perfil);
                  $("#fotoActual").val(response.foto);
                  
                  if(response.foto && response.foto != "") {
                      $(".previsualizarEditar").attr("src", response.foto);
                  } else {
                      $(".previsualizarEditar").attr("src", "vistas/img/usuarios/default/anonymous.png");
                  }
                  
                  $("#modalEditarUsuario").modal("show");
              },
              error: function(xhr, status, error) {
                  $.notify({
                      icon: 'icon-alert',
                      title: "Error",
                      message: "Error al obtener datos del usuario: " + error,
                  },{
                      type: "danger",
                      placement: {
                          from: "bottom",
                          align: "right"
                      },
                      time: 1000,
                  });
              }
          });
      });

      // Guardar cambios en edición
      $("#formEditarUsuario").submit(function(e) {
          e.preventDefault();
          
          var formData = new FormData(this);
          
          $.ajax({
              url: "ajax/usuarios.ajax.php?action=editar",
              type: "POST",
              data: formData,
              processData: false,
              contentType: false,
              dataType: "json",
              success: function(response) {
                  if(response.status == "success") {
                      $.notify({
                          icon: 'icon-check',
                          title: "Éxito",
                          message: response.message,
                      },{
                          type: "success",
                          placement: {
                              from: "bottom",
                              align: "right"
                          },
                          time: 1000,
                      });
                      
                      $("#modalEditarUsuario").modal("hide");
                      tablaUsuarios.ajax.reload();
                  } else {
                      $.notify({
                          icon: 'icon-alert',
                          title: "Error",
                          message: response.message,
                      },{
                          type: "danger",
                          placement: {
                              from: "bottom",
                              align: "right"
                          },
                          time: 1000,
                      });
                  }
              },
              error: function(xhr, status, error) {
                  $.notify({
                      icon: 'icon-alert',
                      title: "Error",
                      message: "Error al editar usuario: " + error,
                  },{
                      type: "danger",
                      placement: {
                          from: "bottom",
                          align: "right"
                      },
                      time: 1000,
                  });
              }
          });
      });

      // Activar/Desactivar usuario
      $(document).on('click', '.btnActivar', function() {
          var idUsuario = $(this).data('id');
          var estado = $(this).data('estado');
          
          $.ajax({
              url: "ajax/usuarios.ajax.php",
              type: "POST",
              data: { 
                  activarId: idUsuario,
                  activarUsuario: estado
              },
              dataType: "json",
              success: function(response) {
                  if(response.status == "success") {
                      $.notify({
                          icon: 'icon-check',
                          title: "Éxito",
                          message: response.message,
                      },{
                          type: "success",
                          placement: {
                              from: "bottom",
                              align: "right"
                          },
                          time: 1000,
                      });
                      
                      tablaUsuarios.ajax.reload();
                  } else {
                      $.notify({
                          icon: 'icon-alert',
                          title: "Error",
                          message: response.message,
                      },{
                          type: "danger",
                          placement: {
                              from: "bottom",
                              align: "right"
                          },
                          time: 1000,
                      });
                  }
              },
              error: function(xhr, status, error) {
                  $.notify({
                      icon: 'icon-alert',
                      title: "Error",
                      message: "Error al cambiar estado del usuario: " + error,
                  },{
                      type: "danger",
                      placement: {
                          from: "bottom",
                          align: "right"
                      },
                      time: 1000,
                  });
              }
          });
      });

      // Eliminar usuario - Abrir modal de confirmación
      $(document).on('click', '.btnEliminarUsuario', function() {
          var id = $(this).data('id');
          var foto = $(this).data('foto');
          var usuario = $(this).data('usuario');
          
          $("#usuarioAEliminar").val(id);
          $("#fotoAEliminar").val(foto);
          $("#nombreUsuarioAEliminar").val(usuario);
          
          $("#modalConfirmarEliminar").modal("show");
      });

      // Confirmar eliminación de usuario
      $("#confirmarEliminar").click(function() {
          var id = $("#usuarioAEliminar").val();
          var foto = $("#fotoAEliminar").val();
          var usuario = $("#nombreUsuarioAEliminar").val();
          
          $.ajax({
              url: "ajax/usuarios.ajax.php?action=eliminar",
              type: "POST",
              data: { 
                  idUsuario: id,
                  fotoUsuario: foto,
                  usuario: usuario
              },
              dataType: "json",
              success: function(response) {
                  if(response.status == "success") {
                      $.notify({
                          icon: 'icon-check',
                          title: "Éxito",
                          message: response.message,
                      },{
                          type: "success",
                          placement: {
                              from: "bottom",
                              align: "right"
                          },
                          time: 1000,
                      });
                      
                      $("#modalConfirmarEliminar").modal("hide");
                      tablaUsuarios.ajax.reload();
                  } else {
                      $.notify({
                          icon: 'icon-alert',
                          title: "Error",
                          message: response.message,
                      },{
                          type: "danger",
                          placement: {
                              from: "bottom",
                              align: "right"
                          },
                          time: 1000,
                      });
                  }
              },
              error: function(xhr, status, error) {
                  $.notify({
                      icon: 'icon-alert',
                      title: "Error",
                      message: "Error al eliminar usuario: " + error,
                  },{
                      type: "danger",
                      placement: {
                          from: "bottom",
                          align: "right"
                      },
                      time: 1000,
                  });
              }
          });
      });

      // Rezise de la tabla
      $(window).on('resize', function() {
          tablaUsuarios.columns.adjust().draw();
      });
  });
</script>