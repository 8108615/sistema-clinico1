<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Receta Médica #{{ $receta->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo-container {
            width: 80px;
        }
        .logo-container img {
            width: 70px;
            height: auto;
        }
        .header-title {
            text-align: center;
        }
        .header-title h1 {
            margin: 0;
            color: #2563eb;
            font-size: 22px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header-title p {
            margin: 4px 0 0;
            font-size: 11px;
            color: #555;
            font-weight: bold;
        }
        .header-title .sub-info {
            font-size: 10px;
            color: #777;
            font-weight: normal;
            margin-top: 2px;
        }
        .info-box {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }
        .info-box td {
            padding: 8px 12px;
            vertical-align: top;
        }
        .info-title {
            font-weight: bold;
            color: #1e293b;
            width: 130px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #2563eb;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 4px;
            margin-top: 20px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        table.medicamentos {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        table.medicamentos th, table.medicamentos td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
            font-size: 12px;
        }
        table.medicamentos th {
            background-color: #f1f5f9;
            color: #1e293b;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.5px;
        }
        .footer {
            margin-top: 70px;
            width: 100%;
            text-align: center;
        }
        .firma-line {
            width: 280px;
            border-top: 1px solid #333;
            margin: 0 auto;
            padding-top: 6px;
        }
    </style>
</head>
<body>

    <!-- Encabezado Institucional con Logotipo -->
    <table class="header-table">
        <tr>
            <td class="logo-container">
                <img src="{{ public_path('img/logo.png') }}" alt="Logo Clinica">
            </td>
            <td class="header-title">
                <h1>Clínica Gonzales</h1>
                <p>RECETA MÉDICA OFICIAL</p>
                <div class="sub-info">Atención Médica Profesional en Salud • Santa Cruz, Bolivia</div>
            </td>
        </tr>
    </table>

    <!-- Información General del Paciente -->
    <table class="info-box">
        <tr>
            <td class="info-title">Paciente:</td>
            <td><strong>{{ $receta->paciente->nombres ?? '' }} {{ $receta->paciente->apellidos ?? '' }}</strong></td>
            <td class="info-title">Fecha Receta:</td>
            <td>{{ \Carbon\Carbon::parse($receta->fecha_receta)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="info-title">Cédula (CI):</td>
            <td>{{ $receta->paciente->ci ?? 'N/A' }}</td>
            <td class="info-title">Médico Tratante:</td>
            <td>{{ $receta->medico->name ?? ($receta->usuario->name ?? 'Sin Asignar') }}</td>
        </tr>
        <tr>
            <td class="info-title">Nro. Historia:</td>
            <td colspan="3">{{ $receta->historiaClinica->numero_historia ?? 'N/A' }}</td>
        </tr>
    </table>

    <!-- Listado de Fármacos Recetados -->
    <div class="section-title">Fármacos y Tratamiento Recetado</div>
    <table class="medicamentos">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">N°</th>
                <th style="width: 35%;">Medicamento</th>
                <th style="width: 25%;">Dosis</th>
                <th style="width: 15%;">Duración</th>
                <th style="width: 20%;">Indicaciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($receta->detalles as $detalle)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td><strong>{{ $detalle->medicamento }}</strong></td>
                    <td>{{ $detalle->dosis }}</td>
                    <td>{{ $detalle->duracion }}</td>
                    <td>{{ $detalle->indicaciones ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Indicaciones Generales -->
    @if($receta->indicaciones_generales)
        <div class="section-title">Indicaciones Generales y Recomendaciones</div>
        <div style="background-color: #f8fafc; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 12px; line-height: 1.4; white-space: pre-line;">
            {{ $receta->indicaciones_generales }}
        </div>
    @endif

    <!-- Firma y Sello del Médico -->
    <div class="footer">
        <div class="firma-line">
            <strong>Dr. {{ $receta->medico->name ?? ($receta->usuario->name ?? 'Médico Tratante') }}</strong><br>
            <span style="font-size: 11px; color: #555;">Firma y Sello Profesional</span>
        </div>
    </div>

</body>
</html>
