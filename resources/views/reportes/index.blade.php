@php
    $meses = [1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
              7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'];
    $moneda = auth()->user()->moneda;
@endphp

<x-app-layout>
    <x-slot name="header">Reportes</x-slot>
    <x-slot name="actions">
        <form method="GET" action="{{ route('reportes.index') }}" class="flex items-center gap-2">
            <select name="mes" class="field !w-auto py-2" aria-label="Mes">
                @foreach ($meses as $num => $nombre)
                    <option value="{{ $num }}" @selected($mes == $num)>{{ $nombre }}</option>
                @endforeach
            </select>
            <input type="number" name="anio" value="{{ $anio }}" class="field !w-24 py-2" aria-label="Año">
            <button type="submit" class="btn-outline py-2">Ver</button>
        </form>
    </x-slot>

    <p class="-mt-3 mb-5 text-sm text-gray-500">{{ $meses[$mes] }} {{ $anio }} · montos en {{ $moneda }}</p>

    {{-- Resumen mensual --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="card p-5">
            <p class="text-sm text-gray-500">Ingresos</p>
            <p class="mt-1 text-3xl font-bold text-brand">${{ number_format($ingresos, 2) }}</p>
        </div>

        <div class="card p-5">
            <p class="text-sm text-gray-500">Gastos</p>
            <p class="mt-1 text-3xl font-bold text-rojo">${{ number_format($gastos, 2) }}</p>
        </div>

        <div class="card p-5">
            <p class="text-sm text-gray-500">Ahorro neto</p>
            <p class="mt-1 text-3xl font-bold {{ $ahorroNeto < 0 ? 'text-rojo' : 'text-gray-900' }}">
                {{ $ahorroNeto < 0 ? '-' : '' }}${{ number_format(abs($ahorroNeto), 2) }}
            </p>
            <p class="mt-1 text-xs text-gray-500">
                @if ($ingresos > 0)
                    {{ round($ahorroNeto / $ingresos * 100, 1) }}% de tus ingresos ·
                @endif
                Abonado a metas: ${{ number_format($abonado, 2) }}
            </p>
        </div>
    </div>

    {{-- Gráficas --}}
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-5 gap-6">
        <div class="card p-6 lg:col-span-3">
            <h2 class="text-lg font-bold mb-4">Ingresos vs. gastos (6 meses)</h2>
            <div class="relative h-72"><canvas id="graficaFlujo"></canvas></div>
        </div>

        <div class="card p-6 lg:col-span-2">
            <h2 class="text-lg font-bold mb-4 text-center">Gastos por categoría</h2>
            @if ($pastel->isEmpty())
                <p class="py-16 text-center text-gray-500">No hay gastos registrados en este mes.</p>
            @else
                <div class="relative h-72"><canvas id="graficaPastel"></canvas></div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Chart) return;

            const VERDE = '#1f7a5a', AMBAR = '#c47f1e', ROJO = '#b3372d', GRIS = '#6b7c74';
            const dinero = (n) => '$' + Number(n).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            // Barras (ingresos y gastos) con la línea del flujo neto
            new Chart(document.getElementById('graficaFlujo'), {
                data: {
                    labels: @json($etiquetas),
                    datasets: [
                        { type: 'bar', label: 'Ingresos', data: @json($ingresosSerie), backgroundColor: VERDE, borderRadius: 4 },
                        { type: 'bar', label: 'Gastos', data: @json($gastosSerie), backgroundColor: AMBAR, borderRadius: 4 },
                        { type: 'line', label: 'Neto', data: @json($netoSerie), borderColor: '#374151', backgroundColor: '#374151',
                          borderDash: [6, 4], tension: 0.3, pointRadius: 3 },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: { callbacks: { label: (c) => `${c.dataset.label}: ${dinero(c.parsed.y)}` } },
                    },
                    scales: { y: { ticks: { callback: (v) => '$' + Number(v).toLocaleString('es-MX') } } },
                },
            });

            // Pastel (gastos por categoría)
            const lienzo = document.getElementById('graficaPastel');
            if (lienzo) {
                const nombres = @json($pastel->pluck('nombre'));
                const totales = @json($pastel->pluck('total'));
                const suma = totales.reduce((a, b) => a + b, 0);

                new Chart(lienzo, {
                    type: 'pie',
                    data: {
                        labels: nombres,
                        datasets: [{ data: totales, backgroundColor: [VERDE, AMBAR, ROJO, GRIS, '#3b82a0', '#8a6bb1'] }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: {
                                callbacks: {
                                    label: (c) => `${c.label}: ${dinero(c.parsed)} (${(c.parsed / suma * 100).toFixed(1)}%)`,
                                },
                            },
                        },
                    },
                });
            }
        });
    </script>
</x-app-layout>
