@php
    $hayFiltrosExtra = filled($filtros['tipo'] ?? null) || filled($filtros['desde'] ?? null) || filled($filtros['hasta'] ?? null);
@endphp

<x-app-layout>
    <x-slot name="header">Transacciones</x-slot>
    <x-slot name="actions">
        <a href="#nueva" onclick="document.getElementById('monto')?.focus()" class="btn-primary">+ Nueva transacción</a>
    </x-slot>

    {{-- Filtros --}}
    <form method="GET" action="{{ route('transacciones.index') }}" x-data="{ mas: {{ $hayFiltrosExtra ? 'true' : 'false' }} }" class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-[1fr_210px_180px_auto] gap-3">
            <input type="search" name="buscar" value="{{ $filtros['buscar'] ?? '' }}" placeholder="Buscar descripción…" class="field">

            <select name="categoria_id" class="field">
                <option value="">Todas las categorías</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(($filtros['categoria_id'] ?? '') == $categoria->id)>{{ $categoria->nombre }}</option>
                @endforeach
            </select>

            <input type="month" name="mes" value="{{ $filtros['mes'] ?? '' }}" class="field" aria-label="Mes">

            <div class="flex gap-2">
                <button type="submit" class="btn-primary">Filtrar</button>
                <a href="{{ route('transacciones.index') }}" class="btn-outline">Limpiar</a>
            </div>
        </div>

        <button type="button" @click="mas = !mas" class="mt-3 text-sm font-medium text-brand hover:text-brand-dark">
            <span x-text="mas ? 'Ocultar filtros avanzados' : 'Más filtros (tipo y rango de fechas)'"></span>
        </button>

        <div x-show="mas" x-cloak class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-3">
            <div>
                <label class="etiqueta" for="tipo">Tipo</label>
                <select id="tipo" name="tipo" class="field">
                    <option value="">Todos</option>
                    <option value="ingreso" @selected(($filtros['tipo'] ?? '') === 'ingreso')>Ingreso</option>
                    <option value="gasto" @selected(($filtros['tipo'] ?? '') === 'gasto')>Gasto</option>
                </select>
            </div>
            <div>
                <label class="etiqueta" for="desde">Desde</label>
                <input id="desde" type="date" name="desde" value="{{ $filtros['desde'] ?? '' }}" class="field">
            </div>
            <div>
                <label class="etiqueta" for="hasta">Hasta</label>
                <input id="hasta" type="date" name="hasta" value="{{ $filtros['hasta'] ?? '' }}" class="field">
            </div>
        </div>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        {{-- Listado --}}
        <div class="card p-4 sm:p-6 lg:col-span-2">
            @forelse ($transacciones as $t)
                @php
                    $local = $t->fecha->copy()->timezone(auth()->user()->zona_horaria);
                    $esIngreso = $t->tipo === 'ingreso';
                    $fechaCorta = $local->locale('es')->translatedFormat('d M');
                @endphp

                <div class="grid grid-cols-[1fr_auto] sm:grid-cols-[1.5fr_1fr_56px_120px_90px] gap-x-4 gap-y-1 items-center py-3 border-b border-gray-100 last:border-0">
                    <div class="min-w-0">
                        <p class="font-medium truncate">{{ $t->descripcion ?: $t->categoria->nombre }}</p>
                        <p class="text-xs text-gray-500 sm:hidden">{{ $t->categoria->nombre }} · {{ $fechaCorta }}</p>
                    </div>

                    <p class="hidden sm:block text-sm text-gray-500 truncate">{{ $t->categoria->nombre }}</p>
                    <p class="hidden sm:block text-sm text-gray-500" title="{{ $local->format('d/m/Y H:i') }}">{{ $fechaCorta }}</p>

                    <p class="text-right font-semibold {{ $esIngreso ? 'text-brand' : 'text-rojo' }}">
                        {{ $esIngreso ? '+' : '-' }} ${{ number_format($t->monto, 2) }}
                    </p>

                    <div class="col-span-2 sm:col-span-1 flex justify-end gap-3 text-xs">
                        <a href="{{ route('transacciones.edit', $t) }}" class="text-gray-500 hover:text-brand">Editar</a>
                        <form action="{{ route('transacciones.destroy', $t) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar esta transacción?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-500 hover:text-rojo">Eliminar</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-gray-500">No hay transacciones con esos filtros.</p>
            @endforelse

            <div class="mt-4">{{ $transacciones->links() }}</div>
        </div>

        {{-- Panel de alta --}}
        <div id="nueva" class="card p-6 lg:sticky lg:top-6">
            <h2 class="text-lg font-bold mb-4">Nueva transacción</h2>

            <form method="POST" action="{{ route('transacciones.store') }}">
                @csrf
                @include('transacciones._form')
                <x-primary-button class="w-full mt-6 py-3">Guardar</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
