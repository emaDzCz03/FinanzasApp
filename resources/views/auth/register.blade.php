<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" value="Nombre" />
            <x-text-input id="name" class="mt-1" type="text" name="name" :value="old('name')"
                          required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')"
                          placeholder="correo@ejemplo.com" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="mt-1" type="password" name="password"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirmar contraseña" />
            <x-text-input id="password_confirmation" class="mt-1" type="password" name="password_confirmation"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="moneda" value="Moneda preferida" />
            <select id="moneda" name="moneda" class="field mt-1">
                @foreach (['MXN' => 'MXN – Peso mexicano', 'USD' => 'USD – Dólar estadounidense', 'EUR' => 'EUR – Euro'] as $codigo => $nombre)
                    <option value="{{ $codigo }}" @selected(old('moneda', 'MXN') === $codigo)>{{ $nombre }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('moneda')" class="mt-2" />
        </div>

        {{-- La zona horaria se detecta automáticamente desde el navegador --}}
        <input type="hidden" name="zona_horaria" id="zona_horaria" value="{{ old('zona_horaria', 'America/Mexico_City') }}">
        <x-input-error :messages="$errors->get('zona_horaria')" class="mt-2" />

        <x-primary-button class="w-full py-3">Crear cuenta</x-primary-button>
    </form>

    <script>
        try {
            const zona = Intl.DateTimeFormat().resolvedOptions().timeZone;
            if (zona) document.getElementById('zona_horaria').value = zona;
        } catch (e) { /* se conserva la zona por defecto */ }
    </script>
</x-guest-layout>
