@php
    $meses = [1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
              7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'];
    $moneda = auth()->user()->moneda;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Presupuestos</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if (session('status'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
                @endif

                {{-- Selector de mes --}}
                <form method="GET" action="{{ route('presupuestos.index') }}" class="flex flex-wrap items-end gap-3 mb-6">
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
                    <a href="{{ route('presupuestos.create') }}"
                       class="ml-auto px-4 py-2 bg-gray-800 text-white rounded">Nuevo presupuesto</a>
                </form>

                <h3 class="text-lg font-medium mb-4">{{ $meses[$mes] }} {{ $anio }}</h3>

                @forelse ($presupuestos as $p)
                    @php
                        $ancho = min(100, $p->porcentaje);
                        $color = $p->porcentaje >= 100 ? 'bg-red-600' : ($p->porcentaje >= 80 ? 'bg-yellow-500' : 'bg-green-600');
                    @endphp

                    <div class="mb-6 border rounded p-4">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-medium">{{ $p->categoria->nombre }}</p>
                                <p class="text-sm text-gray-600">
                                    ${{ number_format($p->gastado, 2) }} de ${{ number_format($p->monto_limite, 2) }} {{ $moneda }}
                                </p>
                            </div>
                            <div class="text-right text-sm">
                                <a href="{{ route('presupuestos.edit', $p) }}" class="text-blue-600 mr-3">Editar</a>
                                <form action="{{ route('presupuestos.destroy', $p) }}" method="POST" class="inline"
                                      onsubmit="return confirm('¿Eliminar este presupuesto?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600">Eliminar</button>
                                </form>
                            </div>
                        </div>

                        <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                            <div class="{{ $color }} h-4" style="width: {{ $ancho }}%"></div>
                        </div>

                        <p class="mt-1 text-sm font-medium
                            {{ $p->porcentaje >= 100 ? 'text-red-700' : ($p->porcentaje >= 80 ? 'text-yellow-700' : 'text-gray-600') }}">
                            {{ $p->porcentaje }}% consumido
                            @if ($p->porcentaje >= 100)
                                · Excedido por ${{ number_format($p->gastado - $p->monto_limite, 2) }}
                            @elseif ($p->porcentaje >= 80)
                                · Cerca del límite
                            @endif
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500">No tienes presupuestos para este mes.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>