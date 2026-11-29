@php
    $moneda = auth()->user()->moneda;
    $zona = auth()->user()->zona_horaria;
    $completa = $porcentaje >= 100;
    $vencida = !$completa && $dias < 0;
    $color = $completa ? 'bg-green-600' : ($vencida ? 'bg-red-600' : 'bg-blue-600');
    $falta = max(0, (float) $meta->monto_objetivo - $acumulado);
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $meta->nombre }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            {{-- Progreso --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-3xl font-semibold">${{ number_format($acumulado, 2) }} <span class="text-base text-gray-500">{{ $moneda }}</span></p>
                        <p class="text-sm text-gray-600">de ${{ number_format($meta->monto_objetivo, 2) }} · Faltan ${{ number_format($falta, 2) }}</p>
                    </div>
                    <div class="text-sm text-right">
                        <a href="{{ route('metas.edit', $meta) }}" class="text-blue-600 mr-3">Editar</a>
                        <form action="{{ route('metas.destroy', $meta) }}" method="POST" class="inline"
                              onsubmit="return confirm('¿Eliminar esta meta y todos sus abonos?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600">Eliminar</button>
                        </form>
                    </div>
                </div>

                <div class="w-full bg-gray-200 rounded-full h-5 overflow-hidden">
                    <div class="{{ $color }} h-5" style="width: {{ min(100, $porcentaje) }}%"></div>
                </div>

                <p class="mt-2 text-sm font-medium {{ $completa ? 'text-green-700' : ($vencida ? 'text-red-700' : 'text-gray-700') }}">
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
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Registrar abono</h3>
                <form method="POST" action="{{ route('metas.abonos.store', $meta) }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    @csrf
                    <div>
                        <x-input-label for="monto" value="Monto" />
                        <x-text-input id="monto" name="monto" type="number" step="0.01" min="0.01" class="block w-full"
                                      :value="old('monto')" required />
                        <x-input-error class="mt-1" :messages="$errors->get('monto')" />
                    </div>
                    <div>
                        <x-input-label for="fecha" value="Fecha" />
                        <x-text-input id="fecha" name="fecha" type="date" class="block w-full"
                                      :value="old('fecha', now($zona)->toDateString())" required />
                        <x-input-error class="mt-1" :messages="$errors->get('fecha')" />
                    </div>
                    <div>
                        <x-input-label for="nota" value="Nota (opcional)" />
                        <x-text-input id="nota" name="nota" class="block w-full" :value="old('nota')" />
                        <x-input-error class="mt-1" :messages="$errors->get('nota')" />
                    </div>
                    <div class="flex items-end">
                        <x-primary-button>Abonar</x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Historial --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Historial de abonos</h3>
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Fecha</th>
                            <th>Nota</th>
                            <th class="text-right">Monto</th>
                            <th class="text-right"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($abonos as $abono)
                            <tr class="border-b">
                                <td class="py-2">{{ $abono->fecha->format('d/m/Y') }}</td>
                                <td class="text-gray-600">{{ $abono->nota ?? '—' }}</td>
                                <td class="text-right font-medium text-green-700">+${{ number_format($abono->monto, 2) }}</td>
                                <td class="text-right">
                                    <form action="{{ route('metas.abonos.destroy', [$meta, $abono]) }}" method="POST" class="inline"
                                          onsubmit="return confirm('¿Eliminar este abono?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-gray-500">Aún no hay abonos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $abonos->links() }}</div>
            </div>

            <a href="{{ route('metas.index') }}" class="inline-block text-gray-600">← Volver a mis metas</a>
        </div>
    </div>
</x-app-layout>