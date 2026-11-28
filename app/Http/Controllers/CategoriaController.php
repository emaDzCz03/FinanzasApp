<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Http\Requests\CategoriaRequest;
use Illuminate\Support\Facades\Gate;

class CategoriaController extends Controller
{

public function index()
{
    $categorias = auth()->user()->categorias()
        ->orderBy('tipo')->orderBy('nombre')
        ->paginate(10);

    return view('categorias.index', compact('categorias'));
}

public function create()
{
    return view('categorias.create');
}

public function store(CategoriaRequest $request)
{
    $request->user()->categorias()->create($request->validated());

    return redirect()->route('categorias.index')
        ->with('status', 'Categoría creada correctamente.');
}

public function edit(Categoria $categoria)
{
    Gate::authorize('update', $categoria);

    return view('categorias.edit', compact('categoria'));
}

public function update(CategoriaRequest $request, Categoria $categoria)
{
    Gate::authorize('update', $categoria);

    $categoria->update($request->validated());

    return redirect()->route('categorias.index')
        ->with('status', 'Categoría actualizada.');
}

public function destroy(Categoria $categoria)
{
    Gate::authorize('delete', $categoria);

    if ($categoria->transacciones()->exists()) {
        return back()->withErrors('No puedes eliminar una categoría que tiene transacciones.');
    }

    $categoria->delete();

    return redirect()->route('categorias.index')
        ->with('status', 'Categoría eliminada.');
}
}
