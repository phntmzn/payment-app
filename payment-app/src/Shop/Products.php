<?php
namespace App\Shop;

class Products
{
    public static function all(): array
    {
        return [
            1 => ['name' => 'T-Shirt', 'price' => 25.00],
            2 => ['name' => 'Hoodie',  'price' => 60.00],
            3 => ['name' => 'Cap',     'price' => 20.00],
        ];
    }
}