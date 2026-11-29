@php
    $meses = [1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
              7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'];
    $zona = auth()->user()->zona_horaria;
@endphp

<div class="space-y-4">
    <div>
        <label for="categoria_id" class="etiqueta">Categoría de gasto</label>
        <select id="categoria_id" name="categoria_id" class="field">
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(old('categoria_id', $presupuesto->categoria_id ?? '') == $categoria->id)>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>
        @if ($categorias->isEmpty())
            <p class="mt-1 text-sm text-rojo">
                Primero crea una categoría de tipo gasto.
                <a href="{{ route('categorias.create') }}" class="underline">Crear</a>
            </p>
        @endif
        <x-input-error class="mt-2" :messages="$errors->get('categoria_id')" />
    </div>

    <div>
        <label for="monto_limite" class="etiqueta">Monto límite mensual</label>
        <input id="monto_limite" name="monto_limite" type="number" step="0.01" min="0.01" class="field"
               value="{{ old('monto_limite', $presupuesto->monto_limite ?? '') }}" required>
        <x-input-error class="mt-2" :messages="$errors->get('monto_limite')" />
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label for="mes" class="etiqueta">Mes</label>
            <select id="mes" name="mes" class="field">
                @foreach ($meses as $num => $nombre)
                    <option value="{{ $num }}" @selected(old('mes', $presupuesto->mes ?? now($zona)->month) == $num)>{{ $nombre }}</option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('mes')" />
        </div>
        <div>
            <label for="anio" class="etiqueta">Año</label>
            <input id="anio" name="anio" type="number" class="field"
                   value="{{ old('anio', $presupuesto->anio ?? now($zona)->year) }}" required>
            <x-input-error class="mt-2" :messages="$errors->get('anio')" />
        </div>
    </div>
</div>
