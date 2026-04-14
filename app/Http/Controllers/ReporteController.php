<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use App\Exports\ProductosExport;
use App\Exports\VentasExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    // Página principal de reportes
    public function index()
    {
        $totalProductos  = Producto::count();
        $totalVentasMes  = Venta::whereMonth('created_at', now()->month)->sum('total');
        $totalVentasHoy  = Venta::whereDate('created_at', today())->sum('total');
        $productosAgotados = Producto::where('stock', 0)->count();
        $stockBajo       = Producto::where('stock', '<=', config('app.stock_minimo'))->count();
        $ventasPorMes    = Venta::selectRaw('MONTH(created_at) as mes, SUM(total) as total')
                                ->whereYear('created_at', now()->year)
                                ->groupBy('mes')
                                ->orderBy('mes')
                                ->get();

        return view('reportes.index', compact(
            'totalProductos',
            'totalVentasMes',
            'totalVentasHoy',
            'productosAgotados',
            'stockBajo',
            'ventasPorMes'
        ));
    }

    // Exportar inventario a Excel
    public function exportarProductosExcel()
    {
        return Excel::download(new ProductosExport, 'inventario-' . now()->format('Y-m-d') . '.xlsx');
    }

    // Exportar ventas del mes a Excel
    public function exportarVentasExcel(Request $request)
    {
        $mes  = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);
        return Excel::download(new VentasExport($mes, $anio), 'ventas-' . $anio . '-' . $mes . '.xlsx');
    }

    // Exportar inventario a PDF
    public function exportarProductosPdf()
    {
        $productos = Producto::orderBy('categoria')->get();
        $pdf = Pdf::loadView('reportes.pdf-productos', compact('productos'));
        return $pdf->download('inventario-' . now()->format('Y-m-d') . '.pdf');
    }

    // Exportar ventas a PDF
    public function exportarVentasPdf(Request $request)
    {
        $mes    = $request->get('mes', now()->month);
        $anio   = $request->get('anio', now()->year);
        $ventas = Venta::with('detalles.producto')
                       ->whereMonth('created_at', $mes)
                       ->whereYear('created_at', $anio)
                       ->latest()->get();
        $pdf = Pdf::loadView('reportes.pdf-ventas', compact('ventas', 'mes', 'anio'));
        return $pdf->download('ventas-' . $anio . '-' . $mes . '.pdf');
    }
}