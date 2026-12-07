<?php

namespace App\Http\Controllers;
use App\Mail\EnviarResumen; 
use Illuminate\Support\Facades\Mail;
use App\Models\Categoria;
use App\Models\Tag;
use App\Models\Transaccion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TransaccionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $transacciones = Transaccion::query()
            ->where('user_id', $request->user()->id)
            ->with(['categoria', 'tags'])
            ->latest('fecha')
            ->latest('id')
            ->get();

        return view('transacciones.index', compact('transacciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $tags = Tag::orderBy('nombre')->get();

        return view('transacciones.create', compact('categorias', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string', 'max:1000'],
            'monto' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'fecha' => ['required', 'date'],
            'forma_pago' => ['required', 'in:efectivo,credito,debito'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $imagenPath = null;
        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('comprobantes', 'public');
        }

        $transaccion = Transaccion::create([
            'user_id' => $request->user()->id,
            'categoria_id' => $validated['categoria_id'],
            'titulo' => $validated['titulo'],
            'descripcion' => $validated['descripcion'] ?? null,
            'monto' => $validated['monto'],
            'fecha' => $validated['fecha'],
            'forma_pago' => $validated['forma_pago'],
            'imagen_path' => $imagenPath,
        ]);

        $transaccion->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('transacciones.index')
            ->with('status', 'Gasto registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Transaccion $transaccion): View
    {
        $this->ensureOwner($request, $transaccion);
        $transaccion->load('categoria', 'tags');

        return view('transacciones.show', compact('transaccion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Transaccion $transaccion): View
    {
        $this->ensureOwner($request, $transaccion);
        $transaccion->load('tags');
        $categorias = Categoria::orderBy('nombre')->get();
        $tags = Tag::orderBy('nombre')->get();

        return view('transacciones.edit', compact('transaccion', 'categorias', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaccion $transaccion): RedirectResponse
    {
        $this->ensureOwner($request, $transaccion);

        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string', 'max:1000'],
            'monto' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'fecha' => ['required', 'date'],
            'forma_pago' => ['required', 'in:efectivo,credito,debito'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $imagenAnterior = $transaccion->imagen_path;
        $imagenPath = $imagenAnterior;

        if ($request->hasFile('imagen')) {
            $validated['imagen_path'] = $request->file('imagen')->store('comprobantes', 'public');
            $imagenPath = $validated['imagen_path'];
        }

        $transaccion->update([
            'categoria_id' => $validated['categoria_id'],
            'titulo' => $validated['titulo'],
            'descripcion' => $validated['descripcion'] ?? null,
            'monto' => $validated['monto'],
            'fecha' => $validated['fecha'],
            'forma_pago' => $validated['forma_pago'],
            'imagen_path' => $imagenPath,
        ]);

        $transaccion->tags()->sync($validated['tags'] ?? []);

        if ($request->hasFile('imagen') && $imagenAnterior) {
            Storage::disk('public')->delete($imagenAnterior);
        }

        return redirect()->route('transacciones.show', $transaccion)->with('status', 'Gasto actualizado :D');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Transaccion $transaccion): RedirectResponse
    {
        $this->ensureOwner($request, $transaccion);

        if ($transaccion->imagen_path) {
            Storage::disk('public')->delete($transaccion->imagen_path);
        }
        $transaccion->delete();

        return redirect()->route('transacciones.index')->with('status', 'Gasto eliminado D:');
    }

    private function ensureOwner(Request $request, Transaccion $transaccion): void
    {
        if ($transaccion->user_id !== $request->user()->id) {
            abort(403);
        }
    }
    public function enviarResumen(Request $request): RedirectResponse
    {
        $user = $request->user();

        $inicioMes = now()->startOfMonth()->toDateString();
        $finMes = now()->endOfMonth()->toDateString();

        $gastos = Transaccion::query()
            ->with(['categoria', 'tags'])
            ->where('user_id', $user->id)
            ->whereBetween('fecha', [$inicioMes, $finMes])
            ->orderBy('fecha')
            ->get();

        $total = $gastos->sum(fn (Transaccion $gasto): float => (float) $gasto->monto);

        Mail::to($user->email)->send(
            new EnviarResumen(
                user: $user,
                gastos: $gastos,
                totalFormateado: number_format($total, 2),
                etiquetaMes: now()->translatedFormat('F Y'),
            )
        );

        return redirect()
            ->route('dashboard')
            ->with('status', 'Resumen mensual enviado a tu correo.');
    }
}
