<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jugadores Post-Apocalípticos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table th, .table td {
            vertical-align: middle;
        }
        .badge-faccion {
            font-size: 0.8em;
            padding: 4px 8px;
        }
        .progress {
            min-width: 80px;
        }
        .card-header {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4 text-center">🏜️ Sistema de Gestión Post-Apocalíptico</h1>
                <p class="text-center text-muted mb-4">Base de datos: videojuego_postapocaliptico</p>
            </div>
        </div>
        
        <!-- Filtro por facción -->
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">🔍 Filtrar por Facción</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('jugadores.index') }}" class="row g-3">
                    <div class="col-md-8">
                        <select name="faccion" class="form-select">
                            <option value="">🌍 Todas las facciones</option>
                            @foreach($facciones as $faccion)
                                <option value="{{ $faccion }}" {{ $filtro == $faccion ? 'selected' : '' }}>
                        {{ $faccion }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-funnel"></i> Filtrar
                        </button>
                        @if($filtro)
                            <a href="{{ route('jugadores.index') }}" class="btn btn-secondary w-100 mt-2">
                                <i class="bi bi-x-circle"></i> Limpiar filtro
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Tabla de jugadores -->
        <div class="card">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">👥 Lista de Jugadores ({{ $jugadores->count() }})</h5>
                <span class="badge bg-light text-dark">
                    BD: videojuego_postapocaliptico
                </span>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        ✅ {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                

                @if($jugadores->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Nivel</th>
                                    <th>Facción</th>
                                    <th>Vida</th>
                                    <th>Radiación</th>
                                    <th>Fecha Nac.</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jugadores as $jugador)
                                    <tr>
                                        <td><code>{{ $jugador->id }}</code></td>
                                        <td>
                                            <strong>{{ $jugador->nombre }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary rounded-pill px-3 py-2">
                                                {{ $jugador->nivel }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary badge-faccion">
                                                {{ $jugador->atributos['faccion'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1" style="height: 20px;">
                                                    <div class="progress-bar bg-success" 
                                                        role="progressbar" 
                                                        style="width: {{ ($jugador->atributos['vida']) }}%"
                                                        aria-valuenow="{{ $jugador->atributos['vida'] ?? 0 }}" 
                                                        aria-valuemin="0" 
                                                        aria-valuemax="100">
                                                        {{ $jugador->atributos['vida'] ?? 0 }}
                                                    </div>
                                                </div>
                                                <span class="ms-2">{{ $jugador->atributos['vida'] ?? 0 }}%</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1" style="height: 20px;">
                                                    <div class="progress-bar bg-warning" 
                                                        role="progressbar" 
                                                        style="width: {{ $jugador->atributos['radiacion'] ?? 0 }}%;"
                                                        aria-valuenow="{{ $jugador->atributos['radiacion'] ?? 0 }}" 
                                                        aria-valuemin="0" 
                                                        aria-valuemax="100">
                                                        {{ $jugador->atributos['radiacion'] ?? 0 }}
                                                    </div>
                                                </div>
                                                <span class="ms-2">{{ $jugador->atributos['radiacion'] ?? 0 }}%</span>
                                            </div>
                                        </td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($jugador->fecha_nacimiento)->format('d/m/Y') }}
                                            <br>
                                            <small class="text-muted">
                                                ({{ \Carbon\Carbon::parse($jugador->fecha_nacimiento)->age }} años)
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group" aria-label="Acciones de nivel">
                                                <form action="{{ route('jugadores.aumentar', $jugador->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" title="Aumentar nivel">
                                                        ↑ Aumentar
                                                    </button>
                                                </form>
                                                <form action="{{ route('jugadores.reducir', $jugador->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-warning" title="Reducir nivel"
                                                            {{ ($jugador->nivel ?? 0) <= 1 ? 'disabled' : '' }}>
                                                        ↓ Reducir
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-warning text-center">
                        ⚠️ No se encontraron jugadores con el filtro aplicado.
                    </div>
                @endif
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">
                            Total registros: {{ $jugadores->count() }} jugadores
                        </small>
                    </div>
                    <div class="col-md-6 text-end">
                        <small class="text-muted">
                            Última actualización: {{ now()->format('d/m/Y H:i:s') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Información de la BD -->
        <div class="mt-4">
            <div class="alert alert-info">
                <h6>📊 Información de la Base de Datos:</h6>
                <ul class="mb-0">
                    <li>Nombre BD: <strong>videojuego_postapocaliptico</strong></li>
                    <li>Conexión: MongoDB ({{ env('DB_HOST') }}:{{ env('DB_PORT') }})</li>
                    <li>Colección: <code>jugadores</code></li>
                    <li>Driver Laravel: <code>jenssegers/laravel-mongodb</code></li>
                </ul>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Confirmación para reducir nivel
        document.querySelectorAll('form[action*="reducir"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                if (this.querySelector('button:not([disabled])')) {
                    if (!confirm('¿Estás seguro de reducir el nivel de este jugador?')) {
                        e.preventDefault();
                    }
                }
            });
        });
        
        // Auto-ocultar alertas después de 5 segundos
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>