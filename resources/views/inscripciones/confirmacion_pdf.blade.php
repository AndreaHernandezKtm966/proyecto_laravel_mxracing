<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Inscripción - MX Racing</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; color: #333; line-height: 1.6; }
        
        .container { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #e8000d;
            padding-bottom: 30px;
            margin-bottom: 40px;
        }
        
        .logo {
            font-family: 'Bebas Neue', Arial, sans-serif;
            font-size: 3rem;
            color: #e8000d;
            letter-spacing: 3px;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #666;
            font-size: 0.9rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        
        .confirmation-badge {
            background: #1d4d2d;
            color: #4ade80;
            padding: 15px 30px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 20px;
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .section {
            margin-bottom: 40px;
            background: #f9f9f9;
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid #e8000d;
        }
        
        .section-title {
            font-size: 1.3rem;
            color: #e8000d;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: bold;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .info-item {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: bold;
            color: #333;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
            color: #666;
        }
        
        .info-value {
            font-size: 1rem;
            color: #000;
            padding: 8px;
            background: white;
            border-radius: 4px;
            border: 1px solid #e0e0e0;
        }
        
        .full-width {
            grid-column: 1 / -1;
        }
        
        .footer {
            text-align: center;
            border-top: 2px solid #e8000d;
            padding-top: 30px;
            margin-top: 40px;
            color: #666;
            font-size: 0.85rem;
        }
        
        .reference {
            background: #e8000d;
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 30px;
            font-size: 1.1rem;
            font-weight: bold;
        }
        
        .confirmation-number {
            font-size: 1.3rem;
            font-family: 'Courier New', monospace;
            color: #e8000d;
        }
        
        .important-note {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        th {
            background: #e8000d;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        tr:nth-child(even) {
            background: #f5f5f5;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div class="logo">🏍 MX RACING</div>
        <div class="subtitle">Confirmación de Inscripción</div>
        <div class="confirmation-badge">✅ INSCRIPCIÓN CONFIRMADA</div>
    </div>

    <div class="reference">
        Referencia: <span class="confirmation-number">#{{ str_pad($inscripcion->id, 6, '0', STR_PAD_LEFT) }}</span>
    </div>

    <div class="important-note">
        <strong>⚠️ Importante:</strong> Descarga y guarda este documento. Deberás presentarlo el día del evento junto a tu documento de identidad.
    </div>

    <!-- INFORMACIÓN DEL PILOTO -->
    <div class="section">
        <div class="section-title">🏁 Información del Piloto</div>
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Nombre Completo</div>
                <div class="info-value">{{ $inscripcion->nombre }} {{ $inscripcion->apellido }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Teléfono de Contacto</div>
                <div class="info-value">{{ $inscripcion->telefono }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Categoría de Piloto</div>
                <div class="info-value">{{ $inscripcion->categoria_piloto }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Número de Moto</div>
                <div class="info-value">#{{ $inscripcion->numero_moto }}</div>
            </div>
        </div>
    </div>

    <!-- INFORMACIÓN DEL EVENTO -->
    <div class="section">
        <div class="section-title">🎯 Información del Evento</div>
        <div class="info-grid">
            <div class="info-item full-width">
                <div class="info-label">Nombre del Evento</div>
                <div class="info-value">{{ $evento->nombre }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Fecha</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($evento->fecha)->format('d \d\e F \d\e Y') }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Hora</div>
                <div class="info-value">A definir (Consultar por correo)</div>
            </div>

            <div class="info-item full-width">
                <div class="info-label">Ubicación</div>
                <div class="info-value">{{ $evento->lugar }}</div>
            </div>

            <div class="info-item full-width">
                <div class="info-label">Descripción</div>
                <div class="info-value">{{ $evento->descripcion }}</div>
            </div>
        </div>
    </div>

    <!-- INSTRUCCIONES -->
    <div class="section">
        <div class="section-title">📋 Instrucciones Importantes</div>
        <table>
            <tr>
                <th>✓</th>
                <th>Requisitos del Evento</th>
            </tr>
            <tr>
                <td style="text-align: center; font-weight: bold;">1</td>
                <td>Presenta este documento junto a tu cédula de identidad en la entrada</td>
            </tr>
            <tr>
                <td style="text-align: center; font-weight: bold;">2</td>
                <td>Lleva tu moto en condiciones óptimas para competir</td>
            </tr>
            <tr>
                <td style="text-align: center; font-weight: bold;">3</td>
                <td>Usa equipo de protección: casco, traje, guantes, botas</td>
            </tr>
            <tr>
                <td style="text-align: center; font-weight: bold;">4</td>
                <td>Llega 1 hora antes de la hora de inicio del evento</td>
            </tr>
            <tr>
                <td style="text-align: center; font-weight: bold;">5</td>
                <td>Asegúrate de que tu moto tenga toda la documentación al día</td>
            </tr>
        </table>
    </div>

    <!-- DATOS DE INSCRIPCIÓN -->
    <div class="section">
        <div class="section-title">📅 Detalles de Inscripción</div>
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Fecha de Registro</div>
                <div class="info-value">{{ $inscripcion->created_at->format('d/m/Y H:i') }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Número de Confirmación</div>
                <div class="info-value">#{{ str_pad($inscripcion->id, 6, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>🏍 MX RACING - Campeonato Nacional de Motocross</p>
        <p>© 2026 MX Racing. Todos los derechos reservados.</p>
        <p style="margin-top: 15px; font-size: 0.8rem;">Para más información: info@mxracing.com | +57 1 2345 6789</p>
    </div>
</div>

</body>
</html>
