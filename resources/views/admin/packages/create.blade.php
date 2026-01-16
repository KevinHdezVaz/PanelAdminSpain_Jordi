@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Crear Nuevo Paquete</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.packages.store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nombre *</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Días *</label>
                                    <input type="number" name="days" class="form-control" value="{{ old('days') }}" required min="1">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Noches *</label>
                                    <input type="number" name="nights" class="form-control" value="{{ old('nights') }}" required min="1">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Precio desde *</label>
                                <input type="text" name="price" class="form-control" value="{{ old('price') }}" required placeholder="Ej: Desde 750€">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Lo que incluye (uno por línea) *</label>
                                <textarea name="highlights[]" class="form-control" rows="6" required>{{ old('highlights') ? implode("\n", old('highlights')) : '' }}</textarea>
                                <small class="text-muted">Escribe cada punto en una línea nueva</small>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Imagen principal</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">PDF del paquete</label>
                                    <input type="file" name="pdf" class="form-control" accept=".pdf">
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success">Guardar Paquete</button>
                                <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection