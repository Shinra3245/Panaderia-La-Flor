<?php
require_once(__DIR__ . '/../../vendor_E/autoload.php');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

require_once(__DIR__ . '/../modelos/permiso_rol.php');
require_once(__DIR__ . '/../modelos/permiso.php');
require_once(__DIR__ . '/../modelos/rol.php');

// Crear una nueva instancia de Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Crear una instancia del modelo PermisoRol
$permisoRolModel = new PermisoRol();
$relaciones = $permisoRolModel->leer(); // Obtener todas las relaciones permiso-rol

// Encabezados para el reporte Excel
$sheet->setCellValue('A1', 'ID Permiso');
$sheet->setCellValue('B1', 'Permiso');
$sheet->setCellValue('C1', 'ID Rol');
$sheet->setCellValue('D1', 'Rol');

// Estilo de las cabeceras
$sheet->getStyle('A1:D1')->getFont()->setBold(true);
$sheet->getStyle('A1:D1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1:D1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FFCC00');

// Rellenar los datos de la relación entre permisos y roles
$row = 2;
foreach ($relaciones as $relacion) {
    $sheet->setCellValue('A' . $row, $relacion['id_permiso']);
    $sheet->setCellValue('B' . $row, $relacion['permiso']);
    $sheet->setCellValue('C' . $row, $relacion['id_rol']);
    $sheet->setCellValue('D' . $row, $relacion['rol']);
    $row++;
}

// Aplicar bordes a las celdas
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            'color' => ['argb' => '000000'],
        ],
    ],
];
$sheet->getStyle('A1:D' . ($row - 1))->applyFromArray($styleArray);

// Ajustar el tamaño de las columnas
foreach (range('A', 'D') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

// Configurar el tipo de contenido para descarga de archivo Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: inline; filename="reporte_permisos_rol.xlsx"');

// Escribir el archivo y enviarlo al navegador
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
