<?php

namespace App\Http\Controllers;

use App\Models\MetaAhorro;
use Illuminate\Http\Request;
use App\Http\Requests\MetaAhorroRequest;
use Illuminate\Support\Facades\Gate;

class MetaAhorroController extends Controller
{


public function index(Request $request)
{
    $zona = $request->user()->zona_horaria;

    $metas = $request->user()->metasAhorro()
        ->withSum('abonos', 'monto')
        ->orderBy('fecha_limite')
        ->get()
        ->map(function ($m) use ($zona) {
            $m->acumulado = (float) ($m->abonos_sum_monto ?? 0);
            $m->porcentaje = $m->porcentaje($m->acumulado);
            $m->dias = $m->diasRestantes($zona);
            return $m;
        });

    return view('metas.index', compact('metas'));
}

public function create()
{
    return view('metas.create');
}

public function store(MetaAhorroRequest $request)
{
    $meta = $request->user()->metasAhorro()->create($request->validated());

    return redirect()->route('metas.show', $meta)
        ->with('status', 'Meta creada correctamente.');
}

public function show(Request $request, MetaAhorro $meta)
{
    Gate::authorize('view', $meta);

    $acumulado = $meta->acumulado();
    $porcentaje = $meta->porcentaje($acumulado);
    $dias = $meta->diasRestantes($request->user()->zona_horaria);
    $abonos = $meta->abonos()->orderByDesc('fecha')->orderByDesc('id')->paginate(10);

    return view('metas.show', compact('meta', 'acumulado', 'porcentaje', 'dias', 'abonos'));
}

public function edit(MetaAhorro $meta)
{
    Gate::authorize('update', $meta);

    return view('metas.edit', compact('meta'));
}

public function update(MetaAhorroRequest $request, MetaAhorro $meta)
{
    Gate::authorize('update', $meta);

    $meta->update($request->validated());

    return redirect()->route('metas.show', $meta)
        ->with('status', 'Meta actualizada.');
}

public function destroy(MetaAhorro $meta)
{
    Gate::authorize('delete', $meta);

    $meta->delete();   // los abonos se eliminan en cascada

    return redirect()->route('metas.index')
        ->with('status', 'Meta eliminada.');
}
}
