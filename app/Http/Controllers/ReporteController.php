<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index()
    {
        $librosMasPrestados = Prestamo::select('libro_id', DB::raw('count(*) as total'))
            ->groupBy('libro_id')
            ->orderByDesc('total')
            ->with('libro')
            ->take(5)
            ->get();

        $usuariosMasActivos = Prestamo::select('user_id', DB::raw('count(*) as total'))
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->with('user')
            ->take(5)
            ->get();

        $prestamosActivos = Prestamo::where('estado', 'aprobado')->with(['libro', 'user'])->get();
        $prestamosRetrasados = Prestamo::where('estado', 'retrasado')->with(['libro', 'user'])->get();

        return view('reportes.index', compact(
            'librosMasPrestados',
            'usuariosMasActivos',
            'prestamosActivos',
            'prestamosRetrasados'
        ));
    }

    public function exportar()
    {
        $librosMasPrestados = Prestamo::select('libro_id', DB::raw('count(*) as total'))
            ->groupBy('libro_id')
            ->orderByDesc('total')
            ->with('libro')
            ->take(10)
            ->get();

        $usuariosMasActivos = Prestamo::select('user_id', DB::raw('count(*) as total'))
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->with('user')
            ->take(10)
            ->get();

        $prestamosActivos = Prestamo::where('estado', 'aprobado')->with(['libro', 'user'])->get();
        $prestamosRetrasados = Prestamo::where('estado', 'retrasado')->with(['libro', 'user'])->get();

        $pdf = Pdf::loadView('reportes.pdf', compact(
            'librosMasPrestados',
            'usuariosMasActivos',
            'prestamosActivos',
            'prestamosRetrasados'
        ));

        return $pdf->download('reporte_biblioteca.pdf');
    }
}
