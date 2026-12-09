<?php
$titulo = "Dashboard"; $menu_activo = "home";
require_once("../partials/head.php");
require_once("../../model/Producto.php");

// Valores obtenidos de la base de datos (consulta SQL)
$p = new Producto();
$st = $p->get_estadisticas();
$activos = (int)$st["activos"]; $inactivos = (int)$st["inactivos"]; $total = (int)$st["total"];
$ultimos = $p->get_ultimos(5);
$pct_act = $total > 0 ? round($activos * 100 / $total) : 0;
$pct_ina = $total > 0 ? 100 - $pct_act : 0;
?>
    <div class="br-mainpanel">
      <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
          <a class="breadcrumb-item" href="../home/">Inicio</a>
          <span class="breadcrumb-item active">Dashboard</span>
        </nav>
      </div>
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Dashboard</h4>
        <p class="mg-b-0">Bienvenido/a, <strong><?php echo $nom_usuario; ?></strong></p>
      </div>

      <div class="br-pagebody">
        <div class="row row-sm">
          <div class="col-sm-6 col-xl-4">
            <a href="../MntProducto/?estado=activos" class="d-block"><div class="bg-teal rounded overflow-hidden"><div class="pd-25 d-flex align-items-center">
              <i class="ion ion-cube tx-60 lh-0 tx-white op-7"></i>
              <div class="mg-l-20">
                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos Activos</p>
                <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1" id="cardActivos"><?php echo $activos; ?></p>
              </div>
            </div></div></a>
          </div>
          <div class="col-sm-6 col-xl-4 mg-t-20 mg-sm-t-0">
            <a href="../MntProducto/?estado=inactivos" class="d-block"><div class="bg-danger rounded overflow-hidden"><div class="pd-25 d-flex align-items-center">
              <i class="ion ion-cube tx-60 lh-0 tx-white op-7"></i>
              <div class="mg-l-20">
                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos Inactivos</p>
                <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1" id="cardInactivos"><?php echo $inactivos; ?></p>
              </div>
            </div></div></a>
          </div>
          <div class="col-sm-6 col-xl-4 mg-t-20 mg-xl-t-0">
            <a href="../MntProducto/?estado=todos" class="d-block"><div class="bg-primary rounded overflow-hidden"><div class="pd-25 d-flex align-items-center">
              <i class="ion ion-stats-bars tx-60 lh-0 tx-white op-7"></i>
              <div class="mg-l-20">
                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Total de Productos</p>
                <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1" id="cardTotal"><?php echo $total; ?></p>
              </div>
            </div></div></a>
          </div>
        </div>

        <div class="row row-sm mg-t-20">
          <div class="col-lg-7">
            <div class="card bd-0 shadow-base pd-25">
              <h6 class="tx-gray-800 tx-uppercase tx-bold tx-13 mg-b-20">Resumen de Productos</h6>
              <div class="d-flex align-items-center justify-content-around flex-wrap">
                <div style="width:200px;height:200px;position:relative">
                  <canvas id="graficoProductos" width="200" height="200"></canvas>
                  <div class="tx-center" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%)">
                    <div class="tx-24 tx-bold tx-gray-800 lh-1"><?php echo $total; ?></div>
                    <div class="tx-11">Productos</div>
                  </div>
                </div>
                <div class="tx-13">
                  <p class="mg-b-10"><span class="square-10 bg-success d-inline-block mg-r-5"></span> Activos (<?php echo $activos; ?>) &middot; <?php echo $pct_act; ?>%</p>
                  <p class="mg-b-0"><span class="square-10 bg-danger d-inline-block mg-r-5"></span> Inactivos (<?php echo $inactivos; ?>) &middot; <?php echo $pct_ina; ?>%</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-5 mg-t-20 mg-lg-t-0">
            <div class="card bd-0 shadow-base pd-25">
              <h6 class="tx-gray-800 tx-uppercase tx-bold tx-13 mg-b-20">Información del Sistema</h6>
              <p class="mg-b-10"><i class="fa fa-user mg-r-10"></i> <strong>Usuario:</strong> <?php echo $nom_usuario; ?></p>
              <p class="mg-b-10"><i class="fa fa-calendar mg-r-10"></i> <strong>Fecha:</strong> <?php echo date('d/m/Y'); ?></p>
              <p class="mg-b-0"><i class="fa fa-clock-o mg-r-10"></i> <strong>Hora:</strong> <span id="reloj"><?php echo date('H:i'); ?></span> hs</p>
            </div>
          </div>
        </div>

        <div class="row row-sm mg-t-20">
          <div class="col-12">
            <div class="card bd-0 shadow-base pd-25">
              <h6 class="tx-gray-800 tx-uppercase tx-bold tx-13 mg-b-20">Últimos productos registrados</h6>
              <?php if (count($ultimos) === 0): ?>
                <p class="mg-b-0">Aún no hay productos activos.</p>
              <?php else: ?>
              <div class="table-responsive">
                <table class="table mg-b-0">
                  <thead><tr><th>#</th><th>Producto</th><th>Fecha de creación</th></tr></thead>
                  <tbody>
                  <?php foreach ($ultimos as $u): ?>
                    <tr>
                      <td><?php echo (int)$u["prod_id"]; ?></td>
                      <td><?php echo htmlspecialchars($u["prod_nombre"], ENT_QUOTES, 'UTF-8'); ?></td>
                      <td><?php echo date('d/m/Y H:i', strtotime($u["fech_crea"])); ?></td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php require_once("../partials/foot.php"); ?>
    <script src="../../public/lib/chart.js/Chart.js"></script>
    <script>
      new Chart(document.getElementById('graficoProductos'), {
        type: 'doughnut',
        data: {
          labels: ['Activos', 'Inactivos'],
          datasets: [{ data: [<?php echo $activos; ?>, <?php echo $inactivos; ?>], backgroundColor: ['#23BF08', '#DC3545'] }]
        },
        options: { responsive: false, legend: { display: false }, cutoutPercentage: 70 }
      });
    </script>
  </body>
</html>
