@extends('layout')

@section('content')
<div class="card" style="max-width:500px; margin:auto;">
    <h2>Actualizar Datos</h2>
    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nombre:</label><br>
        <input type="text" name="name" value="{{ $user->name }}" style="width:100%" required><br>
        <label>Email:</label><br>
        <input type="email" name="email" value="{{ $user->email }}" style="width:100%" required><br>
        <label>Nueva contraseña (opcional):</label><br>
        <input type="password" name="password" style="width:100%"><br>
        <input type="password" name="password_confirmation" placeholder="Confirmar nueva contraseña" style="width:100%"><br>
        <button type="submit">Guardar cambios</button>
    </form>

    <hr style="margin:25px 0;">
    <h3>Zona de Peligro</h3>
    <form action="{{ route('profile.delete') }}" method="POST" onsubmit="return confirm('¿Seguro que quieres borrar tu cuenta?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">Eliminar mi cuenta</button>
    </form>
</div>
@endsection