<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserva creada</title>
</head>
<body style="margin:0;padding:0;background:#f4f7fb;font-family:Arial,sans-serif;color:#111827;">
    <div style="max-width:640px;margin:24px auto;background:#ffffff;border-radius:18px;overflow:hidden;box-shadow:0 12px 30px rgba(0,0,0,0.08);">
        <div style="background:linear-gradient(90deg,#f43f5e 0%,#ef4444 100%);padding:28px 30px;color:white;">
            <h1 style="margin:0;font-size:24px;">Tu reserva fue creada con éxito</h1>
            <p style="margin:8px 0 0;color:#fee2e2;">Confirmación de participación en MX Racing.</p>
        </div>
        <div style="padding:30px;">
            <p style="margin:0 0 12px;">Hola <strong>{{ $inscripcion->nombre }} {{ $inscripcion->apellido }}</strong>,</p>
            <p style="margin:0 0 12px;line-height:1.6;">Tu reserva para el evento <strong>{{ $evento->nombre }}</strong> quedó registrada correctamente.</p>
            <div style="background:#f9fafb;border:1px solid #e5e7eb;padding:14px 16px;border-radius:12px;margin:18px 0;line-height:1.7;">
                <div><strong>Evento:</strong> {{ $evento->nombre }}</div>
                <div><strong>Lugar:</strong> {{ $evento->lugar }}</div>
                <div><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($evento->fecha)->format('d/m/Y') }}</div>
                <div><strong>Categoría:</strong> {{ $inscripcion->categoria_piloto }}</div>
                <div><strong>Moto:</strong> {{ $inscripcion->numero_moto }}</div>
            </div>
            <p style="margin:0 0 12px;line-height:1.6;">Pronto recibirás más información del evento desde nuestro equipo.</p>
            <a href="{{ url('/eventos') }}" style="display:inline-block;background:#111827;color:#ffffff;text-decoration:none;padding:12px 18px;border-radius:999px;margin-top:10px;">Ver más eventos</a>
        </div>
    </div>
</body>
</html>
