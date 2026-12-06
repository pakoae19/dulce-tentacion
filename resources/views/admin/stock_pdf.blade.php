<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Stock - Dulce Tentación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #2b2b2b;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            background-color: #b3002d;
            color: #ffffff;
            padding: 18px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 11px;
            opacity: 0.9;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .summary-table td {
            border: 1px solid #e0e0e0;
            padding: 10px;
            text-align: center;
            background-color: #fdfbf7;
            width: 33.33%;
        }
        .summary-title {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
            font-weight: bold;
        }
        .summary-value {
            font-size: 16px;
            font-weight: bold;
            margin-top: 4px;
            color: #b3002d;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.data-table th {
            background-color: #6b2d4d;
            color: #ffffff;
            text-align: left;
            padding: 8px 10px;
            font-size: 11px;
        }
        table.data-table td {
            border-bottom: 1px solid #eeeeee;
            padding: 8px 10px;
        }
        table.data-table tr:nth-child(even) {
            background-color: #fafafa;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-ok { background-color: #d1e7dd; color: #0f5132; }
        .badge-low { background-color: #fff3cd; color: #664d03; }
        .badge-out { background-color: #e2e3e5; color: #41464b; }
        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dulce Tentación — Reporte de Inventario y Stock</h1>
        <p>Generado el {{ now()->format('d/m/Y H:i') }} hrs</p>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-title">Total de Productos</div>
                <div class="summary-value">{{ $totalProductos }}</div>
            </td>
            <td>
                <div class="summary-title">Bajo Stock (&lt; 5 pzas)</div>
                <div class="summary-value" style="color: #d97706;">{{ $bajoStock }}</div>
            </td>
            <td>
                <div class="summary-title">Agotados</div>
                <div class="summary-value" style="color: #555555;">{{ $agotados }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Postre</th>
                <th class="text-right">Precio</th>
                <th class="text-center">Stock</th>
                <th class="text-center">Estado</th>
                <th class="text-center">Visibilidad Web</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $index => $prod)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $prod->nombre }}</strong></td>
                    <td class="text-right">${{ number_format($prod->precio, 2) }} MXN</td>
                    <td class="text-center"><strong>{{ $prod->stock }}</strong></td>
                    <td class="text-center">
                        @if($prod->stock === 0)
                            <span class="badge badge-out">Agotado</span>
                        @elseif($prod->stock < 5)
                            <span class="badge badge-low">Bajo Stock</span>
                        @else
                            <span class="badge badge-ok">En Stock</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $prod->activo ? 'Visible' : 'Oculto' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dulce Tentación — Repostería Artesanal &amp; Delivery Express
    </div>
</body>
</html>