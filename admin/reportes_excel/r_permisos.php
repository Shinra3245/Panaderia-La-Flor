<?php
require_once(__DIR__ . '/../../vendor_E/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

require_once(__DIR__ . '/../modelos/permiso.php');
$permisoModel = new Permiso();
$permisos = $permisoModel->leer();

$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Permiso');

$sheet->getStyle('A1:B1')->getFont()->setBold(true);
$sheet->getStyle('A1:B1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1:B1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FFCC00');

$row = 2;
foreach ($permisos as $permiso) {
    $sheet->setCellValue('A' . $row, $permiso['id_permiso']);
    $sheet->setCellValue('B' . $row, $permiso['permiso']);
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
$sheet->getStyle('A1:B' . ($row - 1))->applyFromArray($styleArray);

foreach (range('A', 'B') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: inline; filename="reporte_permisos.xlsx"');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
