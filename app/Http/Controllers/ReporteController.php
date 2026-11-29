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

        // 2. Gastos por categoría (pastel): las 5 mayores y el resto agrupado en "Otros"
        $gastosPorCategoria = $user->transacciones()
            ->where('tipo', 'gasto')
            ->whereBetween('fecha', $rangoMes)
            ->selectRaw('categoria_id, SUM(monto) as total')
            ->groupBy('categoria_id')
            ->pluck('total', 'categoria_id');

        $nombres = $user->categorias()
            ->whereIn('id', $gastosPorCategoria->keys())
            ->pluck('nombre', 'id');

        $ordenadas = $gastosPorCategoria
            ->map(fn ($total, $id) => [
                'nombre' => $nombres[$id] ?? 'Sin categoría',
                'total' => (float) $total,
            ])
            ->sortByDesc('total')
            ->values();

        $pastel = $ordenadas->take(5);
        $resto = $ordenadas->slice(5)->sum('total');
        if ($resto > 0) {
            $pastel->push(['nombre' => 'Otros', 'total' => (float) $resto]);
        }

        // 3. Ingresos vs. gastos de los últimos 6 meses, terminando en el mes elegido
        $primerMes = $inicioMes->copy()->subMonthsNoOverflow(5);

        $meses6 = [];
        for ($i = 0; $i < 6; $i++) {
            $m = $primerMes->copy()->addMonthsNoOverflow($i);
            $meses6[$m->format('Y-m')] = [
                'etiqueta' => mb_convert_case($m->locale('es')->translatedFormat('M'), MB_CASE_TITLE),
                'ingresos' => 0.0,
                'gastos' => 0.0,
            ];
        }

        $user->transacciones()
            ->whereBetween('fecha', [$primerMes->copy()->utc(), $finMes->copy()->utc()])
            ->get(['tipo', 'monto', 'fecha'])
            ->each(function ($t) use (&$meses6, $zona) {
                $clave = $t->fecha->copy()->timezone($zona)->format('Y-m');

                if (! isset($meses6[$clave])) {
                    return;
                }

                $campo = $t->tipo === 'ingreso' ? 'ingresos' : 'gastos';
                $meses6[$clave][$campo] += (float) $t->monto;
            });

        $serie = collect($meses6)->values();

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
            'etiquetas' => $serie->pluck('etiqueta'),
            'ingresosSerie' => $serie->pluck('ingresos')->map(fn ($v) => round($v, 2)),
            'gastosSerie' => $serie->pluck('gastos')->map(fn ($v) => round($v, 2)),
            'netoSerie' => $serie->map(fn ($f) => round($f['ingresos'] - $f['gastos'], 2)),
        ]);
    }
}
