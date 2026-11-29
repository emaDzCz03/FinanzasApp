@php
    $tipoActual = old('tipo', $transaccion->tipo ?? 'gasto');
    $categoriaActual = old('categoria_id', $transaccion->categoria_id ?? '');
    $zona = auth()->user()->zona_horaria;
    $fechaActual = old('fecha', isset($transaccion)
        ? $transaccion->fecha->copy()->timezone($zona)->format('Y-m-d\TH:i')
        : now($zona)->format('Y-m-d\TH:i'));
    $listaCategorias = $categorias->map(fn ($c) => $c->only(['id', 'nombre', 'tipo']))->values();
@endphp

<div class="space-y-4"
     x-data="{
        tipo: '{{ $tipoActual }}',
        categorias: @js($listaCategorias),
        categoriaId: '{{ $categoriaActual }}',
        opciones() { return this.categorias.filter(c => c.tipo === this.tipo); }
     }"
     x-init="$watch('tipo', () => categoriaId = opciones()[0]?.id ?? '');
             if (!categoriaId) categoriaId = opciones()[0]?.id ?? '';">

    <div>
        <div class="grid grid-cols-2 gap-3">
            <button type="button" @click="tipo = 'gasto'"
                    :class="tipo === 'gasto' ? 'bg-brand text-white border-brand' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
                    class="rounded-xl border py-2.5 text-sm font-semibold transition">Gasto</button>
            <button type="button" @click="tipo = 'ingreso'"
                    :class="tipo === 'ingreso' ? 'bg-brand text-white border-brand' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
                    class="rounded-xl border py-2.5 text-sm font-semibold transition">Ingreso</button>
        </div>
        <input type="hidden" name="tipo" :value="tipo">
        <x-input-error class="mt-2" :messages="$errors->get('tipo')" />
    </div>

    <div>
        <label for="monto" class="etiqueta">Monto</label>
        <input id="monto" name="monto" type="number" step="0.01" min="0.01" placeholder="0.00"
               value="{{ old('monto', $transaccion->monto ?? '') }}" class="field" required>
        <x-input-error class="mt-2" :messages="$errors->get('monto')" />
    </div>

    <div>
        <label for="categoria_id" class="etiqueta">Categoría</label>
        <select id="categoria_id" name="categoria_id" x-model="categoriaId" class="field">
            <template x-for="c in opciones()" :key="c.id">
                <option :value="c.id" x-text="c.nombre"></option>
            </template>
        </select>
        <p x-show="opciones().length === 0" x-cloak class="mt-1 text-sm text-rojo">
            No tienes categorías de este tipo.
            <a href="{{ route('categorias.create') }}" class="underline">Crear una</a>
        </p>
        <x-input-error class="mt-2" :messages="$errors->get('categoria_id')" />
    </div>

    <div>
        <label for="fecha" class="etiqueta">Fecha y hora</label>
        <input id="fecha" name="fecha" type="datetime-local" value="{{ $fechaActual }}" class="field" required>
        <x-input-error class="mt-2" :messages="$errors->get('fecha')" />
    </div>

    <div>
        <label for="descripcion" class="etiqueta">Descripción (opcional)</label>
        <input id="descripcion" name="descripcion" type="text" maxlength="500" placeholder="Ej. Supermercado"
               value="{{ old('descripcion', $transaccion->descripcion ?? '') }}" class="field">
        <x-input-error class="mt-2" :messages="$errors->get('descripcion')" />
    </div>
</div>
