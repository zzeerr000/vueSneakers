<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::connection('items')->table('items')->truncate();

        DB::connection('items')->table('items')->insert([
            [
                'id' => 1,
                'title' => 'Мужские Кроссовки Nike Blazer Mid Suede',
                'price' => 12999,
                'imageUrl' => '/sneakers/sneakers-1.jpg',
                'quantity' => 10,
            ],
            [
                'id' => 2,
                'title' => 'Мужские Кроссовки Nike Air Max 270',
                'price' => 15600,
                'imageUrl' => '/sneakers/sneakers-2.jpg',
                'quantity' => 8,
            ],
            [
                'id' => 3,
                'title' => 'Мужские Кроссовки Nike Blazer Mid Suede',
                'price' => 8499,
                'imageUrl' => '/sneakers/sneakers-3.jpg',
                'quantity' => 5,
            ],
            [
                'id' => 4,
                'title' => 'Кроссовки Puma X Aka Boku Future Rider',
                'price' => 7800,
                'imageUrl' => '/sneakers/sneakers-4.jpg',
                'quantity' => 6,
            ],
            [
                'id' => 5,
                'title' => 'Кроссовки Future Rider',
                'price' => 9550,
                'imageUrl' => '/sneakers/sneakers-5.jpg',
                'quantity' => 4,
            ],
            [
                'id' => 6,
                'title' => 'Кроссовки Black Edition',
                'price' => 16999,
                'imageUrl' => '/sneakers/sneakers-6.jpg',
                'quantity' => 3,
            ],
            [
                'id' => 7,
                'title' => 'Кроссовки Orange Boomb Edition',
                'price' => 7499,
                'imageUrl' => '/sneakers/sneakers-7.jpg',
                'quantity' => 7,
            ],
            [
                'id' => 8,
                'title' => 'Кроссовки Nike Air Max 270',
                'price' => 15600,
                'imageUrl' => '/sneakers/sneakers-8.jpg',
                'quantity' => 8,
            ],
            [
                'id' => 9,
                'title' => 'Кроссовки Nike Air Force 1',
                'price' => 5900,
                'imageUrl' => '/sneakers/sneakers-9.jpg',
                'quantity' => 9,
            ],
            [
                'id' => 10,
                'title' => 'Кроссовки Adidas Ultraboost',
                'price' => 11500,
                'imageUrl' => '/sneakers/sneakers-10.jpg',
                'quantity' => 6,
            ],
            [
                'id' => 11,
                'title' => 'Кроссовки Puma Clyde All-Pro',
                'price' => 7600,
                'imageUrl' => '/sneakers/sneakers-11.jpg',
                'quantity' => 5,
            ],
            [
                'id' => 12,
                'title' => 'Кроссовки Converse Chuck Taylor All-Star',
                'price' => 13000,
                'imageUrl' => '/sneakers/sneakers-12.jpg',
                'quantity' => 4,
            ],
        ]);
    }
}


