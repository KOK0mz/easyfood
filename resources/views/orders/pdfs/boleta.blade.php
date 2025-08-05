<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Boleta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 15px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header p {
            margin: 3px 0;
            font-size: 10px;
        }

        .info-section {
            margin-bottom: 15px;
            border: 1px solid #ddd;
            padding: 8px;
            background-color: #f9f9f9;
        }

        .info-section h3 {
            margin: 0 0 8px 0;
            font-size: 12px;
            background-color: #333;
            color: white;
            padding: 4px 8px;
            margin: -8px -8px 8px -8px;
        }

        .info-row {
            margin: 3px 0;
        }

        .info-row strong {
            display: inline-block;
            width: 80px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            border: 2px solid #333;
        }

        thead {
            background-color: #333;
            color: white;
        }

        th {
            padding: 8px 4px;
            font-weight: bold;
            text-align: center;
            font-size: 10px;
            text-transform: uppercase;
        }

        td {
            padding: 6px 4px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        td:first-child {
            text-align: center;
            font-weight: bold;
        }

        td:nth-child(2) {
            text-align: left;
            padding-left: 8px;
        }

        td:last-child {
            text-align: right;
            font-weight: bold;
            padding-right: 8px;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f8f8;
        }

        .totals-section {
            margin-top: 15px;
            border: 2px solid #333;
            padding: 10px;
            background-color: #f5f5f5;
        }

        .totals-section h3 {
            margin: 0 0 10px 0;
            text-align: center;
            font-size: 12px;
            text-transform: uppercase;
        }

        .total-row {
            margin: 5px 0;
            padding: 3px 0;
            border-bottom: 1px dotted #999;
        }

        .total-row:last-child {
            border-bottom: none;
            border-top: 2px solid #333;
            padding-top: 8px;
            margin-top: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .total-label {
            display: inline-block;
            width: 70%;
            text-align: right;
            padding-right: 10px;
        }

        .total-value {
            display: inline-block;
            width: 25%;
            text-align: right;
            font-weight: bold;
        }

        .legend {
            margin-top: 15px;
            padding: 8px;
            background-color: #e8e8e8;
            border: 1px solid #ccc;
            font-size: 10px;
            font-style: italic;
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 9px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Boleta de Venta Electrónica</h1>
        <p><strong>RUC:</strong> {{ $boleta->getCompany()->getRuc() }}</p>
        <p><strong>{{ $boleta->getCompany()->getRazonSocial() }}</strong></p>
        <p><strong>Serie y Número:</strong> {{ $boleta->getSerie() }}-{{ $boleta->getCorrelativo() }}</p>
        <p><strong>Fecha de Emisión:</strong> {{ $boleta->getFechaEmision()->format('d/m/Y H:i:s') }}</p>
    </div>

    <div class="info-section">
        <h3>Datos del Cliente</h3>
        <div class="info-row">
            <strong>DNI:</strong> {{ $boleta->getClient()->getNumDoc() }}
        </div>
        <div class="info-row">
            <strong>Nombre:</strong> {{ $boleta->getClient()->getRznSocial() }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Cant.</th>
                <th style="width: 50%;">Descripción</th>
                <th style="width: 20%;">P. Unit.</th>
                <th style="width: 20%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($boleta->getDetails() as $detail)
                <tr>
                    <td>{{ $detail->getCantidad() }}</td>
                    <td>{{ $detail->getDescripcion() }}</td>
                    <td>S/ {{ number_format($detail->getMtoValorUnitario(), 2) }}</td>
                    <td>S/ {{ number_format($detail->getMtoValorVenta(), 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-section">
        <h3>Resumen de Importes</h3>
        <div class="total-row">
            <span class="total-label">Op. Gravada:</span>
            <span class="total-value">S/ {{ number_format($boleta->getMtoOperGravadas(), 2) }}</span>
        </div>
        <div class="total-row">
            <span class="total-label">I.G.V. (18%):</span>
            <span class="total-value">S/ {{ number_format($boleta->getMtoIGV(), 2) }}</span>
        </div>
        <div class="total-row">
            <span class="total-label">IMPORTE TOTAL:</span>
            <span class="total-value">S/ {{ number_format($boleta->getMtoImpVenta(), 2) }}</span>
        </div>
    </div>

    <div class="legend">
        <strong>Son:</strong> {{ $boleta->getLegends()[0]->getValue() }}
    </div>

    <div class="footer">
        <p>Representación impresa de la Boleta de Venta Electrónica</p>
        <p>Generado el {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>

</html>
