@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Crear Nueva Ruta Ciclista</h5>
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

                        <form method="POST" action="{{ route('admin.routes.store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nombre de la ruta *</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Slug (URL amigable) *</label>
                                    <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" required>
                                    <small class="text-muted">Ej: ruta-pueblos-medievales</small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Distancia</label>
                                    <input type="text" name="distance" class="form-control" value="{{ old('distance') }}" placeholder="Ej: 68 km">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Desnivel</label>
                                    <input type="text" name="elevation" class="form-control" value="{{ old('elevation') }}" placeholder="Ej: +1.450 m">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Duración aproximada</label>
                                    <input type="text" name="duration" class="form-control" value="{{ old('duration') }}" placeholder="Ej: 6-8 horas">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Dificultad *</label>
                                    <select name="difficulty" class="form-select" required>
                                        <option value="Fácil" {{ old('difficulty') == 'Fácil' ? 'selected' : '' }}>Fácil</option>
                                        <option value="Media" {{ old('difficulty') == 'Media' ? 'selected' : '' }}>Media</option>
                                        <option value="Difícil" {{ old('difficulty') == 'Difícil' ? 'selected' : '' }}>Difícil</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Link Strava</label>
                                    <input type="url" name="strava_link" class="form-control" value="{{ old('strava_link') }}">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Link Wikiloc</label>
                                    <input type="url" name="wikiloc_link" class="form-control" value="{{ old('wikiloc_link') }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea name="description" class="form-control" rows="5">{{ old('description') }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Imagen principal</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    <small class="text-muted">JPG, PNG. Máx 2MB</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">PDF detallado</label>
                                    <input type="file" name="pdf" class="form-control" accept=".pdf">
                                    <small class="text-muted">Máx 10MB</small>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success">
                                    Guardar Ruta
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