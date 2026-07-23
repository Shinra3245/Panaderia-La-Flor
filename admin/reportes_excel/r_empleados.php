<?php
require_once(__DIR__ . '/../../vendor_E/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
require_once(__DIR__ . '/../modelos/empleado.php');
$empleadoModel = new Empleado();
$empleados = $empleadoModel->leer();
$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Nombre');
$sheet->setCellValue('C1', 'RFC');
$sheet->setCellValue('D1', 'CURP');
$sheet->setCellValue('E1', 'Correo');
$sheet->getStyle('A1:E1')->getFont()->setBold(true); 
$sheet->getStyle('A1:E1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // Centrado
$sheet->getStyle('A1:E1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FFCC00'); // Color de fondo
$row = 2;
foreach ($empleados as $empleado) {
    $sheet->setCellValue('A' . $row, $empleado['id_empleado']);
    $sheet->setCellValue('B' . $row, $empleado['nombre']);
    $sheet->setCellValue('C' . $row, $empleado['rfc']);
    $sheet->setCellValue('D' . $row, $empleado['curp']);
    $sheet->setCellValue('E' . $row, $empleado['correo']);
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
$sheet->getStyle('A1:E' . ($row - 1))->applyFromArray($styleArray);
foreach (range('A', 'E') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: inline; filename="reporte_empleados.xlsx"');
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
