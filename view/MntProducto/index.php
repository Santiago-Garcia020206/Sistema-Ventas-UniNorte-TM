<?php
$titulo = "Productos"; $menu_activo = "productos";
require_once("../partials/head.php");
$f = $_GET["estado"] ?? "activos";
if (!in_array($f, ["activos", "inactivos", "todos"], true)) { $f = "activos"; }
?>
    <div class="br-mainpanel">
      <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
          <a class="breadcrumb-item" href="../home/">Inicio</a>
          <span class="breadcrumb-item">Mantenimientos</span>
          <span class="breadcrumb-item active">Productos</span>
        </nav>
      </div>
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Productos</h4>
        <p class="mg-b-0">Desde esta ventana podrá dar mantenimiento a los productos</p>
      </div>

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Mantenimiento de Productos</h6>
          <div class="d-flex justify-content-between align-items-center flex-wrap mg-b-15">
            <button id="btnNuevo" class="btn btn-oblong btn-primary"><i class="fa fa-plus mg-r-5"></i> Nuevo Registro</button>
            <div class="d-flex align-items-center">
              <label class="mg-b-0 mg-r-10" for="filtroEstado">Mostrar:</label>
              <select id="filtroEstado" class="form-control wd-150">
                <option value="activos" <?php echo $f === 'activos' ? 'selected' : ''; ?>>Activos</option>
                <option value="inactivos" <?php echo $f === 'inactivos' ? 'selected' : ''; ?>>Inactivos</option>
                <option value="todos" <?php echo $f === 'todos' ? 'selected' : ''; ?>>Todos</option>
              </select>
            </div>
          </div>
          <div class="table-wrapper">
            <table id="producto_data" class="table display responsive nowrap">
              <thead>
                <tr>
                  <th class="wd-5p">#</th>
                  <th class="wd-25p">Nombre Producto</th>
                  <th class="wd-15p">Fecha de creación</th>
                  <th class="wd-15p">Fecha de modificación</th>
                  <th class="wd-15p">Fecha de eliminación</th>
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
    <script>var ESTADO_INICIAL = <?php echo json_encode($f); ?>;</script>
    <script src="mntproducto.js?v=<?php echo filemtime(__DIR__ . '/mntproducto.js'); ?>"></script>
  </body>
</html>
