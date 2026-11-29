@php
    $tipoActual = old('tipo', $transaccion->tipo ?? 'gasto');
    $categoriaActual = old('categoria_id', $transaccion->categoria_id ?? '');
    $zona = auth()->user()->zona_horaria;
$fechaActual = old('fecha', isset($transaccion)
    ? $transaccion->fecha->timezone($zona)->format('Y-m-d\TH:i')
    : now($zona)->format('Y-m-d\TH:i'));
@endphp

<div x-data="{
        tipo: '{{ $tipoActual }}',
        categorias: @js($categorias),
        categoriaId: '{{ $categoriaActual }}',
        opciones() { return this.categorias.filter(c => c.tipo === this.tipo); }
     }"
     x-init="$watch('tipo', () => categoriaId = opciones()[0]?.id ?? '');
             if (!categoriaId) categoriaId = opciones()[0]?.id ?? '';">

    <div>
        <x-input-label for="tipo" value="Tipo" />
        <select id="tipo" name="tipo" x-model="tipo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            <option value="gasto">Gasto</option>
            <option value="ingreso">Ingreso</option>
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('tipo')" />
    </div>

    <div class="mt-4">
        <x-input-label for="categoria_id" value="Categoría" />
        <select id="categoria_id" name="categoria_id" x-model="categoriaId" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            <template x-for="c in opciones()" :key="c.id">
                <option :value="c.id" x-text="c.nombre"></option>
            </template>
        </select>
        <p x-show="opciones().length === 0" class="mt-1 text-sm text-red-600">
            No tienes categorías de este tipo. <a href="{{ route('categorias.create') }}" class="underline">Crear una</a>
        </p>
        <x-input-error class="mt-2" :messages="$errors->get('categoria_id')" />
    </div>
</div>

<div class="mt-4">
    <x-input-label for="monto" value="Monto" />
    <x-text-input id="monto" name="monto" type="number" step="0.01" min="0.01" class="mt-1 block w-full"
                  :value="old('monto', $transaccion->monto ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('monto')" />
</div>

<div class="mt-4">
    <x-input-label for="fecha" value="Fecha y hora" />
    <x-text-input id="fecha" name="fecha" type="datetime-local" class="mt-1 block w-full" :value="$fechaActual" required />
    <x-input-error class="mt-2" :messages="$errors->get('fecha')" />
</div>

<div class="mt-4">
    <x-input-label for="descripcion" value="Descripción (opcional)" />
    <textarea id="descripcion" name="descripcion" rows="3"
              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('descripcion', $transaccion->descripcion ?? '') }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('descripcion')" />
</div>