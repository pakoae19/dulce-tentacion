@extends('layouts.app')

@section('title', 'Control de Stock - Dulce Tentación')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold font-serif mb-1">Control de Inventario & Stock</h2>
            <p class="text-muted small mb-0">Gestiona las unidades disponibles horneadas y pausa productos agotados.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.stock.pdf') }}" class="btn btn-outline-danger rounded-pill px-3">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Descargar PDF
            </a>
            <span class="badge bg-danger px-3 py-2 rounded-pill">Panel de Control</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-4 mb-4">{{ session('success') }}</div>
    @endif

    <!-- Resumen de inventario -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-danger border-4">
                <small class="text-muted fw-bold">Total de Productos</small>
                <h4 class="fw-bold mb-0 mt-1">{{ $totalProductos }} Postres</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-warning border-4">
                <small class="text-muted fw-bold">Bajo Stock (&lt; 5 unidades)</small>
                <h4 class="fw-bold text-warning mb-0 mt-1">{{ $bajoStock }} Postres</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-secondary border-4">
                <small class="text-muted fw-bold">Agotados / Pausados</small>
                <h4 class="fw-bold text-muted mb-0 mt-1">{{ $agotados }} Postres</h4>
            </div>
        </div>
    </div>

    <!-- Tabla de inventario -->
    <form action="{{ route('admin.stock.guardar') }}" method="POST" class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        @csrf
        <div class="row g-2 align-items-center mb-3">
            <div class="col-md-5">
                <input type="text" id="buscador-stock" class="form-control rounded-pill" placeholder="Filtrar postre por nombre...">
            </div>
            <div class="col-md-4">
                <select id="filtro-estado-stock" class="form-select rounded-pill">
                    <option value="todos">Todos los estados</option>
                    <option value="en_stock">En Stock (5 o más)</option>
                    <option value="bajo_stock">Bajo Stock (1 a 4)</option>
                    <option value="agotado">Agotado (0 unidades)</option>
                    <option value="oculto">Pausados / Ocultos en Web</option>
                </select>
            </div>
            <div class="col-md-3 text-md-end">
                <button type="submit" class="btn btn-custom rounded-pill btn-sm px-4 w-100 w-md-auto">
                    <i class="bi bi-check2-circle me-1"></i> Guardar Cambios
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle" id="tabla-stock">
                <thead>
                    <tr>
                        <th>Postre</th>
                        <th>Precio</th>
                        <th style="width: 140px;">Stock Actual</th>
                        <th>Estado</th>
                        <th>Disponible en Web</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productos as $prod)
                        @php
                            $estadoFiltro = $prod->stock === 0 ? 'agotado' : ($prod->stock < 5 ? 'bajo_stock' : 'en_stock');
                        @endphp
                        <tr class="fila-stock" data-estado="{{ $estadoFiltro }}" data-activo="{{ $prod->activo ? '1' : '0' }}">
                            <td class="d-flex align-items-center gap-3">
                                <img src="{{ asset($prod->imagen) }}" class="rounded-3" style="width: 45px; height: 45px; object-fit: cover;">
                                <span class="fw-bold nombre-prod">{{ $prod->nombre }}</span>
                            </td>
                            <td>${{ number_format($prod->precio, 2) }}</td>
                            <td>
                                <input type="number" name="stock[{{ $prod->id }}]" class="form-control form-control-sm text-center rounded-pill fw-bold" value="{{ $prod->stock }}" min="0">
                            </td>
                            <td>
                                @if($prod->stock === 0)
                                    <span class="badge bg-secondary-subtle text-secondary border rounded-pill">Agotado</span>
                                @elseif($prod->stock < 5)
                                    <span class="badge bg-warning-subtle text-warning border rounded-pill">Bajo Stock</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border rounded-pill">En Stock</span>
                                @endif
                            </td>
                            <td>
                                <div class="form-check form-switch fs-5">
                                    <input class="form-check-input" type="checkbox" name="activo[{{ $prod->id }}]" value="1" {{ $prod->activo ? 'checked' : '' }} role="switch">
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <tr id="sin-resultados-stock" class="d-none">
                        <td colspan="5" class="text-center text-muted py-4">
                            No se encontraron productos que coincidan con el filtro aplicado.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function filtrarTablaStock() {
        let texto = $('#buscador-stock').val().toLowerCase();
        let estadoSeleccionado = $('#filtro-estado-stock').val();
        let visibles = 0;

        $('.fila-stock').each(function() {
            let nombre = $(this).find('.nombre-prod').text().toLowerCase();
            let estadoFila = $(this).data('estado');
            let activoFila = String($(this).data('activo'));

            let coincideTexto = nombre.indexOf(texto) > -1;
            let coincideEstado = true;

            if (estadoSeleccionado === 'oculto') {
                coincideEstado = (activoFila === '0');
            } else if (estadoSeleccionado !== 'todos') {
                coincideEstado = (estadoFila === estadoSeleccionado);
            }

            if (coincideTexto && coincideEstado) {
                $(this).show();
                visibles++;
            } else {
                $(this).hide();
            }
        });

        $('#sin-resultados-stock').toggleClass('d-none', visibles > 0);
    }

    $('#buscador-stock').on('keyup', filtrarTablaStock);
    $('#filtro-estado-stock').on('change', filtrarTablaStock);
</script>
@endsection