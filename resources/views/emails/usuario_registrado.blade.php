<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>
</head>
<body style="margin:0;padding:0;background:#f4f7fb;font-family:Arial,sans-serif;color:#111827;">
    <div style="max-width:620px;margin:24px auto;background:#ffffff;border-radius:18px;overflow:hidden;box-shadow:0 12px 30px rgba(0,0,0,0.08);">
        <div style="background:linear-gradient(90deg,#111827 0%,#1f2937 100%);padding:28px 30px;color:white;">
            <h1 style="margin:0;font-size:26px;">Bienvenido a MX Racing</h1>
            <p style="margin:8px 0 0;color:#d1d5db;">Tu cuenta ha sido registrada con éxito.</p>
        </div>
        <div style="padding:30px;">
            <p style="margin:0 0 12px;">Hola <strong>{{ $user->name }}</strong>,</p>
            <p style="margin:0 0 12px;line-height:1.6;">Gracias por registrarte en MX Racing. Ahora podrás ver eventos, reservar tu cupo y recibir confirmaciones por correo.</p>
            <div style="background:#fef2f2;border:1px solid #fecaca;padding:14px 16px;border-radius:12px;margin:20px 0;">
                <strong>Correo de acceso:</strong> {{ $user->email }}
            </div>
            <p style="margin:0 0 12px;line-height:1.6;">Si necesitas ayuda, responde a este mensaje o contáctanos desde la plataforma.</p>
            <a href="{{ url('/') }}" style="display:inline-block;background:#f43f5e;color:#ffffff;text-decoration:none;padding:12px 18px;border-radius:999px;margin-top:10px;">Ir al sitio</a>
        </div>
    </div>
</body>
</html>
