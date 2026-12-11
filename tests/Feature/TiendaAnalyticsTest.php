<?php

use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Models\Analytic;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\ExceptionLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    $this->admin = User::where('email', 'admin@tienda.com')->first();
    $this->cliente = User::where('email', 'cliente@tienda.com')->first();
    $this->raton = Product::where('name', 'Ratón Inalámbrico')->first();
    $this->esterilla = Product::where('name', 'Esterilla Yoga')->first();
});

test('las categorías generan su slug y agrupan productos', function () {
    $categoria = Category::create(['name' => 'Jardín y Terraza']);

    expect($categoria->slug)->toBe('jardin-y-terraza');
    expect(Category::where('name', 'Electrónica')->first()->products()->count())->toBe(3);
});

test('la página de una categoría solo muestra sus productos', function () {
    $this->get('/categorias/ropa')
        ->assertOk()
        ->assertSee('Sudadera Básica')
        ->assertSee('Camiseta Técnica')
        ->assertDontSee('Portátil Pro');

    expect(Analytic::ofKey('category_filtered')->exists())->toBeTrue();
});

test('el filtro por categoría del formulario también funciona', function () {
    $this->get('/?category=hogar')
        ->assertOk()
        ->assertSee('Cafetera Espresso')
        ->assertDontSee('Zapatillas Running');
});

test('añadir al carrito acumula la cantidad', function () {
    $this->actingAs($this->cliente);

    $this->post(route('cart.add', $this->raton), ['quantity' => 2]);
    $this->post(route('cart.add', $this->raton), ['quantity' => 3]);

    expect(CartItem::where('user_id', $this->cliente->id)->first()->quantity)->toBe(5);
    expect(Analytic::ofKey('added_to_cart')->where('product_id', $this->raton->id)->exists())->toBeTrue();
});

test('no se puede añadir más cantidad que el stock', function () {
    $this->actingAs($this->cliente)
        ->post(route('cart.add', $this->esterilla), ['quantity' => 4])
        ->assertSessionHas('error');

    expect(CartItem::count())->toBe(0);
});

test('se puede cambiar la cantidad de una línea del carrito', function () {
    $this->actingAs($this->cliente);
    $item = CartItem::create(['user_id' => $this->cliente->id, 'product_id' => $this->raton->id, 'quantity' => 1]);

    $this->patch(route('cart.update', $item), ['quantity' => 4])->assertSessionHas('success');
    expect($item->fresh()->quantity)->toBe(4);

    $this->patch(route('cart.update', $item), ['quantity' => 999])->assertSessionHasErrors('quantity');
    expect($item->fresh()->quantity)->toBe(4);
});

test('no se puede tocar el carrito de otro usuario', function () {
    $item = CartItem::create(['user_id' => $this->admin->id, 'product_id' => $this->raton->id, 'quantity' => 1]);

    $this->actingAs($this->cliente)->delete(route('cart.remove', $item))->assertForbidden();
    $this->actingAs($this->cliente)->patch(route('cart.update', $item), ['quantity' => 2])->assertForbidden();

    expect(CartItem::find($item->id))->not->toBeNull();
});

test('se puede vaciar el carrito y la cabecera muestra el contador', function () {
    $this->actingAs($this->cliente);
    $this->post(route('cart.add', $this->raton), ['quantity' => 3]);

    $this->get('/cart')->assertSee('class="badge">3<', false)->assertSee('Vaciar carrito');

    $this->delete(route('cart.clear'))->assertSessionHas('success');

    expect(CartItem::where('user_id', $this->cliente->id)->count())->toBe(0);
    expect(Analytic::ofKey('cart_cleared')->exists())->toBeTrue();
});

test('la compra descuenta stock y registra eventos', function () {
    $this->actingAs($this->cliente);
    $stock = $this->raton->stock;
    $this->post(route('cart.add', $this->raton), ['quantity' => 2]);

    $this->post(route('checkout'))->assertRedirect(route('orders.index'));

    expect($this->raton->fresh()->stock)->toBe($stock - 2);
    expect(Order::where('user_id', $this->cliente->id)->count())->toBe(1);
    expect(Analytic::ofKey('order_completed')->exists())->toBeTrue();
});

test('una excepción no capturada se guarda desde bootstrap', function () {
    Route::middleware('web')->get('/_prueba-error', fn () => throw new RuntimeException('Fallo de prueba'));

    $this->actingAs($this->cliente)->get('/_prueba-error')->assertStatus(500);

    $log = ExceptionLog::latest('id')->first();
    expect($log)->not->toBeNull();
    expect($log->exception)->toBe(RuntimeException::class);
    expect($log->message)->toBe('Fallo de prueba');
    expect($log->user_id)->toBe($this->cliente->id);
    expect($log->url)->toContain('/_prueba-error');
});

test('report() dentro de un catch también queda registrado', function () {
    report(new LogicException('Error capturado'));

    expect(ExceptionLog::where('message', 'Error capturado')->exists())->toBeTrue();
});

test('los 404 y las validaciones no llenan el registro de errores', function () {
    $this->get('/products/999999')->assertNotFound();
    $this->post('/login', [])->assertSessionHasErrors();

    expect(ExceptionLog::count())->toBe(0);
});

test('las visitas a la tienda se registran y las del panel no', function () {
    $this->get('/')->assertOk();
    $this->get(route('products.show', $this->raton))->assertOk();

    expect(Analytic::ofKey('page_viewed')->where('url', 'like', '%/products/%')->exists())->toBeTrue();
    expect(Analytic::ofKey('product_viewed')->where('product_id', $this->raton->id)->exists())->toBeTrue();

    $antes = Analytic::ofKey('page_viewed')->count();
    $this->actingAs($this->admin)->get('/admin')->assertOk();
    expect(Analytic::ofKey('page_viewed')->count())->toBe($antes);
});

test('el admin puede abrir todas las páginas del panel', function () {
    $this->actingAs($this->admin);
    $order = Order::create(['user_id' => $this->cliente->id, 'total' => 59.00, 'status' => 'pendiente']);
    $order->items()->create(['product_id' => $this->raton->id, 'quantity' => 2, 'price' => 29.50]);
    report(new RuntimeException('Para ver la ficha'));

    $urls = [
        '/admin',
        '/admin/categories',
        '/admin/categories/create',
        '/admin/categories/electronica/edit',
        '/admin/products',
        '/admin/products/create',
        "/admin/products/{$this->raton->id}/edit",
        '/admin/orders',
        "/admin/orders/{$order->id}",
        "/admin/orders/{$order->id}/edit",
        '/admin/users',
        '/admin/users/create',
        "/admin/users/{$this->cliente->id}/edit",
        '/admin/analytics',
        '/admin/analytics/' . Analytic::first()->id,
        '/admin/exception-logs',
        '/admin/exception-logs/' . ExceptionLog::first()->id,
    ];

    foreach ($urls as $url) {
        $this->get($url)->assertOk();
    }
});

test('un cliente no puede entrar al panel', function () {
    $this->actingAs($this->cliente)->get('/admin')->assertForbidden();
});

test('el admin crea una categoría desde Filament', function () {
    $this->actingAs($this->admin);

    Livewire::test(CreateCategory::class)
        ->fillForm(['name' => 'Juguetes', 'slug' => 'juguetes', 'description' => 'Para peques'])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Category::where('slug', 'juguetes')->exists())->toBeTrue();
});

test('cancelar un pedido desde Filament devuelve el stock', function () {
    $this->actingAs($this->admin);
    $stock = $this->raton->stock;
    $order = Order::create(['user_id' => $this->cliente->id, 'total' => 59.00, 'status' => 'pendiente']);
    $order->items()->create(['product_id' => $this->raton->id, 'quantity' => 2, 'price' => 29.50]);

    Livewire::test(EditOrder::class, ['record' => $order->getRouteKey()])
        ->fillForm(['status' => 'cancelado'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($order->fresh()->status)->toBe('cancelado');
    expect($this->raton->fresh()->stock)->toBe($stock + 2);
});
