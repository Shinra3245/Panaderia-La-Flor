<?php
require_once(__DIR__ . '/../../vendor/autoload.php');
require_once(__DIR__ . '/../modelos/empleado.php');

use Mpdf\Mpdf;

$empleadoModel = new Empleado();
$empleados = $empleadoModel->leer();
$fecha = date('d/m/Y H:i');

try {
    $mpdf = new Mpdf([
        'margin_top' => 40,
        'margin_bottom' => 20,
    ]);

    $mpdf->showImageErrors = true;

    // ✅ ENCABEZADO
    $encabezadoHTML = '
    <div style="position: relative; z-index: 100;">
        <table width="100%" style="border-bottom: 1px solid #ccc; font-size: 10pt;">
            <tr>
                <td width="20%">
                    <img src="La_flor_logo.jpeg" style="height: 80px;">
                </td>
                <td width="80%" style="text-align: left; vertical-align: middle;">
                    <div style="font-size: 14pt; color: #a94442; font-weight: bold;">Panadería La Flor</div>
                    <div style="font-size: 10pt;">Reporte de Empleados</div>
                    <div style="font-size: 8pt; color: #555;">Generado el ' . $fecha . '</div>
                </td>
            </tr>
        </table>
    </div>
    ';
    $mpdf->SetHTMLHeader($encabezadoHTML);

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
    ";

    // ✅ HTML de tabla
    $html = "
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>RFC</th>
                <th>CURP</th>
                <th>Correo</th>
            </tr>
        </thead>
        <tbody>";

    foreach ($empleados as $empleado) {
        $html .= "<tr>
                    <td>{$empleado['id_empleado']}</td>
                    <td>{$empleado['nombre']}</td>
                    <td>{$empleado['rfc']}</td>
                    <td>{$empleado['curp']}</td>
                    <td>{$empleado['correo']}</td>
                  </tr>";
    }

    $html .= "</tbody></table>";

    // ✅ IMPRIMIR PDF
    $mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);
    $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
    $mpdf->Output('empleados_report.pdf', 'I');

} catch (\Mpdf\MpdfException $e) {
    echo 'Error al generar el reporte: ' . $e->getMessage();
}
?>
