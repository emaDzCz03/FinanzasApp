<x-app-layout>
    <x-slot name="header">Nueva meta de ahorro</x-slot>

    <div class="card p-6 max-w-xl">
        <form method="POST" action="{{ route('metas.store') }}">
            @csrf
            @include('metas._form')

            <div class="mt-6 flex gap-3">
                <x-primary-button class="flex-1">Guardar</x-primary-button>
                <a href="{{ route('metas.index') }}" class="btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
