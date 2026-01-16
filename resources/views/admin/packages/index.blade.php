@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Gestión de Paquetes</h5>
                        <a href="{{ route('admin.packages.create') }}" class="btn btn-success btn-sm">
                            + Nuevo Paquete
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
                                        <th>Días/Noches</th>
                                        <th>Precio</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($packages as $package)
                                        <tr>
                                            <td>
                                                @if($package->image)
                                                    <img src="{{ asset('storage/' . $package->image) }}" width="100" class="rounded">
                                                @else
                                                    <span class="text-muted">Sin imagen</span>
                                                @endif
                                            </td>
                                            <td>{{ $package->name }}</td>
                                            <td>{{ $package->days }} días / {{ $package->nights }} noches</td>
                                            <td>{{ $package->price }}</td>
                                            <td>
                                                <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-sm btn-primary">Editar</a>
                                                <form action="{{ route('admin.packages.destroy', $package->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este paquete?')">Eliminar</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No hay paquetes creados aún.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection