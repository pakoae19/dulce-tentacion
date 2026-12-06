@extends('layouts.app')

@section('title', 'Gestión de Usuarios - Dulce Tentación')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold font-serif mb-1">Gestión de Usuarios</h2>
            <p class="text-muted small mb-0">Administra clientes, trabajadores y administradores del sistema.</p>
        </div>
        <button class="btn btn-custom rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalCrearUsuario">
            <i class="bi bi-person-plus-fill me-1"></i> Registrar Nuevo Usuario
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-4 mb-3">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 mb-3">{{ $errors->first() }}</div>
    @endif

    <div id="alerta-usuario" class="alert rounded-4 d-none mb-3"></div>

    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <form method="GET" action="{{ route('admin.usuarios') }}" class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="input-group w-50">
                <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control rounded-start-pill" placeholder="Buscar por nombre o correo electrónico...">
                <button class="btn btn-outline-danger rounded-end-pill px-3" type="submit">Buscar</button>
            </div>
            <span class="text-muted small">Mostrando <strong>{{ $usuarios->count() }}</strong> usuarios registrados</span>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Fecha Registro</th>
                        <th>Pedidos</th>
                        <th style="width: 170px;">Rol del Sistema</th>
                        <th>Cuenta Activa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle {{ $user->role === 'admin' ? 'bg-danger' : ($user->role === 'trabajador' ? 'bg-warning text-dark' : 'bg-secondary') }} text-white d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $user->name }}</div>
                                        <small class="text-muted">{{ $user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><small>{{ $user->created_at->format('d M Y') }}</small></td>
                            <td><span class="badge bg-light text-dark border">{{ $user->pedidos_count }} pedidos</span></td>
                            <td>
                                <select class="form-select form-select-sm rounded-pill fw-semibold select-role-user" data-id="{{ $user->id }}" {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                    <option value="cliente" {{ $user->role === 'cliente' ? 'selected' : '' }}>Cliente</option>
                                    <option value="trabajador" {{ $user->role === 'trabajador' ? 'selected' : '' }}>Trabajador</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrador</option>
                                </select>
                            </td>
                            <td>
                                <div class="form-check form-switch fs-5">
                                    <input class="form-check-input switch-activo-user" type="checkbox" role="switch" data-id="{{ $user->id }}" {{ $user->activo ? 'checked' : '' }} {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal registro de usuario -->
<div class="modal fade" id="modalCrearUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg p-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Registrar Cuenta de Personal / Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.usuarios.crear') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nombre Completo *</label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="Ej. Laura Hernández" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Correo Electrónico *</label>
                        <input type="email" name="email" class="form-control rounded-3" placeholder="laura@dulcetentacion.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Contraseña (mínimo 6 caracteres) *</label>
                        <input type="password" name="password" class="form-control rounded-3" minlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Rol Asignado *</label>
                        <select name="role" class="form-select rounded-3 fw-semibold">
                            <option value="trabajador" selected>Trabajador (Cocina / Reparto)</option>
                            <option value="admin">Administrador (Acceso Total)</option>
                            <option value="cliente">Cliente</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-custom rounded-pill px-4">Crear Cuenta</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        function mostrarAlerta(msg, tipo) {
            $('#alerta-usuario').removeClass('d-none alert-success alert-danger').addClass('alert-' + tipo).text(msg);
            setTimeout(() => $('#alerta-usuario').addClass('d-none'), 3000);
        }

        $('.select-role-user').change(function() {
            let id = $(this).data('id');
            let role = $(this).val();

            $.post("/admin/usuarios/" + id + "/actualizar", {
                _token: "{{ csrf_token() }}",
                role: role
            }).done(function(res) {
                mostrarAlerta(res.message, 'success');
            }).fail(function(err) {
                mostrarAlerta(err.responseJSON.message || 'Error al actualizar.', 'danger');
            });
        });

        $('.switch-activo-user').change(function() {
            let id = $(this).data('id');
            let activo = $(this).is(':checked');

            $.post("/admin/usuarios/" + id + "/actualizar", {
                _token: "{{ csrf_token() }}",
                activo: activo
            }).done(function(res) {
                mostrarAlerta(res.message, 'success');
            }).fail(function(err) {
                mostrarAlerta(err.responseJSON.message || 'Error al actualizar.', 'danger');
            });
        });
    });
</script>
@endsection