@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Editar Ruta: {{ $route->name }}</h5>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.routes.update', $route->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nombre de la ruta *</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $route->name) }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Slug (URL amigable) *</label>
                                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $route->slug) }}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Distancia</label>
                                    <input type="text" name="distance" class="form-control" value="{{ old('distance', $route->distance) }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Desnivel</label>
                                    <input type="text" name="elevation" class="form-control" value="{{ old('elevation', $route->elevation) }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Duración aproximada</label>
                                    <input type="text" name="duration" class="form-control" value="{{ old('duration', $route->duration) }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Dificultad *</label>
                                    <select name="difficulty" class="form-select" required>
                                        <option value="Fácil" {{ old('difficulty', $route->difficulty) == 'Fácil' ? 'selected' : '' }}>Fácil</option>
                                        <option value="Media" {{ old('difficulty', $route->difficulty) == 'Media' ? 'selected' : '' }}>Media</option>
                                        <option value="Difícil" {{ old('difficulty', $route->difficulty) == 'Difícil' ? 'selected' : '' }}>Difícil</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea name="description" class="form-control" rows="5">{{ old('description', $route->description) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Imagen actual</label>
                                    @if($route->image)
                                        <img src="{{ asset('storage/' . $route->image) }}" class="img-fluid rounded mb-2" style="max-height: 200px;">
                                        <p><small><a href="{{ route('admin.routes.destroyImage', $route->id) }}" class="text-danger">Eliminar imagen</a></small></p>
                                    @else
                                        <p class="text-muted">No hay imagen</p>
                                    @endif
                                    <label class="form-label">Cambiar imagen</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">PDF actual</label>
                                    @if($route->pdf)
                                        <a href="{{ asset('storage/' . $route->pdf) }}" target="_blank" class="btn btn-sm btn-info">Ver PDF actual</a>
                                    @else
                                        <p class="text-muted">No hay PDF</p>
                                    @endif
                                    <label class="form-label">Cambiar PDF</label>
                                    <input type="file" name="pdf" class="form-control" accept=".pdf">
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success">
                                    Actualizar Ruta
                                </button>
                                <a href="{{ route('admin.routes.index') }}" class="btn btn-secondary ms-2">
                                    Cancelar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection