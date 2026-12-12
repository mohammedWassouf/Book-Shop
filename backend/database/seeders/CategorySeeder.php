<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [

            'science',
            'action',
            'programming',
            'drama',
            'education',
            'health',
            'fitness',
            'finance',

        ];

        foreach ($categories as $categoty) {
            Category::create(['name' => $categoty]);
        }
    }
}
