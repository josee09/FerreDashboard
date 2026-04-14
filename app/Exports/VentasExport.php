<?php

namespace App\Exports;

use App\Models\Venta;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class VentasExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $mes;
    protected $anio;
    protected $ventasMeta = [];
    protected $totalMonto = 0;

    public function __construct($mes = null, $anio = null)
    {
        $this->mes  = $mes  ?? now()->month;
        $this->anio = $anio ?? now()->year;
    }

    public function array(): array
    {
        $ventas = Venta::with('detalles.producto')
            ->whereMonth('created_at', $this->mes)
            ->whereYear('created_at', $this->anio)
            ->latest()->get();

        $rows       = [];
        $filaActual = 3;

        foreach ($ventas as $venta) {
            $this->totalMonto += $venta->total;
            $cantDetalles      = $venta->detalles->count();
            $filaInicio        = $filaActual;

            foreach ($venta->detalles as $i => $detalle) {
                $rows[] = [
                    $i === 0 ? $venta->id : '',
                    $detalle->producto->nombre,
                    $detalle->cantidad,
                    number_format($detalle->precio_unitario, 2),
                    number_format($detalle->subtotal, 2),
                    $i === 0 ? $venta->usuario : '',
                    $i === 0 ? $venta->created_at->format('d/m/Y H:i') : '',
                    $i === 0 ? number_format($venta->total, 2) : '',
                ];
                $filaActual++;
            }

            $this->ventasMeta[] = [
                'inicio'   => $filaInicio,
                'fin'      => $filaActual - 1,
                'total'    => $venta->total,
                'tipo'     => $venta->tipo,
                'cantidad' => $cantDetalles,
            ];
        }

        return $rows;
    }

    public function title(): string
    {
        $meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
        return 'Ventas ' . $meses[$this->mes - 1] . ' ' . $this->anio;
    }

    public function headings(): array
    {
        return ['ID', 'Producto', 'Cantidad', 'Precio Unit. (L)', 'Subtotal (L)', 'Usuario', 'Fecha', 'Total Venta (L)'];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 32,
            'C' => 11,
            'D' => 18,
            'E' => 14,
            'F' => 18,
            'G' => 18,
            'H' => 16,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            2 => [
                'font'      => ['bold' => true, 'color' => ['rgb' => '000000'], 'size' => 11],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F59E0B']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet      = $event->sheet->getDelegate();
                $meses      = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
                $offset     = 0; // Filas extra insertadas por créditos

                // TÍTULO
                $sheet->insertNewRowBefore(1, 1);
                $sheet->mergeCells('A1:H1');
                $sheet->setCellValue('A1', 'FerreControl — Reporte de Ventas · ' . $meses[$this->mes - 1] . ' ' . $this->anio);
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1A1915']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(30);

                // FORMATO POR VENTA
                foreach ($this->ventasMeta as $idx => $meta) {
                    $inicio = $meta['inicio'] + $offset;
                    $fin    = $meta['fin']    + $offset;
                    $color  = $idx % 2 === 0 ? 'F8F4E8' : 'FFFFFF';

                    // Fondo alterno
                    $sheet->getStyle("A{$inicio}:H{$fin}")->applyFromArray([
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $color]],
                    ]);

                    // Borde superior entre ventas
                    if ($idx > 0) {
                        $sheet->getStyle("A{$inicio}:H{$inicio}")->applyFromArray([
                            'borders' => ['top' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => 'F59E0B']]],
                        ]);
                    }

                    // Total en verde
                    $sheet->getStyle("H{$inicio}")->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['rgb' => '1A7A1A']],
                    ]);

                    // Fila extra para crédito
                    if ($meta['tipo'] === 'credito') {
                        $filaCredito = $fin + 1;
                        $sheet->insertNewRowBefore($filaCredito);
                        $sheet->mergeCells("A{$filaCredito}:H{$filaCredito}");
                        $sheet->setCellValue("A{$filaCredito}", '★ VENTA A CRÉDITO');
                        $sheet->getStyle("A{$filaCredito}")->applyFromArray([
                            'font'      => ['bold' => true, 'color' => ['rgb' => 'D97706'], 'size' => 10],
                            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF8E7']],
                            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                        ]);
                        $sheet->getRowDimension($filaCredito)->setRowHeight(16);
                        $offset++;
                    }
                }

                // BORDES GENERALES
                $totalFilas = array_sum(array_column($this->ventasMeta, 'cantidad')) + count(array_filter($this->ventasMeta, fn($m) => $m['tipo'] === 'credito')) + 2;
                $sheet->getStyle("A2:H{$totalFilas}")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']]],
                ]);

                // FILA TOTAL
                $filaTotal = $totalFilas + 1;
                $sheet->mergeCells("A{$filaTotal}:D{$filaTotal}");
                $sheet->setCellValue("A{$filaTotal}", 'TOTAL DEL MES');
                $sheet->setCellValue("H{$filaTotal}", number_format($this->totalMonto, 2));
                $sheet->getStyle("A{$filaTotal}:H{$filaTotal}")->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 11],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF8E7']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle("H{$filaTotal}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '1A7A1A'], 'size' => 12],
                ]);

                // CENTRAR COLUMNAS NUMÉRICAS
                $sheet->getStyle("A3:A{$totalFilas}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C3:E{$totalFilas}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("G3:H{$totalFilas}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            },
        ];
    }
}