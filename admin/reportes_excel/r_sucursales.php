<?php
require_once(__DIR__ . '/../../vendor_E/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

// Crear un nuevo archivo de Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Título de columnas
$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Nombre');
$sheet->setCellValue('C1', 'Dirección');
$sheet->setCellValue('D1', 'Teléfono');

// Encabezado con estilo
$sheet->getStyle('A1:D1')->getFont()->setBold(true);
$sheet->getStyle('A1:D1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1:D1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFA07A');

// Obtener datos de sucursales
require_once(__DIR__ . '/../modelos/sucursal.php');
$sucursalModel = new Sucursal();
$sucursales = $sucursalModel->leer();

$row = 2;
foreach ($sucursales as $sucursal) {
    $sheet->setCellValue('A' . $row, $sucursal['id_sucursal']);
    $sheet->setCellValue('B' . $row, $sucursal['nombre']);
    $sheet->setCellValue('C' . $row, $sucursal['direccion']);
    $sheet->setCellValue('D' . $row, $sucursal['telefono']);
    $row++;
}

// Bordes a todas las celdas con contenido
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => '000000'],
        ],
    ],
];
$sheet->getStyle('A1:D' . ($row - 1))->applyFromArray($styleArray);

// Autoajustar columnas
foreach (range('A', 'D') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Encabezados HTTP para descarga
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: inline; filename="reporte_sucursales.xlsx"');

// Enviar al navegador
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
