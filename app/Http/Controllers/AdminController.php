<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\User;
use App\Models\Cupon;
use App\Models\Configuracion;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    // Dashboard y métricas
    public function dashboard()
    {
        $ingresosMes = Pedido::where('estado_pedido', '!=', 'Cancelado')
            ->whereMonth('created_at', Carbon::now()->month)
            ->sum('total');

        $pedidosCompletados = Pedido::where('estado_pedido', 'Entregado')->count();
        $totalPedidos = Pedido::where('estado_pedido', '!=', 'Cancelado')->count();
        $ticketPromedio = $totalPedidos > 0 ? ($ingresosMes / $totalPedidos) : 0;
        $clientesActivos = User::where('role', 'cliente')->where('activo', true)->count();

        // Ventas de los últimos 7 días
        $fechas = [];
        $totalesPorDia = [];
        for ($i = 6; $i >= 0; $i--) {
            $fecha = Carbon::now()->subDays($i);
            $fechas[] = ucfirst($fecha->locale('es')->isoFormat('dddd D'));
            $sumaDia = Pedido::where('estado_pedido', '!=', 'Cancelado')
                ->whereDate('created_at', $fecha->toDateString())
                ->sum('total');
            $totalesPorDia[] = (float) $sumaDia;
        }

        // Top 4 productos más vendidos
        $topProductos = DetallePedido::select(
            'producto_id',
            'producto_nombre',
            DB::raw('SUM(cantidad) as total_vendidos')
        )
            ->groupBy('producto_id', 'producto_nombre')
            ->orderByDesc('total_vendidos')
            ->take(4)
            ->get();

        foreach ($topProductos as $item) {
            $prod = Producto::find($item->producto_id);
            $item->imagen = $prod ? $prod->imagen : 'assets/recetas/receta1.jpg';
        }

        return view('admin.dashboard', compact(
            'ingresosMes',
            'pedidosCompletados',
            'ticketPromedio',
            'clientesActivos',
            'fechas',
            'totalesPorDia',
            'topProductos'
        ));
    }

    // Gestión de pedidos
    public function pedidos(Request $request)
    {
        $query = Pedido::with('detalles')->latest();

        if ($request->filled('estado') && $request->estado !== 'Todos') {
            $query->where('estado_pedido', $request->estado);
        }

        $pedidos = $query->get();

        $conteos = [
            'Todos' => Pedido::count(),
            'Pendiente' => Pedido::where('estado_pedido', 'Pendiente')->count(),
            'En Preparación' => Pedido::where('estado_pedido', 'En Preparación')->count(),
            'En Camino' => Pedido::where('estado_pedido', 'En Camino')->count(),
            'Entregado' => Pedido::where('estado_pedido', 'Entregado')->count(),
            'Cancelado' => Pedido::where('estado_pedido', 'Cancelado')->count(),
        ];

        return view('admin.pedidos', compact('pedidos', 'conteos'));
    }

    public function actualizarEstadoPedido(Request $request, $id)
    {
        $request->validate([
            'estado_pedido' => 'required|in:Pendiente,En Preparación,En Camino,Entregado,Cancelado'
        ]);

        $pedido = Pedido::findOrFail($id);
        $pedido->estado_pedido = $request->estado_pedido;

        if ($request->estado_pedido === 'Entregado' && str_contains($pedido->estado_pago, 'Pendiente')) {
            $pedido->estado_pago = 'Pagado (Efectivo Recibido)';
        }

        $pedido->save();

        $conteos = [
            'Todos' => Pedido::count(),
            'Pendiente' => Pedido::where('estado_pedido', 'Pendiente')->count(),
            'En Preparación' => Pedido::where('estado_pedido', 'En Preparación')->count(),
            'En Camino' => Pedido::where('estado_pedido', 'En Camino')->count(),
            'Entregado' => Pedido::where('estado_pedido', 'Entregado')->count(),
            'Cancelado' => Pedido::where('estado_pedido', 'Cancelado')->count(),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Estado del pedido ' . $pedido->folio . ' actualizado.',
            'conteos' => $conteos
        ]);
    }

    // Gestión de usuarios
    public function usuarios(Request $request)
    {
        $query = User::withCount('pedidos')->latest();

        if ($request->filled('buscar')) {
            $termino = $request->buscar;
            $query->where(function ($q) use ($termino) {
                $q->where('name', 'like', "%{$termino}%")
                    ->orWhere('email', 'like', "%{$termino}%");
            });
        }

        $usuarios = $query->get();

        return view('admin.usuarios', compact('usuarios'));
    }

    public function crearUsuario(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:cliente,trabajador,admin',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'activo' => true,
        ]);

        return back()->with('success', '¡Usuario ' . $request->name . ' (' . ucfirst($request->role) . ') registrado con éxito!');
    }

    public function actualizarUsuario(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        // No permitir que el admin modifique su propia cuenta
        if ($usuario->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'No puedes modificar tu propio rol o estado activo.'
            ], 403);
        }

        if ($request->has('role')) {
            $request->validate(['role' => 'required|in:cliente,trabajador,admin']);
            $usuario->role = $request->role;
        }

        if ($request->has('activo')) {
            $usuario->activo = filter_var($request->activo, FILTER_VALIDATE_BOOLEAN);
        }

        $usuario->save();

        return response()->json([
            'success' => true,
            'message' => 'Usuario actualizado correctamente.'
        ]);
    }

    // Control de stock
    public function stock()
    {
        $productos = Producto::orderBy('id', 'asc')->get();
        $totalProductos = $productos->count();
        $bajoStock = $productos->where('stock', '>', 0)->where('stock', '<', 5)->count();
        $agotados = $productos->where('stock', 0)->count();

        return view('admin.stock', compact('productos', 'totalProductos', 'bajoStock', 'agotados'));
    }

    public function actualizarStock(Request $request)
    {
        $stocks = $request->input('stock', []);
        $activos = $request->input('activo', []);

        foreach ($stocks as $id => $cantidad) {
            $producto = Producto::find($id);
            if ($producto) {
                $cantInt = max(0, (int) $cantidad);
                $producto->stock = $cantInt;
                $producto->activo = isset($activos[$id]) && $cantInt > 0;
                $producto->save();
            }
        }

        return back()->with('success', '¡Inventario y disponibilidad actualizados correctamente!');
    }

    // Cupones y promociones
    public function promociones()
    {
        $cupones = Cupon::latest()->get();
        return view('admin.promociones', compact('cupones'));
    }

    public function guardarCupon(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:30|unique:cupones,codigo',
            'tipo' => 'required|in:porcentaje,fijo',
            'valor' => 'required|numeric|min:1',
            'minimo_compra' => 'nullable|numeric|min:0',
            'limite_usos' => 'nullable|integer|min:1',
        ]);

        Cupon::create([
            'codigo' => strtoupper(trim($request->codigo)),
            'tipo' => $request->tipo,
            'valor' => $request->valor,
            'minimo_compra' => $request->minimo_compra ?? 0,
            'limite_usos' => $request->limite_usos,
            'activo' => true,
        ]);

        return back()->with('success', '¡Cupón promocional creado con éxito!');
    }

    public function toggleCupon($id)
    {
        $cupon = Cupon::findOrFail($id);
        $cupon->activo = !$cupon->activo;
        $cupon->save();

        return back()->with('success', 'Estado del cupón actualizado.');
    }

    public function eliminarCupon($id)
    {
        Cupon::findOrFail($id)->delete();
        return back()->with('success', 'Cupón eliminado del sistema.');
    }

    // Banner y configuración de tienda
    public function banner()
    {
        $config = Configuracion::firstOrCreate([], [
            'tienda_abierta' => true,
            'mostrar_barra' => true,
            'mensaje_barra' => 'Repostería Fina & Delivery Express - ¡Envíos gratis en todas tus compras!',
            'hero_titulo' => 'Postres artesanales horneados para enamorar tu paladar',
            'hero_subtitulo' => 'Explora nuestro catálogo de 50 creaciones exclusivas. Desde galletas crujientes hasta tartas y flanes tradicionales con entrega directa a tu domicilio.'
        ]);

        return view('admin.banner', compact('config'));
    }

    public function guardarBanner(Request $request)
    {
        $request->validate([
            'mensaje_barra' => 'required|string|max:255',
            'hero_titulo' => 'required|string|max:255',
            'hero_subtitulo' => 'required|string|max:500',
        ]);

        $config = Configuracion::firstOrCreate([]);
        $config->update([
            'tienda_abierta' => $request->has('tienda_abierta'),
            'mostrar_barra' => $request->has('mostrar_barra'),
            'mensaje_barra' => $request->mensaje_barra,
            'hero_titulo' => $request->hero_titulo,
            'hero_subtitulo' => $request->hero_subtitulo,
        ]);

        return back()->with('success', '¡Configuración de la tienda actualizada!');
    }

    public function descargarStockPdf()
    {
        $productos = Producto::orderBy('stock', 'asc')->get();
        $totalProductos = $productos->count();
        $bajoStock = $productos->where('stock', '>', 0)->where('stock', '<', 5)->count();
        $agotados = $productos->where('stock', 0)->count();

        $pdf = Pdf::loadView('admin.stock_pdf', compact(
            'productos',
            'totalProductos',
            'bajoStock',
            'agotados'
        ));

        return $pdf->download('Inventario_Stock_Dulce_Tentacion_' . now()->format('Y-m-d') . '.pdf');
    }
}