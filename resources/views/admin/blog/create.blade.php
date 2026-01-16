@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Nueva Entrada de Blog</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Título *</label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Slug *</label>
                                    <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" required>
                                    <small class="text-muted">Ej: nueva-ruta-viñedos</small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Extracto (para tarjeta) *</label>
                                <textarea name="excerpt" class="form-control" rows="3" required>{{ old('excerpt') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contenido completo *</label>
                                <textarea name="content" class="form-control" rows="10" required>{{ old('content') }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Fecha de publicación *</label>
                                    <input type="date" name="date" class="form-control" value="{{ old('date', now()->format('Y-m-d')) }}" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Categoría *</label>
                                    <select name="category" class="form-select" required>
                                        <option value="Experiencias" {{ old('category') == 'Experiencias' ? 'selected' : '' }}>Experiencias</option>
                                        <option value="Gastronomía" {{ old('category') == 'Gastronomía' ? 'selected' : '' }}>Gastronomía</option>
                                        <option value="Consejos" {{ old('category') == 'Consejos' ? 'selected' : '' }}>Consejos</option>
                                        <option value="Novedades" {{ old('category') == 'Novedades' ? 'selected' : '' }}>Novedades</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Imagen destacada</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success">Publicar Entrada</button>
                                <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection