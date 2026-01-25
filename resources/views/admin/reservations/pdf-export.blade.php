<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reservas - {{ now()->format('d/m/Y') }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f0e9e1; color: #2c2c2c; }
        h1 { color: #8B6F47; text-align: center; }
    </style>
</head>
<body>
    <h1>Reservas Recibidas - Gravel Empordà 360°</h1>
    <p style="text-align: center;">Generado el {{ now()->format('d/m/Y H:i') }} | Total: {{ $reservations->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Personas</th>
                <th>Paquete</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservations as $res)
                <tr>
                    <td>{{ $res->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $res->name }}</td>
                    <td>{{ $res->email }}</td>
                    <td>{{ $res->people }}</td>
                    <td>{{ $res->package ?: 'Personalizado' }}</td>
                    <td>{{ ucfirst($res->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No hay reservas</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>