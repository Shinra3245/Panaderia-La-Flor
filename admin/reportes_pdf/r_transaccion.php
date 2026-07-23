<?php
require_once(__DIR__ . '/../../vendor/autoload.php');
require_once(__DIR__ . '/../modelos/transaccion.php');
require_once(__DIR__ . '/../modelos/productos.php');

use Mpdf\Mpdf;

$transaccionModel = new Transaccion();
$productosModel = new Producto();
$transacciones = $transaccionModel->leer();
$fecha = date('d/m/Y H:i');

try {
    $mpdf = new Mpdf([
        'margin_top' => 40,
        'margin_bottom' => 20,
    ]);

    $mpdf->showImageErrors = true;

    // ✅ ENCABEZADO
    $mpdf->SetHTMLHeader('
    <div style="position: relative; z-index: 100;">
        <table width="100%" style="border-bottom: 1px solid #ccc; font-size: 10pt;">
            <tr>
                <td width="20%">
                    <img src="La_flor_logo.jpeg" style="height: 80px;">
                </td>
                <td width="80%" style="text-align: left; vertical-align: middle;">
                    <div style="font-size: 14pt; color: #a94442; font-weight: bold;">Panadería La Flor</div>
                    <div style="font-size: 10pt;">Reporte de Transacciones</div>
                    <div style="font-size: 8pt; color: #555;">Generado el ' . $fecha . '</div>
                </td>
            </tr>
        </table>
    </div>
    ');

    // ✅ PIE DE PÁGINA
    $mpdf->SetHTMLFooter('
    <hr>
    <div style="text-align: right; font-size: 10pt;">
        Página {PAGENO} de {nbpg}
    </div>
    ');

    // ✅ CSS
    $css = "
    body {
        font-family: Arial, sans-serif;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        font-size: 11px;
        margin-top: 30px;
        background-color: #fff;
        padding: 10px;
    }

    th {
        background-color: #f2b591;
        color: white;
    }

    th, td {
        border: 1px solid #d2d2d2;
        padding: 6px;
        text-align: left;
    }

    tr:nth-child(even) {
        background-color: #fdf1e7;
    }
    ";

    // ✅ HTML de la tabla
    $html = "
    <table>
        <thead>
            <tr>
                <th>ID Transacción</th>
                <th>Empleado</th>
                <th>Cliente</th>
                <th>Sucursal</th>
                <th>Fecha</th>
                <th>Total Productos</th>
                <th>Total Precio</th>
            </tr>
        </thead>
        <tbody>";

    foreach ($transacciones as $transaccion) {
        $detalles = $transaccionModel->leerDetalleTransaccion($transaccion['id_transaccion']);
        $totalProductos = 0;
        $totalPrecio = 0;

        foreach ($detalles as $detalle) {
            $totalProductos += $detalle['cantidad'];
            $totalPrecio += $detalle['cantidad'] * $detalle['precio'];
        }

        $html .= "<tr>
            <td>{$transaccion['id_transaccion']}</td>
            <td>{$transaccion['empleado']}</td>
            <td>{$transaccion['cliente']}</td>
            <td>{$transaccion['sucursal']}</td>
            <td>{$transaccion['fecha']}</td>
            <td>$totalProductos</td>
            <td>$" . number_format($totalPrecio, 2) . "</td>
        </tr>";
    }

    $html .= "</tbody></table>";

    // ✅ GENERAR PDF
    $mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);
    $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
    $mpdf->Output('transacciones_report.pdf', 'I');

} catch (\Mpdf\MpdfException $e) {
    echo 'Error al generar el reporte: ' . $e->getMessage();
}
?>
