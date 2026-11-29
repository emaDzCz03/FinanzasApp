<x-app-layout>
    <x-slot name="header">Categorías</x-slot>
    <x-slot name="actions">
        <a href="{{ route('categorias.create') }}" class="btn-primary">+ Nueva categoría</a>
    </x-slot>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-rojo">{{ $errors->first() }}</div>
    @endif

    <div class="card p-4 sm:p-6 max-w-3xl">
        @forelse ($categorias as $categoria)
            <div class="flex items-center justify-between gap-4 py-3 border-b border-gray-100 last:border-0">
                <div class="flex items-center gap-3">
                    <p class="font-medium">{{ $categoria->nombre }}</p>
                    <span @class([
                        'rounded-full px-2.5 py-0.5 text-xs font-medium',
                        'bg-brand-soft text-brand-dark' => $categoria->tipo === 'ingreso',
                        'bg-red-50 text-rojo' => $categoria->tipo !== 'ingreso',
                    ])>{{ ucfirst($categoria->tipo) }}</span>
                </div>

                <div class="flex gap-3 text-xs">
                    <a href="{{ route('categorias.edit', $categoria) }}" class="text-gray-500 hover:text-brand">Editar</a>
                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST"
                          onsubmit="return confirm('¿Eliminar esta categoría?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-gray-500 hover:text-rojo">Eliminar</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="py-8 text-center text-gray-500">Aún no tienes categorías.</p>
        @endforelse

        <div class="mt-4">{{ $categorias->links() }}</div>
    </div>
</x-app-layout>
