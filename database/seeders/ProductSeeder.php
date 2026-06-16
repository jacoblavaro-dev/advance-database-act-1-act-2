<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'product_name'=>'Laptop',
            'category'=>'Electronics',
            'description'=>'Dell Inspiron',
            'price'=>35000,
            'quantity'=>10,
            'status'=>'Available'
        ]);

        Product::create([
            'product_name'=>'Mouse',
            'category'=>'Electronics',
            'description'=>'Wireless Mouse',
            'price'=>500,
            'quantity'=>30,
            'status'=>'Available'
        ]);

        Product::create([
            'product_name'=>'Keyboard',
            'category'=>'Electronics',
            'description'=>'Mechanical Keyboard',
            'price'=>1500,
            'quantity'=>20,
            'status'=>'Available'
        ]);

        Product::create([
            'product_name'=>'Monitor',
            'category'=>'Electronics',
            'description'=>'24-inch LED',
            'price'=>6500,
            'quantity'=>15,
            'status'=>'Available'
        ]);

        Product::create([
            'product_name'=>'Printer',
            'category'=>'Office',
            'description'=>'Inkjet Printer',
            'price'=>4500,
            'quantity'=>8,
            'status'=>'Available'
        ]);
    }
}