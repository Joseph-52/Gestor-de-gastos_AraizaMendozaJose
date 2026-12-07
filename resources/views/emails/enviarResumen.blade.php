<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen de gastos</title>
</head>
<body style="font-family: Arial, sans-serif; color: #18181b;">
    <h2>Hola, {{ $user->name }}</h2>
    <p>Aquí tienes el resumen de tus gastos correspondientes a <strong>{{ $etiquetaMes }}</strong>:</p>

    @if ($gastos->isEmpty())
        <p>No tienes gastos registrados en este mes.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse;">
            <thead>
                <tr>
                    <th align="left">Fecha</th>
                    <th align="left">Descripción</th>
                    <th align="left">Categoría</th>
                    <th align="left">Pago</th>
                    <th align="right">Monto</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($gastos as $gasto)
                    <tr>
                        <td>{{ $gasto->fecha?->format('Y-m-d') }}</td>
                        <td>{{ $gasto->descripcion }}</td>
                        <td>{{ $gasto->categoria?->nombre ?? 'Sin categoría' }}</td>
                        <td>{{ ucfirst($gasto->forma_pago) }}</td>
                        <td align="right">${{ number_format((float) $gasto->monto, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p style="margin-top: 16px; font-size: 16px;">
            <strong>Total del mes: ${{ $totalFormateado }}</strong>
        </p>
    @endif
</body>
</html>