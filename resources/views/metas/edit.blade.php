<x-app-layout>
    <x-slot name="header">Editar meta</x-slot>

    <div class="card p-6 max-w-xl">
        <form method="POST" action="{{ route('metas.update', $meta) }}">
            @csrf
            @method('PUT')
            @include('metas._form')

            <div class="mt-6 flex gap-3">
                <x-primary-button class="flex-1">Actualizar</x-primary-button>
                <a href="{{ route('metas.show', $meta) }}" class="btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
