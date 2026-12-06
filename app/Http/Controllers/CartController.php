<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $producto = Producto::findOrFail($request->id);
        $cantidadSolicitada = max(1, (int) $request->input('cantidad', 1));

        if ($producto->stock <= 0 || !$producto->activo) {
            return response()->json([
                'success' => false,
                'message' => 'Lo sentimos, este postre está agotado.'
            ], 400);
        }

        $cart = session()->get('cart', []);
        $cantidadActualEnCarrito = isset($cart[$producto->id]) ? $cart[$producto->id]['cantidad'] : 0;
        $nuevaCantidadTotal = $cantidadActualEnCarrito + $cantidadSolicitada;

        // Validar límite de stock
        if ($nuevaCantidadTotal > $producto->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Solo quedan ' . $producto->stock . ' unidades disponibles de ' . $producto->nombre . '.'
            ], 400);
        }

        if (isset($cart[$producto->id])) {
            $cart[$producto->id]['cantidad'] = $nuevaCantidadTotal;
        } else {
            $cart[$producto->id] = [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'imagen' => $producto->imagen,
                'cantidad' => $cantidadSolicitada,
            ];
        }

        session()->put('cart', $cart);
        $totalItems = array_sum(array_column($cart, 'cantidad'));

        return response()->json([
            'success' => true,
            'message' => '¡Postre agregado al carrito!',
            'cart' => $cart,
            'totalItems' => $totalItems
        ]);
    }

    public function update(Request $request)
    {
        $id = $request->id;
        $cantidad = max(1, (int) $request->cantidad);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $producto = Producto::find($id);
            $stockMaximo = $producto ? $producto->stock : 0;

            if ($stockMaximo <= 0) {
                unset($cart[$id]);
                session()->put('cart', $cart);
                return response()->json([
                    'success' => false,
                    'message' => 'Este producto se agotó y fue retirado de tu carrito.',
                    'cart' => $cart,
                    'totalItems' => array_sum(array_column($cart, 'cantidad'))
                ]);
            }

            $ajusteRealizado = false;
            if ($cantidad > $stockMaximo) {
                $cantidad = $stockMaximo;
                $ajusteRealizado = true;
            }

            $cart[$id]['cantidad'] = $cantidad;
            session()->put('cart', $cart);

            $totalItems = array_sum(array_column($cart, 'cantidad'));

            return response()->json([
                'success' => true,
                'ajustado' => $ajusteRealizado,
                'cantidadFinal' => $cantidad,
                'message' => $ajusteRealizado ? 'Stock máximo disponible: ' . $stockMaximo . ' unidades.' : 'Cantidad actualizada.',
                'cart' => $cart,
                'totalItems' => $totalItems
            ]);
        }

        return response()->json(['success' => false], 404);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);

        $cart = session()->get('cart', []);
        $id = $request->id;

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            session()->save();
        }

        return response()->json([
            'success' => true,
            'cart' => $cart,
            'totalItems' => array_sum(array_column($cart, 'cantidad'))
        ]);
    }
}