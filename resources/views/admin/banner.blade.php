@extends('layouts.app')

@section('title', 'Banner y Anuncios - Dulce Tentación')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white">
                <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                    <div>
                        <h2 class="fw-bold font-serif mb-1">Configuración de Anuncios y Banner</h2>
                        <p class="text-muted small mb-0">Personaliza los avisos globales visibles en la tienda.</p>
                    </div>
                    <span class="badge bg-danger px-3 py-2 rounded-pill">Panel Admin</span>
                </div>

                @if(session('success'))
                    <div class="alert alert-success rounded-4 mb-4">{{ session('success') }}</div>
                @endif

                <form action="{{ route('admin.banner.guardar') }}" method="POST">
                    @csrf
                    <!-- Estado de Recepción de Pedidos -->
                    <div class="mb-4 p-3 bg-light rounded-3 border">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-1">Recepción de Pedidos Online</h6>
                                <small class="text-muted">Si desactivas esta opción, la tienda bloqueará nuevos pagos temporalmente.</small>
                            </div>
                            <div class="form-check form-switch fs-4">
                                <input class="form-check-input" type="checkbox" name="tienda_abierta" value="1" {{ $config->tienda_abierta ? 'checked' : '' }} role="switch">
                            </div>
                        </div>
                    </div>

                    <!-- Barra de Anuncio Superior -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Mensaje de Barra Superior Promocional</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text bg-white"><i class="bi bi-megaphone-fill text-danger"></i></span>
                            <input type="text" name="mensaje_barra" class="form-control rounded-end-3" value="{{ $config->mensaje_barra }}" required>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="mostrar_barra" value="1" {{ $config->mostrar_barra ? 'checked' : '' }} id="checkBanner">
                            <label class="form-check-label small text-muted" for="checkBanner">Mostrar esta barra en la cima del sitio</label>
                        </div>
                    </div>

                    <!-- Textos Principales del Inicio (Hero) -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3 border-bottom pb-2">Textos del Encabezado Principal (Hero)</h6>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Título Principal</label>
                            <input type="text" name="hero_titulo" class="form-control rounded-3" value="{{ $config->hero_titulo }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Subtítulo / Mensaje de Bienvenida</label>
                            <textarea name="hero_subtitulo" class="form-control rounded-3" rows="3" required>{{ $config->hero_subtitulo }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                        <a href="{{ route('home') }}" class="btn btn-light rounded-pill px-4">Cancelar</a>
                        <button type="submit" class="btn btn-custom rounded-pill px-4">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection