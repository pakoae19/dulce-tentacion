<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CheckoutController;

// Rutas operativas (Administrador y Trabajador)
Route::middleware(['auth', 'staff'])->group(function () {
    // Gestión de Pedidos
    Route::get('/admin/pedidos', [AdminController::class, 'pedidos'])->name('admin.pedidos');
    Route::post('/admin/pedidos/{id}/estado', [AdminController::class, 'actualizarEstadoPedido'])->name('admin.pedidos.estado');

    // Control de Stock
    Route::get('/admin/stock', [AdminController::class, 'stock'])->name('admin.stock');
    Route::post('/admin/stock/guardar', [AdminController::class, 'guardarStock'])->name('admin.stock.guardar');
    Route::get('/admin/stock/pdf', [AdminController::class, 'descargarStockPdf'])->name('admin.stock.pdf');
});

// Rutas Exclusivas para Administrador
Route::middleware(['auth', 'admin'])->group(function () {
    // CRUD Productos
    Route::get('/agregar-producto', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
    Route::get('/producto/{id}/editar', [ProductoController::class, 'edit'])->name('productos.edit');
    Route::put('/producto/{id}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/producto/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');

    // Dashboard y Métricas
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Gestión de Usuarios (Clientes, Trabajadores, Admin)
    Route::get('/admin/usuarios', [AdminController::class, 'usuarios'])->name('admin.usuarios');
    Route::post('/admin/usuarios/{id}/actualizar', [AdminController::class, 'actualizarUsuario'])->name('admin.usuarios.actualizar');
    Route::post('/admin/usuarios/crear', [AdminController::class, 'crearUsuario'])->name('admin.usuarios.crear');

    // Cupones y Promociones
    Route::get('/admin/promociones', [AdminController::class, 'promociones'])->name('admin.promociones');
    Route::post('/admin/promociones', [AdminController::class, 'guardarCupon'])->name('admin.promociones.store');
    Route::post('/admin/promociones/{id}/toggle', [AdminController::class, 'toggleCupon'])->name('admin.promociones.toggle');
    Route::delete('/admin/promociones/{id}', [AdminController::class, 'eliminarCupon'])->name('admin.promociones.destroy');

    // Banner y Mensaje de Tienda
    Route::get('/admin/banner', [AdminController::class, 'banner'])->name('admin.banner');
    Route::post('/admin/banner', [AdminController::class, 'guardarBanner'])->name('admin.banner.guardar');
});

// Rutas exclusivas para usuarios con sesión iniciada (Carrito y Pagos)
Route::middleware(['auth'])->group(function () {
    Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrito/agregar', [CartController::class, 'add'])->name('cart.add');
    Route::post('/carrito/actualizar', [CartController::class, 'update'])->name('cart.update');
    Route::post('/carrito/eliminar', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/mis-pedidos', [CheckoutController::class, 'misPedidos'])->name('pedidos.mios');

    Route::post('/checkout/aplicar-cupon', [CheckoutController::class, 'aplicarCupon'])->name('checkout.cupon');
    Route::post('/checkout/procesar-pago', [CheckoutController::class, 'procesarPago'])->name('checkout.procesar');

    // Rutas de retorno API PayPal
    Route::get('/checkout/paypal/success', [CheckoutController::class, 'paypalSuccess'])->name('paypal.success');
    Route::get('/checkout/paypal/cancel', [CheckoutController::class, 'paypalCancel'])->name('paypal.cancel');
});

// Catálogo y Producto Público
Route::get('/', [ProductoController::class, 'index'])->name('home');
Route::get('/producto/{id}', [ProductoController::class, 'show'])->name('productos.show');

// Autenticación
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.post');
});

// Cerrar Sesión
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

