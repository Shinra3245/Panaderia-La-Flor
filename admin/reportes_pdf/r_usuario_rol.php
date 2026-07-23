<?php
require_once(__DIR__ . '/../../vendor/autoload.php');
require_once(__DIR__ . '/../modelos/usuario_rol.php');

use Mpdf\Mpdf;

$usuarioRolModel = new UsuarioRol();
$relaciones = $usuarioRolModel->leer();
$fecha = date('d/m/Y H:i');

try {
    $mpdf = new Mpdf([
        'margin_top' => 40,
        'margin_bottom' => 20,
    ]);

    $mpdf->showImageErrors = true;

    // ✅ Encabezado
    $mpdf->SetHTMLHeader('
    <div style="position: relative; z-index: 100;">
        <table width="100%" style="border-bottom: 1px solid #ccc; font-size: 10pt;">
            <tr>
                <td width="20%">
                    <img src="La_flor_logo.jpeg" style="height: 80px;">
                </td>
                <td width="80%" style="text-align: left; vertical-align: middle;">
                    <div style="font-size: 14pt; color: #a94442; font-weight: bold;">Panadería La Flor</div>
                    <div style="font-size: 10pt;">Reporte de Usuario-Rol</div>
                    <div style="font-size: 8pt; color: #555;">Generado el ' . $fecha . '</div>
                </td>
            </tr>
        </table>
    </div>
    ');

    // ✅ Pie de página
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

    // ✅ Tabla HTML
    $html = "
    <table>
        <thead>
            <tr>
                <th>ID Usuario</th>
                <th>Nombre de Usuario</th>
                <th>Rol</th>
            </tr>
        </thead>
        <tbody>";

    foreach ($relaciones as $relacion) {
        $id_usuario = htmlspecialchars($relacion['id_usuario']);
        $nombre = htmlspecialchars($relacion['usuario']);
        $rol = htmlspecialchars($relacion['rol']);

        $html .= "<tr>
            <td>{$id_usuario}</td>
            <td>{$nombre}</td>
            <td>{$rol}</td>
        </tr>";
    }

    $html .= "</tbody></table>";

    // ✅ Generar PDF
    $mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);
    $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
    $mpdf->Output('reporte_usuario_rol.pdf', 'I');

} catch (\Mpdf\MpdfException $e) {
    echo 'Error al generar el reporte: ' . $e->getMessage();
}
