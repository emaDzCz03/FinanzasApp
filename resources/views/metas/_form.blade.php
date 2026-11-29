<div>
    <x-input-label for="nombre" value="Nombre de la meta" />
    <x-text-input id="nombre" name="nombre" class="mt-1 block w-full"
                  :value="old('nombre', $meta->nombre ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('nombre')" />
</div>

<div class="mt-4">
    <x-input-label for="monto_objetivo" value="Monto objetivo" />
    <x-text-input id="monto_objetivo" name="monto_objetivo" type="number" step="0.01" min="0.01" class="mt-1 block w-full"
                  :value="old('monto_objetivo', $meta->monto_objetivo ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('monto_objetivo')" />
</div>

<div class="mt-4">
    <x-input-label for="fecha_limite" value="Fecha límite" />
    <x-text-input id="fecha_limite" name="fecha_limite" type="date" class="mt-1 block w-full"
                  :value="old('fecha_limite', isset($meta) ? $meta->fecha_limite->format('Y-m-d') : '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('fecha_limite')" />
</div>