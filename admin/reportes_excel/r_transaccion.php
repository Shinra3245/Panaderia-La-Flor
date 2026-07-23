<?php
require_once(__DIR__ . '/../../vendor_E/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

require_once(__DIR__ . '/../modelos/transaccion.php');
require_once(__DIR__ . '/../modelos/productos.php');
$transaccionModel = new Transaccion();
$productosModel = new Producto();
$transacciones = $transaccionModel->leer();

$sheet->setCellValue('A1', 'ID Transacción');
$sheet->setCellValue('B1', 'Empleado');
$sheet->setCellValue('C1', 'Cliente');
$sheet->setCellValue('D1', 'Sucursal');
$sheet->setCellValue('E1', 'Fecha');
$sheet->setCellValue('F1', 'Total Productos');
$sheet->setCellValue('G1', 'Total Precio');

$sheet->getStyle('A1:G1')->getFont()->setBold(true);
$sheet->getStyle('A1:G1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1:G1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FFCC00');

$row = 2;
foreach ($transacciones as $transaccion) {
    $detalles = $transaccionModel->leerDetalleTransaccion($transaccion['id_transaccion']);
    $totalProductos = 0;
    $totalPrecio = 0;
    foreach ($detalles as $detalle) {
        $totalProductos += $detalle['cantidad'];
        $totalPrecio += $detalle['cantidad'] * $detalle['precio'];
    }

    $sheet->setCellValue('A' . $row, $transaccion['id_transaccion']);
    $sheet->setCellValue('B' . $row, $transaccion['empleado']);
    $sheet->setCellValue('C' . $row, $transaccion['cliente']);
    $sheet->setCellValue('D' . $row, $transaccion['sucursal']);
    $sheet->setCellValue('E' . $row, $transaccion['fecha']);
    $sheet->setCellValue('F' . $row, $totalProductos);
    $sheet->setCellValue('G' . $row, "$" . number_format($totalPrecio, 2));
    $row++;
}

$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            'color' => ['argb' => '000000'],
        ],
    ],
];
$sheet->getStyle('A1:G' . ($row - 1))->applyFromArray($styleArray);

foreach (range('A', 'G') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: inline; filename="reporte_transacciones.xlsx"');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
