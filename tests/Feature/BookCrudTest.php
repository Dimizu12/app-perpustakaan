<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookCrudTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'officer']));
        $this->category = Category::create(['category_name' => 'Fiction']);
    }

    private function payload(array $extra = []): array
    {
        return array_merge([
            'title' => 'Clean Code',
            'writer' => 'Robert Martin',
            'publisher' => 'Prentice Hall',
            'publication_year' => 2008,
            'isbn' => '9780132350884',
            'stock' => 5,
            'category_id' => $this->category->id,
        ], $extra);
    }

    public function test_index_shows_book_with_category_name(): void
    {
        Book::create($this->payload());

        $this->get('/books')
            ->assertOk()
            ->assertSee('Clean Code')
            ->assertSee('Fiction');
    }

    public function test_store_creates_a_real_database_row(): void
    {
        $this->post('/books', $this->payload())
            ->assertRedirect(route('books.index'));

        $this->assertDatabaseHas('books', [
            'title' => 'Clean Code',
            'category_id' => $this->category->id,
        ]);
    }

    public function test_store_uses_form_request_validation(): void
    {
        $this->post('/books', [])->assertSessionHasErrors([
            'title', 'writer', 'publisher', 'publication_year', 'stock', 'category_id',
        ]);
    }

    public function test_edit_prefills_and_update_saves_changes(): void
    {
        $book = Book::create($this->payload());

        $this->get("/books/{$book->id}/edit")->assertOk()->assertSee('Clean Code');

        $this->put("/books/{$book->id}", $this->payload(['title' => 'Clean Code Updated', 'stock' => 9]))
            ->assertRedirect(route('books.index'));

        $this->assertDatabaseHas('books', ['id' => $book->id, 'title' => 'Clean Code Updated', 'stock' => 9]);
    }

    public function test_destroy_deletes_the_book(): void
    {
        $book = Book::create($this->payload());

        $this->delete("/books/{$book->id}")->assertRedirect(route('books.index'));

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_cover_upload_stores_file_and_delete_removes_it(): void
    {
        Storage::fake('public');

        // Build a real 1x1 PNG so the test does not require the GD extension.
        $path = tempnam(sys_get_temp_dir(), 'cover');
        file_put_contents($path, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFAAH/q842iQAAAABJRU5ErkJggg=='
        ));
        $file = new UploadedFile($path, 'cover.png', 'image/png', null, true);

        $this->post('/books', $this->payload(['cover' => $file]))
            ->assertRedirect(route('books.index'));

        $book = Book::where('title', 'Clean Code')->firstOrFail();
        $this->assertNotNull($book->cover);
        Storage::disk('public')->assertExists($book->cover);
        $this->assertStringStartsWith('/storage/covers/', $book->cover_url);

        $this->delete("/books/{$book->id}");

        Storage::disk('public')->assertMissing($book->cover);
    }
}
