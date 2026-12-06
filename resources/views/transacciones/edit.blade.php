<x-layouts::app :title="__('Editar Gasto')">
    @php
        $selectedTags = collect(old('tags', $transaccion->tags->pluck('id')->all()))
            ->map(fn ($id) => (int) $id)
            ->all();
    @endphp

    <div class="mx-auto max-w-3xl space-y-6 p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold">Editar gasto</h1>
                <p class="text-sm text-zinc-500">Modifica los datos del gasto o reemplaza su comprobante.</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('transacciones.show', $transaccion) }}" class="rounded-lg border px-3.5 py-2 text-sm hover:bg-zinc-100 dark:hover:bg-zinc-800">
                    Ver detalles
                </a>
                <a href="{{ route('transacciones.index') }}" class="rounded-lg border px-3.5 py-2 text-sm hover:bg-zinc-100 dark:hover:bg-zinc-800">
                    Volver a lista de gastos
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-950 dark:text-red-200">
                <p class="font-semibold">Revisa los siguientes campos:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('transacciones.update', $transaccion) }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-xl border border-zinc-200 p-6 dark:border-zinc-700">
            @csrf
            @method('PUT')

            <div>
                <label for="titulo" class="block text-sm font-medium">Título/Concepto</label>
                <input id="titulo" name="titulo" type="text" value="{{ old('titulo', $transaccion->titulo) }}" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                @error('titulo')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="descripcion" class="block text-sm font-medium">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">{{ old('descripcion', $transaccion->descripcion) }}</textarea>
                @error('descripcion')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="fecha" class="block text-sm font-medium">Fecha</label>
                    <input id="fecha" name="fecha" type="date" value="{{ old('fecha', $transaccion->fecha?->format('Y-m-d')) }}" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                    @error('fecha')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="monto" class="block text-sm font-medium">Monto</label>
                    <input id="monto" name="monto" type="number" step="0.01" min="0.01" value="{{ old('monto', $transaccion->monto) }}" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                    @error('monto')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="forma_pago" class="block text-sm font-medium">Forma de pago</label>
                    <select id="forma_pago" name="forma_pago" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                        <option value="efectivo" @selected(old('forma_pago', $transaccion->forma_pago) === 'efectivo')>Efectivo</option>
                        <option value="credito" @selected(old('forma_pago', $transaccion->forma_pago) === 'credito')>Crédito</option>
                        <option value="debito" @selected(old('forma_pago', $transaccion->forma_pago) === 'debito')>Débito</option>
                    </select>
                    @error('forma_pago')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="categoria_id" class="block text-sm font-medium">Categoría</label>
                <select id="categoria_id" name="categoria_id" required class="mt-1 w-full rounded-lg border px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected((int) old('categoria_id', $transaccion->categoria_id) === $categoria->id)>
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
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags)) class="rounded border-zinc-300">
                            <span>{{ $tag->nombre }}</span>
                        </label>
                    @endforeach
                </div>
                @error('tags.*')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @if ($transaccion->imagen_path)
                <div>
                    <span class="block text-sm font-medium">Imagen actual</span>
                    <img src="{{ asset('storage/' . $transaccion->imagen_path) }}" alt="Imagen actual de {{ $transaccion->titulo }}" class="mt-2 h-36 rounded-lg border border-zinc-200 object-contain dark:border-zinc-700">
                </div>
            @endif

            <div>
                <label for="imagen" class="block text-sm font-medium">Reemplazar imagen (opcional, máx. 10 MB)</label>
                <input id="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-zinc-900 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-zinc-800">
                @error('imagen')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('transacciones.show', $transaccion) }}" class="rounded-lg border px-4 py-2 text-sm hover:bg-zinc-100 dark:hover:bg-zinc-800">
                    Cancelar
                </a>
                <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-900">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
</x-layouts::app>