<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FinanzApp') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900">
        <div class="min-h-screen lg:grid lg:grid-cols-5">

            {{-- Panel de marca --}}
            <div class="bg-brand text-white px-8 py-10 lg:col-span-2 lg:px-16 lg:flex lg:flex-col lg:justify-center">
                <h1 class="text-4xl lg:text-5xl font-bold tracking-tight">FinanzApp</h1>
                <p class="mt-4 text-lg lg:text-xl leading-relaxed max-w-md text-white/90">
                    Controla tus ingresos y gastos, cumple tus presupuestos y alcanza tus metas de ahorro.
                </p>
            </div>

            {{-- Formulario --}}
            <div class="bg-canvas flex items-center justify-center p-6 lg:col-span-3 lg:min-h-screen">
                <div class="w-full max-w-md card p-8">

                    @if (request()->routeIs('login', 'register'))
                        <div class="grid grid-cols-2 mb-6 border-b border-gray-200 text-center">
                            <a href="{{ route('login') }}"
                               @class([
                                   'pb-3 -mb-px text-lg transition',
                                   'border-b-2 border-brand font-semibold text-gray-900' => request()->routeIs('login'),
                                   'text-gray-500 hover:text-gray-800' => ! request()->routeIs('login'),
                               ])>Iniciar sesión</a>

                            <a href="{{ route('register') }}"
                               @class([
                                   'pb-3 -mb-px text-lg transition',
                                   'border-b-2 border-brand font-semibold text-gray-900' => request()->routeIs('register'),
                                   'text-gray-500 hover:text-gray-800' => ! request()->routeIs('register'),
                               ])>Registrarme</a>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
