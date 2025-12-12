<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Categoria;
use App\Http\Requests\StoreLibroRequest;
use App\Http\Requests\UpdateLibroRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class LibroController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Libro::class);

        $query = Libro::with('categoria');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titulo', 'like', "%{$search}%")
                  ->orWhere('autor', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->has('categoria_id') && $request->categoria_id != '') {
            $query->where('categoria_id', $request->categoria_id);
        }

        $libros = $query->paginate(10);
        $categorias = Categoria::all();

        return view('libros.index', compact('libros', 'categorias'));
    }

    public function create()
    {
        $this->authorize('create', Libro::class);
        $categorias = Categoria::all();
        return view('libros.create', compact('categorias'));
    }

    public function store(StoreLibroRequest $request)
    {
        $this->authorize('create', Libro::class);
        
        $data = $request->validated();

        if ($request->hasFile('portada')) {
            $path = $request->file('portada')->store('portadas', 'public');
            $data['portada'] = $path;
        }

        Libro::create($data);

        return redirect()->route('libros.index')->with('success', 'Libro creado exitosamente.');
    }

    public function show(Libro $libro)
    {
        $this->authorize('view', $libro);
        return view('libros.show', compact('libro'));
    }

    public function edit(Libro $libro)
    {
        $this->authorize('update', $libro);
        $categorias = Categoria::all();
        return view('libros.edit', compact('libro', 'categorias'));
    }

    public function update(UpdateLibroRequest $request, Libro $libro)
    {
        $this->authorize('update', $libro);

        $data = $request->validated();

        if ($request->hasFile('portada')) {
            // Eliminar portada anterior si existe
            if ($libro->portada) {
                Storage::disk('public')->delete($libro->portada);
            }
            $path = $request->file('portada')->store('portadas', 'public');
            $data['portada'] = $path;
        }

        $libro->update($data);

        return redirect()->route('libros.index')->with('success', 'Libro actualizado exitosamente.');
    }

    public function destroy(Libro $libro)
    {
        $this->authorize('delete', $libro);

        if ($libro->portada) {
            Storage::disk('public')->delete($libro->portada);
        }

        $libro->delete();

        return redirect()->route('libros.index')->with('success', 'Libro eliminado exitosamente.');
    }
}
