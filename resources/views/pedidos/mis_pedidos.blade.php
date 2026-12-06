@extends('layouts.app')

@section('title', 'Mis Pedidos - Dulce Tentación')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold font-serif mb-1">Mis Pedidos</h2>
            <p class="text-muted small mb-0">Consulta el estado en tiempo real y el historial de tus compras.</p>
        </div>
        <a href="{{ route('home') }}#catalogo" class="btn btn-custom rounded-pill px-4">
            <i class="bi bi-plus-circle me-1"></i> Nuevo Pedido
        </a>
    </div>

    @forelse($pedidos as $pedido)
        @php
            $paso = match($pedido->estado_pedido) {
                'Pendiente' => 1,
                'En Preparación' => 2,
                'En Camino' => 3,
                'Entregado' => 4,
                default => 0, // Cancelado
            };

            $badgeColor = match($pedido->estado_pedido) {
                'Pendiente' => 'bg-warning text-dark',
                'En Preparación' => 'bg-primary text-white',
                'En Camino' => 'bg-info text-dark',
                'Entregado' => 'bg-success text-white',
                'Cancelado' => 'bg-danger text-white',
                default => 'bg-secondary text-white',
            };
        @endphp

        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <!-- Encabezado de la orden -->
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 border-bottom pb-3 mb-3">
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold fs-5 text-danger">{{ $pedido->folio }}</span>
                        <span class="badge {{ $badgeColor }} rounded-pill px-3 py-1">
                            {{ $pedido->estado_pedido }}
                        </span>
                    </div>
                    <small class="text-muted">
                        Realizado el {{ $pedido->created_at->format('d/m/Y') }} a las {{ $pedido->created_at->format('H:i') }} hrs
                    </small>
                </div>
                <div class="text-md-end">
                    <span class="fw-bold fs-5 d-block">${{ number_format($pedido->total, 2) }} MXN</span>
                    <small class="text-muted">{{ ucfirst($pedido->metodo_pago) }} • {{ $pedido->estado_pago }}</small>
                </div>
            </div>

            <!-- Barra de progreso -->
            @if($pedido->estado_pedido !== 'Cancelado')
                <div class="mb-4 px-2">
                    <div class="progress rounded-pill mb-2" style="height: 8px;">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $paso * 25 }}%;"></div>
                    </div>
                    <div class="d-flex justify-content-between small text-muted fw-semibold">
                        <span class="{{ $paso >= 1 ? 'text-danger' : '' }}">Recibido</span>
                        <span class="{{ $paso >= 2 ? 'text-danger' : '' }}">En Preparación</span>
                        <span class="{{ $paso >= 3 ? 'text-danger' : '' }}">En Camino</span>
                        <span class="{{ $paso >= 4 ? 'text-success' : '' }}">Entregado</span>
                    </div>
                </div>
            @else
                <div class="alert alert-danger bg-opacity-10 border-0 rounded-3 small py-2 mb-3">
                    <i class="bi bi-x-circle-fill me-1"></i> Este pedido fue cancelado. Si tienes dudas contáctanos a pedidos@dulcetentacion.com.
                </div>
            @endif

            <!-- Resumen de productos -->
            <div class="row g-3 align-items-center">
                <div class="col-md-7">
                    <small class="text-muted fw-bold text-uppercase d-block mb-1">Postres en esta orden:</small>
                    <ul class="list-unstyled mb-0 small">
                        @foreach($pedido->detalles as $det)
                            <li class="mb-1">
                                <span class="badge bg-light text-dark border me-1">{{ $det->cantidad }}x</span>
                                {{ $det->producto_nombre }}
                                <span class="text-muted">(${{ number_format($det->subtotal, 2) }})</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-md-5 text-md-end">
                    <small class="text-muted d-block mb-2">
                        <i class="bi bi-geo-alt-fill text-danger"></i> {{ Str::limit($pedido->direccion_entrega, 45) }}
                    </small>
                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalMiPedido{{ $pedido->id }}">
                        <i class="bi bi-receipt me-1"></i> Ver Comprobante
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal comprobante -->
        <div class="modal fade" id="modalMiPedido{{ $pedido->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow-lg p-3">
                    <div class="modal-header border-0 pb-1">
                        <h5 class="modal-title fw-bold">Comprobante <span class="text-danger">{{ $pedido->folio }}</span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="bg-light p-3 rounded-3 mb-3 small">
                            <div><strong>Estado actual:</strong> {{ $pedido->estado_pedido }}</div>
                            <div><strong>Recibe:</strong> {{ $pedido->cliente_nombre }} ({{ $pedido->cliente_telefono }})</div>
                            <div><strong>Dirección:</strong> {{ $pedido->direccion_entrega }}</div>
                            @if($pedido->notas)
                                <div><strong>Notas:</strong> {{ $pedido->notas }}</div>
                            @endif
                            <div><strong>Pago:</strong> {{ ucfirst($pedido->metodo_pago) }} — {{ $pedido->estado_pago }}</div>
                        </div>

                        <h6 class="fw-bold small text-muted mb-2">Detalle de Productos</h6>
                        <ul class="list-group list-group-flush small mb-3">
                            @foreach($pedido->detalles as $det)
                                <li class="list-group-item d-flex justify-content-between px-0">
                                    <span>{{ $det->cantidad }}x {{ $det->producto_nombre }}</span>
                                    <span class="fw-bold">${{ number_format($det->subtotal, 2) }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="d-flex justify-content-between small mb-1">
                            <span>Subtotal:</span>
                            <span>${{ number_format($pedido->subtotal, 2) }}</span>
                        </div>
                        @if($pedido->descuento > 0)
                            <div class="d-flex justify-content-between small text-success mb-1">
                                <span>Descuento aplicado:</span>
                                <span>-${{ number_format($pedido->descuento, 2) }}</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between small text-success mb-2">
                            <span>Envío Express:</span>
                            <span>GRATIS</span>
                        </div>

                        <div class="d-flex justify-content-between fw-bold fs-6 border-top pt-2">
                            <span>Total:</span>
                            <span class="text-danger">${{ number_format($pedido->total, 2) }} MXN</span>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-custom btn-sm rounded-pill px-4" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <i class="bi bi-receipt-cutoff display-1 text-muted"></i>
            <h4 class="mt-3 fw-bold">Aún no has realizado pedidos</h4>
            <p class="text-muted">Explora nuestro catálogo artesanal y haz tu primera orden en minutos.</p>
            <div>
                <a href="{{ route('home') }}#catalogo" class="btn btn-custom rounded-pill px-4 mt-2">Explorar Catálogo</a>
            </div>
        </div>
    @endforelse
</div>
@endsection