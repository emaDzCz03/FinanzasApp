@php
    $meses = [1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
              7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'];
    $moneda = auth()->user()->moneda;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reportes</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Selector de periodo --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('reportes.index') }}" class="flex flex-wrap items-end gap-3">
                    <div>
                        <x-input-label for="mes" value="Mes" />
                        <select id="mes" name="mes" class="block border-gray-300 rounded-md shadow-sm">
                            @foreach ($meses as $num => $nombre)
                                <option value="{{ $num }}" @selected($mes == $num)>{{ $nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="anio" value="Año" />
                        <x-text-input id="anio" name="anio" type="number" class="block w-28" :value="$anio" />
                    </div>
                    <x-primary-button>Ver</x-primary-button>
                </form>
            </div>

            {{-- Resumen mensual --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Ingresos</p>
                    <p class="text-2xl font-semibold text-green-700">${{ number_format($ingresos, 2) }}</p>
                    <p class="text-xs text-gray-400">{{ $moneda }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Gastos</p>
                    <p class="text-2xl font-semibold text-red-700">${{ number_format($gastos, 2) }}</p>
                    <p class="text-xs text-gray-400">{{ $moneda }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Ahorro neto</p>
                    <p class="text-2xl font-semibold {{ $ahorroNeto >= 0 ? 'text-blue-700' : 'text-red-700' }}">
                        {{ $ahorroNeto < 0 ? '-' : '' }}${{ number_format(abs($ahorroNeto), 2) }}
                    </p>
                    <p class="text-xs text-gray-400">
                        @if ($ingresos > 0)
                            {{ round($ahorroNeto / $ingresos * 100, 1) }}% de tus ingresos
                        @else
                            {{ $moneda }}
                        @endif
                    </p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Abonado a metas</p>
                    <p class="text-2xl font-semibold text-gray-800">${{ number_format($abonado, 2) }}</p>
                    <p class="text-xs text-gray-400">{{ $moneda }} en {{ $meses[$mes] }}</p>
                </div>
            </div>

            {{-- Gráficas --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium mb-4">Gastos por categoría · {{ $meses[$mes] }} {{ $anio }}</h3>
                    @if ($pastel->isEmpty())
                        <p class="text-gray-500">No hay gastos registrados en este mes.</p>
                    @else
                        <div class="relative h-72"><canvas id="graficaPastel"></canvas></div>
                    @endif
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium mb-4">Flujo de efectivo · {{ $anio }}</h3>
                    <div class="relative h-72"><canvas id="graficaLineas"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Chart) return;

            const formato = (n) => '$' + Number(n).toLocaleString('es-MX', {
                minimumFractionDigits: 2, maximumFractionDigits: 2,
            });

            // Pastel: gastos por categoría
            const nombres = @json($pastel->pluck('nombre'));
            const totales = @json($pastel->pluck('total'));
            const lienzoPastel = document.getElementById('graficaPastel');

            if (lienzoPastel && totales.length) {
                const suma = totales.reduce((a, b) => a + b, 0);

                new Chart(lienzoPastel, {
                    type: 'pie',
                    data: {
                        labels: nombres,
                        datasets: [{
                            data: totales,
                            backgroundColor: nombres.map((_, i) => `hsl(${(i * 47) % 360} 65% 55%)`),
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => `${ctx.label}: ${formato(ctx.parsed)} (${(ctx.parsed / suma * 100).toFixed(1)}%)`,
                                },
                            },
                        },
                    },
                });
            }

            // Líneas: flujo de efectivo del año
            new Chart(document.getElementById('graficaLineas'), {
                type: 'line',
                data: {
                    labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                    datasets: [
                        { label: 'Ingresos', data: @json($ingresosMes), borderColor: '#15803d', backgroundColor: '#15803d', tension: 0.3 },
                        { label: 'Gastos', data: @json($gastosMes), borderColor: '#b91c1c', backgroundColor: '#b91c1c', tension: 0.3 },
                        { label: 'Neto', data: @json($netoMes), borderColor: '#1d4ed8', backgroundColor: '#1d4ed8', borderDash: [6, 4], tension: 0.3 },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: { callbacks: { label: (ctx) => `${ctx.dataset.label}: ${formato(ctx.parsed.y)}` } },
                    },
                    scales: { y: { ticks: { callback: (v) => '$' + Number(v).toLocaleString('es-MX') } } },
                },
            });
        });
    </script>
</x-app-layout>