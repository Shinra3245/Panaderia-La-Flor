<?php
require_once(__DIR__ . '/../../vendor_E/autoload.php');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
require_once(__DIR__ . '/../modelos/usuario.php');
$usuarioModel = new Usuario();
$usuarios = $usuarioModel->leer();  
$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Correo');
$sheet->setCellValue('C1', 'Nombre');
$sheet->getStyle('A1:C1')->getFont()->setBold(true); 
$sheet->getStyle('A1:C1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1:C1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FFCC00'); 
$row = 2;
foreach ($usuarios as $usuario) {
    $sheet->setCellValue('A' . $row, $usuario['id_usuario']);
    $sheet->setCellValue('B' . $row, $usuario['correo']);
    $sheet->setCellValue('C' . $row, $usuario['nombre']);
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
$sheet->getStyle('A1:C' . ($row - 1))->applyFromArray($styleArray);
foreach (range('A', 'C') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: inline; filename="reporte_usuarios.xlsx"');
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
