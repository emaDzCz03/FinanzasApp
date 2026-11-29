<x-app-layout>
    <x-slot name="header">Metas de ahorro</x-slot>
    <x-slot name="actions">
        <a href="{{ route('metas.create') }}" class="btn-primary">+ Nueva meta</a>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse ($metas as $m)
            @php
                $completa = $m->porcentaje >= 100;
                $vencida = ! $completa && $m->dias < 0;
            @endphp

            <div class="card p-5 flex flex-col">
                <a href="{{ route('metas.show', $m) }}" class="font-bold hover:text-brand">{{ $m->nombre }}</a>

                <p class="mt-2 text-4xl font-bold tracking-tight">{{ $m->porcentaje }}%</p>

                <div class="mt-3 h-2.5 w-full rounded-full bg-track overflow-hidden">
                    <div class="{{ $vencida ? 'bg-rojo' : 'bg-brand' }} h-full rounded-full" style="width: {{ min(100, $m->porcentaje) }}%"></div>
                </div>

                <p class="mt-3 text-sm text-gray-600">${{ number_format($m->acumulado, 2) }} de ${{ number_format($m->monto_objetivo, 2) }}</p>
                <p class="mt-1 text-sm text-gray-600">Fecha límite: {{ $m->fecha_limite->locale('es')->translatedFormat('d M Y') }}</p>

                @if ($completa)
                    <p class="mt-1 text-sm font-medium text-brand">Meta alcanzada</p>
                @elseif ($vencida)
                    <p class="mt-1 text-sm font-medium text-rojo">Venció hace {{ abs($m->dias) }} días</p>
                @endif

                <a href="{{ route('metas.show', $m) }}#abono" class="btn-primary mt-4 w-full">Registrar abono</a>
            </div>
        @empty
            <p class="text-gray-500 md:col-span-2 xl:col-span-3">Aún no tienes metas de ahorro.</p>
        @endforelse
    </div>
</x-app-layout>
