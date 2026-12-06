@extends('layouts.app')

@section('title', 'Gestión de Pedidos - Dulce Tentación')

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold font-serif mb-1">Gestión de Pedidos</h2>
                <p class="text-muted small mb-0">Monitorea órdenes entrantes, actualiza estados de cocina y coordina
                    entregas.</p>
            </div>
            <span class="badge bg-danger px-3 py-2 rounded-pill">Panel Admin</span>
        </div>

        <!-- Filtros por estado -->
        <div class="d-flex gap-2 flex-wrap mb-4">
            @php $estadoActual = request('estado', 'Todos'); @endphp
            <a href="{{ route('admin.pedidos') }}"
                class="btn btn-sm rounded-pill px-3 {{ $estadoActual === 'Todos' ? 'btn-custom' : 'btn-outline-secondary bg-white' }}">
                Todos (<span id="count-Todos">{{ $conteos['Todos'] }}</span>)
            </a>
            <a href="{{ route('admin.pedidos', ['estado' => 'Pendiente']) }}"
                class="btn btn-sm rounded-pill px-3 {{ $estadoActual === 'Pendiente' ? 'btn-custom' : 'btn-outline-secondary bg-white' }}">
                Pendientes (<span id="count-Pendiente">{{ $conteos['Pendiente'] }}</span>)
            </a>
            <a href="{{ route('admin.pedidos', ['estado' => 'En Preparación']) }}"
                class="btn btn-sm rounded-pill px-3 {{ $estadoActual === 'En Preparación' ? 'btn-custom' : 'btn-outline-secondary bg-white' }}">
                En Preparación (<span id="count-EnPreparacion">{{ $conteos['En Preparación'] }}</span>)
            </a>
            <a href="{{ route('admin.pedidos', ['estado' => 'En Camino']) }}"
                class="btn btn-sm rounded-pill px-3 {{ $estadoActual === 'En Camino' ? 'btn-custom' : 'btn-outline-secondary bg-white' }}">
                En Camino (<span id="count-EnCamino">{{ $conteos['En Camino'] }}</span>)
            </a>
            <a href="{{ route('admin.pedidos', ['estado' => 'Entregado']) }}"
                class="btn btn-sm rounded-pill px-3 {{ $estadoActual === 'Entregado' ? 'btn-custom' : 'btn-outline-secondary bg-white' }}">
                Entregados (<span id="count-Entregado">{{ $conteos['Entregado'] }}</span>)
            </a>
            <a href="{{ route('admin.pedidos', ['estado' => 'Cancelado']) }}"
                class="btn btn-sm rounded-pill px-3 {{ $estadoActual === 'Cancelado' ? 'btn-custom' : 'btn-outline-secondary bg-white' }}">
                Cancelados (<span id="count-Cancelado">{{ $conteos['Cancelado'] }}</span>)
            </a>
        </div>

        <div id="alerta-pedido" class="alert alert-success rounded-4 d-none mb-3"></div>

        <!-- Tabla de pedidos -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th># Orden</th>
                            <th>Cliente</th>
                            <th>Pago</th>
                            <th>Total</th>
                            <th style="width: 195px;">Estado Actual</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pedidos as $pedido)
                            <tr>
                                <td class="fw-bold text-danger">
                                    {{ $pedido->folio }}<br>
                                    <small class="text-muted fw-normal">{{ $pedido->created_at->format('d/m/Y H:i') }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $pedido->cliente_nombre }}</div>
                                    <small class="text-muted">{{ Str::limit($pedido->direccion_entrega, 40) }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ ucfirst($pedido->metodo_pago) }}</span>
                                    <small class="d-block text-muted"
                                        style="font-size: 0.72rem;">{{ $pedido->estado_pago }}</small>
                                </td>
                                <td class="fw-bold">${{ number_format($pedido->total, 2) }} MXN</td>
                                <td>
                                    <select class="form-select form-select-sm rounded-pill fw-semibold select-estado-pedido"
                                        data-id="{{ $pedido->id }}">
                                        <option value="Pendiente" {{ $pedido->estado_pedido === 'Pendiente' ? 'selected' : '' }}>
                                            Pendiente</option>
                                        <option value="En Preparación" {{ $pedido->estado_pedido === 'En Preparación' ? 'selected' : '' }}>En Preparación</option>
                                        <option value="En Camino" {{ $pedido->estado_pedido === 'En Camino' ? 'selected' : '' }}>
                                            En Camino</option>
                                        <option value="Entregado" {{ $pedido->estado_pedido === 'Entregado' ? 'selected' : '' }}>
                                            Entregado</option>
                                        <option value="Cancelado" {{ $pedido->estado_pedido === 'Cancelado' ? 'selected' : '' }}>
                                            Cancelado</option>
                                    </select>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-light border rounded-pill px-3 me-1" data-bs-toggle="modal"
                                        data-bs-target="#modalPedido{{ $pedido->id }}">
                                        <i class="bi bi-eye"></i> Detalle
                                    </button>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-secondary rounded-circle btn-imprimir-ticket"
                                        data-pedido='@json($pedido)' title="Imprimir Ticket">
                                        <i class="bi bi-printer"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal detalle de orden -->
                            <div class="modal fade" id="modalPedido{{ $pedido->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 rounded-4 shadow-lg p-3">
                                        <div class="modal-header border-0 pb-1">
                                            <h5 class="modal-title fw-bold">Detalle de Orden <span
                                                    class="text-danger">{{ $pedido->folio }}</span></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="bg-light p-3 rounded-3 mb-3 small">
                                                <div><strong>Cliente:</strong> {{ $pedido->cliente_nombre }}
                                                    ({{ $pedido->cliente_telefono }})</div>
                                                <div><strong>Dirección:</strong> {{ $pedido->direccion_entrega }}</div>
                                                @if($pedido->notas)
                                                    <div><strong>Notas:</strong> {{ $pedido->notas }}</div>
                                                @endif
                                            </div>

                                            <h6 class="fw-bold small text-muted mb-2">Productos Solicitados</h6>
                                            <ul class="list-group list-group-flush small mb-3">
                                                @foreach($pedido->detalles as $det)
                                                    <li class="list-group-item d-flex justify-content-between px-0">
                                                        <span>{{ $det->cantidad }}x {{ $det->producto_nombre }}</span>
                                                        <span class="fw-bold">${{ number_format($det->subtotal, 2) }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>

                                            @if($pedido->descuento > 0)
                                                <div class="d-flex justify-content-between small text-success mb-1">
                                                    <span>Descuento aplicado:</span>
                                                    <span>-${{ number_format($pedido->descuento, 2) }}</span>
                                                </div>
                                            @endif

                                            <div class="d-flex justify-content-between fw-bold fs-6 border-top pt-2">
                                                <span>Total:</span>
                                                <span class="text-danger">${{ number_format($pedido->total, 2) }} MXN</span>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-custom btn-sm rounded-pill px-4"
                                                data-bs-dismiss="modal">Cerrar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No hay pedidos registrados en esta
                                    categoría.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Actualizar estado de pedido por AJAX
            $(document).on('change', '.select-estado-pedido', function () {
                let select = $(this);
                let id = select.data('id');
                let estado = select.val();
                let filtroActivo = "{{ request('estado', 'Todos') }}";
                let url = "{{ route('admin.pedidos.estado', ':id') }}".replace(':id', id);

                $.ajax({
                    url: url,
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        estado_pedido: estado
                    },
                    success: function (res) {
                        if (res.success) {
                            $('#alerta-pedido')
                                .removeClass('d-none alert-danger')
                                .addClass('alert-success')
                                .text(res.message);
                            setTimeout(() => $('#alerta-pedido').addClass('d-none'), 3000);

                            if (res.conteos) {
                                $('#count-Todos').text(res.conteos['Todos']);
                                $('#count-Pendiente').text(res.conteos['Pendiente']);
                                $('#count-EnPreparacion').text(res.conteos['En Preparación']);
                                $('#count-EnCamino').text(res.conteos['En Camino']);
                                $('#count-Entregado').text(res.conteos['Entregado']);
                                $('#count-Cancelado').text(res.conteos['Cancelado']);
                            }

                            if (filtroActivo !== 'Todos' && filtroActivo !== estado) {
                                select.closest('tr').fadeOut(250, function () {
                                    $(this).remove();
                                });
                            }
                        }
                    },
                    error: function (xhr) {
                        let msgError = 'Error ' + xhr.status + ': ';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msgError += xhr.responseJSON.message;
                        } else {
                            msgError += 'No se pudo guardar el cambio en el servidor.';
                        }
                        $('#alerta-pedido')
                            .removeClass('d-none alert-success')
                            .addClass('alert-danger')
                            .text(msgError);
                    }
                });
            });

            // Generar vista de impresión del ticket
            $(document).on('click', '.btn-imprimir-ticket', function () {
                let pedido = $(this).data('pedido');
                let fecha = new Date(pedido.created_at).toLocaleString('es-MX', {
                    dateStyle: 'short',
                    timeStyle: 'short'
                });

                let productosHtml = '';
                if (pedido.detalles && pedido.detalles.length > 0) {
                    pedido.detalles.forEach(item => {
                        productosHtml += `
                            <tr>
                                <td style="padding: 4px 0;">${item.cantidad}x ${item.producto_nombre}</td>
                                <td style="text-align: right; padding: 4px 0;">$${parseFloat(item.subtotal).toFixed(2)}</td>
                            </tr>
                        `;
                    });
                }

                let descuentoHtml = parseFloat(pedido.descuento) > 0
                    ? `<tr><td>Descuento:</td><td style="text-align: right;">-$${parseFloat(pedido.descuento).toFixed(2)}</td></tr>`
                    : '';

                let notasHtml = pedido.notas
                    ? `<p style="margin: 4px 0;"><strong>Notas:</strong> ${pedido.notas}</p>`
                    : '';

                let ventanaTicket = window.open('', '_blank', 'width=380,height=600');
                ventanaTicket.document.write(`
                    <!DOCTYPE html>
                    <html lang="es">
                    <head>
                        <meta charset="UTF-8">
                        <title>Ticket ${pedido.folio}</title>
                        <style>
                            body { font-family: 'Courier New', Courier, monospace; width: 300px; margin: 0 auto; padding: 15px; color: #000; font-size: 13px; }
                            .center { text-align: center; }
                            .bold { font-weight: bold; }
                            .divider { border-top: 1px dashed #000; margin: 10px 0; }
                            table { width: 100%; border-collapse: collapse; }
                            @media print { @page { margin: 0; } body { margin: 10px; } }
                        </style>
                    </head>
                    <body>
                        <div class="center">
                            <h3 style="margin: 0;">DULCE TENTACIÓN</h3>
                            <p style="margin: 2px 0; font-size: 11px;">Repostería Artesanal & Delivery</p>
                            <p style="margin: 6px 0;" class="bold">TICKET DE PEDIDO: ${pedido.folio}</p>
                            <p style="margin: 2px 0; font-size: 11px;">Fecha: ${fecha}</p>
                        </div>
                        <div class="divider"></div>
                        <div>
                            <p style="margin: 3px 0;"><strong>Cliente:</strong> ${pedido.cliente_nombre}</p>
                            <p style="margin: 3px 0;"><strong>Tel:</strong> ${pedido.cliente_telefono}</p>
                            <p style="margin: 3px 0;"><strong>Dir:</strong> ${pedido.direccion_entrega}</p>
                            ${notasHtml}
                            <p style="margin: 3px 0;"><strong>Pago:</strong> ${pedido.metodo_pago.toUpperCase()} (${pedido.estado_pago})</p>
                        </div>
                        <div class="divider"></div>
                        <table>
                            <thead>
                                <tr>
                                    <th style="text-align: left; border-bottom: 1px solid #000; padding-bottom: 4px;">Cant. / Producto</th>
                                    <th style="text-align: right; border-bottom: 1px solid #000; padding-bottom: 4px;">Importe</th>
                                </tr>
                            </thead>
                            <tbody>${productosHtml}</tbody>
                        </table>
                        <div class="divider"></div>
                        <table>
                            <tr><td>Subtotal:</td><td style="text-align: right;">$${parseFloat(pedido.subtotal).toFixed(2)}</td></tr>
                            ${descuentoHtml}
                            <tr><td>Envío Express:</td><td style="text-align: right;">GRATIS</td></tr>
                            <tr class="bold" style="font-size: 15px;">
                                <td style="padding-top: 6px;">TOTAL:</td>
                                <td style="text-align: right; padding-top: 6px;">$${parseFloat(pedido.total).toFixed(2)} MXN</td>
                            </tr>
                        </table>
                        <div class="divider"></div>
                        <div class="center" style="font-size: 11px; margin-top: 10px;">
                            <p style="margin: 2px 0;">¡Gracias por tu preferencia!</p>
                            <p style="margin: 2px 0;">pedidos@dulcetentacion.com</p>
                        </div>
                        <script>
                            window.onload = function() { window.print(); window.onafterprint = function() { window.close(); }; };
                        <\/script>
                    </body>
                    </html>
                `);
                ventanaTicket.document.close();
            });
        });
    </script>
@endsection