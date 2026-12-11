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
        button:disabled { background: #94a3b8; cursor: not-allowed; }
        .btn-danger { background: #dc2626; }
        .btn-gray { background: #64748b; }
        input, select { padding: 8px; border: 1px solid #cbd5e1; border-radius: 5px; margin-bottom: 10px; box-sizing: border-box; }
        .badge { background: #fbbf24; color: #1e293b; border-radius: 999px; padding: 1px 8px; font-size: 12px; font-weight: bold; margin-left: 4px; }
        .chips { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 15px; }
        .chip { background: white; border: 1px solid #cbd5e1; color: #1e293b; padding: 6px 12px; border-radius: 999px; text-decoration: none; font-size: 14px; }
        .chip.active { background: #2563eb; border-color: #2563eb; color: white; }
        .tag { color: #2563eb; text-decoration: none; font-size: 13px; }
        .stock-low { color: #b45309; }
        .stock-out { color: #dc2626; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 8px; border-bottom: 1px solid #e2e8f0; text-align: left; vertical-align: middle; }
        th { background: #f1f5f9; font-size: 14px; }
    </style>
</head>
<body>
    <nav>
        <div>
            <a href="{{ route('products.index') }}">🛍️ Tienda</a>
            @auth
                <a href="{{ route('cart.index') }}">🛒 Carrito @if($cartCount > 0)<span class="badge">{{ $cartCount }}</span>@endif</a>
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
