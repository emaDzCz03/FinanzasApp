<x-app-layout>
    <x-slot name="header">Editar transacción</x-slot>

    <div class="card p-6 max-w-xl">
        <form method="POST" action="{{ route('transacciones.update', $transaccion) }}">
            @csrf
            @method('PUT')

            @include('transacciones._form')

            <div class="mt-6 flex gap-3">
                <x-primary-button class="flex-1">Actualizar</x-primary-button>
                <a href="{{ route('transacciones.index') }}" class="btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
