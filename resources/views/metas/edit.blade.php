<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar meta</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <form method="POST" action="{{ route('metas.update', $meta) }}">
                @csrf @method('PUT')
                @include('metas._form')
                <div class="mt-6 flex gap-3">
                    <x-primary-button>Actualizar</x-primary-button>
                    <a href="{{ route('metas.show', $meta) }}" class="py-2 text-gray-600">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>