@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Reservas Recibidas ({{ $reservations->count() }})</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Personas</th>
                                    <th>Paquete</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reservations as $res)
                                    <tr>
                                        <td>{{ $res->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $res->name }}</td>
                                        <td>{{ $res->email }}</td>
                                        <td>{{ $res->people }}</td>
                                        <td>{{ $res->package ?: 'Personalizado' }}</td>
                                        <td>
                                            <form action="{{ route('admin.reservations.updateStatus', $res->id) }}" method="POST">
                                                @csrf
                                                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                                                    <option value="pendiente" {{ $res->status == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                                    <option value="confirmada" {{ $res->status == 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                                                    <option value="cancelada" {{ $res->status == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.reservations.show', $res->id) }}" class="btn btn-sm btn-info">Ver</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No hay reservas aún</td>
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