<div>
    <x-input-label for="nombre" value="Nombre" />
    <x-text-input id="nombre" name="nombre" class="mt-1 block w-full"
                  :value="old('nombre', $categoria->nombre ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('nombre')" />
</div>

<div class="mt-4">
    <x-input-label for="tipo" value="Tipo" />
    <select id="tipo" name="tipo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        @foreach (['gasto' => 'Gasto', 'ingreso' => 'Ingreso'] as $valor => $texto)
            <option value="{{ $valor }}" @selected(old('tipo', $categoria->tipo ?? '') === $valor)>{{ $texto }}</option>
        @endforeach
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('tipo')" />
</div>