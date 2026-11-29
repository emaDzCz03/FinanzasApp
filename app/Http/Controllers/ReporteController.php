<?php

namespace App\Http\Controllers;

use App\Models\AbonoMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'mes' => ['nullable', 'integer', 'between:1,12'],
            'anio' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $user = $request->user();
        $zona = $user->zona_horaria;

        $mes = (int) $request->input('mes', now($zona)->month);
        $anio = (int) $request->input('anio', now($zona)->year);

        // El mes se define en la zona del usuario y se convierte a UTC para consultar
        $inicioMes = Carbon::create($anio, $mes, 1, 0, 0, 0, $zona);
        $finMes = $inicioMes->copy()->endOfMonth();
        $rangoMes = [$inicioMes->copy()->utc(), $finMes->copy()->utc()];

        // 1. Resumen del mes
        $totales = $user->transacciones()
            ->whereBetween('fecha', $rangoMes)
            ->selectRaw('tipo, SUM(monto) as total')
            ->groupBy('tipo')
            ->pluck('total', 'tipo');

        $ingresos = (float) ($totales['ingreso'] ?? 0);
        $gastos = (float) ($totales['gasto'] ?? 0);
        $ahorroNeto = $ingresos - $gastos;

        // 2. Gastos por categoría (pastel)
        $gastosPorCategoria = $user->transacciones()
            ->where('tipo', 'gasto')
            ->whereBetween('fecha', $rangoMes)
            ->selectRaw('categoria_id, SUM(monto) as total')
            ->groupBy('categoria_id')
            ->pluck('total', 'categoria_id');

        $nombres = $user->categorias()
            ->whereIn('id', $gastosPorCategoria->keys())
            ->pluck('nombre', 'id');

        $pastel = $gastosPorCategoria
            ->map(fn ($total, $id) => [
                'nombre' => $nombres[$id] ?? 'Sin categoría',
                'total' => (float) $total,
            ])
            ->sortByDesc('total')
            ->values();

        // 3. Flujo de efectivo del año (líneas)
        $inicioAnio = Carbon::create($anio, 1, 1, 0, 0, 0, $zona);
        $finAnio = $inicioAnio->copy()->endOfYear();

        $ingresosMes = array_fill(1, 12, 0.0);
        $gastosMes = array_fill(1, 12, 0.0);

        $user->transacciones()
            ->whereBetween('fecha', [$inicioAnio->copy()->utc(), $finAnio->copy()->utc()])
            ->get(['tipo', 'monto', 'fecha'])
            ->each(function ($t) use (&$ingresosMes, &$gastosMes, $zona) {
                $m = $t->fecha->copy()->timezone($zona)->month;

                if ($t->tipo === 'ingreso') {
                    $ingresosMes[$m] += (float) $t->monto;
                } else {
                    $gastosMes[$m] += (float) $t->monto;
                }
            });

        $netoMes = [];
        foreach (range(1, 12) as $m) {
            $netoMes[] = round($ingresosMes[$m] - $gastosMes[$m], 2);
        }

        // 4. Dinero abonado a metas de ahorro en el mes (informativo)
        $abonado = (float) AbonoMeta::whereHas('meta', fn ($q) => $q->where('user_id', $user->id))
            ->whereBetween('fecha', [$inicioMes->toDateString(), $finMes->toDateString()])
            ->sum('monto');

        return view('reportes.index', [
            'mes' => $mes,
            'anio' => $anio,
            'ingresos' => $ingresos,
            'gastos' => $gastos,
            'ahorroNeto' => $ahorroNeto,
            'abonado' => $abonado,
            'pastel' => $pastel,
            'ingresosMes' => array_values($ingresosMes),
            'gastosMes' => array_values($gastosMes),
            'netoMes' => $netoMes,
        ]);
    }
}