<div class="space-y-4">
    <div>
        <label for="nombre" class="etiqueta">Nombre</label>
        <input id="nombre" name="nombre" type="text" class="field" maxlength="100"
               value="{{ old('nombre', $categoria->nombre ?? '') }}" required>
        <x-input-error class="mt-2" :messages="$errors->get('nombre')" />
    </div>

    <div>
        <label for="tipo" class="etiqueta">Tipo</label>
        <select id="tipo" name="tipo" class="field">
            @foreach (['gasto' => 'Gasto', 'ingreso' => 'Ingreso'] as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('tipo', $categoria->tipo ?? 'gasto') === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('tipo')" />
    </div>
</div>
