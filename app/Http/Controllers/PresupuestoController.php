<?php

namespace App\Http\Controllers;

use App\Models\Presupuesto;
use Illuminate\Http\Request;
use App\Http\Requests\PresupuestoRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

class PresupuestoController extends Controller
{


public function index(Request $request)
{
    $user = $request->user();
    $zona = $user->zona_horaria;

    $mes = min(12, max(1, (int) $request->input('mes', now($zona)->month)));
    $anio = (int) $request->input('anio', now($zona)->year);

    $base = Carbon::create($anio, $mes, 1, 0, 0, 0, $zona);

    // Una sola consulta con los gastos de todas las categorías del mes
    $gastos = $user->transacciones()
        ->where('tipo', 'gasto')
        ->whereBetween('fecha', [$base->copy()->utc(), $base->copy()->endOfMonth()->utc()])
        ->selectRaw('categoria_id, SUM(monto) as total')
        ->groupBy('categoria_id')
        ->pluck('total', 'categoria_id');

    $presupuestos = $user->presupuestos()
        ->with('categoria')
        ->where('mes', $mes)
        ->where('anio', $anio)
        ->get()
        ->map(function ($p) use ($gastos) {
            $p->gastado = (float) ($gastos[$p->categoria_id] ?? 0);
            $p->porcentaje = $p->monto_limite > 0
                ? round($p->gastado / $p->monto_limite * 100, 1)
                : 0;
            return $p;
        });

    return view('presupuestos.index', compact('presupuestos', 'mes', 'anio'));
}

public function create(Request $request)
{
    $categorias = $request->user()->categorias()->where('tipo', 'gasto')->orderBy('nombre')->get();

    return view('presupuestos.create', compact('categorias'));
}

public function store(PresupuestoRequest $request)
{
    $presupuesto = $request->user()->presupuestos()->create($request->validated());

    return redirect()->route('presupuestos.index', ['mes' => $presupuesto->mes, 'anio' => $presupuesto->anio])
        ->with('status', 'Presupuesto creado correctamente.');
}

public function edit(Request $request, Presupuesto $presupuesto)
{
    Gate::authorize('update', $presupuesto);

    $categorias = $request->user()->categorias()->where('tipo', 'gasto')->orderBy('nombre')->get();

    return view('presupuestos.edit', compact('presupuesto', 'categorias'));
}

public function update(PresupuestoRequest $request, Presupuesto $presupuesto)
{
    Gate::authorize('update', $presupuesto);

    $presupuesto->update($request->validated());

    return redirect()->route('presupuestos.index', ['mes' => $presupuesto->mes, 'anio' => $presupuesto->anio])
        ->with('status', 'Presupuesto actualizado.');
}

public function destroy(Presupuesto $presupuesto)
{
    Gate::authorize('delete', $presupuesto);

    $presupuesto->delete();

    return redirect()->route('presupuestos.index', ['mes' => $presupuesto->mes, 'anio' => $presupuesto->anio])
        ->with('status', 'Presupuesto eliminado.');
}
}
