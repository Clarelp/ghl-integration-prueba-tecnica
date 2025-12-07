@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">👤 Detalles del Usuario</h5>
            </div>
            
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>ID:</strong> {{ $user->id }}
                    </div>
                    <div class="col-md-6">
                        <strong>Estado GHL:</strong>
                        @if($user->ghl_contact_id)
                            <span class="badge bg-success">✅ Sincronizado</span>
                        @else
                            <span class="badge bg-warning">⚠️ No sincronizado</span>
                        @endif
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Nombre:</strong><br>
                        {{ $user->name }}
                    </div>
                    <div class="col-md-6">
                        <strong>Email:</strong><br>
                        {{ $user->email }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Teléfono:</strong><br>
                        {{ $user->phone ?? 'No especificado' }}
                    </div>
                    <div class="col-md-6">
                        <strong>GHL Contact ID:</strong><br>
                        {{ $user->ghl_contact_id ?? 'No disponible' }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Creado:</strong><br>
                        {{ $user->created_at->format('d/m/Y H:i') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Actualizado:</strong><br>
                        {{ $user->updated_at->format('d/m/Y H:i') }}
                    </div>
                </div>
                
                @if(!$user->ghl_contact_id)
                <div class="alert alert-warning mt-3">
                    <small>
                        ⚠️ Este usuario no está sincronizado con GoHighLevel.<br>
                        Posible causa: API Key inválida o error de conexión.
                    </small>
                </div>
                @endif
            </div>
            
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="/users" class="btn btn-secondary">← Volver a la lista</a>
                    <div>
                        <a href="/users/{{ $user->id }}/edit" class="btn btn-warning">Editar</a>
                        <a href="/users" class="btn btn-primary">Ver todos</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection