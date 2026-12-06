@extends('layouts.app')

@section('title', 'Dashboard y Métricas - Dulce Tentación')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold font-serif mb-1">Dashboard y Métricas de Ventas</h2>
            <p class="text-muted small mb-0">Datos reales en tiempo real de Dulce Tentación.</p>
        </div>
        <span class="badge bg-danger px-3 py-2 rounded-pill">Panel Admin</span>
    </div>

    <!-- Tarjetas de KPIs -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-danger border-4">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted fw-bold">Ingresos del Mes</small>
                    <i class="bi bi-currency-dollar text-danger fs-5"></i>
                </div>
                <h4 class="fw-bold mb-1 mt-2">${{ number_format($ingresosMes, 2) }}</h4>
                <small class="text-muted">Órdenes activas del mes</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-warning border-4">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted fw-bold">Pedidos Entregados</small>
                    <i class="bi bi-bag-check text-warning fs-5"></i>
                </div>
                <h4 class="fw-bold mb-1 mt-2">{{ $pedidosCompletados }} Órdenes</h4>
                <small class="text-success fw-semibold">Completadas con éxito</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-success border-4">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted fw-bold">Ticket Promedio</small>
                    <i class="bi bi-graph-up-arrow text-success fs-5"></i>
                </div>
                <h4 class="fw-bold mb-1 mt-2">${{ number_format($ticketPromedio, 2) }} MXN</h4>
                <small class="text-muted">Promedio por orden</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-info border-4">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted fw-bold">Clientes Activos</small>
                    <i class="bi bi-people-fill text-info fs-5"></i>
                </div>
                <h4 class="fw-bold mb-1 mt-2">{{ $clientesActivos }} Usuarios</h4>
                <small class="text-muted">Cuentas habilitadas</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Gráfica semanal de ingresos -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                <h5 class="fw-bold mb-3">Ingresos Últimos 7 Días (MXN)</h5>
                <canvas id="ventasChart" height="120"></canvas>
            </div>
        </div>

        <!-- Top postres más vendidos -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                <h5 class="fw-bold mb-3">Top Postres Más Vendidos</h5>
                
                @forelse($topProductos as $index => $top)
                    <div class="d-flex align-items-center gap-3 {{ !$loop->last ? 'mb-3 pb-2 border-bottom' : '' }}">
                        <img src="{{ asset($top->imagen) }}" class="rounded-3" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.onerror=null;this.src='{{ asset('assets/recetas/receta1.jpg') }}';">
                        <div class="flex-grow-1">
                            <h6 class="mb-0 small fw-bold">{{ $top->producto_nombre }}</h6>
                            <small class="text-muted">{{ $top->total_vendidos }} unidades vendidas</small>
                        </div>
                        <span class="badge {{ $index === 0 ? 'bg-danger' : 'bg-secondary' }} rounded-pill">#{{ $index + 1 }}</span>
                    </div>
                @empty
                    <p class="text-muted small text-center my-4">Aún no hay ventas registradas para calcular el ranking.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('ventasChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($fechas),
            datasets: [{
                label: 'Ventas ($ MXN)',
                data: @json($totalesPorDia),
                borderColor: '#b3002d',
                backgroundColor: 'rgba(179, 0, 45, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#b3002d'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endsection