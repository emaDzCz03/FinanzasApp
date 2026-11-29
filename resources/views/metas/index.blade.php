@php $moneda = auth()->user()->moneda; @endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Metas de ahorro</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if (session('status'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
                @endif

                <a href="{{ route('metas.create') }}"
                   class="inline-block mb-6 px-4 py-2 bg-gray-800 text-white rounded">Nueva meta</a>

                @forelse ($metas as $m)
                    @php
                        $completa = $m->porcentaje >= 100;
                        $vencida = !$completa && $m->dias < 0;
                        $color = $completa ? 'bg-green-600' : ($vencida ? 'bg-red-600' : 'bg-blue-600');
                    @endphp

                    <a href="{{ route('metas.show', $m) }}" class="block mb-4 border rounded p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-medium">{{ $m->nombre }}</p>
                                <p class="text-sm text-gray-600">
                                    ${{ number_format($m->acumulado, 2) }} de ${{ number_format($m->monto_objetivo, 2) }} {{ $moneda }}
                                </p>
                            </div>
                            <p class="text-sm text-right
                                {{ $completa ? 'text-green-700' : ($vencida ? 'text-red-700' : 'text-gray-600') }}">
                                @if ($completa)
                                    Meta alcanzada
                                @elseif ($vencida)
                                    Venció hace {{ abs($m->dias) }} días
                                @elseif ($m->dias === 0)
                                    Vence hoy
                                @else
                                    Faltan {{ $m->dias }} días
                                @endif
                                <br>
                                <span class="text-gray-500">Límite: {{ $m->fecha_limite->format('d/m/Y') }}</span>
                            </p>
                        </div>

                        <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                            <div class="{{ $color }} h-4" style="width: {{ min(100, $m->porcentaje) }}%"></div>
                        </div>
                        <p class="mt-1 text-sm font-medium text-gray-700">{{ $m->porcentaje }}%</p>
                    </a>
                @empty
                    <p class="text-gray-500">Aún no tienes metas de ahorro.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>