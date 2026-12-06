@extends('layouts.app')

@section('title', 'Mi Carrito - Dulce Tentación')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold font-serif mb-4">Tu Carrito de Compras</h2>

        @if(session('error'))
            <div class="alert alert-danger rounded-4 shadow-sm mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            </div>
        @endif

        <div id="cart-wrapper">
            @if(count($cart) > 0)
                <div class="row g-4" id="cart-content-wrapper">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-4 p-4">
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Precio</th>
                                            <th>Cantidad</th>
                                            <th>Subtotal</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart-table-body">
                                        @php $total = 0; @endphp
                                        @foreach($cart as $id => $item)
                                            @php $subtotal = $item['precio'] * $item['cantidad'];
                                            $total += $subtotal; @endphp
                                            <tr id="cart-row-{{ $id }}">
                                                <td class="d-flex align-items-center gap-3">
                                                    <img src="{{ asset($item['imagen']) }}" class="rounded-3"
                                                        style="width: 60px; height: 60px; object-fit: cover;"
                                                        onerror="this.onerror=null;this.src='{{ asset('assets/recetas/receta1.jpg') }}';">
                                                    <span class="fw-bold">{{ $item['nombre'] }}</span>
                                                </td>
                                                <td>${{ number_format($item['precio'], 2) }}</td>
                                                <td>
                                                    <input type="number"
                                                        class="form-control form-control-sm rounded-pill text-center btn-update-cart-main"
                                                        data-id="{{ $id }}" value="{{ $item['cantidad'] }}" min="1"
                                                        style="width: 70px;">
                                                </td>
                                                <td class="fw-bold text-danger subtotal-item" id="subtotal-{{ $id }}">
                                                    ${{ number_format($subtotal, 2) }}
                                                </td>
                                                <td>
                                                    <button
                                                        class="btn btn-sm btn-outline-danger rounded-circle btn-remove-cart-main"
                                                        data-id="{{ $id }}">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Resumen de orden -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4">
                            <h5 class="fw-bold mb-3">Resumen de la Orden</h5>

                            <!-- Cupón de descuento -->
                            <div class="mb-3">
                                <label class="small fw-bold text-muted mb-1">¿Tienes un cupón de descuento?</label>
                                <div class="input-group">
                                    <input type="text" id="input-cupon"
                                        class="form-control form-control-sm rounded-start-pill text-uppercase"
                                        placeholder="Ej. DULCE10" value="{{ session('cupon_aplicado.codigo') }}">
                                    <button class="btn btn-outline-danger btn-sm rounded-end-pill px-3" type="button"
                                        id="btn-aplicar-cupon">Aplicar</button>
                                </div>
                                <small id="cupon-feedback" class="d-block mt-1"></small>
                            </div>

                            <hr>

                            @php 
                                $descuento = session('cupon_aplicado.descuento', 0);
                                $totalFinal = max(0, $total - $descuento);
                            @endphp

                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span id="summary-subtotal">${{ number_format($total, 2) }} MXN</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 text-success {{ $descuento > 0 ? '' : 'd-none' }}"
                                id="row-descuento">
                                <span>Descuento Cupón</span>
                                <span id="summary-descuento">-${{ number_format($descuento, 2) }} MXN</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Envío Express</span>
                                <span class="text-success fw-bold">GRATIS</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fs-5 fw-bold mb-4">
                                <span>Total</span>
                                <span class="text-danger" id="summary-total">${{ number_format($totalFinal, 2) }} MXN</span>
                            </div>
                            <button type="button" class="btn btn-custom w-100 py-3 rounded-pill fw-bold" data-bs-toggle="modal"
                                data-bs-target="#modalCheckout">
                                Finalizar Pedido <i class="bi bi-credit-card ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-bag-x display-1 text-muted"></i>
                    <h4 class="mt-3">Tu carrito está vacío</h4>
                    <p class="text-muted">Explora nuestro catálogo y agrega tus postres favoritos.</p>
                    <a href="{{ route('home') }}" class="btn btn-custom rounded-pill mt-2">Ir al Catálogo</a>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal de pago -->
    <div class="modal fade" id="modalCheckout" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow-lg p-3">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold font-serif"><i
                            class="bi bi-shield-lock-fill text-success me-2"></i>Finalizar Pedido y Pago</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('checkout.procesar') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <h6 class="fw-bold border-bottom pb-2 mb-3">1. Datos de Entrega</h6>
                                <div class="mb-2">
                                    <label class="small fw-bold text-muted">Nombre Completo *</label>
                                    <input type="text" name="cliente_nombre" class="form-control rounded-3"
                                        value="{{ auth()->user()->name ?? '' }}" required>
                                </div>
                                <div class="mb-2">
                                    <label class="small fw-bold text-muted">Teléfono de Contacto *</label>
                                    <input type="text" name="cliente_telefono" class="form-control rounded-3"
                                        placeholder="Ej. 444-123-4567" required>
                                </div>
                                <div class="mb-2">
                                    <label class="small fw-bold text-muted">Dirección Exacta de Entrega *</label>
                                    <textarea name="direccion_entrega" class="form-control rounded-3" rows="2"
                                        placeholder="Calle, número, colonia y referencias" required></textarea>
                                </div>
                                <div class="mb-2">
                                    <label class="small fw-bold text-muted">Notas para cocina / repartidor</label>
                                    <input type="text" name="notas" class="form-control rounded-3"
                                        placeholder="Ej. Tocar el timbre blanco">
                                </div>
                                <div class="alert alert-light border small py-2 px-3 rounded-3 mb-2">
                                    <i class="bi bi-envelope-check-fill text-danger me-1"></i>
                                    Tu ticket se enviará automáticamente a: <strong>{{ auth()->user()->email }}</strong>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h6 class="fw-bold border-bottom pb-2 mb-3">2. Método de Pago</h6>
                                <div class="d-flex flex-column gap-2 mb-3">
                                    <div class="form-check p-2 border rounded-3 bg-white">
                                        <input class="form-check-input ms-1" type="radio" name="metodo_pago"
                                            id="pagoTarjeta" value="tarjeta" checked>
                                        <label class="form-check-label fw-semibold ms-2" for="pagoTarjeta">Tarjeta
                                            Crédito / Débito (Simulador)</label>
                                    </div>
                                    <div class="form-check p-2 border rounded-3 bg-white">
                                        <input class="form-check-input ms-1" type="radio" name="metodo_pago" id="pagoPayPal"
                                            value="paypal">
                                        <label class="form-check-label fw-semibold ms-2 text-primary" for="pagoPayPal">
                                            PayPal (API Sandbox)</label>
                                    </div>
                                    <div class="form-check p-2 border rounded-3 bg-white">
                                        <input class="form-check-input ms-1" type="radio" name="metodo_pago"
                                            id="pagoEfectivo" value="efectivo">
                                        <label class="form-check-label fw-semibold ms-2" for="pagoEfectivo">Efectivo al
                                            recibir</label>
                                    </div>
                                </div>

                                <!-- Formulario tarjeta simulada -->
                                <div id="box-tarjeta" class="p-3 bg-light rounded-3 border">
                                    <div class="mb-2">
                                        <label class="small fw-bold text-muted">Número de Tarjeta (Simulada)</label>
                                        <input type="text" name="tarjeta_numero" class="form-control form-control-sm"
                                            value="4532 8910 2345 1111" maxlength="19">
                                        <small class="text-muted" style="font-size: 0.7rem;">Tip de prueba: Cualquier número
                                            aprueba. Si termina en <b>0000</b> simula rechazo.</small>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="small fw-bold text-muted">Vencimiento</label>
                                            <input type="text" class="form-control form-control-sm" value="12/28">
                                        </div>
                                        <div class="col-6">
                                            <label class="small fw-bold text-muted">CVV</label>
                                            <input type="text" class="form-control form-control-sm" value="842"
                                                maxlength="3">
                                        </div>
                                    </div>
                                </div>

                                <!-- Aviso PayPal -->
                                <div id="box-paypal"
                                    class="p-3 bg-primary bg-opacity-10 rounded-3 border border-primary-subtle d-none small">
                                    <i class="bi bi-shield-check text-primary me-1"></i>
                                    Serás redirigido a la pasarela oficial de <strong>PayPal</strong> para iniciar sesión
                                    con tu cuenta de prueba y confirmar el pago en MXN.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-pill px-4"
                            data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-custom rounded-pill px-5 fw-bold">Confirmar y Pagar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {

            $('input[name="metodo_pago"]').change(function () {
                let metodo = $(this).val();
                $('#box-tarjeta').toggleClass('d-none', metodo !== 'tarjeta');
                $('#box-paypal').toggleClass('d-none', metodo !== 'paypal');
            });

            // Aplicar cupón por AJAX
            $('#btn-aplicar-cupon').click(function () {
                let codigo = $('#input-cupon').val();
                $.ajax({
                    url: "{{ route('checkout.cupon') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        codigo: codigo
                    },
                    success: function (res) {
                        if (res.success) {
                            $('#cupon-feedback').removeClass('text-danger').addClass('text-success fw-bold').text(res.message);
                            $('#row-descuento').removeClass('d-none');
                            $('#summary-descuento').text('-$' + parseFloat(res.descuento).toFixed(2) + ' MXN');
                            $('#summary-total').text('$' + parseFloat(res.nuevoTotal).toFixed(2) + ' MXN');
                        } else {
                            $('#cupon-feedback').removeClass('text-success').addClass('text-danger fw-bold').text(res.message);
                        }
                    }
                });
            });

            // Recalcular totales en vista principal
            function actualizarPantallaPrincipalCarrito(cart) {
                let totalGeneral = 0;

                if (Object.keys(cart).length === 0) {
                    $('#cart-wrapper').html(`
                                <div class="text-center py-5">
                                    <i class="bi bi-bag-x display-1 text-muted"></i>
                                    <h4 class="mt-3">Tu carrito está vacío</h4>
                                    <p class="text-muted">Explora nuestro catálogo y agrega tus postres favoritos.</p>
                                    <a href="{{ route('home') }}" class="btn btn-custom rounded-pill mt-2">Ir al Catálogo</a>
                                </div>
                            `);
                    return;
                }

                $.each(cart, function (id, item) {
                    let subtotal = parseFloat(item.precio) * parseInt(item.cantidad);
                    totalGeneral += subtotal;

                    $('#subtotal-' + id).text('$' + subtotal.toFixed(2));
                });

                let descuentoActual = {{ session('cupon_aplicado.descuento', 0) }};
                let totalConDescuento = Math.max(0, totalGeneral - descuentoActual);

                $('#summary-subtotal').text('$' + totalGeneral.toFixed(2) + ' MXN');
                $('#summary-total').text('$' + totalConDescuento.toFixed(2) + ' MXN');
            }

            // Actualizar cantidad en carrito
            $(document).on('change', '.btn-update-cart-main', function () {
                let input = $(this);
                let id = input.data('id');
                let cantidad = parseInt(input.val());

                if (isNaN(cantidad) || cantidad < 1) cantidad = 1;

                $.ajax({
                    url: "{{ route('cart.update') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id,
                        cantidad: cantidad
                    },
                    success: function (response) {
                        if (response.success) {
                            if (response.ajustado) {
                                input.val(response.cantidadFinal);
                                alert(response.message);
                            }
                            renderizarCarritoHeader(response.cart, response.totalItems);
                            actualizarPantallaPrincipalCarrito(response.cart);
                        } else {
                            alert(response.message);
                            location.reload();
                        }
                    }
                });
            });

            // Eliminar producto del carrito
            $(document).on('click', '.btn-remove-cart-main', function (e) {
                e.preventDefault();
                let id = $(this).data('id');
                let row = $('#cart-row-' + id);

                $.ajax({
                    url: "{{ route('cart.remove') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id
                    },
                    success: function (response) {
                        if (response.success) {
                            renderizarCarritoHeader(response.cart, response.totalItems);

                            row.fadeOut(200, function () {
                                $(this).remove();
                                actualizarPantallaPrincipalCarrito(response.cart);
                            });
                        }
                    }
                });
            });

        });
    </script>
@endsection