<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Online + Analytics</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 1000px; margin: 20px auto; padding: 0 20px; background: #f8fafc; color: #1e293b; }
        nav { display: flex; justify-content: space-between; align-items: center; background: #1e293b; color: white; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; }
        nav a { color: white; text-decoration: none; margin-right: 15px; font-weight: 500; }
        nav a:hover { text-decoration: underline; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 15px; }
        .success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 15px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 15px; }
        button, .btn { padding: 8px 14px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn-danger { background: #dc2626; }
        input, select { padding: 8px; border: 1px solid #cbd5e1; border-radius: 5px; margin-bottom: 10px; box-sizing: border-box; }
    </style>
</head>
<body>
    <nav>
        <div>
            <a href="{{ route('products.index') }}">🛍️ Tienda</a>
            @auth
                <a href="{{ route('cart.index') }}">🛒 Carrito</a>
                <a href="{{ route('orders.index') }}">📦 Mis Pedidos</a>
                <a href="{{ route('profile') }}">👤 Mi Cuenta</a>
                @if(auth()->user()->is_admin)
                    <a href="/admin" style="color: #fbbf24;">⚙️ Panel Filament</a>
                @endif
            @endauth
        </div>
        <div>
            @auth
                <span>Hola, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline; margin-left:10px;">
                    @csrf
                    <button type="submit" class="btn-danger">Salir</button>
                </form>
            @else
                <a href="{{ route('login') }}">Entrar</a>
                <a href="{{ route('register') }}">Registrarse</a>
            @endauth
        </div>
    </nav>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')
</body>
</html>