@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Editar Entrada: {{ $post->title }}</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.blog.update', $post->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Mismo formulario que create, pero con valores del post -->
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Título *</label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Slug *</label>
                                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $post->slug) }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Extracto *</label>
                                <textarea name="excerpt" class="form-control" rows="3" required>{{ old('excerpt', $post->excerpt) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contenido completo *</label>
                                <textarea name="content" class="form-control" rows="10" required>{{ old('content', $post->content) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Fecha *</label>
                                    <input type="date" name="date" class="form-control" value="{{ old('date', $post->date->format('Y-m-d')) }}" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Categoría *</label>
                                    <select name="category" class="form-select" required>
                                        <option value="Experiencias" {{ old('category', $post->category) == 'Experiencias' ? 'selected' : '' }}>Experiencias</option>
                                        <option value="Gastronomía" {{ old('category', $post->category) == 'Gastronomía' ? 'selected' : '' }}>Gastronomía</option>
                                        <option value="Consejos" {{ old('category', $post->category) == 'Consejos' ? 'selected' : '' }}>Consejos</option>
                                        <option value="Novedades" {{ old('category', $post->category) == 'Novedades' ? 'selected' : '' }}>Novedades</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Imagen actual</label>
                                    @if($post->image)
                                        <img src="{{ asset('storage/' . $post->image) }}" class="img-fluid rounded mb-2" style="max-height: 200px;">
                                    @else
                                        <p class="text-muted">Sin imagen</p>
                                    @endif
                                    <label class="form-label">Cambiar imagen</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success">Actualizar Entrada</button>
                                <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection