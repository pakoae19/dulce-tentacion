@extends('layouts.app')

@section('title', 'Cupones y Promociones - Dulce Tentación')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold font-serif mb-1">Cupones y Promociones</h2>
            <p class="text-muted small mb-0">Crea y gestiona códigos promocionales de descuento reales para el carrito.</p>
        </div>
        <button class="btn btn-custom rounded-pill" data-bs-toggle="modal" data-bs-target="#modalCrearCupon">
            <i class="bi bi-plus-lg me-1"></i> Crear Nuevo Cupón
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-4 mb-4">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 mb-4">{{ $errors->first() }}</div>
    @endif

    <div class="row g-4 mb-4">
        @forelse($cupones as $cupon)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 {{ !$cupon->activo ? 'opacity-75 bg-light' : 'bg-white' }}">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-danger bg-opacity-10 text-danger fw-bold px-3 py-2 rounded-pill fs-6">
                            {{ $cupon->codigo }}
                        </span>
                        <span class="badge {{ $cupon->activo ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                            {{ $cupon->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                    <h5 class="fw-bold mb-1">
                        {{ $cupon->tipo === 'porcentaje' ? intval($cupon->valor) . '% de Descuento' : '$' . number_format($cupon->valor, 2) . ' MXN de Regalo' }}
                    </h5>
                    <p class="text-muted small mb-3">
                        Compra mínima: ${{ number_format($cupon->minimo_compra, 2) }} MXN.
                    </p>
                    
                    <div class="border-top pt-3 d-flex justify-content-between align-items-center text-muted small">
                        <span>Usos: <strong>{{ $cupon->usos_actuales }} / {{ $cupon->limite_usos ?? '∞' }}</strong></span>
                        <div class="d-flex gap-1">
                            <form action="{{ route('admin.promociones.toggle', $cupon->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Activar/Pausar">
                                    {{ $cupon->activo ? 'Pausar' : 'Activar' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.promociones.destroy', $cupon->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este cupón?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">
                No hay cupones registrados aún. Crea el primero usando el botón superior.
            </div>
        @endforelse
    </div>
</div>

<!-- Modal para Crear Nuevo Cupón -->
<div class="modal fade" id="modalCrearCupon" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg p-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Crear Código de Descuento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.promociones.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Código del Cupón *</label>
                        <input type="text" name="codigo" class="form-control rounded-3 text-uppercase" placeholder="DULCE10" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Tipo Descuento *</label>
                            <select name="tipo" class="form-select rounded-3">
                                <option value="porcentaje">Porcentaje (%)</option>
                                <option value="fijo">Monto Fijo ($ MXN)</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Valor *</label>
                            <input type="number" step="0.01" name="valor" class="form-control rounded-3" placeholder="10" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Compra Mínima ($)</label>
                            <input type="number" step="0.01" name="minimo_compra" class="form-control rounded-3" value="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Límite de Usos (Opcional)</label>
                            <input type="number" name="limite_usos" class="form-control rounded-3" placeholder="Ilimitado">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-custom rounded-pill px-4">Guardar Cupón</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection