<?php
// Importar la librería PHPExcel o PhpSpreadsheet
require_once(__DIR__ . '/../../vendor_E/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Crear un nuevo objeto Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Obtener los datos de los productos
require_once(__DIR__ . '/../modelos/productos.php');
$productoModel = new Producto();
$productos = $productoModel->leer();

// Llenar los datos en el archivo Excel
$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Nombre');
$sheet->setCellValue('C1', 'Descripción');
$sheet->setCellValue('D1', 'Precio');
$sheet->setCellValue('E1', 'Categoría');

// Estilos de encabezado
$sheet->getStyle('A1:E1')->getFont()->setBold(true); // Poner en negrita
$sheet->getStyle('A1:E1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER); // Centrado
$sheet->getStyle('A1:E1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FFCC00'); // Color de fondo

// Llenar los datos de los productos
$row = 2;
foreach ($productos as $producto) {
    $sheet->setCellValue('A' . $row, $producto['id_producto']);
    $sheet->setCellValue('B' . $row, $producto['nombre']);
    $sheet->setCellValue('C' . $row, $producto['descripcion']);
    $sheet->setCellValue('D' . $row, $producto['precio']);
    $sheet->setCellValue('E' . $row, $producto['categoria']);
    $row++;
}

// Aplicar bordes a todas las celdas
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            'color' => ['argb' => '000000'],
        ],
    ],
];
$sheet->getStyle('A1:E' . ($row - 1))->applyFromArray($styleArray);

// Ajustar el tamaño de las columnas al contenido
foreach (range('A', 'E') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

// Establecer el tipo de contenido para abrirlo en el navegador
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: inline; filename="reporte_productos.xlsx"');

// Crear el escritor y enviar el archivo Excel directamente al navegador
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
