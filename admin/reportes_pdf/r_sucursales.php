<?php
require_once(__DIR__ . '/../../vendor/autoload.php');
require_once(__DIR__ . '/../modelos/sucursales.php');

use Mpdf\Mpdf;

$sucursalModel = new Sucursal();
$sucursales = $sucursalModel->leer();

$mpdf = new Mpdf([
    'margin_top' => 40,
    'margin_bottom' => 20,
]);

$fecha = date('d/m/Y H:i');
$mpdf->showImageErrors = true;

// Encabezado
$encabezadoHTML = '
<div style="position: relative; z-index: 100;">
    <table width="100%" style="border-bottom: 1px solid #ccc; font-size: 10pt;">
        <tr>
            <td width="20%">
                <img src="La_flor_logo.jpeg" style="height: 70px;">
            </td>
            <td width="80%" style="text-align: left; vertical-align: middle;">
                <div style="font-size: 14pt; color: #a94442; font-weight: bold;">Panadería La Flor</div>
                <div style="font-size: 10pt;">Reporte de Sucursales</div>
                <div style="font-size: 8pt; color: #555;">Generado el ' . $fecha . '</div>
            </td>
        </tr>
    </table>
</div>';
$mpdf->SetHTMLHeader($encabezadoHTML);

// Pie de página
$mpdf->SetHTMLFooter('
<hr>
<div style="text-align: right; font-size: 10pt;">
    Página {PAGENO} de {nbpg}
</div>
');

// Estilos CSS
$css = "
body {
    font-family: Arial, sans-serif;
}

table {
    border-collapse: collapse;
    width: 100%;
    font-size: 12px;
    margin-top: 30px;
    background-color: #fff;
    padding: 10px;
    border-radius: 5px;
}

th {
    background-color: #f2b591;
    color: white;
}

th, td {
    border: 1px solid #d2d2d2;
    padding: 8px;
    text-align: left;
}

tr:nth-child(even) {
    background-color: #fdf1e7;
}

img.sucursal-img {
    height: 60px;
    border-radius: 5px;
}
";

// Contenido
$html = "
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Imagen</th>
        </tr>
    </thead>
    <tbody>";

foreach ($sucursales as $sucursal) {
    $imgTag = '';
    if (!empty($sucursal['imagen']) && file_exists(__DIR__ . '/../' . $sucursal['imagen'])) {
        $imgTag = "<img src='../{$sucursal['imagen']}' class='sucursal-img'>";
    } else {
        $imgTag = "<span style='color: #888;'>Sin imagen</span>";
    }

    $html .= "<tr>
        <td>{$sucursal['id_sucursal']}</td>
        <td>{$sucursal['nombre']}</td>
        <td>{$sucursal['direccion']}</td>
        <td>{$sucursal['telefono']}</td>
        <td>$imgTag</td>
    </tr>";
}

$html .= "</tbody></table>";

// Generar PDF
$mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);
$mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
$mpdf->Output('reporte_sucursales.pdf', 'I');
