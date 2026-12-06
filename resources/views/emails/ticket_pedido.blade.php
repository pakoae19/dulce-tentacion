<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Pedido {{ $pedido->folio }}</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #fdfbf7; color: #2b2b2b; padding: 20px; margin: 0;">
    <div style="max-width: 550px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border: 1px solid #f0c4d0;">
        
        <!-- Encabezado -->
        <div style="background-color: #b3002d; color: #ffffff; padding: 25px; text-align: center;">
            <h1 style="margin: 0; font-size: 24px;">Dulce Tentación</h1>
            <p style="margin: 5px 0 0; font-size: 13px; opacity: 0.9;">Repostería Artesanal & Delivery Express</p>
        </div>

        <!-- Cuerpo -->
        <div style="padding: 25px;">
            <h2 style="margin-top: 0; color: #b3002d; font-size: 18px;">¡Gracias por tu compra, {{ $pedido->cliente_nombre }}!</h2>
            <p style="font-size: 14px; color: #555;">Hemos recibido tu pedido y ya está siendo preparado en nuestra cocina. Aquí tienes tu comprobante digital:</p>

            <div style="background-color: #fce8ed; padding: 15px; border-radius: 10px; margin: 20px 0; font-size: 13px;">
                <p style="margin: 4px 0;"><strong>Folio de Orden:</strong> {{ $pedido->folio }}</p>
                <p style="margin: 4px 0;"><strong>Fecha:</strong> {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
                <p style="margin: 4px 0;"><strong>Dirección de Entrega:</strong> {{ $pedido->direccion_entrega }}</p>
                <p style="margin: 4px 0;"><strong>Teléfono:</strong> {{ $pedido->cliente_telefono }}</p>
                <p style="margin: 4px 0;"><strong>Método de Pago:</strong> {{ ucfirst($pedido->metodo_pago) }} ({{ $pedido->estado_pago }})</p>
            </div>

            <!-- Tabla de productos -->
            <table style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 20px;">
                <thead>
                    <tr style="border-bottom: 2px solid #eee; text-align: left;">
                        <th style="padding: 8px 0;">Postre</th>
                        <th style="padding: 8px 0; text-align: center;">Cant.</th>
                        <th style="padding: 8px 0; text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pedido->detalles as $det)
                        <tr style="border-bottom: 1px solid #f5f5f5;">
                            <td style="padding: 10px 0;">{{ $det->producto_nombre }}</td>
                            <td style="padding: 10px 0; text-align: center;">{{ $det->cantidad }}</td>
                            <td style="padding: 10px 0; text-align: right;">${{ number_format($det->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Totales -->
            <div style="text-align: right; font-size: 14px; border-top: 2px solid #eee; padding-top: 12px;">
                <p style="margin: 4px 0;">Subtotal: <strong>${{ number_format($pedido->subtotal, 2) }} MXN</strong></p>
                @if($pedido->descuento > 0)
                    <p style="margin: 4px 0; color: #198754;">Descuento Cupón: <strong>-${{ number_format($pedido->descuento, 2) }} MXN</strong></p>
                @endif
                <p style="margin: 4px 0; color: #198754;">Envío Express: <strong>GRATIS</strong></p>
                <p style="margin: 10px 0 0; font-size: 18px; color: #b3002d;">Total Pagado: <strong>${{ number_format($pedido->total, 2) }} MXN</strong></p>
            </div>
        </div>

        <!-- Pie -->
        <div style="background-color: #6b2d4d; color: #ffffff; text-align: center; padding: 15px; font-size: 12px;">
            <p style="margin: 0;">¿Dudas con tu entrega? Escríbenos a pedidos@dulcetentacion.com</p>
            <p style="margin: 4px 0 0; opacity: 0.7;">© {{ date('Y') }} Dulce Tentación</p>
        </div>
    </div>
</body>
</html>