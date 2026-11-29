<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Transacciones</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if (session('status'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
                @endif
                @if (session('alerta'))
                    <div class="mb-4 p-3 bg-yellow-100 text-yellow-800 rounded">⚠ {{ session('alerta') }}</div>
                @endif

                {{-- Filtros --}}
                <form method="GET" action="{{ route('transacciones.index') }}"
                    class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-6">
                    <div>
                        <x-input-label for="desde" value="Desde" />
                        <x-text-input id="desde" type="date" name="desde" class="block w-full" :value="$filtros['desde'] ?? ''" />
                    </div>
                    <div>
                        <x-input-label for="hasta" value="Hasta" />
                        <x-text-input id="hasta" type="date" name="hasta" class="block w-full" :value="$filtros['hasta'] ?? ''" />
                    </div>
                    <div>
                        <x-input-label for="tipo" value="Tipo" />
                        <select id="tipo" name="tipo" class="block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Todos</option>
                            <option value="ingreso" @selected(($filtros['tipo'] ?? '') === 'ingreso')>Ingreso</option>
                            <option value="gasto" @selected(($filtros['tipo'] ?? '') === 'gasto')>Gasto</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label for="categoria_id" value="Categoría" />
                        <select id="categoria_id" name="categoria_id"
                            class="block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Todas</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}" @selected(($filtros['categoria_id'] ?? '') == $categoria->id)>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <x-primary-button>Filtrar</x-primary-button>
                        <a href="{{ route('transacciones.index') }}" class="py-2 text-gray-600">Limpiar</a>
                    </div>
                </form>

                <a href="{{ route('transacciones.create') }}"
                    class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded">Nueva transacción</a>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">Fecha</th>
                                <th>Categoría</th>
                                <th>Descripción</th>
                                <th class="text-right">Monto</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transacciones as $t)
                                <tr class="border-b">
                                    <td class="py-2">{{ $t->fecha->timezone(auth()->user()->zona_horaria)->format('d/m/Y H:i') }}</td>
                                    <td>{{ $t->categoria->nombre }}</td>
                                    <td class="text-gray-600">{{ $t->descripcion ?? '—' }}</td>
                                    <td
                                        class="text-right font-medium {{ $t->tipo === 'ingreso' ? 'text-green-700' : 'text-red-700' }}">
                                        {{ $t->tipo === 'ingreso' ? '+' : '-' }}${{ number_format($t->monto, 2) }}
                                        {{ auth()->user()->moneda }}
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('transacciones.edit', $t) }}"
                                            class="text-blue-600 mr-3">Editar</a>
                                        <form action="{{ route('transacciones.destroy', $t) }}" method="POST" class="inline"
                                            onsubmit="return confirm('¿Eliminar esta transacción?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-gray-500">No hay transacciones con esos filtros.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $transacciones->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
