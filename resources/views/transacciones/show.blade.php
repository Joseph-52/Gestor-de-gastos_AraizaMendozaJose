<x-layouts::app :title="__('Detalles del Gasto')">
    <div class="mx-auto max-w-3xl space-y-6 p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold">{{ $transaccion->titulo }}</h1>
                <p class="text-sm text-zinc-500">Detalles completos del gasto registrado.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('transacciones.edit', $transaccion) }}" class="rounded-lg border px-3.5 py-2 text-sm hover:bg-zinc-100 dark:hover:bg-zinc-800">
                    Editar
                </a>
                <a href="{{ route('transacciones.index') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900">
                    Volver a lista de gastos
                </a>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-700 dark:bg-emerald-950 dark:text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="space-y-5 rounded-xl border border-zinc-200 p-6 text-sm dark:border-zinc-700">
            <div>
                <span class="text-zinc-500">Descripción</span>
                <p class="mt-1 font-medium">{{ $transaccion->descripcion }}</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <span class="text-zinc-500">Fecha</span>
                    <p class="mt-1 font-medium">{{ $transaccion->fecha?->format('Y-m-d') }}</p>
                </div>

                <div>
                    <span class="text-zinc-500">Monto</span>
                    <p class="mt-1 text-base font-semibold">${{ number_format((float) $transaccion->monto, 2) }}</p>
                </div>

                <div>
                    <span class="text-zinc-500">Forma de pago</span>
                    <p class="mt-1 font-medium capitalize">{{ $transaccion->forma_pago }}</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <span class="text-zinc-500">Categoría</span>
                    <p class="mt-1 font-medium">{{ $transaccion->categoria?->nombre ?? 'Sin categoría' }}</p>
                </div>

                <div>
                    <span class="text-zinc-500">Etiquetas</span>
                    <div class="mt-1 flex flex-wrap gap-1.5">
                        @forelse ($transaccion->tags as $tag)
                            <span class="rounded bg-zinc-200 px-2.5 py-0.5 text-xs dark:bg-zinc-800">
                                {{ $tag->nombre }}
                            </span>
                        @empty
                            <span class="text-zinc-500">Sin etiquetas</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <div>
                <span class="text-zinc-500">Comprobante</span>
                @if ($transaccion->imagen_path)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $transaccion->imagen_path) }}" alt="Imagen de {{ $transaccion->titulo }}" class="max-h-96 rounded-lg border border-zinc-200 object-contain dark:border-zinc-700">
                    </div>
                @else
                    <p class="mt-1 text-zinc-500">No se cargó ninguna imagen.</p>
                @endif
            </div>

            <div class="flex justify-end border-t border-zinc-200 pt-4 dark:border-zinc-700">
                <form action="{{ route('transacciones.destroy', $transaccion) }}" method="POST" onsubmit="return confirm('¿Eliminar este gasto?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg border border-red-300 px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:border-red-800 dark:text-red-400 dark:hover:bg-red-950">
                        Eliminar gasto
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts::app>