<?php
$titulo = "Usuarios"; $menu_activo = "usuarios";
require_once("../partials/head.php");
?>
    <div class="br-mainpanel">
      <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
          <a class="breadcrumb-item" href="../home/">Inicio</a>
          <span class="breadcrumb-item">Mantenimientos</span>
          <span class="breadcrumb-item active">Usuarios</span>
        </nav>
      </div>
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Usuarios</h4>
        <p class="mg-b-0">Desde esta ventana podrá dar mantenimiento a los usuarios</p>
      </div>

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Mantenimiento de Usuarios</h6>
          <button id="btnNuevo" class="btn btn-oblong btn-primary mg-b-15"><i class="fa fa-plus mg-r-5"></i> Nuevo Registro</button>
          <div class="table-wrapper">
            <table id="usuario_data" class="table display responsive nowrap">
              <thead>
                <tr>
                  <th class="wd-5p">#</th>
                  <th class="wd-20p">Nombre</th>
                  <th class="wd-20p">Usuario (Sesión)</th>
                  <th class="wd-15p">Fecha de creación</th>
                  <th class="wd-15p">Fecha de modificación</th>
                  <th class="wd-10p">Estado</th>
                  <th class="wd-15p">Acciones</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <?php require_once("modalmantenimiento.php"); ?>
    <?php require_once("../partials/foot.php"); ?>
    <script src="mntusuario.js?v=<?php echo filemtime(__DIR__ . '/mntusuario.js'); ?>"></script>
  </body>
</html>
