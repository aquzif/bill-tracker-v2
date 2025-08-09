<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{

    private $data = [
        [
            'name' => 'Groceries',
            'color' => '#FF5733',
            'icon' => 'fas-shopping-cart'
        ],
        [
            'name' => 'Utilities',
            'color' => '#33FF57',
            'icon' => 'fas-bolt'
        ],
        [
            'name' => 'Entertainment',
            'color' => '#3357FF',
            'icon' => 'fas-film'
        ],
        [
            'name' => 'Health',
            'color' => '#FF33A1',
            'icon' => 'fas-heartbeat'
        ],
        [
            'name' => 'Transportation',
            'color' => '#FFA133',
            'icon' => 'fas-car'
        ],
        [
            'name' => 'Education',
            'color' => '#33FFA1',
            'icon' => 'fas-graduation-cap'
        ],
        [
            'name' => 'Other',
            'color' => '#A133FF',
            'icon' => 'fas-ellipsis-h'
        ]
    ];

    public function run(): void
    {
        foreach ($this->data as $category) {
            \App\Models\Category::updateOrCreate([
                'name' => $category['name']
            ],[
                'name' => $category['name'],
                'color' => $category['color'],
                'icon' => $category['icon']
            ]);
        }
    }
}
