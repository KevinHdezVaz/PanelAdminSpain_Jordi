@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Gestión de Rutas Ciclistas</h5>
                        <a href="{{ route('admin.routes.create') }}" class="btn btn-success btn-sm">
                            + Nueva Ruta
                        </a>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Imagen</th>
                                        <th>Nombre</th>
                                        <th>Distancia</th>
                                        <th>Desnivel</th>
                                        <th>Dificultad</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($routes as $route)
                                        <tr>
                                            <td>
                                                @if($route->image)
                                                    <img src="{{ asset('storage/' . $route->image) }}" width="80" class="rounded">
                                                @else
                                                    <span class="text-muted">Sin imagen</span>
                                                @endif
                                            </td>
                                            <td>{{ $route->name }}</td>
                                            <td>{{ $route->distance }}</td>
                                            <td>{{ $route->elevation }}</td>
                                            <td>
                                                <span class="badge bg-{{ $route->difficulty == 'Fácil' ? 'success' : ($route->difficulty == 'Media' ? 'warning' : 'danger') }}">
                                                    {{ $route->difficulty }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.routes.edit', $route->id) }}" class="btn btn-sm btn-primary">Editar</a>
                                                <form action="{{ route('admin.routes.destroy', $route->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta ruta?')">Eliminar</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No hay rutas creadas aún.</td>
                                        </tr>
                                    @endforelse
                                </table>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection