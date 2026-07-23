<?php
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion');
$resultado = $app->obtenerDatosDeCategorias(); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración - Panadería La Flor</title>
    <link rel="stylesheet" href="panel_admin.css">

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>  <!-- Cargar Google Charts -->

    <script type="text/javascript">
        google.charts.load('current', {'packages':['bar']});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable([
                ['Categoría', 'Cantidad'],
                <?php 
                // Itera a través de los resultados y asegúrate de que los datos estén formateados correctamente
                foreach($resultado as $res): 
                    echo "['" . addslashes($res['categoria']) . "', " . $res['cantidad'] . "],";
                endforeach;
                ?>
            ]);

            var options = {
                chart: {
                    title: 'Categorías',
                    subtitle: 'Ventas, Gastos y Beneficios: 2014-2017',
                },
                bars: 'horizontal'
            };

            var chart = new google.charts.Bar(document.getElementById('barchart_material'));
            chart.draw(data, google.charts.Bar.convertOptions(options));
        }
    </script>

</head>
<body>

<?php include("../../admin_header.php"); ?>

<div class="container">
    <div class="content-box">
        <h1>Bienvenido al Control Administrador</h1>
        <p>Desde este panel, puedes gestionar usuarios, productos, pedidos y otras funciones clave de la panadería.</p>
        <p>Utiliza el menú de navegación para acceder a las diferentes secciones del sistema.</p>
    </div>

    <!-- Gráfica de Categorías -->
    <div id="barchart_material" style="width: 900px; height: 500px;"></div>
    
    <img src="../../../images/admin.jpg" alt="Logo Panadería" class="logo">
</div>

<footer>
    <p>&copy; 2025 Panadería La Flor - Panel de Administración</p>
</footer>

</body>
</html>
