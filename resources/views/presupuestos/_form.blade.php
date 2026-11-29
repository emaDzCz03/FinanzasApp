@php
    $meses = [1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
              7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'];
    $zona = auth()->user()->zona_horaria;
@endphp

<div>
    <x-input-label for="categoria_id" value="Categoría de gasto" />
    <select id="categoria_id" name="categoria_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}"
                @selected(old('categoria_id', $presupuesto->categoria_id ?? '') == $categoria->id)>
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>
    @if ($categorias->isEmpty())
        <p class="mt-1 text-sm text-red-600">
            Primero crea una categoría de tipo gasto. <a href="{{ route('categorias.create') }}" class="underline">Crear</a>
        </p>
    @endif
    <x-input-error class="mt-2" :messages="$errors->get('categoria_id')" />
</div>

<div class="mt-4">
    <x-input-label for="monto_limite" value="Monto límite mensual" />
    <x-text-input id="monto_limite" name="monto_limite" type="number" step="0.01" min="0.01" class="mt-1 block w-full"
                  :value="old('monto_limite', $presupuesto->monto_limite ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('monto_limite')" />
</div>

<div class="mt-4 grid grid-cols-2 gap-3">
    <div>
        <x-input-label for="mes" value="Mes" />
        <select id="mes" name="mes" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            @foreach ($meses as $num => $nombre)
                <option value="{{ $num }}" @selected(old('mes', $presupuesto->mes ?? now($zona)->month) == $num)>
                    {{ $nombre }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('mes')" />
    </div>
    <div>
        <x-input-label for="anio" value="Año" />
        <x-text-input id="anio" name="anio" type="number" class="mt-1 block w-full"
                      :value="old('anio', $presupuesto->anio ?? now($zona)->year)" required />
        <x-input-error class="mt-2" :messages="$errors->get('anio')" />
    </div>
</div>