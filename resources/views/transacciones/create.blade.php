<x-layouts::app :title="__('Nuevo Gasto')">
    <div class="mx-auto max-w-3xl space-y-6 p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold">Registrar nuevo gasto</h1>
                <p class="text-sm text-zinc-500">Completa los datos del gasto y adjunta su imagen si lo deseas.</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard') }}" class="rounded-lg border px-3.5 py-2 text-sm hover:bg-zinc-100 dark:hover:bg-zinc-800">
                    Dashboard
                </a>
                <a href="{{ route('transacciones.index') }}" class="rounded-lg border px-3.5 py-2 text-sm hover:bg-zinc-100 dark:hover:bg-zinc-800">
                    Volver a la lista de gastos
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-950 dark:text-red-200">
                <p class="font-semibold">Hay errores en el formulario:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('transacciones.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-xl border border-zinc-200 p-6 dark:border-zinc-700">
            @csrf

            <div>
                <label for="titulo" class="block text-sm font-medium">Título/Concepto</label>
                <input id="titulo" name="titulo" type="text" value="{{ old('titulo') }}" class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                @error('titulo')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="descripcion" class="block text-sm font-medium">Descripción </label>
                <textarea id="descripcion" name="descripcion" rows="3" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="fecha" class="block text-sm font-medium">Fecha *</label>
                    <input id="fecha" name="fecha" type="date" value="{{ old('fecha', now()->format('Y-m-d')) }}" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                    @error('fecha')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="monto" class="block text-sm font-medium">Monto *</label>
                    <input id="monto" name="monto" type="number" step="0.01" min="0.01" value="{{ old('monto') }}" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                    @error('monto')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="forma_pago" class="block text-sm font-medium">Forma de pago </label>
                    <select id="forma_pago" name="forma_pago" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                        <option value="">Selecciona...</option>
                        <option value="efectivo" @selected(old('forma_pago') === 'efectivo')>Efectivo</option>
                        <option value="credito" @selected(old('forma_pago') === 'credito')>Crédito</option>
                        <option value="debito" @selected(old('forma_pago') === 'debito')>Débito</option>
                    </select>
                    @error('forma_pago')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="categoria_id" class="block text-sm font-medium">Categoría </label>
                <select id="categoria_id" name="categoria_id" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <option value="">Selecciona una categoría...</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected((string) old('categoria_id') === (string) $categoria->id)>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('categoria_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <span class="block text-sm font-medium">Etiquetas</span>
                <div class="mt-2 flex flex-wrap gap-3">
                    @foreach ($tags as $tag)
                        <label class="inline-flex items-center gap-2 text-sm">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, old('tags', []))) class="rounded border-zinc-300">
                            <span>{{ $tag->nombre }}</span>
                        </label>
                    @endforeach
                </div>
                @error('tags.*')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="imagen" class="block text-sm font-medium">Imagen del gasto (máx. 10 MB)</label>
                <input id="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-zinc-900 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-zinc-800">
                @error('imagen')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('transacciones.index') }}" class="rounded-lg border px-4 py-2 text-sm hover:bg-zinc-100 dark:hover:bg-zinc-800">
                    Cancelar
                </a>
                <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900">
                    Guardar gasto
                </button>
            </div>
        </form>
    </div>
</x-layouts::app>