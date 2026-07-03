<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #222;
            margin: 0;
            padding: 0;
        }

        .header {
            background: #e30613;
            color: white;
            padding: 18px 24px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
        }

        .header p {
            margin: 6px 0 0;
            font-size: 12px;
            opacity: 0.95;
        }

        .summary {
            background: #f8f8f8;
            border: 1px solid #ececec;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 16px;
        }

        .summary strong {
            color: #111;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #1b1b1b;
            color: white;
        }

        tr:nth-child(even) {
            background: #fafafa;
        }

        .footer {
            margin-top: 18px;
            font-size: 10px;
            color: #666;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>MX RACING</h1>
        <p>Reporte general de usuarios registrados en el sistema</p>
    </div>

    <div class="summary">
        <strong>Total de usuarios:</strong> {{ $usuarios->count() }}<br>
        <strong>Generado el:</strong> {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Género</th>
                <th>Fecha de registro</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->genero ?? 'No especificado' }}</td>
                    <td>{{ \Carbon::parse($usuario->created_at)->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Documento generado automáticamente desde el panel de administración.
    </div>
</body>
</html>