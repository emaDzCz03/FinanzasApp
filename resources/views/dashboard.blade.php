@php
    $moneda = auth()->user()->moneda;
    $zona = auth()->user()->zona_horaria;
@endphp

<x-app-layout>
    <x-slot name="header">Resumen</x-slot>
    <x-slot name="actions">
        <a href="{{ route('transacciones.index') }}#nueva" class="btn-primary">+ Nueva transacción</a>
    </x-slot>

    <p class="-mt-3 mb-5 text-sm text-gray-500">
        {{ mb_convert_case($mesActual->copy()->locale('es')->translatedFormat('F Y'), MB_CASE_TITLE) }} · montos en {{ $moneda }}
    </p>

    {{-- Indicadores del mes --}}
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
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Últimas transacciones --}}
        <div class="card p-6">
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-lg font-bold">Últimas transacciones</h2>
                <a href="{{ route('transacciones.index') }}" class="text-sm text-brand hover:text-brand-dark">Ver todas</a>
            </div>

            @forelse ($recientes as $t)
                @php $esIngreso = $t->tipo === 'ingreso'; @endphp
                <div class="flex items-center justify-between gap-4 py-3 border-b border-gray-100 last:border-0">
                    <div class="min-w-0">
                        <p class="font-medium truncate">{{ $t->descripcion ?: $t->categoria->nombre }}</p>
                        <p class="text-xs text-gray-500">
                            {{ $t->categoria->nombre }} ·
                            {{ $t->fecha->copy()->timezone($zona)->locale('es')->translatedFormat('d M') }}
                        </p>
                    </div>
                    <p class="font-semibold {{ $esIngreso ? 'text-brand' : 'text-rojo' }}">
                        {{ $esIngreso ? '+' : '-' }} ${{ number_format($t->monto, 2) }}
                    </p>
                </div>
            @empty
                <p class="py-6 text-center text-gray-500">Aún no has registrado transacciones.</p>
            @endforelse
        </div>

        {{-- Presupuestos del mes --}}
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold">Presupuestos del mes</h2>
                <a href="{{ route('presupuestos.index') }}" class="text-sm text-brand hover:text-brand-dark">Ver todos</a>
            </div>

            @forelse ($presupuestos as $p)
                @php
                    $limite = (float) $p->monto_limite;
                    $estado = $p->gastado > $limite ? 'rojo' : ($p->gastado >= $limite ? 'ambar' : 'verde');
                    $barra = ['verde' => 'bg-brand', 'ambar' => 'bg-ambar', 'rojo' => 'bg-rojo'][$estado];
                    $texto = ['verde' => 'text-brand', 'ambar' => 'text-ambar', 'rojo' => 'text-rojo'][$estado];
                @endphp
                <div class="mb-4 last:mb-0">
                    <div class="flex items-baseline justify-between gap-3">
                        <p class="font-medium">{{ $p->categoria->nombre }}</p>
                        <p class="text-sm text-gray-600">${{ number_format($p->gastado, 2) }} de ${{ number_format($limite, 2) }}</p>
                    </div>
                    <div class="mt-2 h-2.5 w-full rounded-full bg-track overflow-hidden">
                        <div class="{{ $barra }} h-full rounded-full" style="width: {{ min(100, $p->uso) }}%"></div>
                    </div>
                    <p class="mt-1 text-xs font-medium {{ $texto }}">{{ $p->uso }}% utilizado</p>
                </div>
            @empty
                <p class="py-6 text-center text-gray-500">No tienes presupuestos este mes.</p>
            @endforelse
        </div>
    </div>

    {{-- Metas de ahorro --}}
    <div class="mt-6 card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold">Metas de ahorro</h2>
            <a href="{{ route('metas.index') }}" class="text-sm text-brand hover:text-brand-dark">Ver todas</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($metas as $m)
                <a href="{{ route('metas.show', $m) }}" class="block">
                    <p class="font-medium">{{ $m->nombre }}</p>
                    <p class="mt-1 text-3xl font-bold tracking-tight">{{ $m->avance }}%</p>
                    <div class="mt-2 h-2.5 w-full rounded-full bg-track overflow-hidden">
                        <div class="bg-brand h-full rounded-full" style="width: {{ min(100, $m->avance) }}%"></div>
                    </div>
                    <p class="mt-2 text-sm text-gray-600">${{ number_format($m->acumulado, 2) }} de ${{ number_format($m->monto_objetivo, 2) }}</p>
                </a>
            @empty
                <p class="text-gray-500 md:col-span-3">Aún no tienes metas de ahorro.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
