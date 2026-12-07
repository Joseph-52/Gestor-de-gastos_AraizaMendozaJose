<x-layouts::app :title="__('Lista de Gastos')">
    <div class="mx-auto max-w-6xl space-y-6 p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">Lista de Gastos</h1>
                <p class="text-sm text-zinc-500">Listado de gastos registrados en tu cuenta.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('dashboard') }}" class="rounded-lg border px-3.5 py-2 text-sm hover:bg-zinc-100 dark:hover:bg-zinc-800">
                    Dashboard
                </a>
                <a href="{{ route('transacciones.create') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900">
                    + Nuevo gasto
                </a>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-700 dark:bg-emerald-950 dark:text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-zinc-200 bg-zinc-50 text-xs uppercase text-zinc-600 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-400">
                    <tr>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Descripción</th>
                        <th class="px-4 py-3">Categoría</th>
                        <th class="px-4 py-3">Forma de pago</th>
                        <th class="px-4 py-3 text-right">Monto</th>
                        <th class="px-4 py-3 text-right">Opciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse ($transacciones as $transaccion)
                        <tr class="hover:bg-zinc-50/60 dark:hover:bg-zinc-900/40">
                            <td class="whitespace-nowrap px-4 py-3">
                                {{ $transaccion->fecha?->format('Y-m-d') }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $transaccion->titulo }}</div>
                                <div class="text-xs text-zinc-500">{{ $transaccion->descripcion }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $transaccion->categoria?->nombre ?? 'Sin categoría' }}</div>
                                @if ($transaccion->tags->isNotEmpty())
                                    <div class="mt-1 flex flex-wrap gap-1">
                                        @foreach ($transaccion->tags as $tag)
                                            <span class="rounded bg-zinc-200 px-2 py-0.5 text-xs dark:bg-zinc-800">
                                                {{ $tag->nombre }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 capitalize">
                                {{ $transaccion->forma_pago }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-semibold">
                                ${{ number_format((float) $transaccion->monto, 2) }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('transacciones.show', $transaccion) }}" class="rounded border px-2.5 py-1 text-xs hover:bg-zinc-100 dark:hover:bg-zinc-800">
                                        Ver
                                    </a>
                                    <a href="{{ route('transacciones.edit', $transaccion) }}" class="rounded border px-2.5 py-1 text-xs hover:bg-zinc-100 dark:hover:bg-zinc-800">
                                        Editar
                                    </a>
                                    <form action="{{ route('transacciones.destroy', $transaccion) }}" method="POST" onsubmit="return confirm('¿Eliminar este gasto?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-red-300 px-2.5 py-1 text-xs text-red-600 hover:bg-red-50 dark:border-red-800 dark:text-red-400 dark:hover:bg-red-950">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-zinc-500">
                                No hay gastos registrados todavía. Usa <strong>+ Nuevo gasto</strong> para crear el primero.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::app>