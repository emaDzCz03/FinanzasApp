@php
    $meses = [1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
              7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'];
@endphp

<x-app-layout>
    <x-slot name="header">Presupuestos de {{ mb_strtolower($meses[$mes]) }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('presupuestos.create') }}" class="btn-primary">+ Nuevo presupuesto</a>
    </x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <p class="text-sm text-gray-600">
            <span class="text-brand font-medium">Verde</span>: dentro del límite ·
            <span class="text-ambar font-medium">Ámbar</span>: al 100% ·
            <span class="text-rojo font-medium">Rojo</span>: excedido
        </p>

        <form method="GET" action="{{ route('presupuestos.index') }}" class="flex items-center gap-2">
            <select name="mes" class="field !w-auto py-2" aria-label="Mes">
                @foreach ($meses as $num => $nombre)
                    <option value="{{ $num }}" @selected($mes == $num)>{{ $nombre }}</option>
                @endforeach
            </select>
            <input type="number" name="anio" value="{{ $anio }}" class="field !w-24 py-2" aria-label="Año">
            <button type="submit" class="btn-outline py-2">Ver</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($presupuestos as $p)
            @php
                $limite = (float) $p->monto_limite;
                $estado = $p->gastado > $limite ? 'rojo' : ($p->gastado >= $limite ? 'ambar' : 'verde');
                $barra = ['verde' => 'bg-brand', 'ambar' => 'bg-ambar', 'rojo' => 'bg-rojo'][$estado];
                $texto = ['verde' => 'text-brand', 'ambar' => 'text-ambar', 'rojo' => 'text-rojo'][$estado];
            @endphp

            <div class="card p-5">
                <div class="flex items-baseline justify-between gap-3">
                    <h3 class="font-bold">{{ $p->categoria->nombre }}</h3>
                    <p class="text-sm text-gray-600">${{ number_format($p->gastado, 2) }} de ${{ number_format($limite, 2) }}</p>
                </div>

                <div class="mt-3 h-2.5 w-full rounded-full bg-track overflow-hidden">
                    <div class="{{ $barra }} h-full rounded-full" style="width: {{ min(100, $p->porcentaje) }}%"></div>
                </div>

                <div class="mt-2 flex items-center justify-between">
                    <p class="text-sm font-medium {{ $texto }}">
                        {{ $p->porcentaje }}% utilizado
                        @if ($estado === 'rojo')
                            · excedido por ${{ number_format($p->gastado - $limite, 2) }}
                        @endif
                    </p>

                    <div class="flex gap-3 text-xs">
                        <a href="{{ route('presupuestos.edit', $p) }}" class="text-gray-500 hover:text-brand">Editar</a>
                        <form action="{{ route('presupuestos.destroy', $p) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar este presupuesto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-500 hover:text-rojo">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500 md:col-span-2">No tienes presupuestos para este mes.</p>
        @endforelse
    </div>
</x-app-layout>
