@php
    $moneda = auth()->user()->moneda;
    $zona = auth()->user()->zona_horaria;
    $completa = $porcentaje >= 100;
    $vencida = ! $completa && $dias < 0;
    $falta = max(0, (float) $meta->monto_objetivo - $acumulado);
@endphp

<x-app-layout>
    <x-slot name="header">{{ $meta->nombre }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('metas.edit', $meta) }}" class="btn-outline">Editar</a>
        <form action="{{ route('metas.destroy', $meta) }}" method="POST"
              onsubmit="return confirm('¿Eliminar esta meta y todos sus abonos?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-outline text-rojo">Eliminar</button>
        </form>
    </x-slot>

    <div class="space-y-6 max-w-4xl">

        {{-- Progreso --}}
        <div class="card p-6">
            <p class="text-4xl font-bold tracking-tight">
                ${{ number_format($acumulado, 2) }}
                <span class="text-base font-medium text-gray-500">{{ $moneda }}</span>
            </p>
            <p class="mt-1 text-sm text-gray-600">
                de ${{ number_format($meta->monto_objetivo, 2) }} · Faltan ${{ number_format($falta, 2) }}
            </p>

            <div class="mt-4 h-3 w-full rounded-full bg-track overflow-hidden">
                <div class="{{ $vencida ? 'bg-rojo' : 'bg-brand' }} h-full rounded-full" style="width: {{ min(100, $porcentaje) }}%"></div>
            </div>

            <p class="mt-2 text-sm font-medium {{ $completa ? 'text-brand' : ($vencida ? 'text-rojo' : 'text-gray-700') }}">
                {{ $porcentaje }}% ·
                @if ($completa)
                    Meta alcanzada
                @elseif ($vencida)
                    Venció el {{ $meta->fecha_limite->format('d/m/Y') }}
                @elseif ($dias === 0)
                    Vence hoy
                @else
                    Faltan {{ $dias }} días (límite {{ $meta->fecha_limite->format('d/m/Y') }})
                @endif
            </p>
        </div>

        {{-- Nuevo abono --}}
        <div id="abono" class="card p-6">
            <h2 class="text-lg font-bold mb-4">Registrar abono</h2>

            <form method="POST" action="{{ route('metas.abonos.store', $meta) }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                @csrf
                <div>
                    <label for="monto" class="etiqueta">Monto</label>
                    <input id="monto" name="monto" type="number" step="0.01" min="0.01" class="field" value="{{ old('monto') }}" required>
                    <x-input-error class="mt-1" :messages="$errors->get('monto')" />
                </div>
                <div>
                    <label for="fecha" class="etiqueta">Fecha</label>
                    <input id="fecha" name="fecha" type="date" class="field" value="{{ old('fecha', now($zona)->toDateString()) }}" required>
                    <x-input-error class="mt-1" :messages="$errors->get('fecha')" />
                </div>
                <div>
                    <label for="nota" class="etiqueta">Nota (opcional)</label>
                    <input id="nota" name="nota" type="text" class="field" value="{{ old('nota') }}">
                    <x-input-error class="mt-1" :messages="$errors->get('nota')" />
                </div>
                <div class="flex items-end">
                    <x-primary-button class="w-full">Abonar</x-primary-button>
                </div>
            </form>
        </div>

        {{-- Historial --}}
        <div class="card p-6">
            <h2 class="text-lg font-bold mb-2">Historial de abonos</h2>

            @forelse ($abonos as $abono)
                <div class="flex items-center justify-between gap-4 py-3 border-b border-gray-100 last:border-0">
                    <div class="min-w-0">
                        <p class="font-medium">{{ $abono->fecha->format('d/m/Y') }}</p>
                        <p class="text-sm text-gray-500 truncate">{{ $abono->nota ?? '—' }}</p>
                    </div>

                    <div class="flex items-center gap-4">
                        <p class="font-semibold text-brand">+ ${{ number_format($abono->monto, 2) }}</p>
                        <form action="{{ route('metas.abonos.destroy', [$meta, $abono]) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar este abono?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-gray-500 hover:text-rojo">Eliminar</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="py-6 text-center text-gray-500">Aún no hay abonos.</p>
            @endforelse

            <div class="mt-4">{{ $abonos->links() }}</div>
        </div>

        <a href="{{ route('metas.index') }}" class="inline-block text-sm text-gray-600 hover:text-gray-900">← Volver a mis metas</a>
    </div>
</x-app-layout>
