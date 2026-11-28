<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categorías</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if (session('status'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ $errors->first() }}</div>
                @endif

                <a href="{{ route('categorias.create') }}"
                   class="inline-block mb-4 px-4 py-2 bg-gray-800 text-white rounded">Nueva categoría</a>

                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Nombre</th>
                            <th>Tipo</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categorias as $categoria)
                            <tr class="border-b">
                                <td class="py-2">{{ $categoria->nombre }}</td>
                                <td>
                                    <span class="px-2 py-1 rounded text-sm
                                        {{ $categoria->tipo === 'ingreso' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($categoria->tipo) }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('categorias.edit', $categoria) }}" class="text-blue-600 mr-3">Editar</a>
                                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" class="inline"
                                          onsubmit="return confirm('¿Eliminar esta categoría?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-gray-500">Aún no tienes categorías.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $categorias->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>