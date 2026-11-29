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
    <body class="font-sans antialiased bg-canvas text-gray-900">
        <div x-data="{ abierto: false }" class="min-h-screen lg:flex">

            {{-- Barra superior (solo móvil) --}}
            <div class="lg:hidden flex items-center justify-between bg-sidebar text-white px-4 py-3">
                <span class="text-lg font-bold">FinanzApp</span>
                <button type="button" @click="abierto = !abierto" class="p-2 rounded-lg hover:bg-white/10" aria-label="Abrir menú">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <div x-show="abierto" x-cloak @click="abierto = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

            @include('layouts.navigation')

            <main class="flex-1 min-w-0 p-5 sm:p-8">
                <div class="max-w-6xl mx-auto">
                    @if (isset($header) || isset($actions))
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $header ?? '' }}</h1>

                            @isset($actions)
                                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
                            @endisset
                        </div>
                    @endif

                    <x-flash />

                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
