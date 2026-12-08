<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    protected array $titlesByCategory = [
        'Fiction' => [
            'The Great Gatsby', 'To Kill a Mockingbird', '1984', 'Pride and Prejudice',
            'The Catcher in the Rye', 'Brave New World', 'The Lord of the Rings',
            'Jane Eyre', 'Wuthering Heights', 'Great Expectations',
        ],
        'Comics' => [
            'Batman: The Dark Knight', 'Superman: Action Comics', 'The Amazing Spider-Man',
            'Wonder Woman', 'The Walking Dead', 'Maus', 'Watchmen', 'Saga',
        ],
        'Science' => [
            'A Brief History of Time', 'The Selfish Gene', 'Cosmos', 'The Origin of Species',
            'Fundamentals of Physics', 'Organic Chemistry for Beginners', 'Genetics Modern',
        ],
        'Technology' => [
            'Clean Code', 'The Pragmatic Programmer', 'Design Patterns',
            'Introduction to Algorithms', 'Computer Networks', 'Database Systems',
            'Software Engineering Practice', 'Practical Cybersecurity',
        ],
        'History' => [
            'The History of the Modern World', 'The Silk Roads', 'A Short History of Nearly Everything',
            'The Rise and Fall of the Roman Empire', 'World War II: A New History',
            'The Age of Exploration', 'Ancient Civilizations',
        ],
    ];

    protected array $publishers = [
        'Penguin Random House', 'HarperCollins', 'Simon & Schuster', 'Hachette',
        'Oxford University Press', 'Cambridge University Press', 'MIT Press',
        'Pearson Education', 'Springer', 'Bloomsbury Publishing',
    ];

    public function definition(): array
    {
        $category = Category::inRandomOrder()->first();
        $pool = $this->titlesByCategory[$category?->category_name] ?? $this->titlesByCategory['Fiction'];

        return [
            'title' => fake()->randomElement($pool),
            'writer' => fake()->name(),
            'publisher' => fake()->randomElement($this->publishers),
            'publication_year' => fake()->numberBetween(1990, (int) date('Y')),
            'isbn' => fake()->unique()->isbn13(),
            'stock' => fake()->numberBetween(1, 10),
            'category_id' => $category?->id,
        ];
    }
}
