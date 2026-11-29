<div class="space-y-4">
    <div>
        <label for="nombre" class="etiqueta">Nombre de la meta</label>
        <input id="nombre" name="nombre" type="text" class="field" maxlength="150"
               value="{{ old('nombre', $meta->nombre ?? '') }}" required>
        <x-input-error class="mt-2" :messages="$errors->get('nombre')" />
    </div>

    <div>
        <label for="monto_objetivo" class="etiqueta">Monto objetivo</label>
        <input id="monto_objetivo" name="monto_objetivo" type="number" step="0.01" min="0.01" class="field"
               value="{{ old('monto_objetivo', $meta->monto_objetivo ?? '') }}" required>
        <x-input-error class="mt-2" :messages="$errors->get('monto_objetivo')" />
    </div>

    <div>
        <label for="fecha_limite" class="etiqueta">Fecha límite</label>
        <input id="fecha_limite" name="fecha_limite" type="date" class="field"
               value="{{ old('fecha_limite', isset($meta) ? $meta->fecha_limite->format('Y-m-d') : '') }}" required>
        <x-input-error class="mt-2" :messages="$errors->get('fecha_limite')" />
    </div>
</div>
