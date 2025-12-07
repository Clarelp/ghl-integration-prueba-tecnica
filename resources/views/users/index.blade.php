@extends('layouts.app')

@section('content')
<div class="container">
    <h1>📋 Usuarios</h1>
    
    <!-- Botón crear (ruta correcta) -->
    <a href="/users/create" class="btn btn-primary mb-3">➕ Crear Usuario</a>
    
    @if($users->isEmpty())
        <p class="alert alert-info">No hay usuarios</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <!-- BOTÓN VER: /users/{id} -->
                        <a href="/users/{{ $user->id }}" class="btn btn-sm btn-info">
                            👁️ Ver
                        </a>
                        
                        <!-- BOTÓN EDITAR: /users/{id}/edit -->
                        <a href="/users/{{ $user->id }}/edit" class="btn btn-sm btn-warning">
                            ✏️ Editar
                        </a>
                        
                        <!-- BOTÓN ELIMINAR: /users/{id} (con método DELETE) -->
                        <form action="/users/{{ $user->id }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('¿Eliminar?')">
                                🗑️ Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection