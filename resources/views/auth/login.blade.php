@extends('layout')

@section('content')
<div class="card" style="max-width:400px; margin:auto;">
    <h2>Iniciar Sesión</h2>
    <p><small>Admin: admin@tienda.com / Cliente: cliente@tienda.com (Pass: 123456)</small></p>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <input type="email" name="email" placeholder="Email" style="width:100%" required><br>
        <input type="password" name="password" placeholder="Contraseña" style="width:100%" required><br>
        <button type="submit" style="width:100%;">Entrar</button>
    </form>
</div>
@endsection