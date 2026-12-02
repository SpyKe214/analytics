@extends('layout')

@section('content')
<div class="card" style="max-width:400px; margin:auto;">
    <h2>Crear Cuenta</h2>
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Nombre" style="width:100%" required><br>
        <input type="email" name="email" placeholder="Email" style="width:100%" required><br>
        <input type="password" name="password" placeholder="Contraseña (mín. 6 caracteres)" style="width:100%" required><br>
        <input type="password" name="password_confirmation" placeholder="Repetir contraseña" style="width:100%" required><br>
        <button type="submit" style="width:100%;">Registrarse</button>
    </form>
</div>
@endsection