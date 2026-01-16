@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Gestión del Blog</h5>
                        <a href="{{ route('admin.blog.create') }}" class="btn btn-success btn-sm">
                            + Nueva Entrada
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
                                        <th>Título</th>
                                        <th>Fecha</th>
                                        <th>Categoría</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($posts as $post)
                                        <tr>
                                            <td>
                                                @if($post->image)
                                                    <img src="{{ asset('storage/' . $post->image) }}" width="100" class="rounded">
                                                @else
                                                    <span class="text-muted">Sin imagen</span>
                                                @endif
                                            </td>
                                            <td>{{ Str::limit($post->title, 50) }}</td>
                                            <td>{{ $post->date->format('d/m/Y') }}</td>
                                            <td>{{ $post->category }}</td>
                                            <td>
                                                <a href="{{ route('admin.blog.edit', $post->id) }}" class="btn btn-sm btn-primary">Editar</a>
                                                <form action="{{ route('admin.blog.destroy', $post->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta entrada?')">Eliminar</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No hay entradas de blog aún.</td>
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