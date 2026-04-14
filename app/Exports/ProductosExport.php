<?php

namespace App\Exports;

use App\Models\Producto;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ProductosExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    public function collection()
    {
        return Producto::orderBy('categoria')->get();
    }

    // Nombre de la pestaña
    public function title(): string
    {
        return 'Inventario ' . now()->format('d-m-Y');
    }

    public function headings(): array
    {
        return ['ID', 'Producto', 'Categoría', 'Precio (L)', 'Stock', 'Estado', 'Descripción', 'Registrado'];
    }

    public function map($producto): array
    {
        // Estado según stock
        if ($producto->stock === 0) {
            $estado = 'AGOTADO';
        } elseif ($producto->stock <= config('app.stock_minimo')) {
            $estado = 'STOCK BAJO';
        } else {
            $estado = 'OK';
        }

        return [
            $producto->id,
            $producto->nombre,
            $producto->categoria,
            number_format($producto->precio, 2),
            $producto->stock,
            $estado,
            $producto->descripcion,
            $producto->created_at->format('d/m/Y'),
        ];
    }

    // Ancho de columnas
    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 35,
            'C' => 16,
            'D' => 14,
            'E' => 10,
            'F' => 14,
            'G' => 35,
            'H' => 14,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $totalFilas = Producto::count() + 2;

        return [
            // Encabezados
            2 => [
                'font' => ['bold' => true, 'color' => ['rgb' => '000000'], 'size' => 11],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F59E0B']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            // Bordes para toda la tabla
            "A2:H{$totalFilas}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'E5E7EB'],
                    ],
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet      = $event->sheet->getDelegate();
                $productos  = $this->collection();
                $totalFilas = $productos->count() + 2;

                // Fila de título
                $sheet->insertNewRowBefore(1, 1);
                $sheet->mergeCells('A1:H1');
                $sheet->setCellValue('A1', 'FerreControl — Inventario de Productos · Generado el ' . now()->format('d/m/Y H:i'));
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1A1915']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(30);

                // Resaltar productos según estado
                for ($i = 3; $i <= $totalFilas; $i++) {
                    $estadoCelda = $sheet->getCell("F{$i}")->getValue();

                    if ($estadoCelda === 'AGOTADO') {
                        // Rojo suave para agotados
                        $sheet->getStyle("A{$i}:H{$i}")->applyFromArray([
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']],
                            'font' => ['color' => ['rgb' => 'EF4444']],
                        ]);
                    } elseif ($estadoCelda === 'STOCK BAJO') {
                        // Amarillo suave para stock bajo
                        $sheet->getStyle("A{$i}:H{$i}")->applyFromArray([
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF3C7']],
                            'font' => ['color' => ['rgb' => 'D97706']],
                        ]);
                    } elseif ($i % 2 === 0) {
                        // Filas alternas para los OK
                        $sheet->getStyle("A{$i}:H{$i}")->applyFromArray([
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FAFAFA']],
                        ]);
                    }
                }

                // Fila de resumen al final
                $filaResumen = $totalFilas + 1;
                $totalProductos  = $productos->count();
                $agotados        = $productos->where('stock', 0)->count();
                $stockBajo       = $productos->where('stock', '>', 0)->where('stock', '<=', config('app.stock_minimo'))->count();

                $sheet->mergeCells("A{$filaResumen}:B{$filaResumen}");
                $sheet->setCellValue("A{$filaResumen}", "Total: {$totalProductos} productos");
                $sheet->setCellValue("E{$filaResumen}", "Agotados: {$agotados}");
                $sheet->setCellValue("F{$filaResumen}", "Stock bajo: {$stockBajo}");
                $sheet->getStyle("A{$filaResumen}:H{$filaResumen}")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF8E7']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Centrar columnas ID, stock y estado
                $sheet->getStyle("A3:A{$totalFilas}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("E3:F{$totalFilas}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("H3:H{$totalFilas}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            },
        ];
    }
}