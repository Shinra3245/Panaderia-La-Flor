<?php
session_start();
require_once(__DIR__ . '/../../vendor/autoload.php');
require_once(__DIR__ . '/../modelos/productos.php');

$productoModel = new Producto();
$productos = $productoModel->leer();
$fecha = date('d/m/Y H:i');

$mpdf = new \Mpdf\Mpdf([
    'margin_top' => 40,
    'margin_bottom' => 20,
]);

$mpdf->showImageErrors = true;

$encabezadoHTML = '
<div style="position: relative; z-index: 100;">
    <table width="100%" style="border-bottom: 1px solid #ccc; font-size: 10pt;">
        <tr>
            <td width="20%">
                <img src="La_flor_logo.jpeg" style="height: 80px;">
            </td>
            <td width="80%" style="text-align: left; vertical-align: middle;">
                <div style="font-size: 14pt; color: #a94442; font-weight: bold;">Panadería La Flor</div>
                <div style="font-size: 10pt;">Reporte de Productos</div>
                <div style="font-size: 8pt; color: #555;">Generado el ' . $fecha . '</div>
            </td>
        </tr>
    </table>
</div>
';
$mpdf->SetHTMLHeader($encabezadoHTML);

$mpdf->SetHTMLFooter('
<hr>
<div style="text-align: right; font-size: 10pt;">
    Página {PAGENO} de {nbpg}
</div>
');

$stylesheet = "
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
    vertical-align: middle;
}

tr:nth-child(even) {
    background-color: #fdf1e7;
}

img.producto-img {
    height: 50px;
    width: auto;
    border-radius: 5px;
}
";

$html = "
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Categoría</th>
            <th>Imagen</th>
        </tr>
    </thead>
    <tbody>";

foreach ($productos as $producto) {
    $imgPath = realpath(__DIR__ . '/../' . $producto['imagen']);
    if (!file_exists($imgPath)) {
        $imgPath = realpath(__DIR__ . '/../uploads/no_disponible.jpg');
    }
    $imgSrc = 'file://' . $imgPath;

    $html .= "<tr>
        <td>{$producto['id_producto']}</td>
        <td>{$producto['nombre']}</td>
        <td>{$producto['descripcion']}</td>
        <td>$" . number_format($producto['precio'], 2) . "</td>
        <td>{$producto['categoria']}</td>
        <td><img class='producto-img' src='{$imgSrc}'></td>
    </tr>";
}

$html .= "</tbody></table>";

$mpdf->WriteHTML($stylesheet, \Mpdf\HTMLParserMode::HEADER_CSS);
$mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
$mpdf->Output('productos_report.pdf', 'I');
?>
