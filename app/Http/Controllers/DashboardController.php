<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $zona = $user->zona_horaria;

        // El mes en curso se define en la zona del usuario y se convierte a UTC para consultar
        $ahora = now($zona);
        $rango = [$ahora->copy()->startOfMonth()->utc(), $ahora->copy()->endOfMonth()->utc()];

        $totales = $user->transacciones()
            ->whereBetween('fecha', $rango)
            ->selectRaw('tipo, SUM(monto) as total')
            ->groupBy('tipo')
            ->pluck('total', 'tipo');

        $ingresos = (float) ($totales['ingreso'] ?? 0);
        $gastos = (float) ($totales['gasto'] ?? 0);

        $recientes = $user->transacciones()
            ->with('categoria')
            ->orderByDesc('fecha')
            ->limit(5)
            ->get();

        $gastosPorCategoria = $user->transacciones()
            ->where('tipo', 'gasto')
            ->whereBetween('fecha', $rango)
            ->selectRaw('categoria_id, SUM(monto) as total')
            ->groupBy('categoria_id')
            ->pluck('total', 'categoria_id');

        $presupuestos = $user->presupuestos()
            ->with('categoria')
            ->where('mes', $ahora->month)
            ->where('anio', $ahora->year)
            ->get()
            ->map(function ($p) use ($gastosPorCategoria) {
                $p->gastado = (float) ($gastosPorCategoria[$p->categoria_id] ?? 0);
                $p->uso = $p->monto_limite > 0 ? round($p->gastado / $p->monto_limite * 100, 1) : 0;

                return $p;
            })
            ->sortByDesc('uso')
            ->take(4);

        $metas = $user->metasAhorro()
            ->withSum('abonos', 'monto')
            ->orderBy('fecha_limite')
            ->limit(3)
            ->get()
            ->map(function ($m) {
                $m->acumulado = (float) ($m->abonos_sum_monto ?? 0);
                $m->avance = $m->porcentaje($m->acumulado);

                return $m;
            });

        return view('dashboard', [
            'mesActual' => $ahora,
            'ingresos' => $ingresos,
            'gastos' => $gastos,
            'ahorroNeto' => $ingresos - $gastos,
            'recientes' => $recientes,
            'presupuestos' => $presupuestos,
            'metas' => $metas,
        ]);
    }
}
