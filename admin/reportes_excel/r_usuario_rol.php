<?php
require_once(__DIR__ . '/../../vendor_E/autoload.php');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

require_once(__DIR__ . '/../modelos/usuario_rol.php');
$usuarioRolModel = new UsuarioRol();
$relaciones = $usuarioRolModel->leer();  // Obtener relaciones usuario-rol

// Encabezado de las columnas
$sheet->setCellValue('A1', 'ID Usuario');
$sheet->setCellValue('B1', 'Usuario');
$sheet->setCellValue('C1', 'Rol');
$sheet->getStyle('A1:C1')->getFont()->setBold(true);  // Estilo de encabezado
$sheet->getStyle('A1:C1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1:C1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FFCC00');

// Insertar los datos
$row = 2;
foreach ($relaciones as $relacion) {
    $sheet->setCellValue('A' . $row, $relacion['id_usuario']);
    $sheet->setCellValue('B' . $row, $relacion['usuario']);
    $sheet->setCellValue('C' . $row, $relacion['rol']);
    $row++;
}

// Estilos de las celdas
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            'color' => ['argb' => '000000'],
        ],
    ],
];
$sheet->getStyle('A1:C' . ($row - 1))->applyFromArray($styleArray);

// Ajustar el tamaño de las columnas
foreach (range('A', 'C') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

// Descargar el archivo en Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: inline; filename="reporte_usuario_rol.xlsx"');
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
