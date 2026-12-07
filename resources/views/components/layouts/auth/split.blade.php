<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen antialiased relative overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-500 to-purple-600 dark:from-neutral-950 dark:via-neutral-900 dark:to-neutral-950">
        {{-- Círculos decorativos animados --}}
        <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-white/10 blur-3xl animate-float"></div>
        <div class="pointer-events-none absolute -bottom-32 -right-16 w-[28rem] h-[28rem] rounded-full bg-white/10 blur-3xl animate-float-slow"></div>

        <div class="relative grid grid-cols-1 lg:grid-cols-2 h-dvh items-center justify-center px-4 sm:px-8 lg:px-0">

            <div class="relative hidden lg:flex h-full flex-col justify-center p-12 text-white overflow-hidden">
                <div class="absolute inset-0" style="background-image: url('/fondo.jpg'); background-size: cover; background-position: center;"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-indigo-900/40"></div>

                <div class="relative z-10 space-y-5 animate-fade-up">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 text-xl font-bold" wire:navigate>
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white shadow-lg overflow-hidden p-1.5">
                            <img src="{{ asset('logo.jpg') }}" alt="Logo" class="max-h-full max-w-full object-contain" />
                        </span>
                        InventaSys
                    </a>
                    <h2 class="text-4xl font-extrabold leading-tight drop-shadow-lg">Control de Inventario,<br>Requisiciones y Salidas</h2>
                    <p class="text-white/85 max-w-md text-lg">Gestiona tus materiales, proyectos, requisiciones y notas de salida en un solo lugar.</p>
                </div>
            </div>

            <div class="w-full py-10 lg:p-10 flex justify-center items-center">
                <div class="mx-auto flex w-full flex-col justify-center sm:w-[400px]">
                    <div class="relative rounded-3xl bg-white/95 dark:bg-neutral-900/95 backdrop-blur-xl shadow-2xl ring-1 ring-white/40 dark:ring-neutral-700 p-8 animate-fade-up">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>

        <style>
            @keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
            .animate-fade-up { animation: fadeUp .6s ease-out both; }
            @keyframes floatAnim { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(20px,30px) scale(1.08); } }
            .animate-float { animation: floatAnim 8s ease-in-out infinite; }
            .animate-float-slow { animation: floatAnim 12s ease-in-out infinite reverse; }
        </style>
        @fluxScripts
    </body>
</html>
