<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),           // Випадкова назва з 3 слів
            'author' => $this->faker->name(),               // Випадкове ім'я автора
            'description' => $this->faker->paragraph(2),    // Короткий опис
            'year' => $this->faker->numberBetween(1900, 2024), // Рік видання
        ];
    }
}
