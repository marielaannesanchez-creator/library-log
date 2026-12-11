<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'borrower_name' => fake()->randomElement([
    'Juan Dela Cruz', 'Maria Santos', 'Pedro Reyes', 'Ana Garcia',
    'Mark Villanueva', 'Liza Mendoza', 'Carlo Bautista',
]),
            'borrower_id_number' => fake()->numerify('20##-#####'),
            'borrowed_at' => now()->subDays(10)->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'returned_at' => null,
        ];
    }

    // Returned borrowing
    public function returned(): static
    {
        return $this->state(fn () => [
            'borrowed_at' => now()->subDays(14)->toDateString(),
            'due_date' => now()->subDays(7)->toDateString(),
            'returned_at' => now()->subDays(5)->toDateString(),
        ]);
    }

    // Overdue borrowing (not returned, due date passed)
    public function overdue(): static
    {
        return $this->state(fn () => [
            'borrowed_at' => now()->subDays(20)->toDateString(),
            'due_date' => now()->subDays(6)->toDateString(),
            'returned_at' => null,
        ]);
    }
}