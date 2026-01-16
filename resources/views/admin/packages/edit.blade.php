@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Editar Paquete: {{ $package->name }}</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.packages.update', $package->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- El mismo formulario que create, pero con valores del paquete -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nombre *</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $package->name) }}" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Días *</label>
                                    <input type="number" name="days" class="form-control" value="{{ old('days', $package->days) }}" required min="1">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Noches *</label>
                                    <input type="number" name="nights" class="form-control" value="{{ old('nights', $package->nights) }}" required min="1">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Precio desde *</label>
                                <input type="text" name="price" class="form-control" value="{{ old('price', $package->price) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea name="description" class="form-control" rows="4">{{ old('description', $package->description) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Lo que incluye (uno por línea) *</label>
                                <textarea name="highlights[]" class="form-control" rows="6" required>{{ old('highlights') ? implode("\n", old('highlights')) : implode("\n", $package->highlights) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Imagen actual</label>
                                    @if($package->image)
                                        <img src="{{ asset('storage/' . $package->image) }}" class="img-fluid rounded mb-2" style="max-height: 200px;">
                                    @else
                                        <p class="text-muted">Sin imagen</p>
                                    @endif
                                    <label class="form-label">Cambiar imagen</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">PDF actual</label>
                                    @if($package->pdf)
                                        <a href="{{ asset('storage/' . $package->pdf) }}" target="_blank" class="btn btn-sm btn-info">Ver PDF</a>
                                    @else
                                        <p class="text-muted">Sin PDF</p>
                                    @endif
                                    <label class="form-label">Cambiar PDF</label>
                                    <input type="file" name="pdf" class="form-control" accept=".pdf">
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success">Actualizar Paquete</button>
                                <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection