<div>
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-4">
    {{-- Usuarios --}}
    @can('list user')
    <a href="{{ route('users.index') }}" wire:navigate
       class="group relative overflow-hidden rounded-2xl p-5 bg-white dark:bg-neutral-800 ring-1 ring-gray-200 dark:ring-neutral-700 shadow hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center cursor-pointer">
        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-indigo-500 to-indigo-400"></span>
        <span class="w-12 h-12 rounded-full bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-300">
            <flux:icon name="users" class="h-6 w-6 text-indigo-600" />
        </span>
        <span x-data="{ n: 0, target: {{ $usersCount }} }"
              x-init="const t0 = performance.now(); const step = (now) => { const p = Math.min(1, (now - t0) / 1400); n = Math.round(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }; requestAnimationFrame(step);"
              x-text="n" class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">{{ $usersCount }}</span>
        <span class="mt-1 text-sm text-gray-500 dark:text-gray-400">Usuarios</span>
        <span class="mt-1 text-[11px] font-semibold text-indigo-600 dark:text-indigo-400 opacity-0 group-hover:opacity-100 transition-opacity">Ver módulo →</span>
    </a>
    @endcan

    {{-- Roles --}}
    @can('list role')
    <a href="{{ route('roles.index') }}" wire:navigate
       class="group relative overflow-hidden rounded-2xl p-5 bg-white dark:bg-neutral-800 ring-1 ring-gray-200 dark:ring-neutral-700 shadow hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center cursor-pointer">
        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-green-500 to-green-400"></span>
        <span class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-900/40 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-300">
            <flux:icon name="shield-check" class="h-6 w-6 text-green-600" />
        </span>
        <span x-data="{ n: 0, target: {{ $rolesCount }} }"
              x-init="const t0 = performance.now(); const step = (now) => { const p = Math.min(1, (now - t0) / 1400); n = Math.round(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }; requestAnimationFrame(step);"
              x-text="n" class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">{{ $rolesCount }}</span>
        <span class="mt-1 text-sm text-gray-500 dark:text-gray-400">Roles</span>
        <span class="mt-1 text-[11px] font-semibold text-green-600 dark:text-green-400 opacity-0 group-hover:opacity-100 transition-opacity">Ver módulo →</span>
    </a>
    @endcan

    {{-- Responsables --}}
    @can('list responsable')
    <a href="{{ route('responsables.index') }}" wire:navigate
       class="group relative overflow-hidden rounded-2xl p-5 bg-white dark:bg-neutral-800 ring-1 ring-gray-200 dark:ring-neutral-700 shadow hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center cursor-pointer">
        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-yellow-500 to-amber-400"></span>
        <span class="w-12 h-12 rounded-full bg-yellow-100 dark:bg-yellow-900/40 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-300">
            <flux:icon name="user-group" class="h-6 w-6 text-yellow-600" />
        </span>
        <span x-data="{ n: 0, target: {{ $responsablesCount }} }"
              x-init="const t0 = performance.now(); const step = (now) => { const p = Math.min(1, (now - t0) / 1400); n = Math.round(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }; requestAnimationFrame(step);"
              x-text="n" class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">{{ $responsablesCount }}</span>
        <span class="mt-1 text-sm text-gray-500 dark:text-gray-400">Responsables</span>
        <span class="mt-1 text-[11px] font-semibold text-yellow-600 dark:text-yellow-400 opacity-0 group-hover:opacity-100 transition-opacity">Ver módulo →</span>
    </a>
    @endcan

    {{-- Materiales --}}
    @can('list material')
    <a href="{{ route('materiales.index') }}" wire:navigate
       class="group relative overflow-hidden rounded-2xl p-5 bg-white dark:bg-neutral-800 ring-1 ring-gray-200 dark:ring-neutral-700 shadow hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center cursor-pointer">
        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-red-500 to-rose-400"></span>
        <span class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900/40 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-300">
            <flux:icon name="cube" class="h-6 w-6 text-red-600" />
        </span>
        <span x-data="{ n: 0, target: {{ $materialesCount }} }"
              x-init="const t0 = performance.now(); const step = (now) => { const p = Math.min(1, (now - t0) / 1400); n = Math.round(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }; requestAnimationFrame(step);"
              x-text="n" class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">{{ $materialesCount }}</span>
        <span class="mt-1 text-sm text-gray-500 dark:text-gray-400">Materiales</span>
        <span class="mt-1 text-[11px] font-semibold text-red-600 dark:text-red-400 opacity-0 group-hover:opacity-100 transition-opacity">Ver módulo →</span>
    </a>
    @endcan

    {{-- Facilidades --}}
    @can('list facilidad')
    <a href="{{ route('facilidades.index') }}" wire:navigate
       class="group relative overflow-hidden rounded-2xl p-5 bg-white dark:bg-neutral-800 ring-1 ring-gray-200 dark:ring-neutral-700 shadow hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center cursor-pointer">
        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-purple-500 to-violet-400"></span>
        <span class="w-12 h-12 rounded-full bg-purple-100 dark:bg-purple-900/40 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-300">
            <flux:icon name="building-office" class="h-6 w-6 text-purple-600" />
        </span>
        <span x-data="{ n: 0, target: {{ $facilidadesCount }} }"
              x-init="const t0 = performance.now(); const step = (now) => { const p = Math.min(1, (now - t0) / 1400); n = Math.round(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }; requestAnimationFrame(step);"
              x-text="n" class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">{{ $facilidadesCount }}</span>
        <span class="mt-1 text-sm text-gray-500 dark:text-gray-400">Facilidades</span>
        <span class="mt-1 text-[11px] font-semibold text-purple-600 dark:text-purple-400 opacity-0 group-hover:opacity-100 transition-opacity">Ver módulo →</span>
    </a>
    @endcan

    {{-- Maquinarias Fijas --}}
    @can('list maquinaria-fija')
    <a href="{{ route('maquinarias-fijas.index') }}" wire:navigate
       class="group relative overflow-hidden rounded-2xl p-5 bg-white dark:bg-neutral-800 ring-1 ring-gray-200 dark:ring-neutral-700 shadow hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center cursor-pointer">
        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-500 to-sky-400"></span>
        <span class="w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900/40 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-300">
            <flux:icon name="cog" class="h-6 w-6 text-blue-600" />
        </span>
        <span x-data="{ n: 0, target: {{ $maquinariasFijasCount }} }"
              x-init="const t0 = performance.now(); const step = (now) => { const p = Math.min(1, (now - t0) / 1400); n = Math.round(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }; requestAnimationFrame(step);"
              x-text="n" class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">{{ $maquinariasFijasCount }}</span>
        <span class="mt-1 text-sm text-gray-500 dark:text-gray-400">Maquinarias Fijas</span>
        <span class="mt-1 text-[11px] font-semibold text-blue-600 dark:text-blue-400 opacity-0 group-hover:opacity-100 transition-opacity">Ver módulo →</span>
    </a>
    @endcan

    {{-- Sistemas --}}
    @can('list sistema')
    <a href="{{ route('sistemas.index') }}" wire:navigate
       class="group relative overflow-hidden rounded-2xl p-5 bg-white dark:bg-neutral-800 ring-1 ring-gray-200 dark:ring-neutral-700 shadow hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center cursor-pointer">
        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-teal-500 to-emerald-400"></span>
        <span class="w-12 h-12 rounded-full bg-teal-100 dark:bg-teal-900/40 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-300">
            <flux:icon name="laptop" class="h-6 w-6 text-teal-600" />
        </span>
        <span x-data="{ n: 0, target: {{ $sistemasCount }} }"
              x-init="const t0 = performance.now(); const step = (now) => { const p = Math.min(1, (now - t0) / 1400); n = Math.round(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }; requestAnimationFrame(step);"
              x-text="n" class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">{{ $sistemasCount }}</span>
        <span class="mt-1 text-sm text-gray-500 dark:text-gray-400">Sistemas</span>
        <span class="mt-1 text-[11px] font-semibold text-teal-600 dark:text-teal-400 opacity-0 group-hover:opacity-100 transition-opacity">Ver módulo →</span>
    </a>
    @endcan

    {{-- Vehículos --}}
    @can('list vehiculo')
    <a href="{{ route('vehiculos.index') }}" wire:navigate
       class="group relative overflow-hidden rounded-2xl p-5 bg-white dark:bg-neutral-800 ring-1 ring-gray-200 dark:ring-neutral-700 shadow hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center cursor-pointer">
        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-orange-500 to-amber-400"></span>
        <span class="w-12 h-12 rounded-full bg-orange-100 dark:bg-orange-900/40 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-300">
            <flux:icon name="truck" class="h-6 w-6 text-orange-500" />
        </span>
        <span x-data="{ n: 0, target: {{ $vehiculosCount }} }"
              x-init="const t0 = performance.now(); const step = (now) => { const p = Math.min(1, (now - t0) / 1400); n = Math.round(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }; requestAnimationFrame(step);"
              x-text="n" class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">{{ $vehiculosCount }}</span>
        <span class="mt-1 text-sm text-gray-500 dark:text-gray-400">Vehículos</span>
        <span class="mt-1 text-[11px] font-semibold text-orange-600 dark:text-orange-400 opacity-0 group-hover:opacity-100 transition-opacity">Ver módulo →</span>
    </a>
    @endcan

    {{-- Salidas --}}
    @can('list salida')
    <a href="{{ route('salidas.index') }}" wire:navigate
       class="group relative overflow-hidden rounded-2xl p-5 bg-white dark:bg-neutral-800 ring-1 ring-gray-200 dark:ring-neutral-700 shadow hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center cursor-pointer">
        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-pink-500 to-rose-400"></span>
        <span class="w-12 h-12 rounded-full bg-pink-100 dark:bg-pink-900/40 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-300">
            <flux:icon name="notebook" class="h-6 w-6 text-pink-600" />
        </span>
        <span x-data="{ n: 0, target: {{ $salidasCount }} }"
              x-init="const t0 = performance.now(); const step = (now) => { const p = Math.min(1, (now - t0) / 1400); n = Math.round(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }; requestAnimationFrame(step);"
              x-text="n" class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">{{ $salidasCount }}</span>
        <span class="mt-1 text-sm text-gray-500 dark:text-gray-400">Registros de Salidas</span>
        <span class="mt-1 text-[11px] font-semibold text-pink-600 dark:text-pink-400 opacity-0 group-hover:opacity-100 transition-opacity">Ver módulo →</span>
    </a>
    @endcan

    {{-- Requisiciones --}}
    @can('list requisicion')
    <a href="{{ route('requisiciones.index') }}" wire:navigate
       class="group relative overflow-hidden rounded-2xl p-5 bg-white dark:bg-neutral-800 ring-1 ring-gray-200 dark:ring-neutral-700 shadow hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center cursor-pointer">
        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-cyan-500 to-sky-400"></span>
        <span class="w-12 h-12 rounded-full bg-cyan-100 dark:bg-cyan-900/40 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform duration-300">
            <flux:icon name="book-open-text" class="h-6 w-6 text-cyan-600" />
        </span>
        <span x-data="{ n: 0, target: {{ $requisicionesCount }} }"
              x-init="const t0 = performance.now(); const step = (now) => { const p = Math.min(1, (now - t0) / 1400); n = Math.round(target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); }; requestAnimationFrame(step);"
              x-text="n" class="text-3xl font-extrabold text-gray-900 dark:text-gray-100">{{ $requisicionesCount }}</span>
        <span class="mt-1 text-sm text-gray-500 dark:text-gray-400">Requisiciones</span>
        @if ($requisicionesPendientes > 0)
            <span class="mt-1 text-xs font-bold px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300">
                {{ $requisicionesPendientes }} pendiente(s)
            </span>
        @endif
        <span class="mt-1 text-[11px] font-semibold text-cyan-600 dark:text-cyan-400 opacity-0 group-hover:opacity-100 transition-opacity">Ver módulo →</span>
    </a>
    @endcan
</div>

{{-- REQUISICIONES PENDIENTES PARA ADMIN / PLANIFICADOR / PROCURA --}}
@if ($esGestorRequisiciones)
    <div class="mb-4 rounded shadow-lg p-6 bg-white dark:bg-neutral-900 text-gray-900 dark:text-gray-100">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold flex items-center gap-2">
                <flux:icon name="book-open-text" class="h-5 w-5 text-cyan-600" />
                Requisiciones Pendientes por Atender
                @if ($requisicionesPendientes > 0)
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300">
                        {{ $requisicionesPendientes }}
                    </span>
                @endif
            </h3>
            <a href="{{ route('requisiciones.index') }}" wire:navigate
               class="px-3 py-1.5 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Ver todas
            </a>
        </div>

        @if ($pendientesRequisiciones->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gradient-to-r from-indigo-600 to-indigo-500 dark:from-indigo-800 dark:to-indigo-700 text-white">
                        <tr>
                            <th class="px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider">N° Requisición</th>
                            <th class="px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider">Empresa</th>
                            <th class="px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider">Fecha</th>
                            <th class="px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider">Proyecto</th>
                            <th class="px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider">Prioridad</th>
                            <th class="px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider">Solicitante</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-neutral-800">
                        @foreach ($pendientesRequisiciones as $pendiente)
                            <tr class="bg-white dark:bg-neutral-900 even:bg-gray-50/70 dark:even:bg-neutral-800/50 hover:bg-indigo-50 dark:hover:bg-neutral-800 transition-colors">
                                <td class="px-3 py-2 font-semibold">{{ $pendiente->n_requisicion }}</td>
                                <td class="px-3 py-2">
                                    <span class="px-2 py-0.5 rounded text-xs font-bold uppercase {{ $pendiente->tipo === 'sarcos_porras' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300' : 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300' }}">
                                        {{ $pendiente->tipo_label }}
                                    </span>
                                </td>
                                <td class="px-3 py-2">{{ $pendiente->fecha->format('d/m/Y') }}</td>
                                <td class="px-3 py-2">{{ $pendiente->proyecto ?? '—' }}</td>
                                <td class="px-3 py-2">
                                    <span class="px-2 py-0.5 rounded text-xs font-bold uppercase
                                        {{ $pendiente->prioridad === 'urgente' ? 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300' : '' }}
                                        {{ $pendiente->prioridad === 'intermedio' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300' : '' }}
                                        {{ $pendiente->prioridad === 'bajo' ? 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300' : '' }}">
                                        {{ $pendiente->prioridad_label }}
                                    </span>
                                </td>
                                <td class="px-3 py-2">{{ $pendiente->preparadoPor->name ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-gray-500 dark:text-gray-400">No hay requisiciones pendientes. 🎉</p>
        @endif
    </div>
@endif
</div>

