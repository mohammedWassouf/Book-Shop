<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {




        $this->call([CategorySeeder::class, UserSeeder::class, ProfileSeeder::class,]);

        Author::factory()->count(10)->has(Book::factory()->count(3))->create();

        $books = Book::inRandomOrder()->get();
        $categories = Category::inRandomOrder()->get();
        foreach ($books as $book) {

            $book->categories()->attach($categories->random(rand(1, 3))->pluck('id')->toArray());
        }
    }
}
