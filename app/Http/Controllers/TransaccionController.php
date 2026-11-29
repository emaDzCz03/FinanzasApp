<?php

namespace App\Http\Controllers;

use App\Models\Transaccion;
use Illuminate\Http\Request;
use App\Http\Requests\TransaccionRequest;
use Illuminate\Support\Facades\Gate;

class TransaccionController extends Controller
{

    public function index(Request $request)
    {
        $filtros = $request->only(['desde', 'hasta', 'categoria_id', 'tipo', 'buscar', 'mes']);

        $transacciones = $request->user()->transacciones()
            ->with('categoria')
            ->filtrar($filtros, $request->user()->zona_horaria)
            ->orderByDesc('fecha')
            ->paginate(10)
            ->withQueryString();
            

        $categorias = $request->user()->categorias()->orderBy('nombre')->get();

        return view('transacciones.index', compact('transacciones', 'categorias', 'filtros'));
    }

    public function create(Request $request)
    {
        $categorias = $request->user()->categorias()->orderBy('nombre')->get(['id', 'nombre', 'tipo']);

        return view('transacciones.create', compact('categorias'));
    }

    public function store(TransaccionRequest $request)
    {
        $user = $request->user();
        // store
$transaccion = $user->transacciones()->create($request->datos());


        $mensaje = 'Transacción registrada correctamente.';
        $alerta = null;

        if ($transaccion->tipo === 'gasto') {
            $local = $transaccion->fecha->copy()->timezone($user->zona_horaria);

            $presupuesto = $user->presupuestos()
                ->where('categoria_id', $transaccion->categoria_id)
                ->where('mes', $local->month)
                ->where('anio', $local->year)
                ->first();

            if ($presupuesto && $presupuesto->monto_limite > 0) {
                $pct = round($presupuesto->gastado($user->zona_horaria) / $presupuesto->monto_limite * 100, 1);

                if ($pct >= 100) {
                    $alerta = "Superaste el presupuesto de {$transaccion->categoria->nombre} ({$pct}%).";
                } elseif ($pct >= 80) {
                    $alerta = "Llevas {$pct}% del presupuesto de {$transaccion->categoria->nombre}.";
                }
            }
        }

        return redirect()->route('transacciones.index')
            ->with('status', $mensaje)
            ->with('alerta', $alerta);
    }

    public function edit(Request $request, Transaccion $transaccion)
    {
        Gate::authorize('update', $transaccion);

        $categorias = $request->user()->categorias()->orderBy('nombre')->get(['id', 'nombre', 'tipo']);

        return view('transacciones.edit', compact('transaccion', 'categorias'));
    }

    public function update(TransaccionRequest $request, Transaccion $transaccion)
    {
        Gate::authorize('update', $transaccion);
        
// update
$transaccion->update($request->datos());

        return redirect()->route('transacciones.index')
            ->with('status', 'Transacción actualizada.');
    }

    public function destroy(Transaccion $transaccion)
    {
        Gate::authorize('delete', $transaccion);

        $transaccion->delete();

        return redirect()->route('transacciones.index')
            ->with('status', 'Transacción eliminada.');
    }

}
