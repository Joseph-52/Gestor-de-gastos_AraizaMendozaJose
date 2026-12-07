<x-layouts::app :title="__('Dashboard')">
    <div class="mx-auto flex h-full w-full max-w-5xl flex-1 flex-col justify-center gap-6 p-6">
        <div>
            <h1 class="text-2xl font-semibold">Gestor de Gastos</h1>
            <p class="text-sm text-zinc-500">Elige qué deseas hacer hoy.</p>
        </div>

        @if (session('status'))
            <div class="rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-700 dark:bg-emerald-950 dark:text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-6 md:grid-cols-3">
            <a href="{{ route('transacciones.index') }}" class="group flex flex-col justify-between rounded-xl border border-neutral-200 p-6 transition hover:border-zinc-400 hover:bg-zinc-50 dark:border-neutral-700 dark:hover:border-zinc-500 dark:hover:bg-zinc-900">
                <div>
                    <h2 class="text-lg font-semibold group-hover:underline">Ver lista de gastos</h2>
                    <p class="mt-2 text-sm text-zinc-500">Consulta, edita o elimina tus gastos registrados.</p>
                </div>
                <span class="mt-6 text-sm font-medium">Ir a la lista →</span>
            </a>

            <a href="{{ route('transacciones.create') }}" class="group flex flex-col justify-between rounded-xl border border-neutral-200 p-6 transition hover:border-zinc-400 hover:bg-zinc-50 dark:border-neutral-700 dark:hover:border-zinc-500 dark:hover:bg-zinc-900">
                <div>
                    <h2 class="text-lg font-semibold group-hover:underline">+ Nuevo gasto</h2>
                    <p class="mt-2 text-sm text-zinc-500">Registra un gasto.</p>
                </div>
                <span class="mt-6 text-sm font-medium">Crear gasto →</span>
            </a>

            <form action="{{ route('transacciones.email-resumen') }}" method="POST" class="flex flex-col justify-between rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
                @csrf
                <div>
                    <h2 class="text-lg font-semibold">Reporte mensual</h2>
                    <p class="mt-2 text-sm text-zinc-500">Envía a tu correo el resumen de tus gastos del mes.</p>
                </div>
                <button type="submit" class="mt-6 w-fit rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900">
                    Enviar por correo
                </button>
            </form>
        </div>
    </div>
</x-layouts::app>