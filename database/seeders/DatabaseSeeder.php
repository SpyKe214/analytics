<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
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

        User::create([
            'name'     => 'Cliente Prueba',
            'email'    => 'cliente@tienda.com',
            'password' => Hash::make('123456'),
            'is_admin' => false,
        ]);

        $productos = [
            ['name' => 'Portátil Pro 15"', 'description' => '16GB RAM, 512GB SSD, pantalla IPS', 'price' => 1199.99, 'category' => 'Electrónica', 'stock' => 15],
            ['name' => 'Ratón Inalámbrico', 'description' => 'Ergonómico 2.4GHz con batería recargable', 'price' => 29.50, 'category' => 'Electrónica', 'stock' => 40],
            ['name' => 'Sudadera Básica', 'description' => '100% Algodón orgánico de alto gramaje', 'price' => 39.90, 'category' => 'Ropa', 'stock' => 25],
            ['name' => 'Zapatillas Running', 'description' => 'Amortiguación ligera para asfalto', 'price' => 79.00, 'category' => 'Deportes', 'stock' => 12],
            ['name' => 'Cafetera Espresso', 'description' => '15 bares de presión con vaporizador', 'price' => 145.00, 'category' => 'Hogar', 'stock' => 8],
        ];

        foreach ($productos as $p) {
            Product::create($p);
        }
    }
}