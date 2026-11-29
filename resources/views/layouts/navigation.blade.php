@php
    $items = [
        ['route' => 'dashboard', 'pattern' => 'dashboard', 'label' => 'Resumen'],
        ['route' => 'transacciones.index', 'pattern' => 'transacciones.*', 'label' => 'Transacciones'],
        ['route' => 'presupuestos.index', 'pattern' => 'presupuestos.*', 'label' => 'Presupuestos'],
        ['route' => 'metas.index', 'pattern' => 'metas.*', 'label' => 'Metas de ahorro'],
        ['route' => 'reportes.index', 'pattern' => 'reportes.*', 'label' => 'Reportes'],
        ['route' => 'categorias.index', 'pattern' => 'categorias.*', 'label' => 'Categorías'],
        ['route' => 'profile.edit', 'pattern' => 'profile.*', 'label' => 'Perfil'],
    ];
@endphp

<aside
    :class="abierto ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-40 w-64 bg-sidebar text-gray-200 flex flex-col transition-transform lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:shrink-0">

    <div class="px-6 py-7 text-2xl font-bold text-white">FinanzApp</div>

    <nav class="flex-1 px-3 space-y-1 overflow-y-auto">
        @foreach ($items as $item)
            <a href="{{ route($item['route']) }}"
               @class([
                   'block rounded-xl px-4 py-2.5 text-sm font-medium transition',
                   'bg-brand text-white' => request()->routeIs($item['pattern']),
                   'text-gray-300 hover:bg-white/10 hover:text-white' => ! request()->routeIs($item['pattern']),
               ])>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="p-4 border-t border-white/10">
        <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
        <p class="text-xs text-gray-400 truncate">{{ Auth::user()->email }}</p>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="text-sm text-gray-300 hover:text-white">Cerrar sesión</button>
        </form>
    </div>
</aside>
