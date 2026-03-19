<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book; // Додаємо імпорт тут

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Створюємо запис через модель
        Book::create([
            'title' => 'Sample Book',
            'author' => 'John Doe',
            'year' => 2024
        ]);
    }
}
