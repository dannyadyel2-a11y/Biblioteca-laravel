<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Models\Libro;
use App\Models\User;
use App\Http\Requests\StorePrestamoRequest;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Carbon\Carbon;

class PrestamoController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Prestamo::class);

        $user = auth()->user();
        $query = Prestamo::with(['libro', 'user']);

        // Si es estudiante, solo ve sus préstamos
        if ($user->role?->nombre === 'ESTUDIANTE') {
            $query->where('user_id', $user->id);
        }

        if ($request->has('estado') && $request->estado != '') {
            $query->where('estado', $request->estado);
        }

        $prestamos = $query->latest()->paginate(10);

        return view('prestamos.index', compact('prestamos'));
    }

    public function create()
    {
        $this->authorize('create', Prestamo::class);
        $libros = Libro::where('stock', '>', 0)->get();
        $usuarios = User::whereHas('role', function($q) {
            $q->where('nombre', 'ESTUDIANTE');
        })->where('activo', true)->get();

        return view('prestamos.create', compact('libros', 'usuarios'));
    }

    public function store(StorePrestamoRequest $request)
    {
        $this->authorize('create', Prestamo::class);

        $libro = Libro::findOrFail($request->libro_id);

        if ($libro->stock < 1) {
            return back()->withErrors(['libro_id' => 'No hay stock disponible para este libro.']);
        }

        // Verificar si el usuario ya tiene este libro prestado y no devuelto
        $prestamoActivo = Prestamo::where('user_id', $request->user_id)
            ->where('libro_id', $request->libro_id)
            ->whereIn('estado', ['pendiente', 'aprobado'])
            ->exists();

        if ($prestamoActivo) {
            return back()->withErrors(['user_id' => 'El usuario ya tiene un ejemplar de este libro en préstamo.']);
        }

        $prestamo = Prestamo::create([
            'user_id' => $request->user_id,
            'libro_id' => $request->libro_id,
            'fecha_prestamo' => $request->fecha_prestamo,
            'fecha_devolucion' => $request->fecha_devolucion,
            'estado' => 'aprobado'
        ]);

        // Disminuir stock
        $libro->decrement('stock');

        return redirect()->route('prestamos.index')->with('success', 'Préstamo registrado exitosamente.');
    }

    public function show(Prestamo $prestamo)
    {
        $this->authorize('view', $prestamo);
        return view('prestamos.show', compact('prestamo'));
    }

    public function edit(Prestamo $prestamo)
    {
        // Usamos edit para registrar devolución
        $this->authorize('update', $prestamo);
        return view('prestamos.edit', compact('prestamo'));
    }

    public function update(Request $request, Prestamo $prestamo)
    {
        $this->authorize('update', $prestamo);

        if ($request->has('registrar_devolucion')) {
            $prestamo->update([
                'fecha_real' => Carbon::now(),
                'estado' => 'devuelto'
            ]);

            // Aumentar stock
            $prestamo->libro->increment('stock');

            return redirect()->route('prestamos.index')->with('success', 'Devolución registrada exitosamente.');
        }

        return back();
    }

    public function destroy(Prestamo $prestamo)
    {
        $this->authorize('delete', $prestamo);
        
        // Si se elimina un préstamo activo, devolvemos el stock
        if ($prestamo->estado === 'aprobado') {
            $prestamo->libro->increment('stock');
        }

        $prestamo->delete();

        return redirect()->route('prestamos.index')->with('success', 'Préstamo eliminado exitosamente.');
    }

    // Solicitar préstamo (para estudiantes)
    public function solicitar(Request $request, Libro $libro)
    {
        $this->authorize('solicitar', Prestamo::class);

        if ($libro->stock < 1) {
            return back()->withErrors(['libro_id' => 'No hay stock disponible para este libro.']);
        }

        // Verificar si el usuario ya tiene este libro en préstamo o solicitud pendiente
        $prestamoActivo = Prestamo::where('user_id', auth()->id())
            ->where('libro_id', $libro->id)
            ->whereIn('estado', ['pendiente', 'aprobado'])
            ->exists();

        if ($prestamoActivo) {
            return back()->withErrors(['libro_id' => 'Ya tienes una solicitud pendiente o un préstamo activo de este libro.']);
        }

        // Calcular fecha de devolución (15 días después)
        $fechaDevolucion = Carbon::now()->addDays(15);

        Prestamo::create([
            'user_id' => auth()->id(),
            'libro_id' => $libro->id,
            'fecha_prestamo' => Carbon::now(),
            'fecha_devolucion' => $fechaDevolucion,
            'estado' => 'pendiente'
        ]);

        return redirect()->route('prestamos.index')->with('success', 'Solicitud de préstamo enviada exitosamente.');
    }

    // Ver solicitudes pendientes (para admin/bibliotecario)
    public function indexSolicitudes()
    {
        $this->authorize('aprobar', Prestamo::class);

        $solicitudes = Prestamo::with(['libro', 'user'])
            ->where('estado', 'pendiente')
            ->latest()
            ->paginate(10);

        return view('solicitudes.index', compact('solicitudes'));
    }

    // Aprobar solicitud
    public function aprobar(Prestamo $prestamo)
    {
        $this->authorize('aprobar', Prestamo::class);

        if ($prestamo->estado !== 'pendiente') {
            return back()->withErrors(['estado' => 'Solo se pueden aprobar solicitudes pendientes.']);
        }

        $libro = $prestamo->libro;

        if ($libro->stock < 1) {
            return back()->withErrors(['libro_id' => 'No hay stock disponible para este libro.']);
        }

        $prestamo->update(['estado' => 'aprobado']);
        $libro->decrement('stock');

        return back()->with('success', 'Solicitud aprobada exitosamente.');
    }

    // Rechazar solicitud
    public function rechazar(Prestamo $prestamo)
    {
        $this->authorize('rechazar', Prestamo::class);

        if ($prestamo->estado !== 'pendiente') {
            return back()->withErrors(['estado' => 'Solo se pueden rechazar solicitudes pendientes.']);
        }

        $prestamo->update(['estado' => 'rechazado']);

        return back()->with('success', 'Solicitud rechazada.');
    }
}
