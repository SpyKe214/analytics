<?php

namespace Database\Seeders;

use App\Models\Analytic;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@tienda.com',
            'password' => Hash::make('123456'),
            'is_admin' => true,
        ]);

        $cliente = User::create([
            'name'     => 'Cliente Prueba',
            'email'    => 'cliente@tienda.com',
            'password' => Hash::make('123456'),
            'is_admin' => false,
        ]);

        $categorias = [
            'Electrónica' => 'Ordenadores, periféricos y gadgets.',
            'Ropa'        => 'Prendas básicas y de temporada.',
            'Deportes'    => 'Calzado y material deportivo.',
            'Hogar'       => 'Pequeño electrodoméstico y menaje.',
        ];

        foreach ($categorias as $nombre => $descripcion) {
            Category::create(['name' => $nombre, 'description' => $descripcion]);
        }

        $cat = Category::pluck('id', 'name');

        $productos = [
            ['name' => 'Portátil Pro 15"', 'description' => '16GB RAM, 512GB SSD, pantalla IPS', 'price' => 1199.99, 'category_id' => $cat['Electrónica'], 'stock' => 15],
            ['name' => 'Ratón Inalámbrico', 'description' => 'Ergonómico 2.4GHz con batería recargable', 'price' => 29.50, 'category_id' => $cat['Electrónica'], 'stock' => 40],
            ['name' => 'Teclado Mecánico', 'description' => 'Switches rojos y retroiluminación RGB', 'price' => 69.90, 'category_id' => $cat['Electrónica'], 'stock' => 20],
            ['name' => 'Sudadera Básica', 'description' => '100% Algodón orgánico de alto gramaje', 'price' => 39.90, 'category_id' => $cat['Ropa'], 'stock' => 25],
            ['name' => 'Camiseta Técnica', 'description' => 'Tejido transpirable de secado rápido', 'price' => 19.90, 'category_id' => $cat['Ropa'], 'stock' => 30],
            ['name' => 'Zapatillas Running', 'description' => 'Amortiguación ligera para asfalto', 'price' => 79.00, 'category_id' => $cat['Deportes'], 'stock' => 12],
            ['name' => 'Esterilla Yoga', 'description' => 'Antideslizante, 6 mm de grosor', 'price' => 24.95, 'category_id' => $cat['Deportes'], 'stock' => 3],
            ['name' => 'Cafetera Espresso', 'description' => '15 bares de presión con vaporizador', 'price' => 145.00, 'category_id' => $cat['Hogar'], 'stock' => 8],
            ['name' => 'Juego de Sartenes', 'description' => 'Antiadherentes, aptas para inducción', 'price' => 54.00, 'category_id' => $cat['Hogar'], 'stock' => 0],
        ];

        foreach ($productos as $p) {
            Product::create($p);
        }

        $eventos = ['product_viewed', 'product_viewed', 'product_viewed', 'added_to_cart', 'page_viewed', 'product_searched'];
        $ids = Product::pluck('id');

        for ($dia = 13; $dia >= 0; $dia--) {
            foreach (range(1, rand(4, 12)) as $i) {
                $key = $eventos[array_rand($eventos)];
                $evento = new Analytic([
                    'key'        => $key,
                    'user_id'    => rand(0, 1) ? $cliente->id : null,
                    'product_id' => in_array($key, ['product_viewed', 'added_to_cart']) ? $ids->random() : null,
                    'metadata'   => [],
                ]);
                $evento->created_at = now()->subDays($dia)->setTime(rand(9, 22), rand(0, 59));
                $evento->updated_at = $evento->created_at;
                $evento->save();
            }
        }
    }
}
