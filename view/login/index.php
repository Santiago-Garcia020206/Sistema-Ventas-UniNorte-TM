<?php
require_once("../../config/conexion.php");
require_once("../../config/auth.php");
require_once("../../model/Usuario.php");
if (esta_logueado()) { header('Location: ../home/'); exit; }
// Solo en el primer uso (sin usuarios activos) se ofrece crear el primer usuario desde la aplicación
$u = new Usuario();
$sin_usuarios = ($u->count_activos() === 0);
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="<?php echo csrf_token(); ?>">
    <title>Sistema Ventas | Iniciar sesión</title>
    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/bracket.css">
  </head>
  <body>
    <div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">
      <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">
        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal">[</span> VENTAS <span class="tx-normal">]</span></div>
        <div class="tx-center mg-b-40">Sistema de Ventas &middot; Inicio de Sesión</div>

        <form id="login_form" autocomplete="off">
          <div class="form-group">
            <input type="text" class="form-control" id="usu_sesion" name="usu_sesion" placeholder="Usuario (nombre de sesión)" required>
          </div>
          <div class="form-group">
            <div class="input-group">
              <input type="password" class="form-control" id="usu_clave" name="usu_clave" placeholder="Contraseña" required>
              <span class="input-group-btn">
                <button type="button" class="btn btn-default" id="btnVerClave" title="Mostrar/ocultar"><i class="fa fa-eye"></i></button>
              </span>
            </div>
          </div>
          <button type="submit" class="btn btn-info btn-block">Iniciar Sesión</button>
        </form>

        <?php if ($sin_usuarios): ?>
        <div class="mg-t-30 tx-center tx-12">
          Aún no hay usuarios registrados.<br>
          <a href="#" id="lnkPrimerUsuario" class="tx-info">Crear primer usuario</a>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($sin_usuarios): ?>
    <div id="modalprimero" class="modal fade" data-backdrop="static">
      <div class="modal-dialog"><div class="modal-content">
        <form id="primero_form" autocomplete="off">
          <div class="modal-header"><h4 class="modal-title">Crear primer usuario</h4></div>
          <div class="modal-body">
            <div class="form-group"><label class="form-label">Nombre *</label>
              <input type="text" class="form-control" name="usu_nom" maxlength="150" required></div>
            <div class="form-group"><label class="form-label">Usuario (Sesión) *</label>
              <input type="text" class="form-control" name="usu_sesion" maxlength="150" required></div>
            <div class="form-group"><label class="form-label">Contraseña * (mínimo 6)</label>
              <input type="password" class="form-control" name="usu_clave" autocomplete="new-password" required></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
          </div>
        </form>
      </div></div>
    </div>
    <?php endif; ?>

    <script src="../../public/lib/jquery/jquery.js"></script>
    <script>$.ajaxSetup({headers: {"X-CSRF-Token": $("meta[name=csrf-token]").attr("content")}});</script>
    <script src="../../public/lib/popper.js/popper.js"></script>
    <script src="../../public/lib/bootstrap/bootstrap.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="login.js?v=<?php echo filemtime(__DIR__ . '/login.js'); ?>"></script>
  </body>
</html>
