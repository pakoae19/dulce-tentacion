<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Producto;
use App\Models\Cupon;
use App\Models\Configuracion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketPedidoMail;

class CheckoutController extends Controller
{
    public function misPedidos()
    {
        $pedidos = Pedido::with('detalles')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('pedidos.mis_pedidos', compact('pedidos'));
    }

    public function aplicarCupon(Request $request)
    {
        $codigo = strtoupper(trim($request->codigo));
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return response()->json(['success' => false, 'message' => 'Tu carrito está vacío.']);
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['precio'] * $item['cantidad'];
        }

        $cupon = Cupon::where('codigo', $codigo)->where('activo', true)->first();

        if (!$cupon) {
            return response()->json(['success' => false, 'message' => 'El cupón no existe o ha expirado.']);
        }

        if ($cupon->limite_usos !== null && $cupon->usos_actuales >= $cupon->limite_usos) {
            return response()->json(['success' => false, 'message' => 'Este cupón alcanzó su límite de usos.']);
        }

        if ($subtotal < $cupon->minimo_compra) {
            return response()->json(['success' => false, 'message' => 'Compra mínima requerida: $' . number_format($cupon->minimo_compra, 2) . ' MXN.']);
        }

        $descuento = $cupon->tipo === 'porcentaje'
            ? ($subtotal * ($cupon->valor / 100))
            : $cupon->valor;

        $descuento = min($descuento, $subtotal);

        session()->put('cupon_aplicado', [
            'id' => $cupon->id,
            'codigo' => $cupon->codigo,
            'descuento' => $descuento
        ]);

        return response()->json([
            'success' => true,
            'message' => '¡Cupón ' . $cupon->codigo . ' aplicado!',
            'descuento' => $descuento,
            'nuevoTotal' => $subtotal - $descuento
        ]);
    }

    public function procesarPago(Request $request)
    {
        $config = Configuracion::first();
        if ($config && !$config->tienda_abierta) {
            return back()->with('error', 'Lo sentimos, la tienda se encuentra cerrada en este momento y no recibe pedidos.');
        }

        $request->validate([
            'cliente_nombre' => 'required|string|max:255',
            'cliente_telefono' => 'required|string|max:20',
            'direccion_entrega' => 'required|string|max:500',
            'metodo_pago' => 'required|in:tarjeta,efectivo,paypal',
            'tarjeta_numero' => 'required_if:metodo_pago,tarjeta',
        ]);

        // Simular rechazo si la tarjeta termina en 0000
        if ($request->metodo_pago === 'tarjeta') {
            $numLimpio = str_replace(' ', '', $request->tarjeta_numero);
            if (str_ends_with($numLimpio, '0000')) {
                return back()->withInput()->with('error', 'Pago rechazado por el banco emisor (Tarjeta de prueba terminada en 0000). Intenta con otra tarjeta.');
            }
        }

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Tu carrito está vacío.');
        }

        DB::beginTransaction();
        try {
            // Validar disponibilidad de stock
            foreach ($cart as $id => $item) {
                $producto = Producto::lockForUpdate()->find($id);
                if (!$producto || !$producto->activo || $producto->stock < $item['cantidad']) {
                    DB::rollBack();
                    $disponibles = $producto ? $producto->stock : 0;
                    return redirect()->route('cart.index')->with('error', 'Stock insuficiente para "' . $item['nombre'] . '". Unidades disponibles actualmente: ' . $disponibles . '.');
                }
            }

            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['precio'] * $item['cantidad'];
            }

            $cuponSession = session()->get('cupon_aplicado');
            $descuento = $cuponSession ? $cuponSession['descuento'] : 0;
            $total = max(0, $subtotal - $descuento);
            $folio = 'ORD-' . strtoupper(substr(uniqid(), -5));

            $estadoPago = match ($request->metodo_pago) {
                'tarjeta' => 'Pagado (Tarjeta Simulada)',
                'efectivo' => 'Pendiente (Contra Entrega)',
                'paypal' => 'Pendiente (PayPal)',
            };

            $pedido = Pedido::create([
                'folio' => $folio,
                'user_id' => auth()->id(),
                'cliente_nombre' => $request->cliente_nombre,
                'cliente_telefono' => $request->cliente_telefono,
                'direccion_entrega' => $request->direccion_entrega,
                'notas' => $request->notas,
                'subtotal' => $subtotal,
                'descuento' => $descuento,
                'total' => $total,
                'metodo_pago' => $request->metodo_pago,
                'estado_pago' => $estadoPago,
                'estado_pedido' => 'Pendiente',
            ]);

            foreach ($cart as $id => $item) {
                DetallePedido::create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $id,
                    'producto_nombre' => $item['nombre'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                    'subtotal' => $item['precio'] * $item['cantidad'],
                ]);
            }

            // Crear orden en API de PayPal
            if ($request->metodo_pago === 'paypal') {
                $accessToken = $this->obtenerTokenPayPal();

                if (!$accessToken) {
                    DB::rollBack();
                    return back()->with('error', 'No se pudo autenticar con la API de PayPal. Revisa PAYPAL_CLIENT_ID y PAYPAL_SECRET en tu archivo .env.');
                }

                $baseUrl = config('services.paypal.mode') === 'live'
                    ? 'https://api-m.paypal.com'
                    : 'https://api-m.sandbox.paypal.com';

                $response = Http::withToken($accessToken)->post($baseUrl . '/v2/checkout/orders', [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [[
                        'reference_id' => $pedido->folio,
                        'description' => 'Pedido de Repostería Dulce Tentación - ' . $pedido->folio,
                        'amount' => [
                            'currency_code' => 'MXN',
                            'value' => number_format($total, 2, '.', ''),
                        ],
                    ]],
                    'application_context' => [
                        'brand_name' => 'Dulce Tentación',
                        'landing_page' => 'LOGIN',
                        'user_action' => 'PAY_NOW',
                        'return_url' => route('paypal.success', ['pedido_id' => $pedido->id]),
                        'cancel_url' => route('paypal.cancel', ['pedido_id' => $pedido->id]),
                    ]
                ]);

                if ($response->failed()) {
                    DB::rollBack();
                    return back()->with('error', 'Error al crear la orden en PayPal: ' . ($response->json('message') ?? 'Intenta nuevamente.'));
                }

                $approveUrl = collect($response->json('links'))->firstWhere('rel', 'approve')['href'] ?? null;

                if (!$approveUrl) {
                    DB::rollBack();
                    return back()->with('error', 'PayPal no devolvió el enlace de aprobación.');
                }

                DB::commit();
                return redirect()->away($approveUrl);
            }

            $this->descontarStockYEnviarTicket($pedido, $cuponSession);
            DB::commit();

            session()->forget(['cart', 'cupon_aplicado']);

            return redirect()->route('home')->with('success', '¡Pago procesado con éxito! Tu pedido ' . $folio . ' ya está en cocina y enviamos el ticket a ' . auth()->user()->email);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ocurrió un error al procesar tu orden: ' . $e->getMessage());
        }
    }

    public function paypalSuccess(Request $request)
    {
        $pedido = Pedido::with('detalles')->findOrFail($request->pedido_id);
        $paypalOrderId = $request->query('token');

        $accessToken = $this->obtenerTokenPayPal();
        $baseUrl = config('services.paypal.mode') === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';

        $capture = Http::withToken($accessToken)
            ->withBody('{}', 'application/json')
            ->post($baseUrl . "/v2/checkout/orders/{$paypalOrderId}/capture");

        if ($capture->successful() && $capture->json('status') === 'COMPLETED') {
            if ($pedido->estado_pago !== 'Pagado (PayPal)') {
                $pedido->estado_pago = 'Pagado (PayPal)';
                $pedido->save();

                $cuponSession = session()->get('cupon_aplicado');
                $this->descontarStockYEnviarTicket($pedido, $cuponSession);
            }

            session()->forget(['cart', 'cupon_aplicado']);

            return redirect()->route('home')->with('success', '¡Pago completado vía PayPal! Tu orden ' . $pedido->folio . ' ya está en cocina y enviamos el ticket a ' . auth()->user()->email);
        }

        return redirect()->route('cart.index')->with('error', 'No se pudo confirmar la captura del pago en PayPal.');
    }

    public function paypalCancel(Request $request)
    {
        $pedido = Pedido::find($request->pedido_id);
        if ($pedido) {
            $pedido->estado_pago = 'Cancelado por cliente (PayPal)';
            $pedido->estado_pedido = 'Cancelado';
            $pedido->save();
        }

        return redirect()->route('cart.index')->with('error', 'Cancelaste el pago en PayPal. Tu carrito sigue guardado por si deseas intentarlo con otro método.');
    }

    private function obtenerTokenPayPal()
    {
        $clientId = config('services.paypal.client_id');
        $secret = config('services.paypal.secret');

        if (!$clientId || !$secret) {
            return null;
        }

        $baseUrl = config('services.paypal.mode') === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';

        $response = Http::withBasicAuth($clientId, $secret)
            ->asForm()
            ->post($baseUrl . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials'
            ]);

        return $response->successful() ? $response->json('access_token') : null;
    }

    private function descontarStockYEnviarTicket(Pedido $pedido, $cuponSession)
    {
        $pedido->load('detalles');

        foreach ($pedido->detalles as $det) {
            $producto = Producto::find($det->producto_id);
            if ($producto) {
                $producto->stock = max(0, $producto->stock - $det->cantidad);
                if ($producto->stock === 0) {
                    $producto->activo = false;
                }
                $producto->save();
            }
        }

        if ($cuponSession) {
            Cupon::where('id', $cuponSession['id'])->increment('usos_actuales');
        }

        try {
            Mail::to(auth()->user()->email)->send(new TicketPedidoMail($pedido));
        } catch (\Exception $mailEx) {}
    }
}